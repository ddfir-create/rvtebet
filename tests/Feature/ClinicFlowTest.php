<?php

namespace Tests\Feature;

use App\Models\BlacklistPatient;
use App\Models\Holiday;
use App\Models\User;
use App\Models\Vaccine;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClinicFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_endpoints_and_contact_form_work(): void
    {
        $this->getJson('/api/public/site-info')
            ->assertOk()
            ->assertJsonStructure(['profile', 'working_times', 'holidays', 'service_duration']);

        $this->getJson('/api/public/vaccines')
            ->assertOk()
            ->assertJsonCount(3, 'vaccines');

        $this->postJson('/api/public/contact', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'subject' => 'Tanya Vaksin',
            'message' => 'Apakah vaksin meningitis tersedia besok?',
        ])->assertCreated();

        $this->assertDatabaseHas('contact_messages', ['email' => 'budi@example.com']);
    }

    public function test_self_registration_always_assigns_pasien_role_and_blocks_admin_routes(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Pasien Baru',
            'email' => 'baru@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin', // Attempt privilege escalation
        ]);

        $response->assertCreated();
        $user = User::where('email', 'baru@example.com')->firstOrFail();
        $this->assertTrue($user->hasRole('pasien'));
        $this->assertFalse($user->hasRole('admin'));

        $this->actingAs($user)
            ->getJson('/api/admin/dashboard')
            ->assertForbidden();
    }

    private function sampleBiodata(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Pasien Contoh',
            'gender' => 'Laki-laki',
            'child_order' => 1,
            'religion' => 'Islam',
            'birth_place' => 'Jakarta',
            'date_of_birth' => '1995-05-10',
            'whatsapp_number' => '081211112222',
            'patient_type' => 'pasien baru',
            'payment_method' => 'Non Asuransi',
            'nik_number' => '3175011005950001',
            'parent_name' => 'Ibu Contoh',
            'parent_nik_number' => '3175011005700001',
            'address' => 'Jl. Raya Inpres No. 81',
            'rt' => '001',
            'rw' => '002',
            'kelurahan' => 'Kramat Jati',
            'kecamatan' => 'Kramat Jati',
            'city' => 'Jakarta Timur',
            'province' => 'DKI Jakarta',
        ], $overrides);
    }

    public function test_patient_registration_queue_estimation_holiday_and_blacklist_checks(): void
    {
        $pasien1 = User::where('email', 'pasien@example.test')->firstOrFail();
        $pasien2 = User::factory()->create(['username' => 'pasien2']);
        $pasien2->assignRole('pasien');

        $vaccine = Vaccine::firstOrFail();
        $visitDate = Carbon::tomorrow()->toDateString();

        // 1. First patient gets queue #1 at 09:00
        $res1 = $this->actingAs($pasien1)->postJson('/api/patient/registrations', $this->sampleBiodata([
            'arrival_date' => $visitDate,
            'full_name' => 'Pasien Satu',
            'vaccines' => [$vaccine->id],
        ]));
        $res1->assertCreated()
            ->assertJsonPath('registration.queue_number', 1);

        // 2. Duplicate registration same day is blocked
        $this->actingAs($pasien1)->postJson('/api/patient/registrations', $this->sampleBiodata([
            'arrival_date' => $visitDate,
            'full_name' => 'Pasien Satu',
            'vaccines' => [$vaccine->id],
        ]))->assertStatus(422);

        // 3. Second patient gets queue #2 with Asuransi
        $res2 = $this->actingAs($pasien2)->postJson('/api/patient/registrations', $this->sampleBiodata([
            'arrival_date' => $visitDate,
            'full_name' => 'Pasien Dua',
            'whatsapp_number' => '081233334444',
            'patient_type' => 'pasien lama',
            'payment_method' => 'Asuransi',
            'assurance_name' => 'Prudential',
            'vaccines' => [$vaccine->id],
        ]));
        $res2->assertCreated()
            ->assertJsonPath('registration.queue_number', 2)
            ->assertJsonPath('registration.assurance_name', 'Prudential');

        // 4. Holiday blocks registration
        $holidayDate = Carbon::tomorrow()->addDays(2)->toDateString();
        Holiday::create(['holiday' => $holidayDate, 'information' => 'Libur Nasional']);

        $this->actingAs($pasien1)->postJson('/api/patient/registrations', $this->sampleBiodata([
            'arrival_date' => $holidayDate,
            'vaccines' => [$vaccine->id],
        ]))->assertStatus(422)
            ->assertJsonValidationErrors(['arrival_date']);

        // 5. Blacklisted WhatsApp number is blocked
        $openDate = Carbon::tomorrow()->addDays(3)->toDateString();
        BlacklistPatient::create([
            'number' => '081299998888',
            'patient_name' => 'Blocked User',
            'information' => 'No show berulang',
        ]);

        $this->actingAs($pasien1)->postJson('/api/patient/registrations', $this->sampleBiodata([
            'arrival_date' => $openDate,
            'full_name' => 'Blocked User',
            'whatsapp_number' => '081299998888',
            'vaccines' => [$vaccine->id],
        ]))->assertStatus(422)
            ->assertJsonValidationErrors(['whatsapp_number']);

        // 6. Date beyond 7-day window (today + 7) is rejected
        $beyondH7 = Carbon::today()->addDays(7)->toDateString();
        $this->actingAs($pasien1)->postJson('/api/patient/registrations', $this->sampleBiodata([
            'arrival_date' => $beyondH7,
            'vaccines' => [$vaccine->id],
        ]))->assertStatus(422)
            ->assertJsonValidationErrors(['arrival_date']);
    }

    public function test_admin_can_manage_queue_and_generate_pdf_report(): void
    {
        $admin = User::where('email', 'admin@example.test')->firstOrFail();
        $pasien = User::where('email', 'pasien@example.test')->firstOrFail();
        $vaccine = Vaccine::firstOrFail();
        $today = Carbon::today()->toDateString();

        $regRes = $this->actingAs($pasien)->postJson('/api/patient/registrations', $this->sampleBiodata([
            'arrival_date' => $today,
            'full_name' => 'Pasien Hadir',
            'whatsapp_number' => '081255556666',
            'vaccines' => [$vaccine->id],
        ]))->assertCreated();

        $regId = $regRes->json('registration.id');

        $this->actingAs($admin)
            ->patchJson("/api/admin/registrations/{$regId}/status", ['status' => 'sudah datang'])
            ->assertOk()
            ->assertJsonPath('registration.status', 'sudah datang');

        $this->actingAs($admin)
            ->get("/api/admin/reports/daily/pdf?date={$today}")
            ->assertOk();

        $this->actingAs($admin)
            ->get("/api/admin/registrations/{$regId}/print")
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($pasien)
            ->get("/api/admin/registrations/{$regId}/print")
            ->assertForbidden();
    }

    public function test_user_can_request_and_reset_password(): void
    {
        $user = User::where('email', 'pasien@example.test')->firstOrFail();

        $this->postJson('/api/auth/forgot-password', [
            'email' => $user->email,
        ])->assertOk();

        $token = \Illuminate\Support\Facades\Password::createToken($user);

        $this->postJson('/api/auth/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertOk();

        $this->postJson('/api/auth/login', [
            'login' => $user->email,
            'password' => 'newpassword123',
        ])->assertOk();
    }
}

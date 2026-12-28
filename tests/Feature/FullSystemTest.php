<?php

namespace Tests\Feature;

use App\Models\BlacklistPatient;
use App\Models\ContactMessage;
use App\Models\Holiday;
use App\Models\User;
use App\Models\Vaccine;
use App\Models\VaccineAvailability;
use App\Models\WhatsappToken;
use App\Models\WorkingTime;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FullSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_auth_login_me_and_logout_flow(): void
    {
        $this->postJson('/api/auth/login', [
            'login' => 'admin@example.test',
            'password' => 'password',
        ])->assertOk()
            ->assertJsonPath('user.email', 'admin@example.test');

        $this->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('user.username', 'admin');

        $this->postJson('/api/auth/logout')->assertOk();

        $this->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('user', null);
    }

    public function test_public_filters_and_slot_preview_work(): void
    {
        $this->getJson('/api/public/vaccines?search=Influenza')
            ->assertOk()
            ->assertJsonCount(1, 'vaccines');

        $today = Carbon::today()->toDateString();
        $this->getJson("/api/public/slot-preview?date={$today}")
            ->assertOk()
            ->assertJsonPath('available', true)
            ->assertJsonPath('next_queue_number', 1);

        Holiday::create(['holiday' => $today, 'information' => 'Libur Uji']);
        $this->getJson("/api/public/slot-preview?date={$today}")
            ->assertOk()
            ->assertJsonPath('available', false);
    }

    public function test_patient_history_and_biodata_update_flow(): void
    {
        $pasien = User::where('email', 'pasien@example.test')->firstOrFail();

        $this->actingAs($pasien)
            ->putJson('/api/patient/biodata', [
                'full_name' => 'Pasien Updated',
                'date_of_birth' => '1994-03-20',
                'whatsapp_number' => '081277778888',
                'nik_number' => '3175012003940001',
                'kk_number' => '3175010101100001',
            ])
            ->assertOk()
            ->assertJsonPath('biodata.full_name', 'Pasien Updated');

        $this->actingAs($pasien)
            ->getJson('/api/patient/history')
            ->assertOk()
            ->assertJsonPath('biodata.nik_number', '3175012003940001');
    }

    private function samplePayload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Pasien Test',
            'gender' => 'Perempuan',
            'child_order' => 1,
            'religion' => 'Islam',
            'birth_place' => 'Jakarta',
            'date_of_birth' => '1990-01-01',
            'whatsapp_number' => '081255551111',
            'patient_type' => 'pasien baru',
            'payment_method' => 'Non Asuransi',
            'nik_number' => '3175010101900001',
            'parent_name' => 'Ibu Test',
            'parent_nik_number' => '3175010101650001',
            'address' => 'Jl. Test No. 1',
            'rt' => '001',
            'rw' => '001',
            'kelurahan' => 'Kramat Jati',
            'kecamatan' => 'Kramat Jati',
            'city' => 'Jakarta Timur',
            'province' => 'DKI Jakarta',
        ], $overrides);
    }

    public function test_all_admin_crud_and_whatsapp_reminder_and_reports_work(): void
    {
        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['status' => true], 200),
        ]);

        $admin = User::where('email', 'admin@example.test')->firstOrFail();
        $pasien = User::where('email', 'pasien@example.test')->firstOrFail();
        $availabilityIds = VaccineAvailability::pluck('id')->all();

        // 1. Dashboard
        $this->actingAs($admin)->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJsonStructure(['stats', 'monthly_chart']);

        // 2. Vaccines CRUD (auto-generated RVT-004 code when omitted)
        $createVaccine = $this->actingAs($admin)->postJson('/api/admin/vaccines', [
            'vaccine_name' => 'Vaksin Uji Coba',
            'description' => 'Deskripsi uji coba',
            'stock' => 'ada',
            'price' => 150000,
            'availability_ids' => $availabilityIds,
        ])->assertCreated()
            ->assertJsonPath('vaccine.vaccine_code', 'RVT-004');

        $vaccineId = $createVaccine->json('vaccine.id');

        $this->actingAs($admin)->putJson("/api/admin/vaccines/{$vaccineId}", [
            'vaccine_code' => 'RVT-004',
            'vaccine_name' => 'Vaksin Uji Coba Edit',
            'description' => 'Deskripsi edit',
            'stock' => 'ada',
            'price' => 200000,
            'availability_ids' => $availabilityIds,
        ])->assertOk()->assertJsonPath('vaccine.price', 200000);

        // 3. Working Time & Service Duration (including disabling a day)
        $wt = WorkingTime::firstOrFail();
        $this->actingAs($admin)->putJson("/api/admin/working-times/{$wt->id}", [
            'is_active' => true,
            'open' => '08:30',
            'closed' => '15:30',
            'break_start' => '12:00',
            'break_finish' => '13:00',
        ])->assertOk();

        $this->actingAs($admin)->putJson('/api/admin/service-duration', [
            'duration' => 10,
        ])->assertOk();

        // 4. Holidays & Blacklist CRUD
        $hRes = $this->actingAs($admin)->postJson('/api/admin/holidays', [
            'holiday' => Carbon::today()->addDays(10)->toDateString(),
            'information' => 'Libur Test',
        ])->assertCreated();
        $this->actingAs($admin)->deleteJson('/api/admin/holidays/' . $hRes->json('item.id'))->assertOk();

        $bRes = $this->actingAs($admin)->postJson('/api/admin/blacklist', [
            'number' => '081900001111',
            'patient_name' => 'Test Blacklist',
            'information' => 'Test reason',
        ])->assertCreated();
        $this->actingAs($admin)->deleteJson('/api/admin/blacklist/' . $bRes->json('item.id'))->assertOk();

        // 5. Site Profile & WhatsApp Token & Reminder
        $this->actingAs($admin)->putJson('/api/admin/whatsapp-token', [
            'token' => 'test-fonnte-token',
        ])->assertOk();
        $this->assertEquals('test-fonnte-token', WhatsappToken::first()->token);

        $this->actingAs($admin)->postJson('/api/admin/site-profile', [
            'phone_number' => '08123456789',
            'email' => 'klinik@example.test',
            'address' => 'Jl. Baru No. 1',
        ])->assertOk();

        // Register a patient and send WA reminder
        $today = Carbon::today()->toDateString();
        $regRes = $this->actingAs($pasien)->postJson('/api/patient/registrations', $this->samplePayload([
            'arrival_date' => $today,
            'full_name' => 'Pasien Reminder',
            'vaccines' => [$vaccineId],
        ]))->assertCreated();

        $regId = $regRes->json('registration.id');
        $this->actingAs($admin)->postJson("/api/admin/registrations/{$regId}/reminder")
            ->assertOk()
            ->assertJsonPath('success', true);

        // 6. Contact Messages
        $msg = ContactMessage::create([
            'name' => 'Pengirim',
            'email' => 'pengirim@example.test',
            'subject' => 'Halo',
            'message' => 'Pesan test',
        ]);
        $this->actingAs($admin)->patchJson("/api/admin/contact-messages/{$msg->id}/read")->assertOk();
        $this->actingAs($admin)->deleteJson("/api/admin/contact-messages/{$msg->id}")->assertOk();

        // 7. Admin Queue with empty status= & Reports & Range PDF
        $this->actingAs($admin)->getJson("/api/admin/registrations?date={$today}&status=")
            ->assertOk()
            ->assertJsonCount(1, 'registrations');

        $this->actingAs($admin)->getJson("/api/admin/reports/daily?date={$today}&status=")
            ->assertOk()
            ->assertJsonCount(1, 'registrations');

        $this->actingAs($admin)->getJson("/api/admin/reports/range?start_date={$today}&end_date={$today}")
            ->assertOk()
            ->assertJsonCount(1, 'registrations');

        $this->actingAs($admin)->get("/api/admin/reports/range/pdf?start_date={$today}&end_date={$today}")
            ->assertOk();

        // 8. Delete test vaccine
        $this->actingAs($admin)->deleteJson("/api/admin/vaccines/{$vaccineId}")->assertOk();
    }

    public function test_patient_and_admin_can_cancel_registration_and_free_slot(): void
    {
        $pasien = User::where('email', 'pasien@example.test')->firstOrFail();
        $otherUser = User::factory()->create(['username' => 'otherpasien']);
        $otherUser->assignRole('pasien');
        $admin = User::where('email', 'admin@example.test')->firstOrFail();
        $vaccine = Vaccine::firstOrFail();
        $visitDate = Carbon::tomorrow()->addDays(4)->toDateString();

        // Patient registers (slot #1)
        $regRes = $this->actingAs($pasien)->postJson('/api/patient/registrations', $this->samplePayload([
            'arrival_date' => $visitDate,
            'full_name' => 'Pasien Batal',
            'whatsapp_number' => '081244445555',
            'vaccines' => [$vaccine->id],
        ]))->assertCreated();

        $regId = $regRes->json('registration.id');

        // Another user cannot cancel it (403)
        $this->actingAs($otherUser)
            ->patchJson("/api/patient/registrations/{$regId}/cancel")
            ->assertForbidden();

        // Owner cancels it -> slot #1 is freed
        $this->actingAs($pasien)
            ->patchJson("/api/patient/registrations/{$regId}/cancel")
            ->assertOk()
            ->assertJsonPath('registration.status', 'dibatalkan');

        $this->getJson("/api/public/slot-preview?date={$visitDate}")
            ->assertOk()
            ->assertJsonPath('next_queue_number', 1);

        // Patient can now re-register on the same date & gets slot #1 again
        $reReg = $this->actingAs($pasien)->postJson('/api/patient/registrations', $this->samplePayload([
            'arrival_date' => $visitDate,
            'full_name' => 'Pasien Batal',
            'whatsapp_number' => '081244445555',
            'vaccines' => [$vaccine->id],
        ]))->assertCreated()
            ->assertJsonPath('registration.queue_number', 1);

        // Admin can also cancel it
        $this->actingAs($admin)
            ->patchJson('/api/admin/registrations/' . $reReg->json('registration.id') . '/status', [
                'status' => 'dibatalkan',
            ])
            ->assertOk()
            ->assertJsonPath('registration.status', 'dibatalkan');
    }

    public function test_middle_or_first_cancelled_slot_is_reused_without_shifting_other_patients(): void
    {
        $vaccine = Vaccine::firstOrFail();
        $visitDate = Carbon::tomorrow()->addDays(5)->toDateString();

        $users = [];
        for ($i = 1; $i <= 5; $i++) {
            $u = User::factory()->create(['username' => "slotuser{$i}"]);
            $u->assignRole('pasien');
            $users[$i] = $u;
        }

        // Register #1, #2, #3
        $r1 = $this->actingAs($users[1])->postJson('/api/patient/registrations', $this->samplePayload([
            'arrival_date' => $visitDate,
            'full_name' => 'Pasien 1',
            'whatsapp_number' => '081200000001',
            'vaccines' => [$vaccine->id],
        ]))->assertCreated()->assertJsonPath('registration.queue_number', 1);

        $this->actingAs($users[2])->postJson('/api/patient/registrations', $this->samplePayload([
            'arrival_date' => $visitDate,
            'full_name' => 'Pasien 2',
            'whatsapp_number' => '081200000002',
            'vaccines' => [$vaccine->id],
        ]))->assertCreated()->assertJsonPath('registration.queue_number', 2);

        $this->actingAs($users[3])->postJson('/api/patient/registrations', $this->samplePayload([
            'arrival_date' => $visitDate,
            'full_name' => 'Pasien 3',
            'whatsapp_number' => '081200000003',
            'vaccines' => [$vaccine->id],
        ]))->assertCreated()->assertJsonPath('registration.queue_number', 3);

        // Cancel #1
        $this->actingAs($users[1])
            ->patchJson('/api/patient/registrations/' . $r1->json('registration.id') . '/cancel')
            ->assertOk();

        // Next registrant (#4th person) must fill slot #1 (09:00), not collide with #3
        $this->actingAs($users[4])->postJson('/api/patient/registrations', $this->samplePayload([
            'arrival_date' => $visitDate,
            'full_name' => 'Pasien 4 Pengisi Slot 1',
            'whatsapp_number' => '081200000004',
            'vaccines' => [$vaccine->id],
        ]))->assertCreated()
            ->assertJsonPath('registration.queue_number', 1);

        // Next registrant (#5th person) must get #4
        $this->actingAs($users[5])->postJson('/api/patient/registrations', $this->samplePayload([
            'arrival_date' => $visitDate,
            'full_name' => 'Pasien 5',
            'whatsapp_number' => '081200000005',
            'vaccines' => [$vaccine->id],
        ]))->assertCreated()
            ->assertJsonPath('registration.queue_number', 4);
    }
}

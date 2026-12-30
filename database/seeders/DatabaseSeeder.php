<?php

namespace Database\Seeders;

use App\Models\Biodata;
use App\Models\Profile;
use App\Models\ServiceDuration;
use App\Models\User;
use App\Models\Vaccine;
use App\Models\VaccineAvailability;
use App\Models\WhatsappToken;
use App\Models\WorkingTime;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $pasienRole = Role::firstOrCreate(['name' => 'pasien']);

        $permissions = [
            'dashboard page',
            'vaccine index page',
            'vaccine create page',
            'vaccine edit page',
            'working time index page',
            'working time create page',
            'working time edit page',
            'Estimasi pelayanan index page',
            'Estimasi pelayanan edit page',
            'blacklist patients index page',
            'blacklist patients create page',
            'blacklist patients edit page',
            'Clinic Holiday index page',
            'registration index page',
            'daily report index page',
            'all date report index page',
            'sites profile index page',
            'whatsapp token index page',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $adminRole->syncPermissions($permissions);

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.test'],
            [
                'name' => 'Admin Klinik',
                'username' => 'admin',
                'password' => bcrypt('password'),
            ]
        );
        $adminUser->assignRole($adminRole);

        $pasienUser = User::firstOrCreate(
            ['email' => 'pasien@example.test'],
            [
                'name' => 'Pasien Contoh',
                'username' => 'pasien',
                'password' => bcrypt('password'),
            ]
        );
        $pasienUser->assignRole($pasienRole);

        Biodata::firstOrCreate(
            ['user_id' => $adminUser->id],
            [
                'full_name' => 'Admin Klinik',
                'date_of_birth' => '1990-01-01',
                'whatsapp_number' => '081229248179',
            ]
        );

        Profile::firstOrCreate(
            ['id' => 1],
            [
                'logo' => '/logo/logo.jpeg',
                'phone_number' => '+62 889-8998-8760',
                'email' => 'info@rvtebet.id',
                'address' => 'Jl. Tebet Barat Dalam Raya IX No.52 Lantai 2, RT.6/RW.4, Tebet Barat, Kecamatan Tebet, Kota Jakarta Selatan',
            ]
        );

        ServiceDuration::firstOrCreate(
            ['id' => 1],
            ['duration' => 7]
        );

        WhatsappToken::firstOrCreate(
            ['id' => 1],
            ['token' => '']
        );

        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $availabilityIds = [];

        foreach ($days as $day) {
            WorkingTime::firstOrCreate(
                ['day' => $day],
                [
                    'open' => '09:00',
                    'closed' => '15:00',
                    'break_start' => '13:00',
                    'break_finish' => '13:30',
                ]
            );

            $availability = VaccineAvailability::firstOrCreate(['day' => $day]);
            $availabilityIds[] = $availability->id;
        }

        // Sample vaccines for immediate testing
        $sampleVaccines = [
            [
                'vaccine_code' => 'RVT-001',
                'vaccine_name' => 'Vaksin Influenza (Vaxigrip Tetra)',
                'description' => 'Vaksin influenza kuadrivalen untuk perlindungan terhadap 4 strain virus flu.',
                'stock' => 'ada',
                'price' => 350000,
            ],
            [
                'vaccine_code' => 'RVT-002',
                'vaccine_name' => 'Vaksin HPV (Gardasil 9)',
                'description' => 'Perlindungan terhadap 9 tipe Human Papillomavirus penyebab kanker serviks dan kutil kelamin.',
                'stock' => 'ada',
                'price' => 2450000,
            ],
            [
                'vaccine_code' => 'RVT-003',
                'vaccine_name' => 'Vaksin Meningitis (Menveo)',
                'description' => 'Vaksin wajib untuk jamaah umroh/haji dan perjalanan internasional.',
                'stock' => 'ada',
                'price' => 450000,
            ],
        ];

        foreach ($sampleVaccines as $item) {
            $vaccine = Vaccine::firstOrCreate(
                ['vaccine_code' => $item['vaccine_code']],
                $item
            );
            $vaccine->availabilities()->sync($availabilityIds);
        }

        // 10 Sample Patient Users with Complete Biodata
        $samplePatients = [
            ['name' => 'Ahmad Fauzan', 'gender' => 'Laki-laki', 'dob' => '2021-03-14', 'wa' => '081210000001', 'mother' => 'Siti Rahma'],
            ['name' => 'Aisyah Putri', 'gender' => 'Perempuan', 'dob' => '2020-07-22', 'wa' => '081210000002', 'mother' => 'Dewi Lestari'],
            ['name' => 'Bima Pratama', 'gender' => 'Laki-laki', 'dob' => '1996-11-05', 'wa' => '081210000003', 'mother' => 'Ratna Sari'],
            ['name' => 'Citra Ayu', 'gender' => 'Perempuan', 'dob' => '1998-01-19', 'wa' => '081210000004', 'mother' => 'Yuniarti'],
            ['name' => 'Dimas Saputra', 'gender' => 'Laki-laki', 'dob' => '2023-05-08', 'wa' => '081210000005', 'mother' => 'Nadia Kusuma'],
            ['name' => 'Eka Wijaya', 'gender' => 'Laki-laki', 'dob' => '1992-09-27', 'wa' => '081210000006', 'mother' => 'Sri Wahyuni'],
            ['name' => 'Farah Nabila', 'gender' => 'Perempuan', 'dob' => '2019-12-03', 'wa' => '081210000007', 'mother' => 'Lina Marlina'],
            ['name' => 'Gilang Ramadhan', 'gender' => 'Laki-laki', 'dob' => '1994-04-11', 'wa' => '081210000008', 'mother' => 'Endang Susilowati'],
            ['name' => 'Hana Pertiwi', 'gender' => 'Perempuan', 'dob' => '2022-08-30', 'wa' => '081210000009', 'mother' => 'Rina Handayani'],
            ['name' => 'Indra Kusuma', 'gender' => 'Laki-laki', 'dob' => '1989-06-17', 'wa' => '081210000010', 'mother' => 'Tuti Alawiyah'],
        ];

        foreach ($samplePatients as $index => $p) {
            $num = $index + 1;
            $user = User::firstOrCreate(
                ['email' => "pasien{$num}@example.test"],
                [
                    'name' => $p['name'],
                    'username' => "pasien{$num}",
                    'password' => bcrypt('password'),
                ]
            );
            $user->assignRole($pasienRole);

            Biodata::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'full_name' => $p['name'],
                    'gender' => $p['gender'],
                    'child_order' => ($index % 3) + 1,
                    'religion' => 'Islam',
                    'birth_place' => 'Jakarta',
                    'date_of_birth' => $p['dob'],
                    'whatsapp_number' => $p['wa'],
                    'nik_number' => '317501010190' . str_pad((string) $num, 4, '0', STR_PAD_LEFT),
                    'kk_number' => '317501010110' . str_pad((string) $num, 4, '0', STR_PAD_LEFT),
                    'parent_name' => $p['mother'],
                    'parent_nik_number' => '317501010165' . str_pad((string) $num, 4, '0', STR_PAD_LEFT),
                    'address' => "Jl. Raya Inpres No. {$num}",
                    'rt' => '00' . (($index % 5) + 1),
                    'rw' => '00' . (($index % 4) + 1),
                    'kelurahan' => 'Kramat Jati',
                    'kecamatan' => 'Kramat Jati',
                    'city' => 'Jakarta Timur',
                    'province' => 'DKI Jakarta',
                ]
            );
        }
    }
}

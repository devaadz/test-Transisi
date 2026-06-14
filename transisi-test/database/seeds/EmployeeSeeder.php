<?php

use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        $companies = \App\Company::pluck('id')->toArray();
        if (empty($companies)) {
            $companies = [1, 2, 3, 4, 5];
        }

        $firstNames = ['Budi', 'Siti', 'Ahmad', 'Rina', 'Dedi', 'Maya', 'Agus', 'Dewi', 'Hendra', 'Fitri',
                       'Bambang', 'Ratna', 'Eko', 'Sri', 'Joko', 'Wati', 'Adi', 'Nina', 'Tono', 'Rini',
                       'Doni', 'Vita', 'Heri', 'Desi', 'Yudi', 'Dian', 'Fajar', 'Indah', 'Gilang', 'Lestari',
                       'Dwi', 'Puji', 'Rudi', 'Yanti', 'Bayu', 'Nova', 'Irfan', 'Etik', 'Farid', 'Yuli',
                       'Gunawan', 'Nita', 'Hadi', 'Mega', 'Edi', 'Risa', 'Cahyo', 'Rani', 'Iwan', 'Ani',
                       'Kurnia', 'Tari', 'Nugroho', 'Dina', 'Prasetyo', 'Sari', 'Susanto', 'Tri', 'Wijaya', 'Utami',
                       'Arif', 'Wulan', 'Danang', 'Lilis', 'Firmansyah', 'Winda', 'Haryono', 'Kartika', 'Saputra', 'Astuti',
                       'Purnomo', 'Wardani', 'Setiawan', 'Permata', 'Nurhadi', 'Anggraini', 'Zulkifli', 'Handayani', 'Maulana', 'Pertiwi',
                       'Ramadhan', 'Cahyani', 'Hidayat', 'Susilowati', 'Wahyudi', 'Novitasari', 'Pamungkas', 'Wulandari', 'Santoso', 'Amalia'];

        $lastNames = ['Wijaya', 'Kusuma', 'Pratama', 'Saputra', 'Hidayat', 'Nugraha', 'Purnama', 'Ramadhani',
                      'Fauzi', 'Maulana', 'Abdullah', 'Syahrini', 'Gunawan', 'Susilo', 'Wibowo', 'Hartono',
                      'Siregar', 'Nasution', 'Lubis', 'Harahap'];

        $usedEmails = [];

        for ($i = 1; $i <= 100; $i++) {
            $fn = $firstNames[array_rand($firstNames)];
            $ln = $lastNames[array_rand($lastNames)];
            $name = $fn . ' ' . $ln;

            $emailBase = strtolower($fn . '.' . $ln . $i);
            $email = $emailBase . '@example.com';
            while (in_array($email, $usedEmails)) {
                $email = strtolower($fn . '.' . $ln . $i . rand(10, 99)) . '@example.com';
            }
            $usedEmails[] = $email;

            \App\Employee::create([
                'company_id' => $companies[array_rand($companies)],
                'name'       => $name,
                'email'      => $email,
            ]);
        }
    }
}

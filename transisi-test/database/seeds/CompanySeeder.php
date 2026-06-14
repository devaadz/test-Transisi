<?php

use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run()
    {
        $companies = [
            ['name' => 'Transisi Teknologi',    'email' => 'info@transisi.id',         'website' => 'https://transisi.id'],
            ['name' => 'Digital Solutions',      'email' => 'hello@digitalsol.com',     'website' => 'https://digitalsol.com'],
            ['name' => 'Tech Corp Indonesia',   'email' => 'contact@techcorp.com',     'website' => 'https://techcorp.com'],
            ['name' => 'Inovasi Nusantara',      'email' => 'admin@inovasinusantara.id','website' => 'https://inovasinusantara.id'],
            ['name' => 'Software Kita',          'email' => 'support@softwarekita.com', 'website' => 'https://softwarekita.com'],
        ];

        foreach ($companies as $c) {
            \App\Company::create([
                'name'    => $c['name'],
                'email'   => $c['email'],
                'website' => $c['website'],
                'logo'    => '',
            ]);
        }
    }
}

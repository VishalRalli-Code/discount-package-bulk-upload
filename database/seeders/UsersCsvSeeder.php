<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersCsvSeeder extends Seeder
{
    public function run(): void
    {
        $path = storage_path('app/users.csv');
        $file = fopen($path, 'w');

        fputcsv($file, ['name', 'email']);

        for ($i = 1; $i <= 10000; $i++) {
            fputcsv($file, [
                "User $i",
                "user$i@example.com"
            ]);
        }

        fclose($file);
    }
}

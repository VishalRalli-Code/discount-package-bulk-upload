<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class ImportUsersCsv extends Command
{
    protected $signature = 'import:users {file}';
    protected $description = 'Bulk import users via CSV';

    public function handle()
    {
        $filePath = $this->argument('file');

        if (!file_exists($filePath)) {
            $this->error('CSV file not found');
            return Command::FAILURE;
        }

        $file = fopen($filePath, 'r');
        $header = fgetcsv($file);

        $summary = [
            'total' => 0,
            'imported' => 0,
            'updated' => 0,
            'invalid' => 0,
            'duplicates' => 0,
        ];

        while (($row = fgetcsv($file)) !== false) {
            $summary['total']++;

            $data = array_combine($header, $row);

            if (!isset($data['name'], $data['email'])) {
                $summary['invalid']++;
                continue;
            }

            $user = User::where('email', $data['email'])->first();

            if ($user) {
                $user->update(['name' => $data['name']]);
                $summary['updated']++;
            } else {
                User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => bcrypt('password'),
                ]);
                $summary['imported']++;
            }
        }

        fclose($file);

        $this->info(json_encode($summary, JSON_PRETTY_PRINT));
        return Command::SUCCESS;
    }
}

<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;

class UserCsvImportTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_updates_existing_user_by_email()
    {
        // existing user
        User::create([
            'name' => 'Old Name',
            'email' => 'test@example.com',
            'password' => bcrypt('password')
        ]);

        // create csv file
        $csvPath = storage_path('app/test_users.csv');
        $file = fopen($csvPath, 'w');

        fputcsv($file, ['name', 'email']);
        fputcsv($file, ['New Name', 'test@example.com']);

        fclose($file);

        // run import
        Artisan::call('import:users', [
            'file' => $csvPath
        ]);

        // assertion
        $this->assertEquals(
            'New Name',
            User::where('email', 'test@example.com')->first()->name
        );
    }
}

<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@careerguide.pk'],
            [
                'name'     => 'Super Admin',
                'email'    => 'admin@careerguide.pk',
                'password' => Hash::make('Admin@12345'),
                'role'     => 'admin',
                'city'     => 'Lahore',
            ]
        );
        $this->command->info('Admin created: admin@careerguide.pk / Admin@12345');
    }
}

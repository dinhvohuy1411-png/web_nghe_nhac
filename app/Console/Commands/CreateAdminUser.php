<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create';
    protected $description = 'Tạo tài khoản admin';

    public function handle()
    {
        User::updateOrCreate(
            ['email' => 'admin@musicapp.com'],
            [
                'name' => 'Admin',
                'username' => 'admin',
                'password' => bcrypt('123456'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->info('Tài khoản admin đã tạo!');
        $this->info('Email: admin@musicapp.com');
        $this->info('Password: 123456');
    }
}
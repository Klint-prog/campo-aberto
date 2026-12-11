<?php

namespace Database\Seeders;

use RuntimeException;

class DemoAdminCredentials
{
    public static function email(): string
    {
        $email = config('seeding.admin_email');

        if (! is_string($email) || trim($email) === '') {
            throw new RuntimeException('Defina SEED_ADMIN_EMAIL antes de executar os seeders.');
        }

        return trim($email);
    }

    public static function password(): string
    {
        $password = config('seeding.admin_password');

        if (! is_string($password) || $password === '') {
            throw new RuntimeException('Defina SEED_ADMIN_PASSWORD no .env antes de executar os seeders.');
        }

        return $password;
    }
}

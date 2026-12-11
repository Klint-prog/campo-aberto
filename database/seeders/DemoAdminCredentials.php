<?php

namespace Database\Seeders;

use RuntimeException;

class DemoAdminCredentials
{
    public static function email(): string
    {
        $email = env('SEED_ADMIN_EMAIL', 'admin@campoaberto.local');

        if (! is_string($email) || trim($email) === '') {
            throw new RuntimeException('Defina SEED_ADMIN_EMAIL antes de executar os seeders.');
        }

        return trim($email);
    }

    public static function password(): string
    {
        $password = env('SEED_ADMIN_PASSWORD');

        if (! is_string($password) || $password === '') {
            throw new RuntimeException('Defina SEED_ADMIN_PASSWORD no .env antes de executar os seeders.');
        }

        return $password;
    }
}

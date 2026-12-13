<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdminUser extends Command
{
    protected $signature = 'users:create-admin';

    protected $description = 'Crear un usuario administrador del sistema';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Nombre completo'));

        $email = strtolower(trim((string) $this->ask('Correo electrónico')));

        $password = (string) $this->secret('Contraseña (mínimo 12 caracteres)');

        $confirmation = (string) $this->secret('Confirmar contraseña');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12'],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        if (! hash_equals($password, $confirmation)) {
            $this->error('Las contraseñas no coinciden.');

            return self::FAILURE;
        }

        $user = new User;

        $user->name = $name;
        $user->email = $email;
        $user->password = $password;
        $user->role = User::ROLE_ADMIN;

        $user->save();

        $this->info('Administrador creado correctamente.');
        $this->line("Correo: {$user->email}");

        return self::SUCCESS;
    }
}

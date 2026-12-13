<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateUser extends Command
{
    protected $signature = 'users:create {role?}';

    protected $description = 'Crear un usuario del sistema con un rol específico';

    public function handle(): int
    {
        $roles = [
            User::ROLE_ADMIN,
            User::ROLE_RECEPTION,
            User::ROLE_DENTIST,
        ];

        $role = $this->argument('role');

        if ($role === null) {
            $role = $this->choice(
                'Selecciona el rol del usuario',
                $roles,
                User::ROLE_RECEPTION
            );
        }

        if (! in_array($role, $roles, true)) {
            $this->error('El rol seleccionado no es válido.');

            return self::FAILURE;
        }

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
        $user->role = $role;
        $user->save();

        $this->info('Usuario creado correctamente.');
        $this->line("Correo: {$user->email}");
        $this->line("Rol: {$user->role}");

        return self::SUCCESS;
    }
}

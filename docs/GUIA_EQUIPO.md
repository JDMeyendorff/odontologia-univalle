# Guía rápida de colaboración del equipo (5 integrantes)

## 1. Primera puesta en marcha

1. Sigan [CONFIGURACION_XAMPP.md](CONFIGURACION_XAMPP.md) y utilicen todos XAMPP con PHP 8.4.28 y MariaDB 10.11.19, en Linux o Windows.
2. Comprueben que PHP CLI y Composer utilizan el PHP de XAMPP y que `pdo_mysql` está habilitada.
3. Clonen la rama `develop`, integren el esqueleto Laravel 13 y creen su `.env` local a partir de `.env.example`. Nunca compartan el archivo real.
4. Creen la BD `odontologia_univalle` en MariaDB con collation `utf8mb4_unicode_ci`.
5. Ejecuten `composer install`, `npm install`, `php artisan migrate --seed`, `php artisan test` y `npm run build`.
6. Cada integrante confirma que puede iniciar la aplicación y entrar a la base antes de desarrollar.

## 2. Flujo de ramas

```bash
git clone https://github.com/JDMeyendorff/odontologia-univalle.git
cd odontologia-univalle
git switch develop
git pull origin develop
git switch -c feature/PBI-03-pacientes

git status
git add .
git commit -m "feat(pacientes): agregar registro y búsqueda"
git push -u origin feature/PBI-03-pacientes
```

Después abran un Pull Request de su rama hacia `develop`. No hagan push directo a `main` o `develop`. Si `develop` avanzó mientras trabajaban:

```bash
git fetch origin
git switch feature/PBI-03-pacientes
git merge origin/develop
```

## 3. Acuerdo de PR

El PR debe incluir PBI, resumen, pasos de prueba, migraciones y cambios de entorno documentados, pruebas automatizadas (o justificación) y capturas si cambia la interfaz. Un integrante distinto al autor revisa.

## 4. Reparto de carpetas sugerido

- `app/Models` y `database/migrations`: coordinar cambios compartidos y avisar antes de tocar relaciones.
- `app/Services/AppointmentBookingService.php`: responsable de agenda/líder; cambios acompañados por pruebas.
- `app/Http/Controllers`, `app/Http/Requests`, `resources/views`: dividir por PBI para reducir conflictos.
- `tests/Feature`: cada persona añade pruebas de su funcionalidad.

## 5. Seguridad y datos

- Nunca subir `.env`, contraseñas, tokens, volcados de BD ni datos reales de pacientes.
- Usar datos ficticios en pruebas y demostración.
- Validar autorización en backend, no solo ocultando botones.
- No borrar físicamente registros referenciados; desactivar.
- XAMPP es para desarrollo local, no producción. No exponer phpMyAdmin ni MariaDB a Internet.
- Antes de usar historias clínicas reales, revisar privacidad, permisos, auditoría y copias de seguridad con la institución.

## 6. Micro-capacitación de 45 minutos el viernes

- 10 min: XAMPP, PHP CLI, Composer y conexión MariaDB.
- 10 min: clonar, ramas, commits, push y Pull Request.
- 10 min: leer un PBI y convertir sus criterios en tareas pequeñas.
- 10 min: resolver conflictos de Git en un ejercicio sin datos importantes.
- 5 min: acordar cómo reportar bloqueos y aprobar PRs.

**Ejercicio de práctica:** cada integrante crea una rama `docs/prueba-nombre`, agrega una línea a `docs/equipo.md`, hace commit, push y PR. Así se comprueba el flujo antes de tocar código crítico.

## 7. Autenticación y gestión de usuarios

El sistema utiliza autenticación mediante sesiones de Laravel.

Roles disponibles:

- `admin`: administrador.
- `reception`: recepción.
- `dentist`: odontólogo.

No existe registro público de usuarios.

Para crear un administrador:

```bash
php artisan users:create-admin
```

Para crear un recepcionista:

```bash
php artisan users:create reception
```

Para crear un odontologo:

```bash
php artisan users:create dentist
```
Los comandos solicitan las credenciales de forma interactiva.
Las contraseñas se almacenan mediante hashing de Laravel.
Nunca compartir contraseñas ni subir credenciales al repositorio.
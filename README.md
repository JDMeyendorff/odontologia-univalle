# Sistema de Gestión Odontológica Univalle

Repositorio base para construir el MVP del sistema de citas odontológicas con Laravel 13 y MySQL 8.4.

> **Estado:** repositorio de arranque con documentación, modelo de datos, migraciones, modelos Eloquent y servicio transaccional de agenda. Todavía no es una instalación completa de Laravel: debe integrarse con el esqueleto generado por Composer siguiendo los pasos de abajo.

## Alcance del MVP (domingo 13 de diciembre de 2026)

1. Inicio de sesión y autorización básica.
2. CRUD de pacientes, odontólogos, especialidades y consultorios.
3. Agendamiento, reprogramación y cancelación de citas, con validación de cruces de horario.
4. Agenda/listado diario con filtros por fecha, odontólogo, consultorio y estado.
5. Historia clínica por cita, diagnóstico/notas y varios tratamientos por encuentro.
6. Precio cobrado congelado por procedimiento (no depender del precio actual del catálogo).

El inventario de insumos de la propuesta 2 queda modelado, pero su interfaz, movimientos y descuento de existencias son **alcance posterior** salvo que el MVP principal esté terminado.

## Requisitos

- PHP 8.3 o superior (Laravel 13 admite PHP 8.3–8.5).
- Composer.
- MySQL 8.4 (o MySQL 8.0.16+ por el uso de `CHECK`).
- Node.js y npm si usan Vite/una plantilla frontend.
- Git.

## Crear el proyecto Laravel

Desde la carpeta padre del repositorio o en una carpeta temporal:

```bash
composer create-project laravel/laravel app-laravel "^13.0"
cd app-laravel
```

Integra desde este repositorio las carpetas `app/`, `database/`, `docs/` y los archivos de configuración Git. Si prefieren que este repositorio sea la raíz definitiva, creen el proyecto con Composer en una carpeta temporal y copien su contenido aquí sin sobrescribir los documentos de este repositorio.

Copia `.env.example` a `.env` y configura tus credenciales locales:

```dotenv
APP_NAME="Odontologia Univalle"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=odontologia_univalle
DB_USERNAME=root
DB_PASSWORD=
```

Crea la base de datos vacía `odontologia_univalle`, instala dependencias (`composer install` y `npm install`), luego:

```bash
php artisan key:generate
php artisan migrate
php artisan db:seed --class=AppointmentStatusSeeder
php artisan serve
```

El servicio `AppointmentBookingService` debe ser el único punto de entrada para crear, reprogramar o cancelar reservas. No creen citas directamente desde controladores con `Appointment::create()` porque se omitiría el bloqueo transaccional de recursos.

## Convenciones de trabajo

- `main`: versión demostrable/estable.
- `develop`: integración diaria.
- `feature/PBI-XX-descripcion`: una rama por elemento del backlog.
- `fix/PBI-XX-descripcion`: corrección de errores.
- Pull request hacia `develop`; al menos una revisión de otro integrante.
- Commits: `feat(citas): validar cruce de horario`, `fix(pacientes): ...`, `test(citas): ...`, `docs: ...`.
- No subir `.env`, credenciales, exportaciones reales ni historias clínicas de pacientes.

## Criterio para aceptar un PR

- La funcionalidad cumple sus criterios de aceptación.
- Validación de servidor implementada (no solo JavaScript).
- Pruebas de los casos felices y de error relevantes.
- Migraciones ejecutan y revierten sin perder datos existentes.
- No introduce conflictos con la agenda: toda operación de reserva usa `AppointmentBookingService`.
- Capturas o descripción breve si cambia la interfaz.

## Documentación del repositorio

- `docs/DECISIONES_BASE_DATOS.md`: comparación de propuestas y modelo recomendado.
- `docs/PRODUCT_BACKLOG.md`: PBIs priorizados y criterios de aceptación.
- `docs/PLAN_HASTA_DOMINGO.md`: secuencia de trabajo y reparto de equipo.
- `docs/GUIA_EQUIPO.md`: onboarding, Git, PRs y coordinación.
- `database/schema.sql`: DDL de referencia MySQL.
- `database/migrations/`: migraciones Laravel de las tablas principales.
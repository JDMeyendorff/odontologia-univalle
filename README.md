# Sistema de Gestión Odontológica Univalle

Repositorio base para construir el MVP del sistema de citas odontológicas con Laravel 13 y MySQL 8.4.

> **Estado:** starter técnico con esquema SQL, documentación, modelos Eloquent, migraciones, seeders, servicio transaccional de agenda y pruebas iniciales. Todavía falta integrar el esqueleto de Laravel generado con Composer y desarrollar controladores, vistas, rutas y autenticación.

## Alcance del MVP (domingo 13 de diciembre de 2026)

1. Inicio de sesión y autorización básica.
2. CRUD de pacientes, odontólogos, especialidades y consultorios.
3. Agendamiento, reprogramación y cancelación de citas, con validación de cruces de horario.
4. Agenda/listado diario con filtros por fecha, odontólogo, consultorio y estado.
5. Historia clínica por cita, diagnóstico/notas y varios tratamientos por encuentro.
6. Precio cobrado congelado por procedimiento.

El inventario de insumos de la propuesta 2 queda modelado, pero su interfaz, movimientos y descuento de existencias son **alcance posterior** salvo que el MVP principal esté terminado.

## Requisitos

- PHP 8.3 o superior.
- Composer.
- MySQL 8.4 (o MySQL 8.0.16+ por el uso de `CHECK`).
- Node.js y npm.
- Git y rsync (para fusionar el esqueleto Laravel con este starter).

## Preparar Laravel dentro de este repositorio

Clona la rama de integración y genera el esqueleto de Laravel 13 en una carpeta temporal:

```bash
git clone https://github.com/JDMeyendorff/odontologia-univalle.git
cd odontologia-univalle
git switch develop

composer create-project laravel/laravel ../laravel-base "^13.0"
rsync -a --ignore-existing --exclude='.git' --exclude='.env' ../laravel-base/ ./
```

El comando `rsync` combina el esqueleto Laravel con los archivos de este proyecto sin sobrescribir los modelos, migraciones, documentación ni configuración existente. Revisa los conflictos de dependencias en `composer.json` si aparecen al copiar.

Instala dependencias, configura el entorno y levanta la aplicación:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configura las credenciales de MySQL en `.env` y crea la base vacía `odontologia_univalle`. Después ejecuta:

```bash
php artisan migrate --seed
php artisan test
npm run build
php artisan serve
```

**No subas el archivo `.env`**. Cada integrante debe conservar sus credenciales locales.

## Reglas críticas de agenda

Todas las operaciones de crear, reprogramar o cancelar una cita deben pasar por `App\Services\AppointmentBookingService`. No insertar citas directamente desde controladores con `Appointment::create()`: se omitiría el bloqueo transaccional de paciente, odontólogo y consultorio.

El control de concurrencia está diseñado para MySQL/InnoDB. Las pruebas incluidas cubren cruces por paciente, odontólogo y consultorio, y la liberación del horario al cancelar. Las pruebas paralelas reales deben ejecutarse en una base MySQL al completar la integración del proyecto.

## Convenciones de trabajo

- `main`: documentación y base estable.
- `develop`: integración diaria del equipo.
- `feature/PBI-XX-descripcion`: una rama por elemento del backlog.
- `fix/PBI-XX-descripcion`: corrección de errores.
- Pull requests hacia `develop`; al menos una revisión de otro integrante.
- Commits: `feat(citas): validar cruce de horario`, `fix(pacientes): ...`, `test(citas): ...`, `docs: ...`.
- No subir `.env`, credenciales, exportaciones reales ni historias clínicas de pacientes.

## Criterio para aceptar un PR

- La funcionalidad cumple sus criterios de aceptación.
- Validación de servidor implementada (no solo JavaScript).
- Pruebas de los casos felices y de error relevantes.
- Migraciones ejecutan y revierten sin perder datos existentes.
- Toda operación de reserva utiliza `AppointmentBookingService`.
- Capturas o descripción breve si cambia la interfaz.

## Documentación

- `docs/DECISIONES_BASE_DATOS.md`: comparación de propuestas y modelo recomendado.
- `docs/PRODUCT_BACKLOG.md`: 14 PBIs y criterios de aceptación.
- `docs/PLAN_HASTA_DOMINGO.md`: secuencia de trabajo y reparto del equipo.
- `docs/GUIA_EQUIPO.md`: onboarding, Git, PRs y coordinación.
- `docs/PRUEBAS_AGENDA.md`: matriz de pruebas críticas.
- `database/schema.sql`: DDL de referencia MySQL.
- `database/migrations/`: migraciones Laravel de las tablas principales.

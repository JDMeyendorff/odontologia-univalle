# Sistema de Gestión Odontológica Univalle

Repositorio base del MVP de gestión de citas odontológicas con Laravel 13.

> **Estado:** starter técnico con esquema SQL, documentación, modelos Eloquent, migraciones, seeders, servicio transaccional de agenda y pruebas iniciales. Falta integrar el esqueleto Laravel con Composer y terminar controladores, vistas, rutas y autenticación.

## Entorno compartido del equipo

Para que Linux y Windows trabajen con las mismas versiones, todos deben utilizar:

- XAMPP con PHP 8.4.28.
- MariaDB 10.11.19 (incluido en XAMPP).
- Laravel 13.
- Composer, Node.js/npm y Git.

**XAMPP incluye MariaDB, no MySQL.** En Laravel se debe usar `DB_CONNECTION=mariadb`. Sigue la guía completa en [docs/CONFIGURACION_XAMPP.md](docs/CONFIGURACION_XAMPP.md).

Laravel 13 requiere PHP 8.3+ y admite MariaDB 10.3+, por lo que el paquete recomendado es compatible.

## Alcance del MVP (domingo 13 de diciembre de 2026)

1. Inicio de sesión y autorización básica.
2. CRUD de pacientes, odontólogos, especialidades y consultorios.
3. Agendamiento, reprogramación y cancelación sin cruces de horario.
4. Agenda diaria con filtros.
5. Historia clínica y múltiples tratamientos por cita.
6. Precio cobrado congelado por procedimiento.

El inventario de insumos queda preparado en el modelo, pero su interfaz y movimientos son alcance posterior si las funcionalidades críticas están terminadas.

## Preparar el proyecto

Clona la rama de integración:

```bash
git clone https://github.com/JDMeyendorff/odontologia-univalle.git
cd odontologia-univalle
git switch develop
```

Configura el PHP CLI para usar el PHP de XAMPP y sigue las instrucciones de [CONFIGURACION_XAMPP.md](docs/CONFIGURACION_XAMPP.md) para fusionar el esqueleto Laravel con este starter, sin sobrescribir los archivos existentes.

Después de integrar el esqueleto y configurar la base local:

```bash
composer install
npm install
```

Copia `.env.example` a `.env` (en PowerShell: `Copy-Item .env.example .env`), ajusta la conexión MariaDB, y ejecuta:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan test
npm run build
php artisan serve
```

La aplicación local estará disponible en `http://127.0.0.1:8000`.

## Reglas críticas de agenda

Todas las operaciones de crear, reprogramar o cancelar citas deben pasar por `App\Services\AppointmentBookingService`. No insertar citas directamente desde controladores con `Appointment::create()`: se omitiría el bloqueo transaccional de paciente, odontólogo y consultorio.

El control de concurrencia está diseñado para MariaDB/MySQL con InnoDB. Las pruebas de concurrencia reales deben ejecutarse contra MariaDB, ya que SQLite no reproduce los bloqueos de fila de producción.

## Convenciones de trabajo

- `main`: referencia estable.
- `develop`: integración diaria.
- `feature/PBI-XX-descripcion`: una rama por elemento del backlog.
- `fix/PBI-XX-descripcion`: corrección de errores.
- Pull Requests hacia `develop`; al menos una revisión de otro integrante.
- No subir `.env`, credenciales, bases de datos ni historias clínicas reales.

## Documentación

- [Decisiones de base de datos](docs/DECISIONES_BASE_DATOS.md)
- [Product backlog](docs/PRODUCT_BACKLOG.md)
- [Plan hasta el domingo](docs/PLAN_HASTA_DOMINGO.md)
- [Guía de equipo](docs/GUIA_EQUIPO.md)
- [Configuración XAMPP Linux/Windows](docs/CONFIGURACION_XAMPP.md)
- [Pruebas de agenda](docs/PRUEBAS_AGENDA.md)
- [Esquema SQL](database/schema.sql)

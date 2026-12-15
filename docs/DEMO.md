# Guía de demostración — Sistema odontológico

## 1. Objetivo

Demostrar el flujo principal del sistema:

- Administración de usuarios y catálogos.
- Gestión de pacientes.
- Programación y cancelación de citas.
- Registro de atención odontológica.
- Registro de varios procedimientos por cita.
- Conservación del precio cobrado y cálculo del total.

## 2. Requisitos

- PHP y Composer instalados.
- Laravel configurado.
- Base de datos local migrada.
- Aplicación ejecutándose en entorno `local`.

## 3. Preparación

Ejecutar las migraciones pendientes:

```bash
php artisan migrate
```

Cargar exclusivamente los datos de demostración:

```bash
php artisan db:seed --class=DemoSeeder
```

El seeder puede ejecutarse nuevamente sin duplicar los registros de demostración.

**Importante:** `DemoSeeder` no se ejecuta automáticamente con `db:seed`. Está protegido para permitir su ejecución únicamente en entornos `local` y `testing`. No utilizar estas cuentas ni contraseñas en producción.

## 4. Usuarios de demostración

Los tres usuarios comparten la contraseña:

`Demo2026!`

| Rol | Correo |
|---|---|
| Administrador | admin.demo@odontologia.test |
| Recepción | recepcion.demo@odontologia.test |
| Odontólogo | odontologo.demo@odontologia.test |

Son cuentas ficticias para desarrollo y demostración.

## 5. Datos de demostración

El seeder crea:

- Un paciente ficticio.
- Un odontólogo.
- Una especialidad: Odontología general.
- Un consultorio.
- Dos procedimientos odontológicos.
- Una cita realizada con historia clínica.
- Dos procedimientos asociados a la cita realizada.
- Una cita programada para el día siguiente.

### Procedimientos

| Procedimiento | Precio |
|---|---:|
| Profilaxis dental demo | $80.000 |
| Restauración dental demo | $120.000 |
| **Total esperado** | **$200.000** |

Los precios cobrados quedan guardados en los detalles de la cita, independientemente de futuros cambios en el catálogo.

## 6. Guion de demostración

### Escenario 1. Recepción

1. Iniciar sesión como recepción.
2. Abrir el listado de pacientes.
3. Consultar el paciente de demostración.
4. Abrir la agenda.
5. Identificar la cita programada.
6. Mostrar las opciones disponibles para gestionar la cita.
7. Explicar que el sistema impide reservar simultáneamente el mismo odontólogo, paciente o consultorio.

### Escenario 2. Odontólogo

1. Cerrar sesión e iniciar como odontólogo.
2. Abrir la agenda.
3. Consultar la cita realizada.
4. Abrir el registro de atención.
5. Mostrar el diagnóstico y las notas clínicas.
6. Mostrar los dos procedimientos asociados.
7. Verificar el total de $200.000.
8. Explicar que el precio cobrado queda como valor histórico.

### Escenario 3. Seguridad y reglas de negocio

1. Mostrar que recepción no puede acceder al registro clínico.
2. Mostrar que un usuario sin rol de odontólogo no puede registrar atención.
3. Explicar que una cita cancelada no admite nuevos registros clínicos ni procedimientos.
4. Explicar que una cita solo puede tener un registro clínico.

## 7. Pruebas automatizadas

Ejecutar toda la suite:

```bash
php artisan test
```

La prueba específica del seeder:

```bash
php artisan test --filter=DemoSeederTest
```

## 8. Consideraciones

- Los datos son ficticios y no representan pacientes reales.
- Las fechas de las citas se calculan respecto al día de ejecución del seeder.
- El seeder no debe ejecutarse en producción.
- No se deben utilizar las credenciales de demostración en un entorno público.
- No se deben cargar datos de demostración sobre una base de datos que contenga información real.

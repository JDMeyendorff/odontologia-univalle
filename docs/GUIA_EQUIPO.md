# Guía rápida de colaboración del equipo (5 integrantes)

## 1. Primera puesta en marcha

1. Instalen Git, PHP 8.3+, Composer, MySQL 8.4 y Node.js.
2. Clonen el repositorio y creen su `.env` local a partir de `.env.example` (no compartan el archivo real).
3. Instalen dependencias (`composer install`, `npm install`), creen la BD y ejecuten migraciones/seeders.
4. Ejecuten `php artisan test` y `npm run build` antes de empezar una tarea.
5. Cada integrante confirma que puede iniciar la app antes de desarrollar.

## 2. Flujo de ramas

```bash
git clone <URL_DEL_REPOSITORIO>
cd odontologia-univalle
git switch develop
git pull origin develop
git switch -c feature/PBI-03-pacientes

# trabajar, guardar y probar
git status
git add .
git commit -m "feat(pacientes): agregar registro y búsqueda"
git push -u origin feature/PBI-03-pacientes
```

Después abran un Pull Request de la rama hacia `develop`. No hagan push directo a `main` o `develop`. Si `develop` avanzó mientras trabajaban:

```bash
git fetch origin
git switch feature/PBI-03-pacientes
git merge origin/develop
# resolver conflictos, probar y volver a hacer push
```

## 3. Acuerdo de PR

El PR debe incluir:

- PBI relacionado y resumen del cambio.
- Cómo probarlo (pasos concretos).
- Migraciones y cambios de `.env` documentados.
- Pruebas automatizadas o justificación si no aplican.
- Capturas para cambios de interfaz.

Un integrante distinto al autor revisa. El líder integra los PRs y resuelve conflictos; no reescribe trabajo sin conversar con su autor.

## 4. Reparto de carpetas sugerido

- `app/Models` y `database/migrations`: coordinar cambios compartidos; avisar antes de modificar relaciones/migraciones.
- `app/Services/AppointmentBookingService.php`: solo responsable de agenda/líder; cualquier cambio se revisa con pruebas.
- `app/Http/Controllers`, `app/Http/Requests`, `resources/views`: cada PBI en su área para reducir conflictos.
- `tests/Feature`: cada persona añade pruebas de su funcionalidad.

## 5. Reglas de seguridad y datos

- Nunca se sube `.env`, contraseñas, tokens, volcados de BD ni datos reales de pacientes.
- Usar exclusivamente datos ficticios en pruebas y demostración.
- Validar autorización en backend, no solo ocultando botones.
- No borrar físicamente pacientes, odontólogos, consultorios ni tratamientos que estén referenciados; desactivar.
- Antes de usar datos clínicos reales en producción, revisar requisitos legales, privacidad, control de acceso, registro de actividad y copias de seguridad con la institución.

## 6. Micro-capacitación de 45 minutos el viernes

- 10 min: clonar, instalar, crear `.env`, migrar y ejecutar pruebas.
- 10 min: ramas, commits, push y Pull Request.
- 10 min: leer un PBI y convertir sus criterios en tareas pequeñas.
- 10 min: resolver conflictos de Git en un ejercicio sin datos importantes.
- 5 min: acordar cómo reportar bloqueos y cómo se aprueba un PR.

**Ejercicio de práctica:** cada integrante crea una rama `docs/prueba-nombre`, agrega una línea a `docs/equipo.md`, hace commit, push y PR. Así se comprueba el flujo antes de tocar código crítico.
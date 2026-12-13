# Plan de ejecución hasta el domingo 13 de diciembre de 2026

El trabajo se divide en dos etapas: tú adelantas decisiones, estructura y reglas hasta el jueves; los cinco integrantes trabajan en paralelo desde el viernes. No planifiquen funcionalidades opcionales antes de que las reglas de agenda estén probadas.

## Martes 8 - Miércoles 9 (trabajo individual)

- Confirmar con el docente/cliente el alcance MVP y el entorno común: XAMPP con PHP 8.4.28 y MariaDB 10.11.19 (driver Laravel `mariadb`) en Linux y Windows.
- Publicar esquema definitivo y backlog como decisiones del equipo.
- Crear el repositorio, ramas `main`/`develop`, README y tablero con PBIs.
- Crear el proyecto Laravel 13 y configurar `.env.example` cuando Composer esté disponible.
- Ejecutar migraciones y seeders; probar conexión y autenticación base.

**Salida:** proyecto reproducible, equipo alineado, modelo de datos congelado.

## Jueves 10 (trabajo individual)

- Implementar el servicio transaccional de reserva/solapamiento.
- Preparar modelos, relaciones y validaciones Request.
- Crear layout/navegación y una pantalla inicial de agenda o lista.
- Abrir issues pequeños y asignables para viernes; dejar pasos de reproducción.

**Salida:** el riesgo técnico mayor (doble reserva) tiene código y casos de prueba.

## Viernes 11 (equipo completo)

| Integrante | Responsabilidad principal |
|---|---|
| 1 - líder/integración (tú) | Integrar ramas, autenticación/permisos, servicio de reservas y revisión de PRs. |
| 2 | Pacientes: CRUD, búsqueda y validaciones. |
| 3 | Catálogos: odontólogos, especialidades, consultorios y tratamientos. |
| 4 | Agenda: formulario de cita, listado diario, filtros, cancelar/reprogramar. |
| 5 | Historia clínica: diagnóstico, notas, procedimientos y precios snapshot. |

A mitad del día: integración en `develop`, no al final de la jornada. Cada persona debe abrir PR pequeño y comunicar bloqueos pronto.

## Sábado 12 (integración y estabilización)

- Mañana: resolver conflictos de integración y probar flujos completos.
- Mediodía: ejecutar matriz de no-solapamiento y pruebas de concurrencia; corregir defectos críticos.
- Tarde: interfaz mínima usable, mensajes de validación, datos ficticios, revisión de permisos y ensayo de demo.
- Congelar funcionalidades nuevas al final de la tarde. Inventario y dashboard solo si todo lo Must está estable.

## Domingo 13 (entrega)

- No añadir funcionalidades nuevas.
- Ejecutar desde una BD limpia: migraciones, seeders, pruebas y build frontend.
- Verificar login, alta de paciente, agendar, bloquear cruce, cancelar/liberar, registrar historia y tratamientos.
- Preparar usuario de demostración y dataset ficticio.
- Tener un plan B grabado/capturas si falla el despliegue.

## Regla de gestión

Una tarjeta solo pasa a “Done” cuando está integrada en `develop`, revisada y probada. Si un integrante termina, ayuda a probar el flujo completo, no empieza una función opcional por iniciativa propia.
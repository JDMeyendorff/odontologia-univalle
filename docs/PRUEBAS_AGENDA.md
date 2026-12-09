# Matriz de pruebas de agenda

Ejecutar con datos ficticios y una base de datos MariaDB 10.11/InnoDB de pruebas (la misma familia del XAMPP del equipo). El DDL también es compatible con MySQL 8.0.19+. Las pruebas automatizadas deben cubrir esta matriz antes de marcar PBI-08 como Done.

| Caso | Cita existente | Nueva solicitud | Resultado esperado |
|---|---|---|---|
| P01 | Paciente A, 09:00-09:30 | Paciente A, 09:00-09:30 | Rechazada: paciente ocupado. |
| P02 | Paciente A, 09:00-10:00 | Paciente A, 09:30-10:30 | Rechazada: solapamiento parcial. |
| P03 | Odontólogo X, 09:00-09:30 | Odontólogo X, 09:15-09:45, otro paciente | Rechazada: odontólogo ocupado. |
| P04 | Consultorio 1, 09:00-09:30 | Consultorio 1, 09:20-09:50, otro odontólogo | Rechazada: consultorio ocupado. |
| P05 | Cita cancelada 09:00-09:30 | Mismos recursos y horario | Permitida: cancelada libera el horario. |
| P06 | Cita realizada 09:00-09:30 | Mismos recursos y horario | Rechazada: no se libera un intervalo histórico. |
| P07 | Sin cita | `ends_at` igual a `starts_at` | Rechazada. |
| P08 | Sin cita | `ends_at` anterior a `starts_at` | Rechazada. |
| P09 | Una cita con dos procedimientos | Cambiar precio base del catálogo | Precio histórico de ambos procedimientos intacto. |
| P10 | Sin cita | Dos peticiones simultáneas sobre el mismo consultorio | Solo una reserva puede confirmar. |

**Nota:** una prueba concurrente debe lanzar dos transacciones/peticiones en paralelo; dos llamadas secuenciales no prueban la condición de carrera.

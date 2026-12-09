# Evaluación de propuestas y base de datos definitiva

## 1. Qué aporta cada documento

### Propuesta 1 (`enunciado-propuesta-1.pdf`)

El enunciado de la página 1 establece las reglas esenciales: paciente, odontólogo y consultorio obligatorios por cita; un paciente no puede tener dos citas en el mismo instante; un consultorio no puede atender dos citas simultáneas; estados realizada/cancelada/no asistió; y una cita puede contener varios tratamientos con su costo final. El diagrama E-R de la página 1 incluye pacientes, citas, odontólogos, consultorios, estados, tratamientos y la relación M:N `REALIZAR`. El esquema relacional de la página 2 contiene esas tablas, pero `CONSULTORIOS` solo muestra `numero`, y `CITAS` repite el estado como atributo y como `id_estado`.

**Fortalezas:** representa consultorios y la relación cita-tratamiento; se alinea con el núcleo del enunciado.

**Vacíos/ajustes:** no tiene historia clínica detallada; no modela duración/fin de cita, por lo que no permite detectar solapamientos de distinta duración; no congela el precio cobrado; no expresa el choque de horario del odontólogo; duplica el estado; y el campo `costo_total` puede quedar desincronizado de los procedimientos.

### Propuesta 2 (`propuesta-2.pdf`)

La página 1 incluye pacientes con nombres/apellidos, género y nacimiento; odontólogos con licencia, fecha de ingreso y activo; especialidades en relación M:N; citas con motivo y estado; historias clínicas con diagnóstico y fecha; detalle de historia por tratamiento y observaciones; insumos y detalle de insumos por procedimiento.

**Fortalezas:** historia clínica, detalle por procedimiento, especialidades múltiples y consumo de insumos.

**Vacíos/ajustes:** no aparece tabla de consultorios, aunque el enunciado exige controlar el espacio físico; la cita no tiene hora de fin/duración; la historia repite `id_paciente` aunque el paciente ya se obtiene desde la cita, creando riesgo de inconsistencia; no existe precio aplicado congelado por procedimiento; y el campo de teléfono aparece numérico, aunque debe tratarse como texto para conservar `+`, ceros iniciales y extensiones.

## 2. Decisión

Se combinan las partes valiosas de ambas propuestas y se normalizan algunas relaciones:

- Se conservan **pacientes, odontólogos, especialidades, consultorios, tratamientos, estados y citas** de la propuesta 1.
- Se agregan **historia clínica, detalle de tratamientos por atención e insumos** de la propuesta 2.
- Se conserva la relación M:N odontólogo-especialidad de la propuesta 2; permite más de una especialidad sin impedir el caso de una sola.
- `clinical_records` depende de `appointments` y no repite `patient_id`: el paciente se obtiene mediante la cita.
- `appointment_treatments` reemplaza el detalle de tratamientos separado por historia: cada fila representa un procedimiento aplicado en una cita, con observaciones, cantidad y precio cobrado congelado.
- Se agrega `starts_at` y `ends_at` a la cita para detectar solapamientos reales.
- Se usa `status_id` como única representación de estado; no se duplica un campo de texto `status`.
- Los importes se guardan como `DECIMAL(12,2)`, nunca `FLOAT`.

## 3. Modelo lógico definitivo

```mermaid
erDiagram
  PATIENTS ||--o{ APPOINTMENTS : agenda
  DENTISTS ||--o{ APPOINTMENTS : atiende
  OFFICES ||--o{ APPOINTMENTS : ocupa
  APPOINTMENT_STATUSES ||--o{ APPOINTMENTS : clasifica
  DENTISTS }o--o{ SPECIALTIES : posee
  APPOINTMENTS ||--o| CLINICAL_RECORDS : documenta
  APPOINTMENTS ||--o{ APPOINTMENT_TREATMENTS : incluye
  TREATMENTS ||--o{ APPOINTMENT_TREATMENTS : cataloga
  APPOINTMENT_TREATMENTS ||--o{ APPOINTMENT_TREATMENT_SUPPLIES : consume
  SUPPLIES ||--o{ APPOINTMENT_TREATMENT_SUPPLIES : inventario
```

### Tablas

| Tabla | Propósito / atributos clave |
|---|---|
| `patients` | Identidad y contacto: tipo/número de documento, nombres, apellidos, tipo de paciente (estudiante/docente/externo), nacimiento, género opcional, email, teléfono y dirección. Documento único. |
| `dentists` | Nombres, apellidos, registro profesional único, teléfono, email, fecha de ingreso y activo. |
| `specialties` | Catálogo de especialidades. |
| `dentist_specialty` | Tabla puente M:N entre odontólogos y especialidades. |
| `offices` | Consultorio/silla: número único, ubicación opcional y activo. |
| `treatments` | Catálogo: nombre, descripción, costo base, duración estimada en minutos y activo. |
| `appointment_statuses` | Catálogo con código único, nombre y `releases_slot`; solo cancelada libera el horario. |
| `appointments` | Paciente, odontólogo, consultorio, estado, inicio, fin y motivo. Todos los recursos son obligatorios. |
| `clinical_records` | Una historia por cita: diagnóstico, notas y fecha/hora de registro. No repite paciente. |
| `appointment_treatments` | Procedimientos realmente aplicados: tratamiento, cantidad, observaciones y precio unitario efectivamente cobrado. |
| `supplies` | Catálogo e inventario de insumos. |
| `appointment_treatment_supplies` | Insumos y cantidades consumidas por cada procedimiento aplicado. |

## 4. Reglas de integridad que deben implementarse

1. **Paciente:** no puede tener dos citas cuyos intervalos se crucen; esto incluye dos citas con el mismo inicio.
2. **Odontólogo:** no puede atender dos citas en intervalos cruzados.
3. **Consultorio:** no puede estar asignado a dos citas en intervalos cruzados.
4. Un intervalo válido cumple `ends_at > starts_at`.
5. Una cita debe tener paciente, odontólogo, consultorio y estado existentes.
6. Solo una cita cancelada libera el horario (`releases_slot = true`). Una cita realizada o con inasistencia sigue ocupando el intervalo histórico.
7. Una cita puede tener cero o muchos procedimientos; una historia clínica es opcional hasta que se registre la atención y es como máximo una por cita.
8. El precio cobrado se copia a `appointment_treatments.unit_price_charged` al registrar el procedimiento. Cambiar `treatments.base_price` no modifica cargos históricos.
9. El total de la atención se calcula sumando `quantity * unit_price_charged`; no se duplica en `appointments` para evitar desincronización.
10. Los teléfonos son `VARCHAR`, no valores numéricos.
11. Para inventario, cada consumo debe disminuir existencias dentro de una transacción; no permitir saldo negativo.

## 5. Control de concurrencia para citas

En MySQL no hay una restricción declarativa estándar equivalente a una exclusión de rangos para bloquear todos los intervalos solapados. Por eso el MVP usa una transacción y bloquea las filas padre del paciente, odontólogo y consultorio con `SELECT ... FOR UPDATE`; después consulta intervalos activos que cumplan:

```sql
existing.starts_at < requested.ends_at
AND existing.ends_at > requested.starts_at
AND appointment_statuses.releases_slot = 0
```

Solo `AppointmentBookingService` puede crear/cancelar reservas. Los controladores no deben insertar directamente. Esta es una regla crítica: si se permite escribir citas por otros caminos, se puede saltar la protección. La validación también debe probarse con dos peticiones simultáneas.

## 6. Lo que se deja fuera del MVP

- Facturación electrónica, caja, recibos y pagos.
- Adjuntos/imágenes radiográficas.
- Control de lotes, vencimientos y proveedores de inventario.
- Recordatorios por correo/WhatsApp.
- Auditoría clínica avanzada y firma digital.

El inventario sí tiene tablas preparadas por la propuesta 2; la interfaz y el flujo de consumo se consideran fase posterior para no comprometer las funciones críticas del domingo.

## 7. Motor de base de datos y entorno del equipo

El enunciado y las dos propuestas no fijan un motor de base de datos. Para el desarrollo del equipo se elige **MariaDB 10.11.19**, que viene incluido en XAMPP, usando InnoDB. El proyecto usa el driver `DB_CONNECTION=mariadb` de Laravel 13.

El paquete XAMPP publicado para Windows y Linux permite seleccionar PHP 8.4.28 y contiene MariaDB 10.11.19. Se recomienda que los cinco integrantes usen exactamente esas versiones para evitar diferencias entre sistemas operativos. El DDL de referencia también es compatible con MySQL 8.0.19+.

Guía operativa: [CONFIGURACION_XAMPP.md](CONFIGURACION_XAMPP.md).

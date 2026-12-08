# Product Backlog - Sistema de Gestión Odontológica Univalle

**Objetivo de producto:** permitir a recepción gestionar pacientes y agenda sin cruces de paciente, odontólogo o consultorio, y permitir registrar los procedimientos y la historia clínica de cada atención.

**Definición de terminado (DoD):** código integrado en `develop`; migración ejecutable; validación del servidor; prueba relevante pasando; revisión por otro integrante; flujo demostrable con datos ficticios; sin credenciales en el repositorio.

## Prioridad para la entrega del domingo 13/12/2026

| ID | Épica / historia | Prioridad | Estimación | Criterios de aceptación |
|---|---|---:|---:|---|
| PBI-01 | Como equipo, quiero el proyecto Laravel configurado, migraciones y autenticación base para desarrollar sobre una misma estructura. | Must | 3 pts | Todos pueden levantar localmente; migraciones ejecutan desde DB vacía; instrucciones del README verificadas. |
| PBI-02 | Como administrador, quiero iniciar sesión y restringir pantallas según rol. | Must | 3 pts | Usuarios no autenticados no ven la aplicación; administración/recepción/odontólogo tienen permisos definidos; rutas protegidas en servidor. |
| PBI-03 | Como recepción, quiero registrar, consultar, editar y desactivar pacientes. | Must | 5 pts | Validación de documento único; datos personales/contacto; búsqueda por documento y nombre; no borrar pacientes con citas. |
| PBI-04 | Como administración, quiero gestionar odontólogos y sus especialidades. | Must | 3 pts | Registro profesional único; activo/inactivo; uno o varios vínculos de especialidad. |
| PBI-05 | Como administración, quiero gestionar consultorios y tratamientos. | Must | 3 pts | Número de consultorio único; tratamiento con costo base y duración estimada; se puede desactivar sin borrar historial. |
| PBI-06 | Como recepción, quiero crear, reprogramar y cancelar una cita. | Must | 8 pts | Cita requiere paciente, odontólogo, consultorio, inicio y fin; `fin > inicio`; cancelación conserva historial y libera horario. |
| PBI-07 | Como recepción, quiero consultar agenda del día y filtrar por odontólogo, consultorio y estado. | Must | 5 pts | Vista lista/calendario simple; muestra rango, paciente, profesional, consultorio y estado; filtro por fecha. |
| PBI-08 | Como sistema, quiero impedir solapamientos de recursos. | Must | 8 pts | Rechaza cruce para mismo paciente, odontólogo o consultorio; permite reutilizar horario cancelado; prueba con intervalos parcialmente cruzados y dos solicitudes concurrentes. |
| PBI-09 | Como odontólogo, quiero registrar diagnóstico y notas de la atención. | Must | 5 pts | Una historia por cita; diagnóstico/notas; se accede desde cita y paciente; no se crea historia para cita cancelada. |
| PBI-10 | Como odontólogo, quiero añadir varios tratamientos realizados a una cita. | Must | 5 pts | Varios procedimientos por cita; cantidad/observación; captura precio cobrado por unidad como snapshot; total calculado desde el detalle. |
| PBI-11 | Como recepción/odontólogo, quiero consultar el historial de citas y tratamientos del paciente. | Should | 3 pts | Línea de tiempo ordenada; estados visibles; importes/historia solo para usuarios autorizados. |
| PBI-12 | Como administrador, quiero dashboard básico del día. | Could | 2 pts | Totales por estado y próximas citas; no bloquea agenda ni registro clínico. |
| PBI-13 | Como odontólogo, quiero descontar insumos por procedimiento. | Could | 5 pts | Existencia no negativa; movimientos transaccionales; detalle de insumo por procedimiento; historial de consumo. |
| PBI-14 | Como equipo, quiero validación automatizada y guion de demostración. | Must | 5 pts | Pruebas de reglas de negocio; seed de datos ficticios; checklist de entrega y demo reproducible. |

**Prioridad de recorte:** si falta tiempo, sacar PBI-12 y PBI-13, simplificar PBI-07 a una tabla diaria y conservar obligatoriamente PBI-06, PBI-08, PBI-09 y PBI-10.

## Sprint Goal

Al terminar el sábado, recepción puede crear y cancelar citas sin dobles reservas, y el odontólogo puede documentar la atención con uno o varios procedimientos y sus valores. El domingo se reserva para regresión, correcciones críticas y demostración.

## Historias críticas para probar manualmente

- Mismo paciente, mismo inicio: bloqueado.
- Mismo paciente, cita que empieza antes y termina después de otra: bloqueado.
- Odontólogo ocupado parcialmente: bloqueado.
- Consultorio ocupado parcialmente: bloqueado.
- Mismo horario tras cancelar la cita anterior: permitido.
- Dos usuarios intentan reservar simultáneamente el mismo recurso: solo una transacción debe confirmar.
- Se cambia el costo base del catálogo: el precio histórico del procedimiento no cambia.
- Una cita tiene tres tratamientos: se muestran los tres y el total es la suma de sus cantidades por precios cobrados.
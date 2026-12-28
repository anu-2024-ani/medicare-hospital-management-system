# Database Design

Database name: `medicare_hms`

| Table | Purpose | Primary key |
|---|---|---|
| admins | Administrator accounts | admin_id |
| departments | Hospital departments | department_id |
| doctors | Doctor details and specialization | doctor_id |
| patients | Patient demographic/contact records | patient_id |
| appointments | Patient-doctor appointment schedule | appointment_id |
| bills | Patient billing and payment status | bill_id |

## Foreign-key relationships

- `doctors.department_id` → `departments.department_id`
- `appointments.patient_id` → `patients.patient_id`
- `appointments.doctor_id` → `doctors.doctor_id`
- `bills.patient_id` → `patients.patient_id`
- `bills.appointment_id` → `appointments.appointment_id`

The database uses InnoDB foreign keys. A unique constraint on doctor, date and time prevents two appointments from being booked for the same doctor at the same time.

This is an educational database design, not a production hospital record system.

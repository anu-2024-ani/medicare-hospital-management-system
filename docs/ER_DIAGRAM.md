# MediCare HMS – ER Diagram

```mermaid
erDiagram
    DEPARTMENTS ||--o{ DOCTORS : contains
    PATIENTS ||--o{ APPOINTMENTS : books
    DOCTORS ||--o{ APPOINTMENTS : attends
    PATIENTS ||--o{ BILLS : receives
    APPOINTMENTS o|--o{ BILLS : may_generate

    ADMINS {
        int admin_id PK
        varchar name
        varchar email UK
        varchar password_hash
    }
    DEPARTMENTS {
        int department_id PK
        varchar department_name UK
        varchar description
    }
    DOCTORS {
        int doctor_id PK
        int department_id FK
        varchar name
        varchar specialization
        varchar phone
        varchar email
        decimal consultation_fee
    }
    PATIENTS {
        int patient_id PK
        varchar patient_code UK
        varchar name
        date date_of_birth
        enum gender
        varchar phone
        varchar email
        text address
        varchar blood_group
    }
    APPOINTMENTS {
        int appointment_id PK
        int patient_id FK
        int doctor_id FK
        date appointment_date
        time appointment_time
        varchar reason
        enum status
    }
    BILLS {
        int bill_id PK
        int patient_id FK
        int appointment_id FK
        date bill_date
        varchar description
        decimal amount
        enum payment_status
    }
```

## Relationship explanation

- One department can have many doctors. A doctor may optionally be unassigned to a department.
- One patient can book many appointments.
- One doctor can attend many appointments.
- One patient can receive many bills.
- A bill may optionally be linked to an appointment.
- `admins` stores administrator login accounts and is not directly linked to clinical records in this starter version.

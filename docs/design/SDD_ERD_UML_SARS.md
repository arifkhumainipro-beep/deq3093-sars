# Software Design Document (SDD), Architecture, ERD & UML — SARS
**CI ID:** `CI-DES-001`  
**Version:** `1.0.0`  
**Baseline:** `v1.0.0-des`  
**Owner:** System / Security Architect  
**Status:** Approved

---

## 1. System Architecture Diagram (Laravel MVC)
```mermaid
flowchart TD
    BROWSER["Web Browser (Blade UI + app.css / app.js)"]
    ROUTES["routes/web.php + EnsureRole Middleware"]
    AUTH["AuthController & ForgotPasswordController"]
    STU["Student Controllers (Dashboard, ReviewRequest)"]
    ADM["Admin Controllers (Dashboard, ProcessRequest)"]
    VAL["ReviewRequestForm Validation"]
    MOD["Eloquent Models (User, ReviewCategory, ReviewRequest)"]
    DB[("MySQL / SQLite Database (sars_db)")]

    BROWSER --> ROUTES
    ROUTES --> AUTH
    ROUTES --> STU
    ROUTES --> ADM
    STU --> VAL
    VAL --> MOD
    AUTH --> MOD
    ADM --> MOD
    MOD --> DB
```

---

## 2. Entity-Relationship Diagram (ERD)
```mermaid
erDiagram
    USERS ||--o{ REVIEW_REQUESTS : submits
    USERS ||--o{ REVIEW_REQUESTS : processes
    REVIEW_CATEGORIES ||--o{ REVIEW_REQUESTS : categorizes

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
    }

    REVIEW_CATEGORIES {
        bigint id PK
        string name UK
    }

    REVIEW_REQUESTS {
        bigint id PK
        bigint user_id FK
        bigint review_category_id FK
        string subject_code
        text justification
        string status
        text admin_remarks
        bigint processed_by FK
        timestamp processed_at
    }
```

---

## 3. UML Use Case Diagram
```mermaid
flowchart LR
    Student(("Student"))
    Admin(("Admin"))

    subgraph SARS System
        UC1["UC-01: Login / Logout / Reset Password (FR-01, FR-02)"]
        UC2["UC-02: Submit Academic Review Request (FR-03)"]
        UC3["UC-03: Edit / Delete Own Pending Request (FR-04)"]
        UC4["UC-04: View Dashboard Statistics"]
        UC5["UC-05: Process / Approve / Reject Request (FR-05)"]
    end

    Student --> UC1
    Student --> UC2
    Student --> UC3
    Student --> UC4

    Admin --> UC1
    Admin --> UC4
    Admin --> UC5
```
v1.1.0 Update: Added composite DB indexes (CR-003) and ownership=checked PDF slip export (CR-002)

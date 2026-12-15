# Software Requirements Specification (SRS) — Student Academic Review System (SARS)
**CI ID:** `CI-REQ-001`  
**Version:** `1.0.0`  
**Baseline:** `v1.0.0-req`  
**Owner:** Project Manager (PM)  
**Status:** Approved

---

## 1. Purpose & Scope
The **Student Academic Review System (SARS)** enables UPSI students to submit formal academic review requests (exam marks, coursework marks, final grades, and academic administration decisions) and allows faculty administrators to review, process, approve, or reject requests with audit remarks.

## 2. Functional Requirements
| Req ID | Requirement | Description | Priority |
|---|---|---|---|
| **FR-01** | Role-Based Authentication | Users log in using university email and password with role separation (`student`, `admin`) and 5-attempt login lockout. | High |
| **FR-02** | Password Recovery | Users can request and complete a password reset via `/forgot-password`. | Medium |
| **FR-03** | Submit Review Request | Students submit review requests specifying category, subject code (`AAA1234`), and validated justification reason. | High |
| **FR-04** | Manage Pending Requests | Students can view, edit, or delete only their own `Pending` requests; duplicate open requests per subject are blocked. | High |
| **FR-05** | Admin Review Processing | Administrators view dashboard statistics, pending queue, and mark requests as `In Progress`, `Approved`, or `Rejected` (with mandatory remarks on rejection). | High |

## 3. Non-Functional Requirements
| Req ID | Category | Description |
|---|---|---|
| **NFR-01** | Security | Passwords hashed using bcrypt (12 rounds); CSRF protection and role middleware (`EnsureRole`) enforced on all protected routes. |
| **NFR-02** | Reliability | Automated PHPUnit feature tests (`php artisan test`) must pass 100% on every Pull Request via GitHub Actions CI. |
| **NFR-03** | Usability | Responsive Blade UI with clear validation messages and Malaysian timezone (`Asia/Kuala_Lumpur`) date formatting. |

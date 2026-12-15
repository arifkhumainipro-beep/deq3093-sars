# Configuration Item (CI) Register — Student Academic Review System (SARS)
**Course:** DEQ3093 Software Configuration Management  
**Document ID:** `SCM-REG-001`  
**Current Release Baseline:** `v1.0.0-prod`  
**Managed By:** Configuration Manager  

## Naming & Versioning Convention
- **CI ID Format:** `CI-<CATEGORY>-<NNN>` (`REQ` = Requirements, `DES` = Design/DB, `SRC` = Source Code, `CFG` = Configuration/CI, `TST` = Testing).
- **Versioning Scheme:** Semantic Versioning `MAJOR.MINOR.PATCH` (`1.0.0` → `1.0.1` hotfix → `1.1.0` approved enhancement release).

## Master CI Register (14 Configuration Items)

| CI ID | CI Name | Category | Repository Path | Version | Owner Role | Baseline Tag | Status |
|---|---|---|---|---|---|---|---|
| `CI-REQ-001` | Software Requirements Specification (SRS) | Requirement | `docs/requirements/SRS_SARS.md` | `1.0.0` | Project Manager | `v1.0.0-req` | Baselined |
| `CI-DES-001` | System Design Document, Architecture, ERD & UML | Design | `docs/design/SDD_ERD_UML_SARS.md` | `1.0.0` | System/Security Architect | `v1.0.0-des` | Baselined |
| `CI-DES-002` | Database Migrations & Seeders | Design / DB | `database/migrations/` & `database/seeders/` | `1.0.0` | System/Security Architect | `v1.0.0-des` | Baselined |
| `CI-SRC-001` | Authentication & Password Recovery Controllers | Source Code | `app/Http/Controllers/AuthController.php`, `ForgotPasswordController.php` | `1.0.0` | Lead Developer | `v1.0.0-prod` | Baselined |
| `CI-SRC-002` | Student Dashboard & Review Request Controllers | Source Code | `app/Http/Controllers/Student/` | `1.0.0` | Lead Developer | `v1.0.0-prod` | Baselined |
| `CI-SRC-003` | Admin Dashboard & Process Request Controllers | Source Code | `app/Http/Controllers/Admin/` | `1.0.0` | Lead Developer | `v1.0.0-prod` | Baselined |
| `CI-SRC-004` | Domain Models (User, ReviewCategory, ReviewRequest) | Source Code | `app/Models/` | `1.0.0` | Lead Developer | `v1.0.0-prod` | Baselined |
| `CI-SRC-005` | Role Middleware & Request Validation Form | Source Code | `app/Http/Middleware/EnsureRole.php`, `app/Http/Requests/ReviewRequestForm.php` | `1.0.0` | System/Security Architect | `v1.0.0-prod` | Baselined |
| `CI-SRC-006` | Application Routes & Blade Views / Assets | Source Code | `routes/web.php`, `resources/views/`, `public/css/app.css`, `public/js/app.js` | `1.0.0` | Lead Developer | `v1.0.0-prod` | Baselined |
| `CI-CFG-001` | Composer & PHPUnit Configuration | Configuration | `composer.json`, `phpunit.xml`, `.env.example` | `1.0.0` | Configuration Manager | `v1.0.0-prod` | Baselined |
| `CI-CFG-002` | GitHub Actions CI/CD Workflow (YAML) | Configuration | `.github/workflows/ci.yml` | `1.0.0` | QA Lead | `v1.0.0-prod` | Baselined |
| `CI-TST-001` | Authentication Feature Tests | Test Suite | `tests/Feature/AuthTest.php` | `1.0.0` | QA Lead | `v1.0.0-prod` | Baselined |
| `CI-TST-002` | Student Request Feature Tests | Test Suite | `tests/Feature/StudentRequestTest.php` | `1.0.0` | QA Lead | `v1.0.0-prod` | Baselined |
| `CI-TST-003` | Admin Process Feature Tests | Test Suite | `tests/Feature/AdminProcessTest.php` | `1.0.0` | QA Lead | `v1.0.0-prod` | Baselined |

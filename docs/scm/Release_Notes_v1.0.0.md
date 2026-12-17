# Release Notes — Student Academic Review System (SARS) `v1.0.0-prod`
**Baseline Tag:** `v1.0.0-prod`  
**Release Manager:** Configuration Manager  

## Summary
First frozen production baseline of **Student Academic Review System (SARS)** built with Laravel 13 (PHP 8.4), MySQL/MariaDB, Blade views, and automated PHPUnit feature tests.

## Key Features Included
- Role-based authentication & login rate-limiting (`AuthController`, `EnsureRole` middleware)
- Password recovery flow (`ForgotPasswordController`)
- Student dashboard & full CRUD for pending academic review requests (`Student\DashboardController`, `Student\ReviewRequestController`)
- Admin dashboard, pending queue, and approve/reject/in-progress processing (`Admin\DashboardController`, `Admin\ProcessRequestController`)
- Automated GitHub Actions CI pipeline (`.github/workflows/ci.yml`) running PHP syntax lint and `php artisan test`

## Change Control Notice
After `v1.0.0-prod` is frozen, all changes require a formal GitHub Issue Change Request (`CR-00X`), Impact Analysis, PM/CCB approval, Pull Request peer review, and passing CI checks.

QA Verified: All 33 PHPUnit tests and PHP syntax lint passed via GitHub Actions (Andy - QA Lead).

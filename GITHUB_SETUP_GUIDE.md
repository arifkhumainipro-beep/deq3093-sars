# Panduan Setup GitHub untuk Tugasan DEQ3093 (Projek SARS)

Repositori tempatan ini sudah dikonfigurasikan dengan:
- Branch **Static Library**: `main`
- Branch **Controlled Library**: `develop`
- 3 Baseline Tags rasmi: `v1.0.0-req`, `v1.0.0-des`, `v1.0.0-prod`
- GitHub Actions CI/CD automatik: `.github/workflows/ci.yml` (PHP lint + `php artisan test` — 30/30 lulus)
- Templat Digital Change Request Form: `.github/ISSUE_TEMPLATE/change_request.yml`
- Templat Pull Request: `.github/PULL_REQUEST_TEMPLATE.md`
- Dokumen SCM: `docs/requirements/SRS_SARS.md`, `docs/design/SDD_ERD_UML_SARS.md`, `docs/scm/CI_Register.md`, `docs/scm/CSA_Change_Log.md`, `docs/scm/Release_Notes_v1.0.0.md`

---

## Langkah 1: Cipta Repositori Baharu di GitHub
1. Log masuk ke GitHub dan klik **New Repository** (contoh nama: `deq3093-sars-scm`).
2. Pilih **Public** (atau **Private** dan jemput pensyarah sebagai *Collaborator*).
3. **Jangan** tanda *Add a README / .gitignore* (biarkan kosong).

## Langkah 2: Tukar Remote & Push Semua Branch + Baseline Tags
Jalankan arahan berikut dalam terminal di folder projek (`C:\Users\khumaini\.gemini\antigravity\scratch\sars\sars`):

```powershell
git remote set-url origin https://github.com/<USERNAME_ANDA>/<NAMA_REPO>.git
git push -u origin main
git push -u origin develop
git push origin --tags
```

## Langkah 3: Aktifkan Branch Protection pada `main` (Static Library)
1. Buka repo di GitHub → **Settings** → **Branches** → **Add branch protection rule** (atau **Rulesets**).
2. Branch name pattern: `main`.
3. Tandakan:
   - **Require a pull request before merging** (Require approvals: `1`).
   - **Require status checks to pass before merging** → pilih `PHP Syntax Lint & Laravel PHPUnit Tests`.
   - **Do not allow bypassing the above settings**.
4. Klik **Create / Save changes** (ambil *screenshot* untuk laporan!).

## Langkah 4: Jemput Semua 5 Ahli Kumpulan
1. Pergi ke **Settings** → **Collaborators** → **Add people** dan jemput semua 4 ahli lain.
2. Setiap ahli perlu `git clone` repo dan tetapkan identiti masing-masing:
   ```bash
   git config user.name "Nama Penuh Ahli"
   git config user.email "email-github-ahli@example.com"
   ```

## Langkah 5: Cipta GitHub Projects (Papan CSA — Part C.1)
1. Buka tab **Projects** → **New project** → pilih **Board**.
2. Cipta lajur status: `Submitted`, `Evaluated`, `Decided`, `Implemented`, `Verified`, `Closed`.

## Langkah 6: Jalankan Part B (4 Change Requests + Merge Conflict)
1. Buka tab **Issues** → **New Issue** → pilih templat **Change Request (CR)**.
2. Cipta 4 Issue rasmi:
   - `CR-001` (Critical Defect — cth: bug login/password) → buat branch `hotfix/cr-001-login-auth` daripada `main`
   - `CR-002` (New Requirement — cth: eksport laporan PDF / jana QR code) → buat branch `feature/cr-002-export` daripada `develop`
   - `CR-003` (Performance / DB Optimization — cth: tambah index DB atau eager loading) → buat branch `feature/cr-003-db-opt` daripada `develop`
   - `CR-004` (Rejected / Deferred — cth: AI Chatbot / Video Appeal) → **komen keputusan CCB (Rejected/Deferred) dan kekalkan dalam Issue & Projects, JANGAN PADAM!**
3. Untuk simulasi **Merge Conflict** (wajib sekurang-kurangnya 1):
   - Dua ahli ubah baris yang sama pada satu fail (cth. `docs/scm/CSA_Change_Log.md` atau `README.md`) dalam dua branch berbeza (`feature/cr-002-export` dan `feature/cr-003-db-opt`).
   - Merge PR pertama ke `develop`, kemudian buka PR kedua → GitHub akan tunjuk *Merge Conflict*. Selesaikan konflik tersebut, *commit*, ambil *screenshot*, dan *merge* setelah lulus CI & Peer Review!
4. Setelah semua CR diluluskan digabung ke `main`, cipta tag `v1.1.0` dan jana **CSA Report v1.1.0**.

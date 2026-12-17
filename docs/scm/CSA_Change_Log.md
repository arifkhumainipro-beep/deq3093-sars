# Configuration Status Accounting (CSA) Change Log — SARS
**Maintained By:** Configuration Manager  
**Policy:** Every Change Request (CR) is tracked across its full lifecycle (`Submitted → Evaluated → Decided → Implemented → Verified → Closed`). **Rejected or deferred CRs (`CR-004`) are permanently retained in this log and never deleted.**

| CR ID | Title | Category | Priority | Affected CIs | Approval Authority | Decision | Lifecycle Status | Branch / PR |
|---|---|---|---|---|---|---|---|---|
| `CR-001` | Login authentication defect rejecting valid user passwords | Critical Defect | Critical | `CI-SRC-001`, `CI-TST-001` | CCB / Emergency PM | Approved | Verified  | `hotfix/cr-001-login-auth` |
| `CR-002` | Add PDF report export / QR code generation for review requests | New Requirement | High | `CI-REQ-001`, `CI-SRC-002`, `CI-SRC-006`, `CI-TST-002` | CCB | Approved | Implemented | `feature/cr-002-pdf-export` |
| `CR-003` | Database query optimization & indexing for review requests | Performance Change | Medium | `CI-DES-002`, `CI-SRC-003`, `CI-TST-003` | PM (Fast-track) | Approved | Implemented | `feature/cr-003-db-optimization` |
| `CR-004` | AI Chatbot & Real-time Video Appeal Integration | High-Risk / Low-ROI Enhancement | Low | `CI-REQ-001`, `CI-DES-001` | CCB | Rejected / Deferred *(Retained)* | Closed (Rejected) | N/A |

**Latest Target Release:** `v1.1.0` — Includes CR-001 hotfix, CR-002 printable PDF export, and CR-003 composite database indexing optimization.

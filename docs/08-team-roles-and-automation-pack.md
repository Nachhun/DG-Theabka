# 08. Multi-Role Team JDs & Antigravity Automation Pack — DG Invitation

This repository enforces a disciplined **4-Role Engineering & QA/QC Workflow** via [`.antigravity/rules.md`](../.antigravity/rules.md) and automated CI checks in [`.github/workflows/qa-gate.yml`](../.github/workflows/qa-gate.yml).

---

## 1. Role-by-Role Job Descriptions (JDs) & Automated Gates

### Role 1: Project Manager (PM) — Delivery & Scope Lead
- **Focus:** Requirement clarity, task breakdown, sprint scope, risk tracking, stakeholder UAT, and final Go/No-Go release sign-off.
- **Responsibilities:**
  - Convert feature requests into numbered user stories with measurable `Given / When / Then` Acceptance Criteria (AC).
  - Define **in scope** vs. **out of scope** to prevent scope creep.
  - Map dependencies across Frontend, Backend, Database, and external integrations.
  - Track blockers, risks, and rollback owners before deployment.
- **Automated Gate:**
  - [ ] Clear `Given / When / Then` acceptance criteria for every ticket.
  - [ ] Affected files/routes/tables listed upfront.
  - [ ] Zero open **P0 (Blocker)** or **P1 (Critical)** defects.
  - [ ] Rollback command, backup confirmation, and release notes ready.

### Role 2: Frontend Developer — UI/UX & Client Lead
- **Focus:** Responsive Nuxt 3 / Vue 3 UI, client state, API integration, accessibility, form validation, and browser performance.
- **Responsibilities:**
  - Build reusable components across mobile (`390px`), tablet (`768px`), and desktop (`1440px`) with zero horizontal overflow.
  - Handle `loading`, `empty`, `error`, `timeout`, and `double-submit lock` on every async interaction.
  - Validate forms client-side and render server errors clearly (`400/401/403/422`).
  - Keep browser console free of errors, warnings, and hydration mismatches.
- **Automated Gate:**
  - [ ] Tested at `390px`, `768px`, and `1440px`.
  - [ ] Zero hardcoded secrets or tokens in client bundles.
  - [ ] `loading`, `empty`, `error`, and `disabled-on-submit` implemented.
  - [ ] `npm run build` passes with zero errors.

### Role 3: Backend Developer — API, DB & Security Lead
- **Focus:** Nitro/REST API contracts, XAMPP MySQL schema & sync, RBAC security, and reliability.
- **Responsibilities:**
  - Consistent JSON envelopes and proper HTTP status codes (`200`, `201`, `400`, `401`, `403`, `404`, `422`, `429`, `500`).
  - Normalized MySQL schema with transactions for multi-table writes (`users`, `templates`, `events`, `guests`, `rsvps`).
  - Enforce server-side validation, auth, and RBAC on every protected route (zero IDOR).
  - Keep all secrets in `.env` and document every variable in `.env.example`.
- **Automated Gate:**
  - [ ] Server-side validation + authorization policy checked on every endpoint.
  - [ ] No secrets committed; `.env.example` updated.
  - [ ] Automated API & security tests pass.

### Role 4: QA & QC Engineer — Quality Assurance & Control Lead
- **Focus:** Process prevention (QA), release verification (QC), bug triage, regression testing, and release sign-off.
- **Bug Severity Acceptance Bar:**
  - **P0 (Blocker):** Crash, data loss, broken login/payment, exposed secret, security bypass → **MUST be 0**.
  - **P1 (Critical):** Core flow broken with no workaround → **MUST be 0**.
  - **P2 (Major):** Partial breakage or awkward workaround → Fix or defer with PM sign-off.
  - **P3 (Minor):** Cosmetic spacing/typo → Backlog.

---

## 2. Ready-to-Use Antigravity Role Trigger Commands

| Command | What Antigravity Executes |
|---|---|
| **`/pm [feature]`** | Writes user stories, `Given/When/Then` AC, in/out scope, affected files/tables, and rollback plan before coding. |
| **`/fe-qc`** | Audits changed frontend files for responsiveness (`390/768/1440px`), loading/empty/error/double-submit states, validation, console errors, and secret leaks. |
| **`/be-qc`** | Audits changed backend files for auth/RBAC, IDOR, server validation, HTTP status codes, N+1 queries, transactions, pagination, migrations, and `.env.example`. |
| **`/qa-release`** | Runs all 4 roles together, executes lint/build/tests, outputs a P0–P3 bug report table, and declares final **GO / NO-GO**. |

### Copy-Paste `/qa-release` Prompt
```text
/qa-release
Act strictly under .antigravity/rules.md as PM + Frontend Dev + Backend Dev + QA/QC.
1. [PM] Summarize the changes, check Acceptance Criteria, and flag scope gaps.
2. [Frontend] Check responsiveness, loading/empty/error/double-submit states, validation, and secret leaks.
3. [Backend] Check auth/RBAC, validation, HTTP codes, N+1 queries, transactions, migrations, and .env.example.
4. [QA/QC] Run lint, build, and tests. Output every issue found in P0–P3 format.
5. Finish with a final Release Gate Verdict: GO or NO-GO.
```

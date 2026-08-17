# Incident Response Runbook — Student Registration Web Application

This runbook follows the incident response lifecycle from the handout
(NIST model): Preparation, Detection and Analysis, Containment,
Eradication, Recovery, and Lessons Learned. Each stage below is tied to
a real control already implemented in this project, not a generic
statement.

---

## 1. Preparation

- The `audit_logs` table is already in place, recording `LOG_FAILED_LOGIN`,
  `LOG_SUCCESSFUL_LOGIN`, `LOG_REJECTED_VALIDATION`, `LOG_DENIED_AUTHZ`,
  and `LOG_DENIED_CSRF` events with who/what/when (Task 3, Sub-Q5).
- Security headers (`Content-Security-Policy`, `X-Frame-Options`, etc.)
  are applied by `set_security_headers()` on every page (Sub-Q1 & Sub-Q4).
- The `login_attempts` table and lockout logic (Task 2, Sub-Q5) are
  already active, so brute-force attempts are limited before an incident
  can even escalate.
- Responsible contact: the developer/admin account holder for this
  project, who reviews `audit_logs` periodically.

## 2. Detection and Analysis

- Review `audit_logs` for unusual patterns — e.g., a spike in
  `LOG_FAILED_LOGIN` entries for one username (possible brute-force),
  repeated `LOG_DENIED_CSRF` entries (possible forged-request attempts),
  or `LOG_DENIED_AUTHZ` entries (possible lockout abuse).
- Confirm whether the pattern is a genuine attack or a false positive
  (e.g., a student who simply forgot their password) by checking the
  timing and frequency of entries in `audit_logs`.
- Determine scope: which username(s) or session(s) are affected.

## 3. Containment

- If an account is confirmed compromised, the existing lockout mechanism
  (`is_locked_out()` / `login_attempts` table) can be triggered manually
  to block further login attempts on that account immediately.
- Any active session tied to the affected account should be invalidated
  by clearing its session data, forcing re-authentication.
- If the source is a specific IP pattern, that source should be
  temporarily blocked at the network/firewall level (outside this
  application's code, but noted here as the containment step).

## 4. Eradication

- Identify the root cause using the `audit_logs` evidence (e.g., a
  weak password that allowed brute-force success, or a missing check
  that let a forged request through).
- Patch the specific weakness — for example, if a new endpoint was
  found without CSRF protection, apply the same `verify_csrf_token()`
  pattern already used in `update_secure.php` (Task 3, Sub-Q2).
- If credentials were exposed, force a password reset and re-hash with
  Argon2id (Task 2, Sub-Q4).

## 5. Recovery

- Restore the affected account to normal access only after the root
  cause is fixed and verified.
- Re-run the relevant test suite (e.g., `tests/test_validation.php`,
  `tests/mass_assignment_and_csrf_secure_test.php`) to confirm the fix
  holds before returning the system to normal operation.
- Monitor `audit_logs` closely for a period after recovery to confirm
  the issue does not recur.

## 6. Lessons Learned

- Document what happened: which control was missing or bypassed, and
  how it was detected in `audit_logs`.
- Update the Task 1 STRIDE threat model and risk register if this
  incident revealed a threat that wasn't already identified.
- Add a regression test for the specific scenario, so future changes
  to the codebase cannot silently reintroduce the same flaw.

---

*This runbook should be reviewed and updated whenever a new feature,
control, or log event type is added to the application.*

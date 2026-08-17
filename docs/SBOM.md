# Software Bill of Materials (SBOM) — Student Registration Web Application

This document tracks all runtime dependencies used by this project, in line
with the handout's recommendation to "track dependencies and maintain a
Software Bill of Materials (SBOM)" as a defence against Software Supply
Chain Failures (A03).

## Runtime Environment

| Component | Version | Source |
|---|---|---|
| PHP | 8.3.6 | Official PHP distribution |
| SQLite (via PDO) | Bundled with PHP's pdo_sqlite extension | Official PHP distribution |

## PHP Extensions Used

| Extension | Purpose | Status |
|---|---|---|
| pdo_sqlite | Database access via parameterised queries | Bundled, kept at PHP's default version |
| session | Session management (login, CSRF tokens) | Bundled |
| filter | Input validation (FILTER_VALIDATE_EMAIL, FILTER_VALIDATE_IP) | Bundled |

## Third-Party Libraries

None. This project intentionally uses only PHP's built-in functions
(`password_hash`, `password_verify`, `hash_equals`, `filter_var`,
`htmlspecialchars`) rather than external packages, to minimise the
software supply chain attack surface described in the handout's
Module 8 (A03 — Software Supply Chain Failures). Fewer dependencies
means fewer third-party components that could be compromised.

## Update Policy

- PHP itself should be kept at the latest stable 8.3.x patch release,
  since PHP's own patches often fix security issues in bundled extensions.
- This SBOM should be reviewed and updated whenever a new dependency
  is introduced.

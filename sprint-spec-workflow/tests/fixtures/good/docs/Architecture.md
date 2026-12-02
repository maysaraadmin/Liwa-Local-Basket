# Architecture: Notes

## Components
| Component | Job | Talks to | Code |
|---|---|---|---|
| Auth | Log in, lockout | Database | `app/auth.py` |

## Non-functional targets
| ID | Target | Measured by | Proved in |
|---|---|---|---|
| NFR-1 | Lockout after 5 wrong passwords within 1 s | Integration test | AC1.1.2 |
| NFR-2 | 99.5% monthly uptime | Uptime monitor | Operations.md |
| NFR-3 | Lose at most 24 h of data (RPO) and be back within 4 h (RTO) | Restore drill | Operations.md |

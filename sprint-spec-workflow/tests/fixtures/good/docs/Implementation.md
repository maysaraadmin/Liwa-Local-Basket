# Implementation Plan: Notes

## Sprint Status
| Sprint | Goal | Size (S/M/L) | Sessions used | Status | Handoff |
|---|---|---|---|---|---|
| 1 | Foundations | M | 2 | ✅ | 2026-11-20 |
| 2 | Sharing | S | | ⬜ | |

---

## Sprint 1: Foundations
### F1.1 Login
- [x] Login form in `app/auth.py`

**Acceptance criteria**
- AC1.1.1: Given a user, when they log in with the right password, then they see their notes
  - **AC1.1.2**: Given 5 wrong passwords, when they try again, then they are locked out

## Sprint 2: Sharing
### F2.1 Share link
- [ ] Share view in `app/share.py`

**Acceptance criteria**
- AC2.1.1: Given a note, when the owner shares it, then the link opens it read-only

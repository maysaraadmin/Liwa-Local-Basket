# Issues
| ID | Sprint | Area | Type | Severity | Description | Steps to reproduce | Status |
|---|---|---|---|---|---|---|---|
| I-001 | 0 | Tests | Testability | High | No automated tests cover any acceptance criterion (only Laravel defaults) | 1. Run `php artisan test` 2. Observe only 2 default tests | ⬜ Open |
| I-002 | 0 | Notifications | Bug | Medium | WhatsApp and Telegram channels are stubs (always report failed) | 1. Set NOTIFICATION_CHANNEL=whatsapp 2. Place order 3. Log = failed | ⬜ Open |
| I-003 | 0 | Repo | Process | High | Project is not a git repo; no CI | 1. `git status` 2. fatal: not a git repository | ⬜ Open |
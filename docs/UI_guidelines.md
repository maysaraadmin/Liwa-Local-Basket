# UI Guidelines

## Tokens
No custom design tokens yet. Public pages use Tailwind CSS v4 defaults
(`resources/css/app.css` imports `tailwindcss`); the admin uses Filament 3's default
theme. Sprint 1 will add brand tokens (Al Dhafra palette) as CSS variables and map
them into Tailwind. Light/dark values to be defined then.

## Layout rules
- Mobile-first; must work at 360px with no horizontal scroll (FR-05).
- Breakpoints: Tailwind defaults (sm 640, md 768, lg 1024).
- Max content width and grid to be set in Sprint 1.
- Right-to-left: Arabic sets `dir="rtl"` on `<html>`; use logical properties
  (`ms-`/`me-`, `ps-`/`pe-`, `start-`/`end-`) rather than left/right.

## Components
- Buttons, inputs, selects, cards, badges: Tailwind utility composition; states
  (hover, focus, disabled, loading) to be standardized in Sprint 1.
- Admin components come from Filament (tables, forms, modals, toasts).
- Stock badge: Available (green) / Limited (amber) / Sold out (red) — never colour alone.

## Required states for every screen
Loading (skeleton or progress), empty (with a next action), error (with retry),
success feedback. To be enforced from Sprint 1.

## Accessibility
Visible focus rings, a `<label>` on every input, contrast ≥ 4.5:1, keyboard
reachable, no meaning by colour alone (NFR-09).

## Rules learned from QA
(added in Phase 4 when an issue type keeps coming back)

## References
Original design only; no competitor copy. Screenshots to be added from Sprint 1.
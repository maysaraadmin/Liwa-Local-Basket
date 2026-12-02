# Demo Script (≤ 3 minutes)

A tight 3-minute walkthrough for the submission video. Speak to the judging
criteria: Novelty, Proof, Impact, Sustainability.

## 0:00–0:20 — Hook (Novelty)
"Al Dhafra producers sell at the festival for a few days a year, then lose the
customer. Liwa Local Basket keeps the relationship alive with a post-festival
reorder loop."

## 0:20–1:00 — Browse & order (Proof)
1. Open `/` → `/catalog` (EN). Show 8 products, prices, stock badges.
2. Switch to Arabic → show RTL.
3. Add 2 products → basket total.
4. Checkout: name, UAE phone, pickup slot, consent, choose **Pay at pickup**.
5. Order reference + confirmation.

## 1:00–1:40 — Admin & notifications (Impact / Sustainability)
1. `/admin` → dashboard counts.
2. Open the order → producer notification log = sent.
3. Set status to `ready` → audit entry.
4. Show the **Anonymize** action + **Export** (anonymized CSV).

## 1:40–2:20 — Reorder loop (Novelty / Impact)
1. Open `/reorder/post-festival-reorder` → curated page.
2. Place a repeat order → campaign `order` event.
3. Opt-out form → excluded from future sends.

## 2:20–2:50 — Payments (Sustainability)
1. Checkout again → choose **Pay online by card** → Stripe hosted Checkout.
2. Pay with test card `4242 4242 4242 4242` → webhook marks order `paid`.

## 2:50–3:00 — Close (Impact)
"Youth-run admin, licensed producers, EN/AR, optional online payment, and a
repeat-purchase loop — built to outlast the festival."

## Assets to capture
- Screen recording of the above.
- 2 photos of real customers collecting orders (T-15).
- The anonymized export (`docs/evidence/anonymized-orders.csv`).
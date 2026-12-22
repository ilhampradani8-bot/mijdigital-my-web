# MIJ Digital Tools — Design Direction (`DESIGN.md`)

**Design Read:** Client-side Malaysian finance & operations workbench for SMEs, finance staff, and e-commerce sellers, with an editorial-ledger precision style grounded in MIJ Digital's brand.
**Dial:** `ENERGY 2 / RHYTHM 2 / MOTION 1`

## Palette (WCAG AA Verified)
- **Canvas:** `#FFFFFF` (main background), `#F4F4F5` (secondary workbench panel), `#E4E4E7` (structural hairlines)
- **Ink:** `#18181B` (primary text, 17.7:1 on white), `#52525B` (secondary text, 7.4:1 on white)
- **Dark Ledger Surface:** `#09090B` with `#FFFFFF` primary text and `#A1A1AA` secondary text (7.76:1)
- **Single Brand Accent:**
  - `#C2410C` (`orange-700`, 5.18:1 on `#FFFFFF` and `#FFFFFF` on `#C2410C`) for normal-size text links, primary buttons, and active focus rings
  - `#EA580C` (`orange-600`, 3.56:1) strictly for large display text (`>= 24px` bold)
  - `#FB923C` (`orange-400`, 8.79:1) for accents on `#09090B` dark surfaces
- **Semantic States (always paired with text/labels):** `#047857` (valid/matched), `#B91C1C` (errors/duplicates), `#B45309` (warnings)

## Typography
- **Display & Numeric Totals:** `Outfit` (`font-modernica`)
- **UI & Tables:** `Inter`
- **Tabular Data:** `ui-monospace` strictly for dates, TIN/SSM codes, and RM ledger columns (`tabular-nums`)

## Layout, Rhythm & Surface Rules
- **RHYTHM 2:** Asymmetric top brief, featured 2-column Priority 1 workbench, horizontal ruled ledger list for Priority 2, and split panel + dark ROI block for Priority 3.
- **MOTION 1:** Subtle hover/focus color shifts only; zero endless pulses, zero floating animations, full `prefers-reduced-motion` support.
- **Radii:** `6px` (`rounded-md`) for buttons, `8px` (`rounded-lg`) for inputs/tables, `12px` (`rounded-xl`) for panels. No pill-everything styling.
- **No Slop Guarantees:** Zero radial blur orbs, zero eyebrow pills above `<h1>`, zero pulsing dots, zero em dashes (`—`), zero decorative arrows on every button.

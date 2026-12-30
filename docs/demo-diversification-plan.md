# Live Demo Diversification Plan (Self-Contained)

Goal: make every live demo page support dark and light mode, and stop the pages from looking the same. Each page is self-contained. No shared theme tokens.

## 1. Dark and light mode per page

Each demo page handles its own theme. No shared CSS variables from `enhance.css`.

- Each page has its own `<style>` block with two sets of color values: one for dark, one for light.
- A small sun/moon toggle button sits in that page's own nav bar.
- The toggle flips a class on `<body>` (for example `body.light`) and saves the choice in `localStorage` under a page-specific key (for example `agency_theme`).
- On first visit, follow `prefers-color-scheme`.
- `enhance.js` does not manage themes. It reads the active mode from the page's own class if needed.

## 2. Diversification axes

Each page should differ on at least 3 of these axes:

1. Layout skeleton (hero shape, column count, section order).
2. Color palette and accent.
3. Typography (font pairing).
4. Imagery style (photo, illustration, abstract, none).
5. Section density and spacing.
6. Signature interaction (already partly done).

## 3. Per-page assignments

| Page | Mode default | Skeleton | Typography | Accent | Signature |
|---|---|---|---|---|---|
| agency | dark | full-bleed hero + horizontal pin gallery | Syne + Inter | warm orange | sticky headings + mask |
| church | light | centered editorial, single column | Playfair + Lato | gold | FAQ accordion |
| digital_markting | dark | split hero, grid services | Space Grotesk + Inter | teal | tilt cards + slider |
| e-commerce | light | product grid carousel | DM Sans | sand | drag carousel |
| engineering | dark | dense tech spec layout | JetBrains Mono + Inter | gold | before/after |
| graphic | dark | masonry portfolio | Clash Display + Satoshi | orange | tilt + slider |
| hotel | light | large imagery, airy | Cormorant + Jost | sand | sticky + mask |
| law_firm | light | classic serif columns | Playfair + Source Serif | gold | FAQ |
| magazine | dark | editorial multi-column | Fraunces + Inter | amber | (none new) |
| nexus | light | SaaS dashboard feel | Inter + tabular | gold | counters |
| residence | dark | immersive full-bleed | Cormorant + Inter | bronze | before/after + mask |
| restaurant | light | menu-first, warm | Playfair + Lato | terracotta | tilt + slider |

## 4. Implementation order

1. Add the dark/light toggle and two color sets to each page, one page at a time.
2. Convert that page's hardcoded colors to its own local variables.
3. Adjust that page's typography and layout per the table above.
4. Test that page in both modes before moving to the next.
5. Leave `enhance.js` motion helpers untouched (they already respect reduced motion).

## 5. Notes

- The duplicate `law_firm (2).html` stays untouched.
- Keep the `enhance.css?v=3` cache-busting pattern for motion styles only.
- Motion helpers (mask, sticky, tilt, FAQ, slider, carousel, before/after, counter) stay shared via `enhance.js`. Only color/theme is per-page.
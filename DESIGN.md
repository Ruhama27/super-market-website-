# HULU MART — Design System (`DESIGN.md`)

**Tagline:** All You Need / የሚፈልጉት ሁሉ  
**Product:** Ethiopian supermarket e-commerce catalogue (no basket or online checkout; orders via Telegram or phone)  
**Platforms:** Mobile-first web (`375px` → `768px` → `1024px` → `1440px`)  
**Languages:** English (`en`) and Amharic (`am`)  
**Source:** Generated with `ui-ux-pro-max` (`--design-system` for `"Ethiopian supermarket e-commerce catalogue, mobile-first, English and Amharic"`), adapted to preserve the official Hulu Mart brand palette.

---

## 1. Layout Pattern & Visual Direction

- **Pattern:** Feature-Rich Showcase (Hero value proposition → Category cards → Featured products & Fresh arrivals → Trust points → Order via Telegram / Phone CTA).
- **Style:** Clean, high-contrast, block-structured retail storefront inspired by modern grocery catalogues.
- **Mobile-first audience:** Optimized for mid-range phones and slower connections — minimal custom CSS, lazy-loaded images below the fold, explicit image dimensions, and subtle CSS transitions.

---

## 2. Color Tokens

> The `ui-ux-pro-max` generator suggested an emerald/orange palette (`#059669` / `#EA580C`). **Per brand rules, we preserve Hulu Mart's official deep-green palette below** and do not replace logo or primary colors.

| Token | CSS Variable | Hex | Role | Contrast Check |
|---|---|---|---|---|
| Primary Green | `--hm-color-primary` | `#1f6b3a` | Primary buttons, active nav, icons, links, highlights | White `#fff` on `#1f6b3a` = **6.55:1** (AA/AAA) |
| Dark Green | `--hm-color-primary-dark` | `#0f3d21` | Hover states, dark CTA banners, strong badges | White `#fff` on `#0f3d21` = **12.2:1** (AAA) |
| Soft Green Tint | `--hm-color-primary-soft` | `#e8f1eb` | Subtle active chips, icon wells, callout backgrounds | `#0f3d21` on `#e8f1eb` = **10.6:1** (AAA) |
| Black | `--hm-color-ink` | `#111111` | Headings, primary body text, footer background | On `#ffffff` = **18.9:1** (AAA) |
| White | `--hm-color-surface` | `#ffffff` | Cards, header, modals, inputs | — |
| Light Grey | `--hm-color-bg` | `#f5f7f5` | Page background, subtle surfaces | — |
| Border Grey | `--hm-color-border` | `#e2e7e3` | Card borders, dividers, input outlines | — |
| Secondary Grey | `--hm-color-muted` | `#525a65` | Secondary text, captions, placeholders | On `#fff` = **6.88:1**, on `#f5f7f5` = **6.37:1** (AA) |
| Legacy Secondary | `--hm-color-secondary` | `#6b7280` | Preserved brand grey (use only on white, ≥4.83:1) | On `#fff` = **4.83:1** |
| Status: In Stock | `--hm-color-success` | `#1f6b3a` | Stock badge & confirmations | — |
| Status: Low Stock | `--hm-color-warning` | `#92400e` | Low-stock badge text on `#fef3c7` | **7.1:1** |
| Status: Error / Out | `--hm-color-danger` | `#b91c1c` | Validation errors & destructive states | White on `#b91c1c` = **6.5:1** |

---

## 3. Typography

- **Heading & UI Font Stack:** `'Figtree', 'Noto Sans Ethiopic', system-ui, -apple-system, sans-serif`
- **Amharic Support:** `Noto Sans Ethiopic` is loaded as the fallback font across all weights (`400`, `500`, `600`, `700`, `800`) so English and Ge'ez script align cleanly in height and weight.
- **Scale:**
  - Hero Display (`h1`): `text-3xl sm:text-4xl lg:text-5xl` · `font-extrabold` · `leading-tight` · `tracking-tight`
  - Section Heading (`h2`): `text-2xl sm:text-3xl` · `font-extrabold` · `leading-snug`
  - Card Title (`h3`): `text-base` (`16px`) · `font-bold` · `leading-snug`
  - Body: `text-sm sm:text-base` (`14–16px`) · `leading-relaxed` (`1.625`)
  - Amharic line-height safety: give text blocks generous vertical padding and avoid fixed heights so taller Ethiopic glyphs never clip.
  - Small / Meta: `text-xs` (`12px`) · `font-medium` (never use below `12px` for readable labels).
  - Price (`ETB`): `text-lg` to `text-3xl` · `font-extrabold` · `tabular-nums` so prices align cleanly.

---

## 4. Spacing, Layout & Breakpoints

- **Mobile-first Breakpoints:** `375px` (base) · `640px` (`sm`) · `768px` (`md`) · `1024px` (`lg`) · `1280px` (`xl`) · `1440px` (max desktop view)
- **Container:** `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8`
- **Section Rhythm:** `py-12 sm:py-16` (`48–64px` vertical breathing room)
- **Card Padding:** `p-4 sm:p-5 lg:p-6`
- **Grid Gaps:** `gap-4 sm:gap-5 lg:gap-6`
- **Minimum Tap Target:** `min-h-[44px]` (`44px × 44px`) on all interactive buttons, nav links, language toggles, and search controls.

---

## 5. Border Radius & Shadows

| Token | Tailwind Class | Value | Usage |
|---|---|---|---|
| Radius: Input / Small | `rounded-xl` | `12px` | Form inputs, textareas, map embed, icon boxes |
| Radius: Card | `rounded-2xl` | `16px` | Product cards, category cards, info panels |
| Radius: Hero / Panel | `rounded-3xl` | `24px` | Hero media frame, CTA banners, large feature panels |
| Radius: Pill | `rounded-full` | `9999px` | Buttons, search bar, badges, language switcher |
| Shadow: Card | `shadow-card` | `0 1px 3px rgba(17,17,17,0.06), 0 1px 2px rgba(17,17,17,0.04)` | Resting cards |
| Shadow: Hover | `shadow-card-hover` | `0 10px 24px -8px rgba(15,61,33,0.14), 0 4px 8px -4px rgba(17,17,17,0.06)` | Interactive card hover |
| Shadow: Sticky | `shadow-header` | `0 1px 12px rgba(17,17,17,0.06)` | Scrolled sticky header |

---

## 6. Core Component Styles

### Buttons (`.btn-*`, min height `44px`, `cursor-pointer`)
- **Primary (`.btn-primary`):** Solid `#1f6b3a` background, white text, `rounded-full`, hover `#0f3d21`, visible `focus-visible` ring.
- **Secondary (`.btn-secondary`):** White background, `1px` `#1f6b3a` or `#cbd5cf` border, dark text, hover light tint `#e8f1eb`.
- **Ghost / Link:** Transparent background, `#1f6b3a` text, subtle underline or `#f5f7f5` hover pill.
- All buttons include `cursor-pointer`, `transition-colors duration-200`, and `active:scale-[0.98]`.

### Cards (`.hm-card`)
- White `#ffffff` surface, `1px` `#e2e7e3` border, `rounded-2xl`, `shadow-card`, `overflow-hidden`.
- On hover: `-translate-y-0.5`, border shifts to `#1f6b3a/40`, `shadow-card-hover`.
- Product images use a consistent `aspect-[4/3]` container with `object-cover`, `width`/`height` attributes, and `loading="lazy"` below the fold.

### Inputs (`.hm-input`)
- Full width, `min-h-[44px]`, `rounded-xl`, `1px` `#d1d5db` border, `#f5f7f5` resting background, switches to `#ffffff` on focus with `#1f6b3a` border and `3px` soft green focus ring.
- Always paired with an explicit `<label for="...">` (or `.sr-only` label for icon-only search).

---

## 7. Do's and Don'ts

### Do
- **Do** keep brand deep green (`#1f6b3a`) and dark green (`#0f3d21`) for logo, CTAs, and active states.
- **Do** use Heroicons/Lucide-style inline SVGs (`aria-hidden="true"` when decorative).
- **Do** wrap long English and Amharic strings cleanly (`min-w-0`, `break-words`, avoid fixed heights).
- **Do** keep `4.5:1` minimum contrast for all readable text, including muted text on `#f5f7f5`.
- **Do** use `focus-visible` outlines for keyboard users and respect `prefers-reduced-motion`.
- **Do** keep `cursor-pointer` on all clickable elements.

### Don't
- **Don't** use emojis as UI icons.
- **Don't** replace Hulu Mart's brand palette with neon/emerald/orange accents.
- **Don't** add heavy JS animation libraries or large unoptimized images.
- **Don't** truncate critical prices (`ETB`) or stock availability badges.
- **Don't** use fixed button widths that break when switching from English to Amharic.

---

## 8. Pre-Delivery Checklist (Phase 6 QA)
- [ ] No emojis as icons (SVG only: Heroicons / Lucide)
- [ ] `cursor-pointer` on all clickable elements
- [ ] Smooth hover/focus transitions (`150–300ms`)
- [ ] Text contrast `4.5:1` minimum on white and light grey backgrounds
- [ ] Tap targets at least `44px` tall/wide on mobile
- [ ] Visible keyboard focus (`focus-visible`) on every link, button, and input
- [ ] `prefers-reduced-motion` respected
- [ ] Responsive verified at `375px`, `768px`, `1024px`, `1440px`
- [ ] English (`en`) and Amharic (`am`) verified with no overflow or clipping
- [ ] Images have `alt` text, `width`/`height`, and `loading="lazy"` below the fold

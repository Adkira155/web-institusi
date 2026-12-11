---
name: "INSTITUSI IKB Academic Design System"
description: "Modern, clean, and spacious academic design system for INSTITUSI IKB featuring Royal Blue, Midnight Slate, Soft Gold, and Crimson accents."
project: "Portal-Kampus-C030325002"
project---
name: "INSTITUSI IKB Academic Design System"
description: "Modern, clean, and spacious academic design system for INSTITUSI IKB featuring Royal Blue, Midnight Slate, Soft Gold, and Crimson accents."
project: "Portal-Kampus-C030325002"
projectId: "projects/17467070145481118574"
---

# INSTITUSI IKB Academic Design System

## Overview

**INSTITUSI IKB** embodies a modern, authoritative, and welcoming academic identity. Designed for prospective students (Calon Mahasiswa Baru), active students, and industry partners, the interface balances institutional prestige with effortless scannability. Generous whitespace, crisp typographic hierarchy, and high-contrast color pairings ensure every visitor can immediately explore study programs and start their PMB registration without visual clutter.

The visual style is **Modern Academic Minimalism**: structured multi-column grids, soft 12px rounded cards over alternating pure white and warm gray surfaces, subtle ambient shadows, and purposeful color accents.

## Screens

| Screen Title                              | Screen ID                                                        | Dimensions  | Device Type |
| ----------------------------------------- | ---------------------------------------------------------------- | ----------- | ----------- |
| Beranda - INSTITUSI IKB                   | `projects/17467070145481118574/screens/node_639696418273510619`  | 1280 × 2987 | DESKTOP     |
| Detail Program Studi - Teknik Informatika | `projects/17467070145481118574/screens/node_4914919783439904326` | 1280 × 2944 | DESKTOP     |

## Colors

The palette preserves the exact brand colors of INSTITUSI IKB, pairing deep institutional blues with warm editorial neutrals and high-contrast functional accents:

- **Royal Blue (`#2456A0`)**: Primary brand action color used for active navigation states, section headings, and primary light-surface buttons.
- **Midnight Slate (`#232B4D`)**: Deep authoritative tone for the footer, hero image overlay, and primary display/heading text on light surfaces.
- **Soft Gold (`#F5D98B`)**: High-visibility accent for primary CTA buttons over dark surfaces (paired strictly with `#232B4D` text).
- **Crimson (`#B01E22`)**: Urgent institutional marker for accreditation badges, PMB status tags, and important announcements.
- **Backgrounds & Neutrals**: Pure White (`#FFFFFF`) and Warm Gray (`#F4F1EE`) alternate across sections for rhythm, with `#1F2433` for crisp body copy.

```yaml
colors:
    royal-blue: "#2456A0"
    on-royal-blue: "#FFFFFF"
    royal-blue-hover: "#06458E"
    royal-blue-container: "#D7E2FF"
    on-royal-blue-container: "#001B3F"
    midnight-slate: "#232B4D"
    on-midnight-slate: "#FFFFFF"
    midnight-slate-muted: "#BDC4EF"
    soft-gold: "#F5D98B"
    on-soft-gold: "#232B4D"
    soft-gold-hover: "#DFC478"
    crimson: "#B01E22"
    on-crimson: "#FFFFFF"
    crimson-container: "#FFEDEB"
    on-crimson-container: "#410003"
    warm-gray: "#F4F1EE"
    on-warm-gray: "#1F2433"
    light:
        primary: "#2456A0"
        on-primary: "#FFFFFF"
        secondary: "#232B4D"
        on-secondary: "#FFFFFF"
        surface: "#FFFFFF"
        on-surface: "#1F2433"
        surface-container-low: "#F4F1EE"
        surface-container: "#ECE8E3"
        on-surface-variant: "#45474C"
        outline: "#76777D"
        outline-variant: "#E2E2E9"
```

## Typography

A dual sans-serif pairing balances editorial authority with screen legibility. **Plus Jakarta Sans** anchors all display headlines, section titles, and card headings with geometric clarity. **Inter** handles body copy, navigation links, statistics labels, and metadata with generous x-height and crisp tabular numerals.

```yaml
typography:
    display-lg:
        fontFamily: "Plus Jakarta Sans"
        fontSize: 48px
        fontWeight: 700
        lineHeight: 56px
        letterSpacing: -0.75px
    display-lg-mobile:
        fontFamily: "Plus Jakarta Sans"
        fontSize: 32px
        fontWeight: 700
        lineHeight: 40px
        letterSpacing: -0.5px
    headline-lg:
        fontFamily: "Plus Jakarta Sans"
        fontSize: 34px
        fontWeight: 700
        lineHeight: 42px
        letterSpacing: -0.5px
    headline-lg-mobile:
        fontFamily: "Plus Jakarta Sans"
        fontSize: 26px
        fontWeight: 700
        lineHeight: 34px
        letterSpacing: -0.25px
    headline-md:
        fontFamily: "Plus Jakarta Sans"
        fontSize: 24px
        fontWeight: 700
        lineHeight: 32px
        letterSpacing: -0.25px
    title-lg:
        fontFamily: "Plus Jakarta Sans"
        fontSize: 20px
        fontWeight: 600
        lineHeight: 28px
        letterSpacing: 0px
    title-md:
        fontFamily: "Plus Jakarta Sans"
        fontSize: 16px
        fontWeight: 600
        lineHeight: 24px
        letterSpacing: 0px
    body-lg:
        fontFamily: "Inter"
        fontSize: 18px
        fontWeight: 400
        lineHeight: 28px
        letterSpacing: 0px
    body-md:
        fontFamily: "Inter"
        fontSize: 15px
        fontWeight: 400
        lineHeight: 24px
        letterSpacing: 0px
    body-sm:
        fontFamily: "Inter"
        fontSize: 13px
        fontWeight: 400
        lineHeight: 20px
        letterSpacing: 0px
    label-lg:
        fontFamily: "Inter"
        fontSize: 15px
        fontWeight: 600
        lineHeight: 20px
        letterSpacing: 0.1px
    label-md:
        fontFamily: "Inter"
        fontSize: 13px
        fontWeight: 600
        lineHeight: 18px
        letterSpacing: 0.2px
    label-sm:
        fontFamily: "Inter"
        fontSize: 11px
        fontWeight: 600
        lineHeight: 16px
        letterSpacing: 0.4px
```

## Layout & Spacing

The desktop layout uses a **Fixed-Max-Width Container** (`1200px`–`1280px` max-width) centered with generous horizontal margins (`24px`–`32px`). Full-bleed bands (top utility bar, hero section, warm gray section backgrounds, and Midnight Slate footer) span `100%` viewport width while aligning their inner content to the container grid. A strict `4px`/`8px` spacing scale maintains vertical rhythm, with `64px`–`80px` section padding for an airy, unhurried academic feel.

```yaml
spacing:
    gutter-xs: 4px
    gutter-sm: 8px
    gutter-md: 16px
    gutter-lg: 24px
    gutter-xl: 32px
    section: 64px
    page-margin: 32px
```

## Elevation & Depth

Hierarchy relies primarily on **surface contrast** (alternating `#FFFFFF` and `#F4F1EE` Warm Gray bands) and **subtle ambient shadows** (`0 4px 20px -2px rgba(31, 36, 51, 0.06)`) rather than heavy borders. Cards on white backgrounds may use a delicate `1px` `outline-variant` (`#E2E2E9`) border paired with soft elevation on hover. Sticky navigation uses a subtle bottom shadow when scrolled without blur or glassmorphism.

## Shapes

The system uses a friendly yet structured **12px corner radius** (`rounded` / `rounded-md`) across all cards, buttons, and media containers. Small badges and level tags use `6px` (`rounded-sm`) or pill (`rounded-full`) shapes depending on context, keeping nested radii harmonious.

```yaml
rounded:
    sm: 6px
    DEFAULT: 12px
    md: 12px
    lg: 16px
    xl: 24px
    full: 9999px
```

## Motion & Micro-interaction

Motion is crisp, dignified, and purposeful. Interactive hover states on buttons, links, and program cards respond within `150ms` using `ease-out` transitions on color, opacity, and subtle `translateY(-2px)` lift. Nothing loops or distracts from reading.

```yaml
motion:
    state-change:
        duration: 150ms
        delay: 0ms
        timingFunction: ease-out
    surface-enter:
        duration: 250ms
        delay: 0ms
        timingFunction: cubic-bezier(0.2, 0, 0, 1)
    surface-exit:
        duration: 150ms
        delay: 0ms
        timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

All copy is written in **Bahasa Indonesia** in a formal, clear, and encouraging academic tone—authoritative yet accessible to prospective students, current students, and industry partners.

- **Capitalisation**: Sentence case for body copy and headlines; Title Case for navigation items, program names, and institution branding (`INSTITUSI IKB`).
- **Action Labels**: Direct verb phrases (`Daftar PMB`, `Daftar Sekarang`, `Lihat Program Studi`, `Baca Selengkapnya`).
- **Numbers & Dates**: Use Indonesian formatting (e.g., `12.500+`, `94%`, `14 Mei 2026`).

## Component Rules

### 1. Badge (`Feedback`)

- **Status (`badge-status-crimson`, `badge-status-jenjang`)**:
    - Urgent/PMB status: `rounded-full`, `bg-crimson` (`#B01E22`), `text-on-crimson` (`#FFFFFF`), `px-3 py-1`, `label-sm` (`11px`, `600`).
    - Level/Jenjang tag (e.g., `S1 · Sarjana`): `rounded-sm` (`6px`), `bg-royal-blue-container` (`#D7E2FF`), `text-on-royal-blue-container` (`#001B3F`), `px-2.5 py-1`, `label-sm`.
- **Numeric (`badge-numeric`)**: `min-w-[24px] h-6 px-2 rounded-full bg-crimson text-on-crimson`, `label-sm`.
- **Dot (`badge-dot`)**: `w-2.5 h-2.5 rounded-full bg-crimson`, `role="status"`.

### 2. Button (`Actions`)

- **Primary (`button-primary`)**: `px-6 py-3 rounded-md` (`12px`), `bg-royal-blue` (`#2456A0`), `text-on-royal-blue` (`#FFFFFF`), `hover:bg-royal-blue-hover` (`#06458E`), `label-lg` (`15px`, `600`), `150ms ease-out` transition, `focus-visible:ring-2 focus-visible:ring-royal-blue focus-visible:ring-offset-2`.
- **Disabled Primary**: `bg-light-surface-container` (`#ECE8E3`), `text-light-on-surface-variant` (`#45474C`), `opacity-60 cursor-not-allowed`.
- **Secondary on Dark Surface**:
    - Gold CTA (`button-secondary-gold`): `px-7 py-3.5 rounded-md bg-soft-gold` (`#F5D98B`), `text-on-soft-gold` (`#232B4D`), `hover:bg-soft-gold-hover` (`#DFC478`).
    - Outline Dark (`button-secondary-outline-dark`): `px-7 py-3.5 rounded-md border border-on-midnight-slate/40 text-on-midnight-slate hover:bg-on-midnight-slate/10`.
- **Icon (`button-icon`)**: `w-10 h-10 rounded-md`, `text-light-on-surface-variant`, `hover:bg-light-surface-container-low hover:text-royal-blue`, Material Symbols Outlined icon.
- **With Icon (`button-with-icon`)**: `gap-2 px-6 py-3 rounded-md bg-royal-blue text-on-royal-blue`, leading Material Symbols Outlined icon (`text-title-md`) + `label-lg`.

### 3. Card (`Containment`)

- **Elevated (`card-elevated`)**: `bg-light-surface rounded-md overflow-hidden border border-light-outline-variant shadow-[0_4px_20px_-2px_rgba(31,36,51,0.06)] flex flex-col`, top image (`h-56 object-cover`), `p-6` body with category (`label-md text-royal-blue`), title (`title-lg text-midnight-slate`), and summary (`body-md text-light-on-surface-variant`).
- **Action (`card-action`)**: `bg-light-surface rounded-md p-6 border border-light-outline-variant shadow-[0_4px_20px_-2px_rgba(31,36,51,0.05)] flex flex-col justify-between gap-5`; header with jenjang badge + Material icon; body with `title-lg` + `body-md`; footer separated by `pt-3 border-t border-light-outline-variant` with action link (`label-md text-royal-blue` + `arrow_forward`).
- **Interactive (`card-interactive`, `card-interactive-2`)**: `bg-light-surface rounded-md p-5 border border-light-outline-variant shadow-[0_4px_20px_-2px_rgba(31,36,51,0.04)] hover:border-royal-blue`, optional `hover:shadow-[0_8px_24px_-4px_rgba(36,86,160,0.12)]`, `150ms ease-out` transition.
  Id: "projects/17467070145481118574"

---

# INSTITUSI IKB Academic Design System

## Overview

**INSTITUSI IKB** embodies a modern, authoritative, and welcoming academic identity. Designed for prospective students (Calon Mahasiswa Baru), active students, and industry partners, the interface balances institutional prestige with effortless scannability. Generous whitespace, crisp typographic hierarchy, and high-contrast color pairings ensure every visitor can immediately explore study programs and start their PMB registration without visual clutter.

The visual style is **Modern Academic Minimalism**: structured multi-column grids, soft 12px rounded cards over alternating pure white and warm gray surfaces, subtle ambient shadows, and purposeful color accents.

## Screens

| Screen Title                              | Screen ID                                                        | Dimensions  | Device Type |
| ----------------------------------------- | ---------------------------------------------------------------- | ----------- | ----------- |
| Beranda - INSTITUSI IKB                   | `projects/17467070145481118574/screens/node_639696418273510619`  | 1280 × 2987 | DESKTOP     |
| Detail Program Studi - Teknik Informatika | `projects/17467070145481118574/screens/node_4914919783439904326` | 1280 × 2944 | DESKTOP     |

## Colors

The palette preserves the exact brand colors of INSTITUSI IKB, pairing deep institutional blues with warm editorial neutrals and high-contrast functional accents:

- **Royal Blue (`#2456A0`)**: Primary brand action color used for active navigation states, section headings, and primary light-surface buttons.
- **Midnight Slate (`#232B4D`)**: Deep authoritative tone for the footer, hero image overlay, and primary display/heading text on light surfaces.
- **Soft Gold (`#F5D98B`)**: High-visibility accent for primary CTA buttons over dark surfaces (paired strictly with `#232B4D` text).
- **Crimson (`#B01E22`)**: Urgent institutional marker for accreditation badges, PMB status tags, and important announcements.
- **Backgrounds & Neutrals**: Pure White (`#FFFFFF`) and Warm Gray (`#F4F1EE`) alternate across sections for rhythm, with `#1F2433` for crisp body copy.

```yaml
colors:
    royal-blue: "#2456A0"
    on-royal-blue: "#FFFFFF"
    royal-blue-hover: "#06458E"
    royal-blue-container: "#D7E2FF"
    on-royal-blue-container: "#001B3F"
    midnight-slate: "#232B4D"
    on-midnight-slate: "#FFFFFF"
    midnight-slate-muted: "#BDC4EF"
    soft-gold: "#F5D98B"
    on-soft-gold: "#232B4D"
    soft-gold-hover: "#DFC478"
    crimson: "#B01E22"
    on-crimson: "#FFFFFF"
    crimson-container: "#FFEDEB"
    on-crimson-container: "#410003"
    warm-gray: "#F4F1EE"
    on-warm-gray: "#1F2433"
    light:
        primary: "#2456A0"
        on-primary: "#FFFFFF"
        secondary: "#232B4D"
        on-secondary: "#FFFFFF"
        surface: "#FFFFFF"
        on-surface: "#1F2433"
        surface-container-low: "#F4F1EE"
        surface-container: "#ECE8E3"
        on-surface-variant: "#45474C"
        outline: "#76777D"
        outline-variant: "#E2E2E9"
```

## Typography

A dual sans-serif pairing balances editorial authority with screen legibility. **Plus Jakarta Sans** anchors all display headlines, section titles, and card headings with geometric clarity. **Inter** handles body copy, navigation links, statistics labels, and metadata with generous x-height and crisp tabular numerals.

```yaml
typography:
    display-lg:
        fontFamily: "Plus Jakarta Sans"
        fontSize: 48px
        fontWeight: 700
        lineHeight: 56px
        letterSpacing: -0.75px
    display-lg-mobile:
        fontFamily: "Plus Jakarta Sans"
        fontSize: 32px
        fontWeight: 700
        lineHeight: 40px
        letterSpacing: -0.5px
    headline-lg:
        fontFamily: "Plus Jakarta Sans"
        fontSize: 34px
        fontWeight: 700
        lineHeight: 42px
        letterSpacing: -0.5px
    headline-lg-mobile:
        fontFamily: "Plus Jakarta Sans"
        fontSize: 26px
        fontWeight: 700
        lineHeight: 34px
        letterSpacing: -0.25px
    headline-md:
        fontFamily: "Plus Jakarta Sans"
        fontSize: 24px
        fontWeight: 700
        lineHeight: 32px
        letterSpacing: -0.25px
    title-lg:
        fontFamily: "Plus Jakarta Sans"
        fontSize: 20px
        fontWeight: 600
        lineHeight: 28px
        letterSpacing: 0px
    title-md:
        fontFamily: "Plus Jakarta Sans"
        fontSize: 16px
        fontWeight: 600
        lineHeight: 24px
        letterSpacing: 0px
    body-lg:
        fontFamily: "Inter"
        fontSize: 18px
        fontWeight: 400
        lineHeight: 28px
        letterSpacing: 0px
    body-md:
        fontFamily: "Inter"
        fontSize: 15px
        fontWeight: 400
        lineHeight: 24px
        letterSpacing: 0px
    body-sm:
        fontFamily: "Inter"
        fontSize: 13px
        fontWeight: 400
        lineHeight: 20px
        letterSpacing: 0px
    label-lg:
        fontFamily: "Inter"
        fontSize: 15px
        fontWeight: 600
        lineHeight: 20px
        letterSpacing: 0.1px
    label-md:
        fontFamily: "Inter"
        fontSize: 13px
        fontWeight: 600
        lineHeight: 18px
        letterSpacing: 0.2px
    label-sm:
        fontFamily: "Inter"
        fontSize: 11px
        fontWeight: 600
        lineHeight: 16px
        letterSpacing: 0.4px
```

## Layout & Spacing

The desktop layout uses a **Fixed-Max-Width Container** (`1200px`–`1280px` max-width) centered with generous horizontal margins (`24px`–`32px`). Full-bleed bands (top utility bar, hero section, warm gray section backgrounds, and Midnight Slate footer) span `100%` viewport width while aligning their inner content to the container grid. A strict `4px`/`8px` spacing scale maintains vertical rhythm, with `64px`–`80px` section padding for an airy, unhurried academic feel.

```yaml
spacing:
    gutter-xs: 4px
    gutter-sm: 8px
    gutter-md: 16px
    gutter-lg: 24px
    gutter-xl: 32px
    section: 64px
    page-margin: 32px
```

## Elevation & Depth

Hierarchy relies primarily on **surface contrast** (alternating `#FFFFFF` and `#F4F1EE` Warm Gray bands) and **subtle ambient shadows** (`0 4px 20px -2px rgba(31, 36, 51, 0.06)`) rather than heavy borders. Cards on white backgrounds may use a delicate `1px` `outline-variant` (`#E2E2E9`) border paired with soft elevation on hover. Sticky navigation uses a subtle bottom shadow when scrolled without blur or glassmorphism.

## Shapes

The system uses a friendly yet structured **12px corner radius** (`rounded` / `rounded-md`) across all cards, buttons, and media containers. Small badges and level tags use `6px` (`rounded-sm`) or pill (`rounded-full`) shapes depending on context, keeping nested radii harmonious.

```yaml
rounded:
    sm: 6px
    DEFAULT: 12px
    md: 12px
    lg: 16px
    xl: 24px
    full: 9999px
```

## Motion & Micro-interaction

Motion is crisp, dignified, and purposeful. Interactive hover states on buttons, links, and program cards respond within `150ms` using `ease-out` transitions on color, opacity, and subtle `translateY(-2px)` lift. Nothing loops or distracts from reading.

```yaml
motion:
    state-change:
        duration: 150ms
        delay: 0ms
        timingFunction: ease-out
    surface-enter:
        duration: 250ms
        delay: 0ms
        timingFunction: cubic-bezier(0.2, 0, 0, 1)
    surface-exit:
        duration: 150ms
        delay: 0ms
        timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

All copy is written in **Bahasa Indonesia** in a formal, clear, and encouraging academic tone—authoritative yet accessible to prospective students, current students, and industry partners.

- **Capitalisation**: Sentence case for body copy and headlines; Title Case for navigation items, program names, and institution branding (`INSTITUSI IKB`).
- **Action Labels**: Direct verb phrases (`Daftar PMB`, `Daftar Sekarang`, `Lihat Program Studi`, `Baca Selengkapnya`).
- **Numbers & Dates**: Use Indonesian formatting (e.g., `12.500+`, `94%`, `14 Mei 2026`).

## Component Rules

### 1. Badge (`Feedback`)

- **Status (`badge-status-crimson`, `badge-status-jenjang`)**:
    - Urgent/PMB status: `rounded-full`, `bg-crimson` (`#B01E22`), `text-on-crimson` (`#FFFFFF`), `px-3 py-1`, `label-sm` (`11px`, `600`).
    - Level/Jenjang tag (e.g., `S1 · Sarjana`): `rounded-sm` (`6px`), `bg-royal-blue-container` (`#D7E2FF`), `text-on-royal-blue-container` (`#001B3F`), `px-2.5 py-1`, `label-sm`.
- **Numeric (`badge-numeric`)**: `min-w-[24px] h-6 px-2 rounded-full bg-crimson text-on-crimson`, `label-sm`.
- **Dot (`badge-dot`)**: `w-2.5 h-2.5 rounded-full bg-crimson`, `role="status"`.

### 2. Button (`Actions`)

- **Primary (`button-primary`)**: `px-6 py-3 rounded-md` (`12px`), `bg-royal-blue` (`#2456A0`), `text-on-royal-blue` (`#FFFFFF`), `hover:bg-royal-blue-hover` (`#06458E`), `label-lg` (`15px`, `600`), `150ms ease-out` transition, `focus-visible:ring-2 focus-visible:ring-royal-blue focus-visible:ring-offset-2`.
- **Disabled Primary**: `bg-light-surface-container` (`#ECE8E3`), `text-light-on-surface-variant` (`#45474C`), `opacity-60 cursor-not-allowed`.
- **Secondary on Dark Surface**:
    - Gold CTA (`button-secondary-gold`): `px-7 py-3.5 rounded-md bg-soft-gold` (`#F5D98B`), `text-on-soft-gold` (`#232B4D`), `hover:bg-soft-gold-hover` (`#DFC478`).
    - Outline Dark (`button-secondary-outline-dark`): `px-7 py-3.5 rounded-md border border-on-midnight-slate/40 text-on-midnight-slate hover:bg-on-midnight-slate/10`.
- **Icon (`button-icon`)**: `w-10 h-10 rounded-md`, `text-light-on-surface-variant`, `hover:bg-light-surface-container-low hover:text-royal-blue`, Material Symbols Outlined icon.
- **With Icon (`button-with-icon`)**: `gap-2 px-6 py-3 rounded-md bg-royal-blue text-on-royal-blue`, leading Material Symbols Outlined icon (`text-title-md`) + `label-lg`.

### 3. Card (`Containment`)

- **Elevated (`card-elevated`)**: `bg-light-surface rounded-md overflow-hidden border border-light-outline-variant shadow-[0_4px_20px_-2px_rgba(31,36,51,0.06)] flex flex-col`, top image (`h-56 object-cover`), `p-6` body with category (`label-md text-royal-blue`), title (`title-lg text-midnight-slate`), and summary (`body-md text-light-on-surface-variant`).
- **Action (`card-action`)**: `bg-light-surface rounded-md p-6 border border-light-outline-variant shadow-[0_4px_20px_-2px_rgba(31,36,51,0.05)] flex flex-col justify-between gap-5`; header with jenjang badge + Material icon; body with `title-lg` + `body-md`; footer separated by `pt-3 border-t border-light-outline-variant` with action link (`label-md text-royal-blue` + `arrow_forward`).
- **Interactive (`card-interactive`, `card-interactive-2`)**: `bg-light-surface rounded-md p-5 border border-light-outline-variant shadow-[0_4px_20px_-2px_rgba(31,36,51,0.04)] hover:border-royal-blue`, optional `hover:shadow-[0_8px_24px_-4px_rgba(36,86,160,0.12)]`, `150ms ease-out` transition.

# DESIGN.md — Web Kelas (Sistem Informasi 2A)

## Design Read
Reading this as: **Academic Class Portal** for university students and class administrators, in a **structured institutional editorial** style, dial **ENERGY 2 / RHYTHM 2 / MOTION 1**.

- **ENERGY 2 (Balanced)**: Confident academic authority without landing-page hype or neon clutter.
- **RHYTHM 2 (Consistent with intentional breaks)**: Shared card geometry paired with clear functional grouping (hero summary, grouped action hub, focused live columns).
- **MOTION 1 (Calm)**: Instant feedback on hover/focus/active states (`0.15s`), zero idle loops, zero card-floating bounce, respects `prefers-reduced-motion: reduce`.

## Identity Motif & Focal Point
- **One Focal Point per Screen**: Page title (`h1`) and primary action button on operational pages; Class Summary & Action Hub on Dashboard.
- **Identity Motif**: Crisp institutional surfaces (`#FFFFFF` cards on `#F8FAFC` paper) anchored by Cobalt Blue (`#1D4ED8`) authority headers and tabular monospace (`JetBrains Mono`) academic codes/NIMs.

## Color Palette (WCAG 2.2 AA Verified)
- **Primary Core**: Cobalt Blue `#1D4ED8` (hover `#1E40AF`) — primary actions, active focus, hero header (6.70:1 / 8.72:1 with `#FFFFFF`).
- **Secondary Core**: Cerulean Blue `#0369A1` (hover `#075985`) — academic links, secondary buttons, section kickers (5.93:1 with `#FFFFFF`, 4.86:1 on `#DBEAFE`).
- **Soft Tint**: `#DBEAFE` surface / `#BFDBFE` border with `#1E3A8A` text (8.49:1) or `#1D4ED8` text (5.49:1).
- **One Deliberate Accent**: Amber `#B45309` (soft `#FEF3C7`, border `#FDE68A`, text `#92400E` 6.37:1 or `#B45309` 4.51:1) — reserved strictly for leadership highlight (Ketua), warnings, empty-filter alerts, and destructive confirmations.
- **Neutrals**: Ground `#F8FAFC`, Surface `#FFFFFF`, Ink `#0F172A` (17.85:1), Muted Ink `#475569` (7.58:1), Subtle Border `#CBD5E1` / `#E2E8F0`.

## Typography
- **Sans UI & Headings**: `Plus Jakarta Sans` (humanist geometric clarity, clear weight hierarchy for Indonesian academic copy).
- **Academic Identifiers & Currency**: `JetBrains Mono` with `tabular-nums` (NIM, Kode Kelas, Angkatan, Nominal Kas).

## Dose Caps & Surface Hierarchy
- **Border Radius**: `rounded-2xl` (16px) for primary cards/modals, `rounded-xl` (12px) for inputs & action buttons, `rounded-full` strictly for compact status badges.
- **Shadows & Glassmorphism**: At most 1 backdrop blur (`modal backdrop`) and flat `shadow-xs` / `shadow-sm` only on hero, dropdowns, and dialogs. Cards sit grounded on borders.
- **Interactive Affordances**: Base `cursor: pointer` on all enabled controls, 2px `#1D4ED8` `:focus-visible` ring, Escape + backdrop + focus-trap on every modal, and `>= 44px` minimum mobile touch targets.

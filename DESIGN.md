# DESIGN.md — Web Kelas (Sistem Informasi 2A)

## Design Read
Reading this as: **Academic Class Portal** for university students and class administrators, in a **structured institutional editorial** style, dial **ENERGY 2 / RHYTHM 2 / MOTION 1**.

- **ENERGY 2 (Balanced)**: Confident university-register authority inspired by academic bulletins and administrative ledgers, free from startup SaaS gradients and bubble cards.
- **RHYTHM 2 (Consistent with intentional breaks)**: Editorial masthead, horizontal divided KPI ledger strip, 3-column directory index, and live operational sheets separated by structural whitespace and 1px hairline rules.
- **MOTION 1 (Calm)**: Fast 150ms color/border transitions on hover and focus; zero idle loops; respects `prefers-reduced-motion: reduce`.

## Identity Motif & Focal Point
- **One Focal Point per Screen**: Editorial `Newsreader` serif page heading + primary action on operational pages; Class Masthead & Identity Dossier on Dashboard.
- **Identity Motif**: Warm Ivory Paper (`#F6F4EF`) ground, crisp `#FFFFFF` sheets framed by 1px stone borders (`#DCD7CE`), Oxford Navy (`#1E3A5F`) structural anchors, `Newsreader` serif headings, and `JetBrains Mono` (`tabular-nums`) academic codes/NIMs.

## Color Palette (WCAG 2.2 AA Verified, all >= 6.3:1)
- **Primary Core**: Oxford Navy `#1E3A5F` (hover `#162D4A`) — authority headers, primary actions, active focus (`11.50:1` / `13.92:1` with `#FFFFFF`).
- **Secondary Core**: Academic Slate Blue `#0F4C81` (hover `#0B3961`) — links, secondary actions, section kickers (`8.86:1` on `#FFFFFF`, `8.06:1` on `#F6F4EF`).
- **One Deliberate Accent**: Warm Terracotta `#9A3412` (soft `#FFF7ED`, border `#FED7AA`, warning `#92400E` on `#FEF3C7` `6.37:1`) — reserved strictly for Ketua emphasis, empty-slot warnings, and delete/logout actions.
- **Neutrals**: Paper Ground `#F6F4EF`, Sheet Surface `#FFFFFF`, Stone Tint `#EDEAE2`, Primary Ink `#18181B` (`17.72:1`), Secondary Ink `#3F3F46` (`10.44:1`), Muted Ink `#52525B` (`7.73:1`), Hairline Border `#DCD7CE` / `#E6E2D9`.

## Typography
- **Editorial Display (`font-serif`)**: `Newsreader` — page `h1`, major `h2` headings, student/class dossier titles.
- **UI & Body (`font-sans`)**: `Plus Jakarta Sans` — navigation, labels, tables, buttons, and body prose.
- **Academic Identifiers & Currency (`font-mono`)**: `JetBrains Mono` with `tabular-nums` — NIM, Kode Kelas, Angkatan, nominal Kas.

## Dose Caps & Surface Hierarchy
- **Architectural Radius**: `rounded-lg` (8px) for sheets, panels, and modals; `rounded-md` (6px) for inputs, buttons, and thumbnails; `rounded-full` strictly for compact inline status badges.
- **No Decorative Pastel Icon Boxes**: Features, KPIs, and info specs use typographic hierarchy and hairline dividers (`divide-x` / `divide-y`) instead of rounded-xl pastel icon squares.
- **Interactive Affordances**: Base `cursor: pointer`, 2px `#1E3A5F` `:focus-visible` ring, Escape + backdrop + focus-trap on every modal, and `>= 44px` minimum mobile touch targets.

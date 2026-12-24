# Changelog — phlix-plugin-jade-theme

Format: [Keep a Changelog](https://keepachangelog.com/en/1.1.0/); versions follow
Semantic Versioning. `plugin.json`'s `version` is the shipped marker. This file
was created on 2026-12-02 by the S-themes-12 theme-family convention step — the
sample theme is the reference holder of this history surface — so every later
change in this repo has a readable home beyond the git log.

## [Unreleased]
### S-themes-005 — Palette cure: --text-subtle lift, --accent-text separation, surface-3 exclusion retired (2026-12-23)

Findings phlix-themes-005/008/026 (owner ruling: cure the values). Three
token moves, all re-measured in-commit against the seven graded grounds:
(1) `--text-subtle` #708a7c → #7d978a — the retired hex sat 4.02:1 on
`--surface-3`, below the 4.5:1 AA floor and carved out as stated-not-pinned;
the lift measures 4.77:1 there and ≥5.95:1 on every other ground, so the
`--text-subtle` on `--surface-3` exclusion row is deleted and the plain AA
law binds it. (2) `--text-faint` #6a8473 → #708a7c (it inherits the retired
subtle hex): 4.60:1 on `--surface-2` — the PAINTED command-palette
placeholder seat, formerly carried knowingly sub-AA at 4.23 — clears AA, so
that carve-out retires too; the only remaining exclusion is faint on
`--surface-3` (4.02:1), a ground the ui does not paint faint ink on. The
faint < subtle ramp stays strict (Y 0.2308 vs 0.2833): the cure lifts, it
does not flatten. (3) `--accent-text` #e8fff0 → #84e8a0 — the near-white sat
1.069:1 from `--text` with a Viénot-deuteranopia CIE76 deltaE of 2.19: for a
deuteranope the accent ink WAS the body ink (WCAG 1.4.1's colour-only cue).
`#84e8a0` measures deltaE 24.43 against `--text` — past the new stated bar
of 20, pinned by `TokenContrastTest::`
`testAccentTextStaysSeparableFromBodyTextUnderDeuteranopia` — while holding
AA ≥4.5:1 on every ground (10.04:1 on the tightest, `--surface-3`). The
README's falsified "`--surface-3` carries no subtle text" claim is corrected
and the faint/subtle/accent-text rows re-documented. Shipped payload stays
32 tokens; `STATED_NOT_PINNED` re-measured from red.

### S-themes-23 — Status-vs-accent parity law; --warning re-ink (2026-12-10)

Finding phlix-themes-032 (owner ruling: cure the values). Jade's own N1
criterion is generalized into a new TokenContrastTest law,
testStatusInksStayDistinguishableFromTheAccentAndMeetAaOnTheirGrounds:
--success/--warning/--error must each clear --accent on BOTH axes (pair
>= 1.15:1, circular hue gap >= 15°) and reach AA >= 4.5:1 on all seven
grounds plus their composited status chips; --info is swept for
readability only (its 61.8-174° hue position cannot form the
equal-luminance same-hue collision; figures in the register). The
inherited midnight amber #e8a33d measured 1.014:1 against --accent
#50c878 — a luminance twin (red-first gate log). The theme now ships
--warning #e2911b with a paired --warning-bg rgba(226, 145, 27, 0.16):
hue held (35.8° to 35.6°), pulled darker to Y=0.3650 — 1.190:1 against
the accent, past the 1.165:1 margin-law target; AA 5.94-7.88 on the
grounds, 6.38/5.83 on the chip over --bg/--surface. Shipped payload
30 to 32 tokens; TOKEN_COUNTS re-pinned from measured red. The protected
--success overrides are untouched.

### S-themes-19 — Dead-alias law, README palette drift guard, lifecycle standard (2026-12-10)

Family test laws ported per S-themes-19. (1) Dead colour-alias law — shipped
payloads must never set the ten alias tokens no shipped SPA rule reads (S228
origin; the S-themes-11 re-census of 2026-12-02 at phlix-ui 14eb7ca8 split the
original thirteen into ten dead and three re-livened; finding phlix-themes-024).
Repos whose suites already carry an equivalent or broader law (sample's
thirteen-name list, obsidian-flame's exact-set alias pin) keep it. (2) A
README-to-payload palette drift guard now re-checks every table and bullet hex
citation in this README against providedThemes(), with theme-id and alias arms
and an anti-vacuity floor pin (finding phlix-themes-025). (3) Lifecycle
standard — subscribedEvents() is pinned with a strict empty-array comparison,
and the remaining always-true assertion sites were replaced with real
postconditions (zero-container-interaction doubles plus state pins). Test-only;
zero token-value moves (colour values are owner-gated).


## [1.0.0] — 2026-08-07 (`27a9b17`), tagged 2026-11-02

### Added
- Initial release: Jade theme plugin (`27a9b17`, 2026-08-07), built on the estate's
  reference `ui-theme` plugin shape (`ThemeSourceInterface`).
- The annotated `v1.0.0` tag was cut in the 2026-11-02 estate theme-tag wave,
  peeling to `0530727` (repo tip at tag time, 2026-10-30). The phlix-plugins catalog
  release entry tracks that tag; everything between `27a9b17` and the tag is
  recorded in the git log.

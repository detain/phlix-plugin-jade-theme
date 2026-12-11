# Changelog — phlix-plugin-jade-theme

Format: [Keep a Changelog](https://keepachangelog.com/en/1.1.0/); versions follow
Semantic Versioning. `plugin.json`'s `version` is the shipped marker. This file
was created on 2026-12-02 by the S-themes-12 theme-family convention step — the
sample theme is the reference holder of this history surface — so every later
change in this repo has a readable home beyond the git log.

## [Unreleased]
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

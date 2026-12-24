<?php

declare(strict_types=1);

namespace Phlix\Jade\Tests;

use Phlix\Jade\JadePlugin;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * Contrast contract law for the shipped token palette.
 *
 * This file is the unified family template [S-themes-08]: one canonical law
 * set instantiated identically across all eleven theme repos (with each
 * repo's own palette and review-lineage extras appended below). The former
 * "ported from the family reference" provenance cohort comments were untrue —
 * each file had in fact drifted into four faint-law generations and two ring
 * shapes — so the truth is stated instead: the templates below ARE the family
 * law, generated from the arctic-shape canonical body per the plan.
 *
 * The token contract assigns each role a WCAG floor, measured on the grounds
 * it is actually painted on:
 *
 *  - `--accent-text` is the accent color AS foreground text/icon — it must
 *    reach AA (>= 4.5:1) on every ground. The ink-on-fill role is
 *    `--text-on-accent`, pinned against `--accent`. It must also stay
 *    perceptually SEPARABLE from `--text`: luminance contrast alone cannot
 *    carry the difference (the retired #e8fff0 sat 1.069:1 from --text and
 *    2.19 deutan-simulated deltaE away — WCAG 1.4.1's colour-only cue in
 *    measured form), so the pair is bound by a deuteranopia CIE76 deltaE
 *    bar [S-themes-005].
 *  - `--text-subtle` carries form placeholders and hints (ui Input.vue
 *    `::placeholder`, Combobox, CommandPalette, labels/metadata) — body-text
 *    tier, so it must reach AA (>= 4.5:1) on every ground too. Since the
 *    [S-themes-005] cure it holds on all seven graded grounds unexcluded,
 *    --surface-3 included.
 *  - `--text-faint` is the dimmest hint/placeholder tier; it is AA-bound and
 *    asserted against the full graded+composited ground set, and it must stay
 *    strictly dimmer than `--text-subtle` or the tiers collapse into one.
 *    Where this palette's faint ink does not clear AA raw on a ground in the
 *    set, the pair is listed in STATED_NOT_PINNED below. Since the
 *    [S-themes-005] value cure every remaining row is a ground the ui does
 *    not paint that ink on: the formerly PAINTED command-palette placeholder
 *    pair (--text-faint on --surface-2, rendered by phlix-ui
 *    src/components/CommandPalette.vue) cleared AA when the faint ink was
 *    lifted, and its carve-out retired into positive law. Each exclusion
 *    pins its measured sub-floor ratio, so a future value lift that makes it
 *    pass REDDENS the exclusion test and forces the carve-out to be retired
 *    instead of silently kept.
 *  - The body ramp (`--text`, `--text-muted`) and the accent ramp used as
 *    foreground (`--accent`, `--accent-hover`, `--accent-active`) hold AA on
 *    every shipped ground — every ink the theme itself ships, asserted as
 *    luminance math rather than transcribed ratios.
 *  - `--accent-ring` is the sole desktop focus cue (the ui paints it as
 *    `box-shadow: 0 0 0 Npx var(--accent-ring)` after `outline: none`).
 *    Composited on every ground it is painted on, it must reach the 3:1 WCAG
 *    1.4.11 non-text minimum against its own ground; the full adjacency
 *    matrix below binds it against every adjacent ground.
 *
 * Boundary roles carry their own law [S-themes-22]. WCAG 1.4.11 asks 3:1
 * for UI-component boundaries, but phlix-ui src/tokens/contrast.test.ts
 * designates `--border*` decorative and grades no boundary ratio — this
 * twin carries the duty. Every sub-3:1 pair of `--border` /
 * `--border-strong` against the seven grounds is pinned MEASURED in
 * BOUNDARY_DEBT below: the hairline posture is stated debt, tripwired to
 * 0.02 like the text carve-outs above, so an owner-ruled value lift that
 * clears 3:1 REDDENS the debt law and retires the row into positive law
 * instead of letting the carve-out outlive its reason. Boundary pairs that
 * do clear 3:1 (a high-contrast variant's tiers, where the palette ships
 * one) bind as positive law through the same test. `--border-subtle` is
 * inner-separator decoration: excluded from the ratio law, pinned by the
 * luminance-ramp law (subtle < border < strong) so the tiers never
 * collapse into one another.
 *
 * The seven grounds are the raw elevation stack (--bg, --surface,
 * --surface-2, --surface-3), the two glass layers composited source-over the
 * page background (a raw token hex is not what the eye sees — the browser
 * composites `--surface-glass` and `--surface-glass-strong` over `--bg`), and
 * the input fill: `--surface` at 80% alpha composited over the page
 * background, the translucent auth/overlay control surface.
 *
 * Third authorities, named for reconciliation [S-themes-08]: the CSS-side
 * contract lives in phlix-tokens src/css/colors.css and the web-side twin of
 * these laws lives in phlix-ui src/tokens/contrast.test.ts — this file is the
 * PHP-side reconciliation twin; a law moved here should move there too.

 * Values are parsed from providedThemes() so the law follows the palette;
 * it is not a duplicated constant table. The WCAG 1.4.3 math is recomputed
 * here from the hexes themselves — no external fixture to drift.
 */
#[CoversClass(JadePlugin::class)]
final class TokenContrastTest extends TestCase
{
    /** WCAG 1.4.3 AA floor for normal-size text. */
    private const AA_TEXT_RATIO = 4.5;

    /** WCAG 1.4.11 floor for the focus-indicator boundary against its ground. */
    private const NON_TEXT_RATIO = 3.0;

    /** The ui paints the translucent input at this alpha over its backdrop. */
    private const INPUT_SURFACE_ALPHA = 0.8;

    /**
     * Stated separability bar between --accent-text and --text under the
     * Viénot deuteranopia simulation: CIE76 deltaE in Lab (D65) >= 20
     * [S-themes-005]. The retired #e8fff0 measured 2.19 against #e8f5ec —
     * to a deuteranope the accent ink WAS the body ink, so the "accent"
     * reading rested on hue alone; the shipped #84e8a0 measures 24.43.
     */
    private const ACCENT_TEXT_MIN_DEUTAN_DELTA_E = 20.0;

    /**
     * Raw shipped token counts per theme id — the payload census.
     *
     * @var array<string, int>
     */
    private const TOKEN_COUNTS = [
        'jade' => 32,
    ];

    /**
     * theme id => ground => ink => measured ratio. Every pair here is a
     * documented, pinned, DELIBERATE gap: the ink does not clear AA raw on
     * that ground at the shipped values, and every remaining row is a
     * ground the ui does not paint that ink on. The former painted rows
     * retired into positive law [S-themes-005]: the command-palette
     * placeholder pair (--text-faint on --surface-2, rendered by phlix-ui
     * src/components/CommandPalette.vue) and --text-subtle on --surface-3
     * both clear AA at the lifted values, so their carve-outs are gone and
     * the plain laws bind them.
     * testStatedNotPinnedExclusionsRemainBelowTheFloor reddens the moment
     * the arithmetic changes so the carve-out must be re-decided.
     *
     * @var array<string, array<string, array<string, float>>>
     */
    private const STATED_NOT_PINNED = [
        'jade' => [
            '--surface-3' => ['--text-faint' => 4.02],
        ],
    ];

    /** Inks swept against every ground by the body-ink law. */
    private const BODY_AND_ACCENT_INKS = ['--text', '--text-muted', '--accent', '--accent-hover', '--accent-active'];

    /**
     * Boundary roles swept against every ground by the boundary law.
     */
    private const BOUNDARY_ROLES = ['--border', '--border-strong'];

    /**
     * theme id => ground => boundary role => measured ratio. Every pair
     * here is the shipped hairline posture: a deliberate, documented gap
     * below the WCAG 1.4.11 non-text floor, pending the owner ruling on a
     * `--border-strong` lift [S-themes-22]. Rows are measured from the
     * shipped hexes and tripwired; a lift that clears 3:1 reddens the
     * boundary law and forces each row's retirement into positive law.
     *
     * @var array<string, array<string, array<string, float>>>
     */
    private const BOUNDARY_DEBT = [
        'jade' => [
            '--bg' => ['--border' => 1.40, '--border-strong' => 1.85],
            '--surface' => ['--border' => 1.32, '--border-strong' => 1.74],
            '--surface-2' => ['--border' => 1.21, '--border-strong' => 1.60],
            '--surface-3' => ['--border' => 1.06, '--border-strong' => 1.39],
            '--surface-glass on --bg' => ['--border' => 1.35, '--border-strong' => 1.78],
            '--surface-glass-strong on --bg' => ['--border' => 1.40, '--border-strong' => 1.85],
            'input fill on --bg' => ['--border' => 1.34, '--border-strong' => 1.76],
        ],
    ];


    #[Test]
    public function testTheShippedTokenCountsAreExactlyWhatThePayloadShips(): void
    {
        $raw = [];
        foreach ((new JadePlugin())->providedThemes() as $theme) {
            $id = $theme['id'] ?? null;
            $this->assertIsString($id);
            $tokens = $theme['tokens'] ?? null;
            $this->assertIsArray($tokens);
            $this->assertArrayHasKey($id, self::TOKEN_COUNTS);
            $this->assertCount(
                self::TOKEN_COUNTS[$id],
                $tokens,
                sprintf('Theme %s shipped a different raw token count', $id)
            );
            $raw[$id] = true;
        }

        $this->assertCount(count(self::TOKEN_COUNTS), $raw);
    }

    #[Test]
    public function testAccentTextMeetsAaAsForegroundOnEveryGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--accent-text'];
            foreach ($this->grounds($tokens) as $name => $ground) {
                $ratio = $this->contrastRatio($ink, $ground);
                $this->assertGreaterThanOrEqual(
                    self::AA_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --accent-text %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                        $id,
                        $ink,
                        $name,
                        $ground,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testAccentTextStaysSeparableFromBodyTextUnderDeuteranopia(): void
    {
        // [S-themes-005, findings themes-005/008/026] The pair contrast
        // between --accent-text and --text was 1.069:1 at the retired value
        // — no WCAG luminance floor can grade that gap, because the law is
        // not about readability against the ground but about the two inks
        // being DIFFERENT colours to colour-blind eyes (WCAG 1.4.1 forbids
        // colour as the only carrier of the accent-vs-body distinction).
        // The perceptual test: simulate Viénot/Brettel/Mollon (1999)
        // deuteranopia on both inks and require CIE76 deltaE >= the stated
        // bar. Red-first: the retired #e8fff0 measures 2.19 under this law.
        foreach ($this->themeTokens() as $id => $tokens) {
            $accentText = $tokens['--accent-text'];
            $bodyText = $tokens['--text'];
            $deltaE = $this->deuteranopiaDeltaE($accentText, $bodyText);
            $this->assertGreaterThanOrEqual(
                self::ACCENT_TEXT_MIN_DEUTAN_DELTA_E,
                $deltaE,
                sprintf(
                    'Theme %s: --accent-text %s vs --text %s is deltaE %.2f under deuteranopia'
                        . ' simulation — below the %.0f separability bar [S-themes-005]',
                    $id,
                    $accentText,
                    $bodyText,
                    $deltaE,
                    self::ACCENT_TEXT_MIN_DEUTAN_DELTA_E
                )
            );
        }
    }

    #[Test]
    public function testTextSubtleMeetsAaAsBodyTierOnEveryGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--text-subtle'];
            foreach ($this->grounds($tokens) as $name => $ground) {
                if ($this->isStatedNotPinned($id, $name, '--text-subtle')) {
                    continue;
                }

                $ratio = $this->contrastRatio($ink, $ground);
                $this->assertGreaterThanOrEqual(
                    self::AA_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --text-subtle %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                        $id,
                        $ink,
                        $name,
                        $ground,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testTextFaintMeetsAaOnEveryGradedAndCompositedGround(): void
    {
        // The unified faint law [S-themes-08]: hint/placeholder ink is
        // AA-bound against the full graded+composited ground set; skipped
        // rows sit in STATED_NOT_PINNED — never-painted grounds, or the
        // painted placeholder pair held knowingly sub-AA at frozen values.
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--text-faint'];
            foreach ($this->grounds($tokens) as $name => $ground) {
                if ($this->isStatedNotPinned($id, $name, '--text-faint')) {
                    continue;
                }

                $ratio = $this->contrastRatio($ink, $ground);
                $this->assertGreaterThanOrEqual(
                    self::AA_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --text-faint %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                        $id,
                        $ink,
                        $name,
                        $ground,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testTextFaintStaysStrictlyDimmerThanSubtleOnEveryGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            foreach ($this->grounds($tokens) as $name => $ground) {
                $faint = $this->contrastRatio($tokens['--text-faint'], $ground);
                $subtle = $this->contrastRatio($tokens['--text-subtle'], $ground);
                $this->assertLessThan(
                    $subtle,
                    $faint,
                    sprintf(
                        'Theme %s: --text-faint must stay strictly less prominent than --text-subtle on %s — the cure'
                            . ' must lift, not flatten',
                        $id,
                        $name
                    )
                );
            }
        }
    }

    #[Test]
    public function testTextOnAccentMeetsAaAsInkOnTheAccentFill(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ink = $tokens['--text-on-accent'];
            $fill = $tokens['--accent'];
            $ratio = $this->contrastRatio($ink, $fill);
            $this->assertGreaterThanOrEqual(
                self::AA_TEXT_RATIO,
                $ratio,
                sprintf(
                    'Theme %s: --text-on-accent %s on --accent fill %s is %.2f:1 — below the 4.5:1 AA floor',
                    $id,
                    $ink,
                    $fill,
                    $ratio
                )
            );
        }
    }

    #[Test]
    public function testBodyAndAccentInksMeetAaOnEveryGround(): void
    {
        // Completes the contrast law beyond the role-swap trio: every ink the
        // theme itself ships must clear AA text on every ground it is painted
        // on — the whole contrast table asserted as luminance math rather
        // than transcribed ratios. --text-faint's own AA law lives in the
        // dedicated faint test above: it is hint/placeholder ink the ui
        // paints, not a decorative tier.
        foreach ($this->themeTokens() as $id => $tokens) {
            foreach ($this->grounds($tokens) as $name => $ground) {
                foreach (self::BODY_AND_ACCENT_INKS as $inkKey) {
                    if ($this->isStatedNotPinned($id, $name, $inkKey)) {
                        continue;
                    }

                    $ink = $tokens[$inkKey];
                    $ratio = $this->contrastRatio($ink, $ground);
                    $this->assertGreaterThanOrEqual(
                        self::AA_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            'Theme %s: %s %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                            $id,
                            $inkKey,
                            $ink,
                            $name,
                            $ground,
                            $ratio
                        )
                    );
                }
            }
        }
    }

    #[Test]
    public function testStatedNotPinnedExclusionsRemainBelowTheFloor(): void
    {
        // Anti-vacuity guard [S-themes-08]: every carved-out pair must still
        // measure below the AA floor AND still match the documented ratio.
        // A value lift that would make the pair pass must go through this
        // test failing, forcing the exclusion to be deleted and the pair
        // bound as law — carve-outs cannot quietly outlive their reason.
        foreach (self::STATED_NOT_PINNED as $id => $byGround) {
            $tokens = $this->themeTokens()[$id];
            foreach ($byGround as $name => $byInk) {
                foreach ($byInk as $inkKey => $documentedRatio) {
                    $ground = $this->grounds($tokens)[$name];
                    $ratio = $this->contrastRatio($tokens[$inkKey], $ground);
                    $this->assertLessThan(
                        self::AA_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            'Theme %s: the stated-not-pinned exclusion %s on %s now measures'
                            . ' %.2f:1 — it clears AA, so bind it as law and delete the carve-out',
                            $id,
                            $inkKey,
                            $name,
                            $ratio
                        )
                    );
                    $this->assertEqualsWithDelta(
                        $documentedRatio,
                        $ratio,
                        0.02,
                        sprintf(
                            'Theme %s: the documented ratio for %s on %s drifted from %.2f',
                            $id,
                            $inkKey,
                            $name,
                            $documentedRatio
                        )
                    );
                }
            }
        }
    }

    #[Test]
    public function testAccentRingMeetsNonTextMinimumOnEveryPaintedGround(): void
    {
        foreach ($this->themeTokens() as $id => $tokens) {
            $ring = $this->parseRgba($tokens['--accent-ring']);
            foreach ($this->grounds($tokens) as $name => $ground) {
                $painted = $this->toHex($this->compositeOver($ring, $this->parseHex($ground)));
                $ratio = $this->contrastRatio($painted, $ground);
                $this->assertGreaterThanOrEqual(
                    self::NON_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        'Theme %s: --accent-ring %s painted on %s composites to %s — %.2f:1 against its ground is'
                            . ' below the 3:1 non-text floor',
                        $id,
                        $tokens['--accent-ring'],
                        $name,
                        $painted,
                        $ratio
                    )
                );
            }
        }
    }

    #[Test]
    public function testAccentRingMeetsNonTextMinimumUnderEveryAdjacency(): void
    {
        // The full adjacency matrix [S-themes-08]: the focus cue can be
        // painted on any ground while its neighbour is any other ground, so
        // every painted state must clear the 3:1 non-text floor against
        // every adjacent ground — composited, as painted.
        foreach ($this->themeTokens() as $id => $tokens) {
            $ring = $this->parseRgba($tokens['--accent-ring']);
            $rgb = [];
            foreach ($this->grounds($tokens) as $name => $hex) {
                $rgb[$name] = $this->parseHex($hex);
            }

            foreach ($rgb as $name => $ground) {
                $painted = $this->compositeOver($ring, $ground);
                foreach ($rgb as $adjacentName => $adjacent) {
                    $ratio = $this->contrastRatioRgb($painted, $adjacent);
                    $this->assertGreaterThanOrEqual(
                        self::NON_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            'Theme %s: --accent-ring %s painted on %s is %.2f:1 against adjacent %s — below the 3:1'
                                . ' non-text floor',
                            $id,
                            $tokens['--accent-ring'],
                            $name,
                            $ratio,
                            $adjacentName
                        )
                    );
                }
            }
        }
    }
    /** Minimum WCAG ratio separating --success from --accent (N1 law). */
    private const SUCCESS_ACCENT_MIN_RATIO = 1.15;

    /** Minimum HSL degrees separating --success from --accent (N1 law). */
    private const SUCCESS_ACCENT_MIN_HUE_DEG = 15.0;

    #[Test]
    public function testSuccessStaysDistinguishableFromTheAccentAndMeetsAaOnItsGrounds(): void
    {
        foreach ($this->themeTokens() as $tokens) {
            $success = $tokens['--success'];
            $accent = $tokens['--accent'];

            $pairRatio = $this->contrastRatio($success, $accent);
            $this->assertGreaterThanOrEqual(
                self::SUCCESS_ACCENT_MIN_RATIO,
                $pairRatio,
                sprintf(
                    '--success %s vs --accent %s is %.3f:1 — success status reads as an'
                    . ' accent chip below the %.2f:1 separation floor (accessibility review'
                    . ' N1: the inherited #61c073 was 1.062:1)',
                    $success,
                    $accent,
                    $pairRatio,
                    self::SUCCESS_ACCENT_MIN_RATIO
                )
            );

            $hueGap = abs($this->hue($success) - $this->hue($accent));
            $this->assertGreaterThanOrEqual(
                self::SUCCESS_ACCENT_MIN_HUE_DEG,
                $hueGap,
                sprintf(
                    '--success %s sits %.1f degrees from --accent %s — below the %.0f deg'
                    . ' hue separation floor; equal-luminance, same-hue lights are the N1'
                    . ' collision by construction',
                    $success,
                    $hueGap,
                    $accent,
                    self::SUCCESS_ACCENT_MIN_HUE_DEG
                )
            );

            foreach ($this->grounds($tokens) as $name => $ground) {
                $ratio = $this->contrastRatio($success, $ground);
                $this->assertGreaterThanOrEqual(
                    self::AA_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        '--success %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                        $success,
                        $name,
                        $ground,
                        $ratio
                    )
                );
            }

            // The success chip paints --success as ink on the translucent
            // --success-bg over the page and card grounds; the label must
            // clear AA in that real composited state, not just on raw ground.
            $chipAlpha = $this->parseRgba($tokens['--success-bg']);
            foreach (['--bg', '--surface'] as $under) {
                $chip = $this->toHex($this->compositeOver($chipAlpha, $this->parseHex($tokens[$under])));
                $ratio = $this->contrastRatio($success, $chip);
                $this->assertGreaterThanOrEqual(
                    self::AA_TEXT_RATIO,
                    $ratio,
                    sprintf(
                        '--success %s on the %s chip composited over %s (%s) is %.2f:1'
                        . ' — below the 4.5:1 AA floor',
                        $success,
                        $tokens['--success-bg'],
                        $under,
                        $chip,
                        $ratio
                    )
                );
            }
        }
    }

    /** Roles the N1 separation criteria sweep, per themes-032. */
    private const STATUS_SEPARATION_ROLES = ['--success', '--warning', '--error'];

    /** Roles the ground/chip AA sweep covers — all four status inks. */
    private const STATUS_READABILITY_ROLES = ['--success', '--warning', '--error', '--info'];

    /**
     * Midnight's status inks — the values a theme inherits when it ships no
     * override. Snapshot of phlix-tokens/src/css/colors.css, midnight block
     * (lines 201-204 as vendored 2026-12-10). Like the boundary twin's
     * STATED_NOT_PINNED carve-out this constant is stated-not-pinned: if the
     * base ever re-inks a role, this copy must be re-derived and the palette
     * re-decided — the law below fails loudly on inherited values it never
     * sanctioned, so the snapshot can never silently paper over drift.
     */
    private const INHERITED_MIDNIGHT_STATUS = [
        '--success' => '#61c073',
        '--warning' => '#e8a33d',
        '--error' => '#ef5e57',
        '--info' => '#5aa9d6',
    ];

    /** Midnight's status chip tints — same snapshot, same drift duty. */
    private const INHERITED_MIDNIGHT_STATUS_BG = [
        '--success-bg' => 'rgba(97, 192, 115, 0.16)',
        '--warning-bg' => 'rgba(232, 163, 61, 0.16)',
        '--error-bg' => 'rgba(239, 94, 87, 0.16)',
        '--info-bg' => 'rgba(90, 169, 214, 0.16)',
    ];

    /**
     * S-themes-23 (finding themes-032): the N1 collision law generalized from
     * --success to every status ink this theme's identity can collide with.
     *
     * The success fix proved the class: a status ink at near-equal luminance
     * AND near-equal hue of --accent reads as an accent chip. Jade's own
     * criterion — pair contrast >= 1.15 and hue separation >= 15 degrees, the
     * success exemplar passing at 1.168:1 / 21.3° — is applied to
     * --success/--warning/--error, the warm/green families the theme accent
     * rotates through. --info is exempt from the separation axes by measured
     * construction: its 201.8° sky hue sits 61.8° from even jade's green
     * accent and 158-174° from the warm accents of this theme family, so an
     * equal-luminance/same-hue collision is impossible; it is still swept for
     * ground/chip readability like every other role.
     *
     * Roles jade does not ship are checked against the inherited midnight
     * snapshot above, so the law binds the whole status ramp, not just the
     * overrides.
     */
    #[Test]
    public function testStatusInksStayDistinguishableFromTheAccentAndMeetAaOnTheirGrounds(): void
    {
        foreach ($this->themeTokens() as $tokens) {
            $accent = $tokens['--accent'];
            $accentHue = $this->hue($accent);

            foreach (self::STATUS_SEPARATION_ROLES as $role) {
                $ink = $tokens[$role] ?? self::INHERITED_MIDNIGHT_STATUS[$role];

                $pairRatio = $this->contrastRatio($ink, $accent);
                $this->assertGreaterThanOrEqual(
                    self::SUCCESS_ACCENT_MIN_RATIO,
                    $pairRatio,
                    sprintf(
                        '%s %s vs --accent %s is %.3f:1 — status reads as an accent chip'
                        . ' below the %.2f:1 separation floor (themes-032: the un-cured'
                        . ' #e8a33d sat at 1.014:1)',
                        $role,
                        $ink,
                        $accent,
                        $pairRatio,
                        self::SUCCESS_ACCENT_MIN_RATIO
                    )
                );

                $hueGap = $this->circularHueGap($this->hue($ink), $accentHue);
                $this->assertGreaterThanOrEqual(
                    self::SUCCESS_ACCENT_MIN_HUE_DEG,
                    $hueGap,
                    sprintf(
                        '%s %s sits %.1f degrees from --accent %s — below the %.0f deg hue'
                        . ' separation floor; the raw-difference law would inflate'
                        . ' wrap-around pairs, the circular gap cannot',
                        $role,
                        $ink,
                        $hueGap,
                        $accent,
                        self::SUCCESS_ACCENT_MIN_HUE_DEG
                    )
                );
            }

            foreach (self::STATUS_READABILITY_ROLES as $role) {
                $ink = $tokens[$role] ?? self::INHERITED_MIDNIGHT_STATUS[$role];

                foreach ($this->grounds($tokens) as $name => $ground) {
                    $ratio = $this->contrastRatio($ink, $ground);
                    $this->assertGreaterThanOrEqual(
                        self::AA_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            '%s %s on %s (%s) is %.2f:1 — below the 4.5:1 AA floor',
                            $role,
                            $ink,
                            $name,
                            $ground,
                            $ratio
                        )
                    );
                }

                $chipTint = $tokens[$role . '-bg'] ?? self::INHERITED_MIDNIGHT_STATUS_BG[$role . '-bg'];
                $chipAlpha = $this->parseRgba($chipTint);
                foreach (['--bg', '--surface'] as $under) {
                    $chip = $this->toHex($this->compositeOver($chipAlpha, $this->parseHex($tokens[$under])));
                    $ratio = $this->contrastRatio($ink, $chip);
                    $this->assertGreaterThanOrEqual(
                        self::AA_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            '%s %s on the %s chip composited over %s (%s) is %.2f:1'
                            . ' — below the 4.5:1 AA floor',
                            $role,
                            $ink,
                            $chipTint,
                            $under,
                            $chip,
                            $ratio
                        )
                    );
                }
            }
        }
    }

    /**
     * Shortest hue distance across the wheel: a raw difference inflates over
     * the 0/360 seam (350° vs 10° are 20° apart, not 340°), so separation
     * laws must measure circularly.
     *
     * @param float $first
     * @param float $second
     */
    private function circularHueGap(float $first, float $second): float
    {
        $raw = abs($first - $second);

        return min($raw, 360.0 - $raw);
    }

    /**
     * HSL hue in degrees of a #rrggbb hex — the perceptual partner to the
     * WCAG luminance math, used by the N1 separation law (contrast alone
     * cannot separate two same-hue lights of similar luminance).
     *
     * @param string $hex
     */
    private function hue(string $hex): float
    {
        [$r, $g, $b] = $this->parseHex($hex);
        $rn = $r / 255;
        $gn = $g / 255;
        $bn = $b / 255;
        $max = max($rn, $gn, $bn);
        $min = min($rn, $gn, $bn);
        $delta = $max - $min;
        if ($delta == 0.0) {
            return 0.0;
        }

        $hue = match (true) {
            $max === $rn => 60.0 * fmod((($gn - $bn) / $delta), 6.0),
            $max === $gn => 60.0 * ((($bn - $rn) / $delta) + 2.0),
            default => 60.0 * ((($rn - $gn) / $delta) + 4.0),
        };

        return $hue < 0.0 ? $hue + 360.0 : $hue;
    }

    #[Test]
    public function testBorderRolesMeetNonTextContrastUnlessStatedAsHairlineDebt(): void
    {
        // Boundary law [S-themes-22]: the 3:1 non-text floor either holds
        // or the pair is pinned as stated hairline debt. Both branches
        // assert, so the law cannot go vacuous if a palette re-ramps.
        foreach ($this->themeTokens() as $id => $tokens) {
            foreach ($this->grounds($tokens) as $name => $ground) {
                foreach (self::BOUNDARY_ROLES as $role) {
                    $ratio = $this->contrastRatio($tokens[$role], $ground);
                    $documented = self::BOUNDARY_DEBT[$id][$name][$role] ?? null;
                    if ($documented !== null) {
                        $this->assertLessThan(
                            self::NON_TEXT_RATIO,
                            $ratio,
                            sprintf(
                                'Theme %s: the stated hairline debt %s on %s now measures'
                                . ' %.2f:1 — it clears the 3:1 non-text floor, so delete the'
                                . ' BOUNDARY_DEBT row and let the positive law bind',
                                $id,
                                $role,
                                $name,
                                $ratio
                            )
                        );
                        $this->assertEqualsWithDelta(
                            $documented,
                            $ratio,
                            0.02,
                            sprintf(
                                'Theme %s: the documented hairline ratio for %s on %s drifted from %.2f',
                                $id,
                                $role,
                                $name,
                                $documented
                            )
                        );

                        continue;
                    }

                    $this->assertGreaterThanOrEqual(
                        self::NON_TEXT_RATIO,
                        $ratio,
                        sprintf(
                            'Theme %s: %s %s on %s (%s) is %.2f:1 — below '
                            . 'the 3:1 non-text floor and not stated as debt',
                            $id,
                            $role,
                            $tokens[$role],
                            $name,
                            $ground,
                            $ratio
                        )
                    );
                }
            }
        }
    }

    #[Test]
    public function testTheBorderTiersFormAStrictLuminanceRamp(): void
    {
        // Tier-collapse guard: a re-ramp that dims --border-strong below
        // --border, or --border below --border-subtle, silences the
        // emphasis scale, so the ORDER is law even while the ratios are
        // stated debt [S-themes-22].
        foreach ($this->themeTokens() as $id => $tokens) {
            $subtle = $this->relativeLuminance($this->parseHex($tokens['--border-subtle']));
            $border = $this->relativeLuminance($this->parseHex($tokens['--border']));
            $strong = $this->relativeLuminance($this->parseHex($tokens['--border-strong']));
            $this->assertLessThan(
                $border,
                $subtle,
                sprintf(
                    'Theme %s: --border-subtle %s is not dimmer than --border %s',
                    $id,
                    $tokens['--border-subtle'],
                    $tokens['--border']
                )
            );
            $this->assertLessThan(
                $strong,
                $border,
                sprintf(
                    'Theme %s: --border %s is not dimmer than --border-strong %s',
                    $id,
                    $tokens['--border'],
                    $tokens['--border-strong']
                )
            );
        }
    }

    #[Test]
    public function testColorBorderMirrorsTheBorderRole(): void
    {
        // The legacy --color-border alias must keep carrying the live
        // hairline hex, so any host still reading the old name gets the
        // exact value the boundary law grades [S-themes-22].
        foreach ($this->themeTokens() as $id => $tokens) {
            $this->assertSame(
                $tokens['--border'],
                $tokens['--color-border'],
                sprintf(
                    'Theme %s: --color-border %s no longer mirrors --border %s',
                    $id,
                    $tokens['--color-border'],
                    $tokens['--border']
                )
            );
        }
    }

    /**
     * Effective tokens per theme id: the raw payload with its in-payload
     * extends chain merged (later themes override their base).
     *
     * @return array<string, array<string, string>>
     */
    private function themeTokens(): array
    {
        $raw = [];
        $parents = [];
        foreach ((new JadePlugin())->providedThemes() as $theme) {
            $id = $theme['id'] ?? null;
            $this->assertIsString($id);
            $tokens = $theme['tokens'] ?? null;
            $this->assertIsArray($tokens);
            $clean = [];
            foreach ($tokens as $key => $value) {
                $this->assertIsString($key);
                $this->assertIsString($value);
                $clean[$key] = $value;
            }

            $raw[$id] = $clean;
            $extends = $theme['extends'] ?? null;
            if ($extends !== null) {
                $this->assertIsString($extends);
            }

            $parents[$id] = $extends;
        }

        $effective = [];
        foreach ($raw as $id => $tokens) {
            $parent = $parents[$id];
            if ($parent !== null && isset($raw[$parent])) {
                $tokens = array_merge($raw[$parent], $tokens);
            }

            $effective[$id] = $tokens;
        }

        return $effective;
    }

    /**
     * The seven grounds a token's ratio is measured against, as hex: the raw
     * elevation stack, both glass layers source-over the page background, and
     * the 80% input fill over the page background. Translucent layers are
     * composited exactly as the browser paints them.
     *
     * @param array<string, string> $tokens
     * @return array<string, string>
     */
    private function grounds(array $tokens): array
    {
        $bg = $this->parseHex($tokens['--bg']);
        $surface = $this->parseHex($tokens['--surface']);

        return [
            '--bg' => $tokens['--bg'],
            '--surface' => $tokens['--surface'],
            '--surface-2' => $tokens['--surface-2'],
            '--surface-3' => $tokens['--surface-3'],
            '--surface-glass on --bg' => $this->toHex(
                $this->compositeOver($this->parseRgba($tokens['--surface-glass']), $bg)
            ),
            '--surface-glass-strong on --bg' => $this->toHex(
                $this->compositeOver($this->parseRgba($tokens['--surface-glass-strong']), $bg)
            ),
            'input fill on --bg' => $this->toHex(
                $this->compositeOver([$surface[0], $surface[1], $surface[2], self::INPUT_SURFACE_ALPHA], $bg)
            ),
        ];
    }

    private function isStatedNotPinned(string $id, string $ground, string $inkKey): bool
    {
        return isset(self::STATED_NOT_PINNED[$id][$ground][$inkKey]);
    }

    /**
     * sRGB gamma-removal for one 0-255 channel — the same WCAG 1.4.3
     * transfer the luminance law applies, factored out for the colour-
     * simulation helpers below.
     *
     * @param int $channel
     */
    private function linearizeChannel(int $channel): float
    {
        $srgb = $channel / 255;

        return $srgb <= 0.04045 ? $srgb / 12.92 : (($srgb + 0.055) / 1.055) ** 2.4;
    }

    /**
     * CIE Lab (D65) coordinates of a #rrggbb hex as seen under the
     * Viénot/Brettel/Mollon (1999) deuteranopia simulation: linear sRGB,
     * the deutan confusion-coefficient matrix, XYZ, then the Lab
     * transform. [S-themes-005]
     *
     * @param string $hex
     * @return array{float, float, float}
     */
    private function deuteranopiaLab(string $hex): array
    {
        [$r, $g, $b] = array_map(
            fn (int $channel): float => $this->linearizeChannel($channel),
            $this->parseHex($hex)
        );

        $sim = [
            0.625 * $r + 0.7 * $g - 0.325 * $b,
            0.7 * $r + 0.3 * $g,
            0.3 * $g + 0.7 * $b,
        ];

        $xyz = [
            0.4124564 * $sim[0] + 0.3575761 * $sim[1] + 0.1804375 * $sim[2],
            0.2126729 * $sim[0] + 0.7151522 * $sim[1] + 0.0721750 * $sim[2],
            0.0193339 * $sim[0] + 0.1191920 * $sim[1] + 0.9503041 * $sim[2],
        ];

        $white = [0.95047, 1.0, 1.08883];
        $f = array_map(
            static function (float $t): float {
                return $t > 0.008856451679 ? $t ** (1 / 3) : $t / 0.12841854934 + 4 / 29;
            },
            [$xyz[0] / $white[0], $xyz[1] / $white[1], $xyz[2] / $white[2]]
        );

        return [116 * $f[1] - 16, 500 * ($f[0] - $f[1]), 200 * ($f[1] - $f[2])];
    }

    /**
     * CIE76 colour distance between two hexes as simulated for a
     * deuteranope — the metric the --accent-text/--text separability bar
     * is stated in [S-themes-005].
     *
     * @param string $hexA
     * @param string $hexB
     */
    private function deuteranopiaDeltaE(string $hexA, string $hexB): float
    {
        $labA = $this->deuteranopiaLab($hexA);
        $labB = $this->deuteranopiaLab($hexB);

        return sqrt(
            ($labA[0] - $labB[0]) ** 2 + ($labA[1] - $labB[1]) ** 2 + ($labA[2] - $labB[2]) ** 2
        );
    }

    /**
     * @param array{int, int, int} $rgb
     */
    private function relativeLuminance(array $rgb): float
    {
        $channels = [];
        foreach ($rgb as $channel) {
            $srgb = $channel / 255;
            $channels[] = $srgb <= 0.04045
                ? $srgb / 12.92
                : ((($srgb + 0.055) / 1.055) ** 2.4);
        }

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }

    private function contrastRatio(string $hexA, string $hexB): float
    {
        return $this->contrastRatioRgb($this->parseHex($hexA), $this->parseHex($hexB));
    }

    /**
     * @param array{int, int, int} $rgbA
     * @param array{int, int, int} $rgbB
     */
    private function contrastRatioRgb(array $rgbA, array $rgbB): float
    {
        $luminanceA = $this->relativeLuminance($rgbA);
        $luminanceB = $this->relativeLuminance($rgbB);
        $brighter = max($luminanceA, $luminanceB);
        $darker = min($luminanceA, $luminanceB);

        return ($brighter + 0.05) / ($darker + 0.05);
    }

    /**
     * source-over composite of an rgba layer onto an opaque ground.
     *
     * @param array{int, int, int, float} $rgba
     * @param array{int, int, int} $ground
     * @return array{int, int, int}
     */
    private function compositeOver(array $rgba, array $ground): array
    {
        $out = [];
        for ($i = 0; $i < 3; $i++) {
            $out[] = (int) round($rgba[3] * $rgba[$i] + (1 - $rgba[3]) * $ground[$i]);
        }

        /** @var array{int, int, int} $out */
        return $out;
    }

    /**
     * @return array{int, int, int, float}
     */
    private function parseRgba(string $value): array
    {
        $matches = [];
        if (preg_match('/^rgba\((\d{1,3}), (\d{1,3}), (\d{1,3}), (0?\.\d+|1|0)\)$/', $value, $matches) !== 1) {
            throw new RuntimeException("Contrast law expects literal rgba(r, g, b, a), got '$value'");
        }

        return [(int) $matches[1], (int) $matches[2], (int) $matches[3], (float) $matches[4]];
    }

    /**
     * @param array{int, int, int} $rgb
     */
    private function toHex(array $rgb): string
    {
        return sprintf('#%02x%02x%02x', $rgb[0], $rgb[1], $rgb[2]);
    }

    /**
     * @return array{int, int, int}
     */
    private function parseHex(string $hex): array
    {
        $matches = [];
        if (preg_match('/^#([0-9a-fA-F]{2})([0-9a-fA-F]{2})([0-9a-fA-F]{2})$/', $hex, $matches) !== 1) {
            throw new RuntimeException("Contrast law expects literal #rrggbb, got '$hex'");
        }

        return [(int) hexdec($matches[1]), (int) hexdec($matches[2]), (int) hexdec($matches[3])];
    }
}

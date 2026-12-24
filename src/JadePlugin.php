<?php

/**
 * Phlix Jade theme plugin: an emerald ui-theme provider.
 *
 * @copyright 2026 Joe Huss <detain@interserver.net>
 * @license   MIT
 */

declare(strict_types=1);

namespace Phlix\Jade;

use Phlix\Shared\Plugin\LifecycleInterface;
use Phlix\Theming\ThemeSourceInterface;
use Psr\Container\ContainerInterface;

/**
 * Phlix **Jade** theme plugin.
 *
 * A deep emerald palette with luminous jade accent tones. The theme extends
 * the built-in `midnight` base and layers a broad token override — 32 keys
 * across the accent ramp, status colors, surfaces, text tiers, borders,
 * atmosphere, and the legacy `--color-*` aliases — to achieve its distinctive
 * jewel-green appearance; among status colors `--success`/`--success-bg` and
 * `--warning`/`--warning-bg` are re-inked off their midnight originals to
 * clear jade's own N1 status-vs-accent separation floors (themes-032), while
 * the error/info roles stay inherited from midnight.
 *
 * @package Phlix\Jade
 * @since 1.0.0
 */
final class JadePlugin implements LifecycleInterface, ThemeSourceInterface
{
    /**
     * Canonical provenance key for this source.
     *
     * The host keys the registry's provenance map on this, so re-enabling
     * REPLACES this plugin's themes instead of duplicating them, and disabling
     * removes exactly this id. Keep it constant across versions.
     */
    public const SOURCE_NAME = 'jade';

    /**
     * Nothing to do — the host registers the theme off the `instanceof`.
     *
     * @param ContainerInterface $container The host container (unused).
     */
    public function onEnable(ContainerInterface $container): void
    {
    }

    /**
     * Nothing to do — the host deregisters this source by name on disable.
     */
    public function onDisable(): void
    {
    }

    /**
     * A theme plugin subscribes to no events.
     *
     * @return array<class-string, string|callable> Always empty.
     */
    public function subscribedEvents(): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function themeSourceName(): string
    {
        return self::SOURCE_NAME;
    }

    /**
     * @inheritDoc
     *
     * @return list<array<array-key, mixed>>
     */
    public function providedThemes(): array
    {
        return [
            [
                'id' => 'jade',
                'name' => 'Jade',
                'dark' => true,
                'extends' => 'midnight',
                'tokens' => [
                    // Accent ramp — jade green tones. NOTE the two ink roles
                    // are opposites: --accent-text is the accent as FOREGROUND
                    // text on the surface stack (AA-pinned by
                    // tests/TokenContrastTest.php); --text-on-accent is the
                    // dark ink drawn ON --accent fills. Not interchangeable.
                    // --accent-text cure [S-themes-005]: the retired near-
                    // white #e8fff0 sat 1.069:1 from --text #e8f5ec with a
                    // deuteranopia-simulated CIE76 deltaE of 2.19 — for a
                    // deuteranope the accent ink WAS the body ink, so the
                    // "accent" reading rested on hue alone (WCAG 1.4.1).
                    // #84e8a0 is jade green as ink: deltaE 24.43 from --text
                    // under the Viénot deutan simulation (stated bar >= 20,
                    // pinned by TokenContrastTest::
                    // testAccentTextStaysSeparableFromBodyTextUnderDeuteranopia)
                    // while holding AA >= 4.5:1 on every graded ground —
                    // 10.04:1 on the tightest (--surface-3), 18.99:1 on --bg.
                    '--accent' => '#50c878',
                    '--accent-hover' => '#6ee89a',
                    '--accent-active' => '#3da85e',
                    '--accent-soft' => 'rgba(80, 200, 120, 0.15)',
                    '--accent-ring' => 'rgba(110, 232, 154, 0.55)',
                    '--accent-text' => '#84e8a0',

                    // Semantic status colors. The inherited midnight
                    // --success (#61c073, phlix-tokens src/css/colors.css,
                    // Midnight block) collided with jade's green identity:
                    // WCAG 1.4.3 relative luminance Y(#61c073)=0.4148 vs
                    // Y(--accent #50c878)=0.4437 — a 1.062:1 pair with only
                    // 8.6° of HSL hue separation (131.4° vs 140.0°), i.e. a
                    // success badge read as an accent chip (accessibility
                    // review N1, 1.062:1). The base pattern ("let midnight
                    // provide status colors") is safe under the amber
                    // identity it was tuned for; under a green accent the
                    // override is the theme's job. #2fb98e keeps success
                    // green (semantics intact) but pulls it cooler and
                    // darker, measured against --accent (the pair that
                    // collided): Y=0.3726 (ΔY −0.071 vs --accent), hue
                    // 161.3° (Δ21.3° from --accent's 140.0°, toward teal),
                    // pair contrast with --accent 1.168:1. (Against the
                    // inherited #61c073 it sits ΔY −0.042 and Δ29.9° hue.)
                    // It reaches AA >= 4.5:1 on every ground it paints:
                    //   on --bg 8.03, --surface 7.54, --surface-2 6.92,
                    //   --surface-3 6.05; success text over its own
                    //   --success-bg chip (0.16 alpha): 6.45 on --bg,
                    //   5.88 on --surface. Pinned by
                    // TokenContrastTest::testSuccessStaysDistinguishableFromTheAccentAndMeetsAaOnItsGrounds
                    // — the math is the same WCAG sRGB linearization the
                    // test recomputes.
                    '--success' => '#2fb98e',
                    // Chip tint for the same role, re-hued to match — the
                    // base rgba(97, 192, 115, 0.16) would sit warm while
                    // the text over it reads cool.
                    '--success-bg' => 'rgba(47, 185, 142, 0.16)',

                    // The same N1 collision class, second witness (themes-032):
                    // the inherited --warning #e8a33d sat at Y=0.4369 against
                    // Y(--accent #50c878)=0.4437 — a 1.014:1 pair, the tightest
                    // luminance twin in the status ramp (the hue axis was never
                    // its problem: 104.2° apart). Amber is jade's third warm
                    // neighbour, so the role is re-inked inside its own hue
                    // family: #e2911b holds the amber hue (35.6° vs 35.8°) and
                    // pulls darker, exactly the success move — Y=0.3650
                    // (ΔY −0.072), pair contrast with --accent 1.190:1, past the
                    // 1.165:1 margin-law target (floor + 10% of the closed
                    // delta). AA >= 4.5 on every ground:
                    //   on --bg 7.88, --surface 7.41, --surface-2 6.80,
                    //   --surface-3 5.94; over its own --warning-bg chip
                    //   (0.16 alpha): 6.38 on --bg, 5.83 on --surface. Pinned
                    // by TokenContrastTest::testStatusInksStayDistinguishable-
                    // FromTheAccentAndMeetAaOnTheirGrounds [S-themes-23].
                    '--warning' => '#e2911b',
                    // Chip tint re-hued to match its ink, the success pair's
                    // convention — the inherited rgba(232, 163, 61, 0.16) would
                    // sit lighter and warmer than the text it carries.
                    '--warning-bg' => 'rgba(226, 145, 27, 0.16)',

                    // Background + elevation stack.
                    '--bg' => '#050a07',
                    '--surface' => '#0a1410',
                    '--surface-2' => '#101e18',
                    '--surface-3' => '#192a24',
                    '--surface-glass' => 'rgba(10, 20, 16, 0.65)',
                    '--surface-glass-strong' => 'rgba(5, 10, 7, 0.82)',

                    // Text ramp. Cure [S-themes-005]: --text-subtle was
                    // #708a7c, 4.02:1 on --surface-3 — below the 4.5:1 AA
                    // floor on the highest-elevation ground, carved out as
                    // stated-not-pinned instead of fixed. #7d978a measures
                    // 4.77:1 on --surface-3 and >= 5.95:1 on every other
                    // graded ground. --text-faint inherits the retired
                    // subtle hex #708a7c: 4.60:1 on --surface-2 — the
                    // painted command-palette placeholder seat (phlix-ui
                    // src/components/CommandPalette.vue), formerly a
                    // knowingly sub-AA exclusion at 4.23 — and it stays
                    // strictly dimmer than the new subtle on every ground
                    // (Y 0.2308 vs 0.2833), so the faint < subtle ramp is
                    // lifted, not flattened. Faint's only sub-AA pair left
                    // is --surface-3 (4.02:1), a ground the ui does not
                    // paint faint ink on — the sole remaining
                    // STATED_NOT_PINNED row.
                    '--text' => '#e8f5ec',
                    '--text-muted' => '#9ab8a8',
                    '--text-subtle' => '#7d978a',
                    '--text-faint' => '#708a7c',
                    '--text-on-accent' => '#050a07',

                    // Borders — jade-tinted hairlines; boundary law carried by the
                    // contrast twin tests/TokenContrastTest.php [S-themes-22].
                    // Measured on the seven graded grounds, --border sits
                    // 1.06..1.40:1 and --border-strong 1.39..1.85:1 — below WCAG 1.4.11's
                    // 3:1 non-text floor on every ground. phlix-ui paints the
                    // tiers as elevation seams (var(--border) rules,
                    // var(--border-strong) card and menu outlines) while its
                    // src/tokens/contrast.test.ts designates --border* as
                    // decoration; this palette keeps the hairline posture, the
                    // ramp stays strict (subtle < border < strong), and every
                    // sub-floor pair is stated as BOUNDARY_DEBT in the twin —
                    // an owner-gated 3:1 lift of --border-strong reddens that
                    // debt law into positive law the moment it lands.
                    '--border' => '#1e2e28',
                    '--border-subtle' => '#141e1a',
                    '--border-strong' => '#2d4238',

                    // Atmosphere.
                    '--grain-opacity' => '0.035',
                    '--vignette' => 'rgba(0, 0, 0, 0.55)',
                    '--ambient' => 'rgba(80, 200, 120, 0.12)',

                    // Legacy `--color-*` aliases — five of the names the shipped
                    // SPA reads, NOT the full set it reads: it also reads other
                    // aliases phlix-tokens colors.css declares (e.g.
                    // --color-text-secondary, --color-primary, the status
                    // aliases), which this manifest leaves inherited through
                    // `extends: midnight`, plus a few names (e.g. --color-muted,
                    // --color-fg, --color-accent) that no theme block declares
                    // at all — a phlix-ui/phlix-tokens gap, not one a theme
                    // manifest can close. colors.css declares each of the five
                    // below as `var(--modern-token)` inside every theme block,
                    // so they would in principle follow the overrides above
                    // through the cascade; they are set explicitly anyway
                    // because that is one fewer cascade assumption between a
                    // plugin author and a correct render.
                    '--color-bg' => '#050a07',
                    '--color-surface' => '#0a1410',
                    '--color-text' => '#e8f5ec',
                    '--color-text-muted' => '#9ab8a8',
                    '--color-border' => '#1e2e28',
                ],
            ],
        ];
    }
}

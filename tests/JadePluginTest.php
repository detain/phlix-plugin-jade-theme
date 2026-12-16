<?php

declare(strict_types=1);

namespace Phlix\Jade\Tests;

use Phlix\Jade\JadePlugin;
use Phlix\Shared\Plugin\LifecycleInterface;
use Phlix\Theming\ThemeSourceInterface;
use PHPUnit\Framework\TestCase;

final class JadePluginTest extends TestCase
{
    /**
     * One rgb()/rgba() color channel: an integer 0-255 (no leading zeros),
     * with optional surrounding whitespace.
     */
    private const CHANNEL = '\s*(?:25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)\s*';

    /**
     * Value-shape law: every shipped token
     * value must be exactly one of —
     *  - a hex color: 3, 4, 6 or 8 digits after '#';
     *  - a functional rgb() color: three integer 0-255 components;
     *  - a functional rgba() color: three integer 0-255 components plus an
     *    alpha of 0, 1, or a decimal below 1 ("0.x" or ".x");
     *  - a bare unitless number (the grain knob, e.g. "0.035").
     * A typo'd '#50c87' (5 hex digits), an 'rgb(80, 200' with missing
     * arity, or an out-of-range 'rgb(256, 0, 0)' must redden this test, not
     * sail green. The 0-255 bound is enforced by self::CHANNEL, not merely
     * claimed here.
     */
    private const TOKEN_VALUE_SHAPE = '/^(?:#[0-9a-f]{3}|#[0-9a-f]{4}|#[0-9a-f]{6}|#[0-9a-f]{8}'
        . '|rgb\(' . self::CHANNEL . ',' . self::CHANNEL . ',' . self::CHANNEL . '\)'
        . '|rgba\(' . self::CHANNEL . ',' . self::CHANNEL . ',' . self::CHANNEL
        . ',\s*(?:0?\.\d+|0|1)\s*\)'
        . '|\d*\.?\d+)$/i';

    private JadePlugin $plugin;

    protected function setUp(): void
    {
        $this->plugin = new JadePlugin();
    }

    public function testImplementsLifecycleInterface(): void
    {
        $this->assertInstanceOf(LifecycleInterface::class, $this->plugin);
    }

    public function testImplementsThemeSourceInterface(): void
    {
        $this->assertInstanceOf(ThemeSourceInterface::class, $this->plugin);
    }

    public function testThemeSourceNameReturnsCorrectValue(): void
    {
        $this->assertSame('jade', $this->plugin->themeSourceName());
    }

    public function testProvidedThemesReturnsExpectedStructure(): void
    {
        $themes = $this->plugin->providedThemes();

        $this->assertIsArray($themes);
        $this->assertCount(1, $themes);

        $theme = $themes[0];
        $this->assertArrayHasKey('id', $theme);
        $this->assertArrayHasKey('name', $theme);
        $this->assertArrayHasKey('dark', $theme);
        $this->assertArrayHasKey('extends', $theme);
        $this->assertArrayHasKey('tokens', $theme);

        $this->assertSame('jade', $theme['id']);
        $this->assertSame('Jade', $theme['name']);
        $this->assertTrue($theme['dark']);
        $this->assertSame('midnight', $theme['extends']);
    }

    public function testAllTokensAreValidCssValues(): void
    {
        $themes = $this->plugin->providedThemes();
        $tokens = $themes[0]['tokens'];

        $this->assertIsArray($tokens);

        foreach ($tokens as $tokenName => $tokenValue) {
            $this->assertIsString($tokenName, "Token name must be string");
            $this->assertIsString($tokenValue, "Token value must be string");

            // Token names must start with '--'
            $this->assertStringStartsWith('--', $tokenName, "Token name must start with '--");

            // Token values must NOT contain var() references (self-referential)
            $this->assertStringNotContainsString('var(', $tokenValue, "Token value must not contain var() references");

            // ...and must be a real CSS value shape (hex | rgb() | rgba() | number)
            $this->assertMatchesRegularExpression(
                self::TOKEN_VALUE_SHAPE,
                $tokenValue,
                "Token '$tokenName' value '$tokenValue' is not a valid CSS value shape"
            );
        }
    }

    /**
     * The shape law itself must hold at its edges — a guard that accepts
     * everything proves nothing about the shipped tokens.
     */
    public function testTokenValueShapeAcceptsTheLawAndRejectsItsNearMisses(): void
    {
        $accepted = [
            '#50c878', '#fff', '#ffff', '#50c878ff', '0.035', '.5',
            'rgb(0, 0, 0)', 'rgb(255, 255, 255)', 'rgb(199, 249, 250)',
            'rgba(80, 200, 120, 0.15)', 'rgba(255,255,255,1)', 'rgba(0, 0, 0, .5)', 'rgba(9, 99, 199, 0)',
        ];
        $rejected = [
            '#50c87', '#50c8781', 'rgb(80, 200', 'rgb(256, 0, 0)', 'rgb(0, 300, 0)', 'rgb(0, 0, 999)',
            'rgba(80, 200, 120)', 'rgba(260, 200, 120, 0.15)', 'rgba(80, 200, 120, 1.5)',
            'rgb(-1, 0, 0)', 'rgb(1000, 0, 0)', 'red',
        ];

        foreach ($accepted as $value) {
            $this->assertMatchesRegularExpression(
                self::TOKEN_VALUE_SHAPE,
                $value,
                "'{$value}' must pass the shape law"
            );
        }

        foreach ($rejected as $value) {
            $this->assertDoesNotMatchRegularExpression(
                self::TOKEN_VALUE_SHAPE,
                $value,
                "'{$value}' must fail the shape law"
            );
        }
    }

    public function testOnEnableDoesNotThrow(): void
    {
        // [S-themes-19, finding phlix-themes-027] The former body ended in an
        // always-true assertion, a tautology that can never fail. The real
        // contract replaces it: enabling is a cold no-op that must not touch
        // the container at all, and the declared event map stays exactly [].
        $container = $this->createMock(\Psr\Container\ContainerInterface::class);
        $container->expects(self::never())->method('get');
        $container->expects(self::never())->method('has');

        $this->plugin->onEnable($container);

        $this->assertSame([], $this->plugin->subscribedEvents());
    }

    public function testOnDisableDoesNotThrow(): void
    {
        // Same law as onEnable: zero container interaction, and disable
        // leaves the empty event map exactly intact.
        $container = $this->createMock(\Psr\Container\ContainerInterface::class);
        $container->expects(self::never())->method('get');
        $container->expects(self::never())->method('has');

        $this->plugin->onEnable($container);
        $this->plugin->onDisable();

        $this->assertSame([], $this->plugin->subscribedEvents());
    }

    public function testSubscribedEventsReturnsEmptyArray(): void
    {
        $events = $this->plugin->subscribedEvents();
        $this->assertIsArray($events);
        $this->assertSame([], $events);
    }

    /**
     * [S-themes-19, finding phlix-themes-024] The ten `--color-*` aliases with
     * zero `var()` consumers in the shipped SPA, per the 2026-12-02 re-census
     * at phlix-ui `14eb7ca8` that split the S228 thirteen into ten dead and
     * three re-livened names. The live trio — `--color-primary`,
     * `--color-text-secondary` and `--color-error-bg` — gained consumers and is
     * deliberately NOT listed; ported from the sample reference law
     * (SampleThemePluginTest::DEAD_ALIASES). Setting a dead alias is a no-op
     * that only inflates the payload, so it stays forbidden here.
     *
     * @var list<string>
     */
    private const DEAD_ALIASES = [
        '--color-primary-hover',
        '--color-primary-active',
        '--color-text-subtle',
        '--color-surface-hover',
        '--color-surface-elevated',
        '--color-surface-active',
        '--color-border-subtle',
        '--color-success-bg',
        '--color-warning-bg',
        '--color-info-bg',
    ];

    /**
     * Ported family law [S-themes-19, finding phlix-themes-024]: no theme in
     * this payload may set a dead alias token.
     */
    public function testNoThemeSetsADeadColorAliasToken(): void
    {
        foreach ($this->plugin->providedThemes() as $payload) {
            $id = self::payloadString($payload['id'] ?? '?');
            $tokens = (array) ($payload['tokens'] ?? []);

            foreach (self::DEAD_ALIASES as $dead) {
                $this->assertArrayNotHasKey(
                    $dead,
                    $tokens,
                    "Theme {$id} sets {$dead}, which no shipped SPA rule reads."
                );
            }
        }
    }


    /**
     * [S-themes-19, finding phlix-themes-025] README <-> providedThemes()
     * drift guard: the README palette is the user-facing colour contract, so
     * every colour it documents must exist in a shipped payload. Table rows
     * pairing a backticked `--token` cell with a backticked colour are bound
     * to that token (PAIR law); label-form rows bind their first lone-colour
     * cell to ANY payload value (MEMBERSHIP law); token-led bullets and
     * `--...` prose lines pair each token with its first following colour,
     * and a colour leading a token-free line is membership-checked (the rest
     * of such a line is scoping prose and never parsed). Every other column
     * is documentation prose and deliberately untouched. Each shipped theme
     * id and every `--color-*` token name must appear in the README text.
     * The count floors are the coverage measured 2026-12-10: additions to
     * the palette tables stay free, deletions go loud.
     */
    public function testTheReadmePaletteMatchesTheShippedPayload(): void
    {
        $path = __DIR__ . '/../README.md';
        $this->assertFileExists($path);
        $readme = (string) file_get_contents($path);

        $tokenValues = [];
        $allValues = [];
        foreach ($this->plugin->providedThemes() as $payload) {
            $id = self::payloadString($payload['id'] ?? '?');
            $this->assertStringContainsString(
                $id,
                $readme,
                "Theme id {$id} is not named in the README."
            );
            foreach ((array) ($payload['tokens'] ?? []) as $key => $value) {
                $token = strtolower((string) $key);
                $colour = strtolower(self::payloadString($value));
                $tokenValues[$token][$colour] = true;
                $allValues[$colour] = true;
            }
        }

        $colourPattern = '(?:#[0-9a-fA-F]{3,8}|rgba\([0-9.,\s]*\)'
            . '|hsla\([0-9.,%\s]*\)|[01]\.\d+)';
        $failures = [];
        $pairs = 0;
        $memberships = 0;

        $scanInline = static function (string $line) use (
            &$pairs,
            &$memberships,
            &$failures,
            $colourPattern,
            $tokenValues,
            $allValues
        ): void {
            $cellPattern = '/`(--[a-z0-9-]+)`|`(' . $colourPattern . ')`/';
            if (preg_match_all($cellPattern, $line, $cells, PREG_SET_ORDER) < 1) {
                return;
            }

            $pending = null;
            $sawToken = false;
            foreach ($cells as $cell) {
                if (($cell[1] ?? '') !== '') {
                    $pending = strtolower($cell[1]);
                    $sawToken = true;
                } elseif (($cell[2] ?? '') !== '') {
                    $value = strtolower($cell[2]);
                    if ($pending !== null) {
                        if (!isset($tokenValues[$pending][$value])) {
                            $failures[] = "line pairs {$pending} with {$value},"
                                . ' which no shipped payload sets for it';
                        }
                        ++$pairs;
                        $pending = null;
                    } elseif (!$sawToken) {
                        if (!isset($allValues[$value])) {
                            $failures[] = "line documents {$value},"
                                . ' which no shipped payload sets';
                        }
                        ++$memberships;
                        return;
                    }
                }
            }
        };

        foreach (explode("\n", $readme) as $line) {
            $trimmed = trim($line);
            if (str_starts_with($trimmed, '|')) {
                $cells = array_map('trim', explode('|', $trimmed));
                $cellCount = count($cells);
                $paired = false;
                for ($i = 0; $i + 1 < $cellCount; ++$i) {
                    $tokenPattern = '/^`--[a-z0-9-]+`$/';
                    $valuePattern = '/`(' . $colourPattern . ')`/';
                    if (
                        preg_match($tokenPattern, $cells[$i]) === 1
                        && preg_match($valuePattern, $cells[$i + 1], $hit) === 1
                    ) {
                        $token = strtolower(trim($cells[$i], '`'));
                        $value = strtolower($hit[1]);
                        if (!isset($tokenValues[$token][$value])) {
                            $failures[] = "table row pairs {$token} with {$value},"
                                . ' which no shipped payload sets for it';
                        }
                        ++$pairs;
                        $paired = true;
                        break;
                    }
                }
                if (!$paired) {
                    for ($i = 1; $i < $cellCount; ++$i) {
                        $lonePattern = '/^`(' . $colourPattern . ')`$/';
                        if (preg_match($lonePattern, $cells[$i], $hit) === 1) {
                            $value = strtolower($hit[1]);
                            if (!isset($allValues[$value])) {
                                $failures[] = "table row documents {$value},"
                                    . ' which no shipped payload sets';
                            }
                            ++$memberships;
                            break;
                        }
                    }
                }
            } elseif (
                str_starts_with($trimmed, '- ')
                || str_starts_with($trimmed, '* ')
                || str_starts_with($trimmed, '`--')
            ) {
                $scanInline($trimmed);
            }
        }

        foreach (array_keys($tokenValues) as $token) {
            if (str_starts_with($token, '--color-')) {
                $this->assertStringContainsString(
                    $token,
                    $readme,
                    "Shipped alias token {$token} is not named in the README."
                );
            }
        }

        $this->assertSame(
            [],
            $failures,
            "README palette drifted from providedThemes():\n  - "
                . implode("\n  - ", $failures)
        );

        $this->assertGreaterThanOrEqual(
            8,
            $pairs,
            'README paired-value coverage fell below the measured floor'
                . ' (8): silently dropping palette rows is what this'
                . ' guard exists to catch.'
        );
        $this->assertGreaterThanOrEqual(
            25,
            $memberships,
            'README membership coverage fell below the measured floor'
                . ' (25): silently dropping palette values is what this'
                . ' guard exists to catch.'
        );
    }

    /**
     * Type-safe scalar stringifier for payload-derived assertion context.
     *
     * PHPStan 2.4.0 (carried by the 2026-12-16 "updated libs" lock bump)
     * convicts `(string)` casts on mixed (cast.string). The theme payloads
     * carry literal strings, so a non-scalar here can only mean payload
     * drift - reported by type name instead of crashing the cast. Replaces
     * the three mixed casts the 2026-12-16 cast probe convicted on this
     * repo's tests/ — a path phpstan.neon currently excludes from
     * analysis (latent, not CI-red; cured so a future scope widening
     * cannot re-freshen the debt).
     */
    private static function payloadString(mixed $value): string
    {
        if (is_string($value)) {
            return $value;
        }

        return is_scalar($value) ? (string) $value : get_debug_type($value);
    }
}

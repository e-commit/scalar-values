<?php

declare(strict_types=1);

/*
 * This file is part of the scalar-values package.
 *
 * (c) E-commit <contact@e-commit.fr>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Ecommit\ScalarValues\Tests;

use Ecommit\ScalarValues\ScalarValues;
use Ecommit\ScalarValues\Tests\Fixtures\StringBackedEnum;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ScalarValuesTest extends TestCase
{
    /**
     * @param mixed[] $input
     */
    #[DataProvider('getTestContainsOnlyScalarValuesProvider')]
    public function testContainsOnlyScalarValues(array $input, bool $expected): void
    {
        $this->assertSame(
            $expected,
            ScalarValues::containsOnlyScalarValues($input)
        );
    }

    /**
     * @return array<array{mixed[], bool}>
     */
    public static function getTestContainsOnlyScalarValuesProvider(): array
    {
        // Column 1: Input
        // Column 2: Expected result

        return [
            [[], true],
            [['value1', null, 'value3'], false],
            [['value1', '', 'value3'], true],
            [['value1', true, 'value3'], true],
            [['value1', new \stdClass(), 'value3'], false],
            [['value1', [], 'value3'], false],
            [['value1', ['value2'], 'value3'], false],
            [['value1', [1], 'value3'], false],
            [['value1', 1, 'value3'], true],
            [['value1', 'value2', 'value3'], true],
            // String keys
            [['a' => 1, 'b' => 'x'], true],
            [['a' => 1, 'b' => null, 'c' => 'x'], false],
            // Non-consecutive integer keys
            [[3 => 'value1', 7 => 1], true],
            [[3 => 'value1', 5 => null, 7 => 1], false],
            // Falsy scalar values
            [[false, 0, '0', 0.0], true],
            // Floats
            [[1.5, \INF, \NAN], true],
            // Non-scalar values
            [['value1', StringBackedEnum::Active, 'value3'], false],
            [['value1', static fn (): string => 'value2', 'value3'], false],
            [['value1', self::createStringable(), 'value3'], false],
        ];
    }

    public function testContainsOnlyScalarValuesWithResource(): void
    {
        $resource = fopen('php://memory', 'rb');
        $this->assertIsResource($resource);

        try {
            $this->assertFalse(ScalarValues::containsOnlyScalarValues(['value1', $resource, 'value3']));
        } finally {
            fclose($resource);
        }
    }

    #[DataProvider('getNotArrayInputProvider')]
    public function testContainsOnlyScalarValuesInputError(mixed $input): void
    {
        $this->expectException(\TypeError::class);
        ScalarValues::containsOnlyScalarValues($input); // @phpstan-ignore argument.type
    }

    /**
     * @return array<array<mixed>>
     */
    public static function getNotArrayInputProvider(): array
    {
        return [
            [null],
            ['value'],
            [1],
            [true],
            [new \stdClass()],
        ];
    }

    /**
     * @param mixed[]  $input
     * @param scalar[] $expected
     */
    #[DataProvider('getTestFilterScalarValuesProvider')]
    public function testFilterScalarValues(array $input, array $expected): void
    {
        $this->assertSame(
            $expected,
            ScalarValues::filterScalarValues($input)
        );
    }

    /**
     * @return array<array{mixed[], scalar[]}>
     */
    public static function getTestFilterScalarValuesProvider(): array
    {
        // Column 1: Input
        // Column 2: Expected result

        return [
            [[], []],
            [['value1', null, 'value3'], [0 => 'value1', 2 => 'value3']],
            [['value1', '', 'value3'], ['value1', 1 => '', 'value3']],
            [['value1', true, 'value3'], [0 => 'value1', 1 => true, 2 => 'value3']],
            [['value1', new \stdClass(), 'value3'], [0 => 'value1', 2 => 'value3']],
            [['value1', [], 'value3'], [0 => 'value1', 2 => 'value3']],
            [['value1', ['value2'], 'value3'], [0 => 'value1', 2 => 'value3']],
            [['value1', [1], 'value3'], [0 => 'value1', 2 => 'value3']],
            [['value1', 1, 'value3'], [0 => 'value1', 1 => 1, 2 => 'value3']],
            [['value1', 'value2', 'value3'], [0 => 'value1', 1 => 'value2', 2 => 'value3']],
            // String keys
            [['a' => 1, 'b' => null, 'c' => 'x'], ['a' => 1, 'c' => 'x']],
            // Non-consecutive integer keys
            [[3 => 'value1', 5 => null, 7 => 1], [3 => 'value1', 7 => 1]],
            // Falsy scalar values are kept
            [[false, null, 0, '0', 0.0], [0 => false, 2 => 0, 3 => '0', 4 => 0.0]],
            // Floats (not NAN: assertSame() fails with NAN, because NAN !== NAN)
            [[1.5, null, \INF], [0 => 1.5, 2 => \INF]],
            // Non-scalar values
            [['value1', StringBackedEnum::Active, 'value3'], [0 => 'value1', 2 => 'value3']],
            [['value1', static fn (): string => 'value2', 'value3'], [0 => 'value1', 2 => 'value3']],
            [['value1', self::createStringable(), 'value3'], [0 => 'value1', 2 => 'value3']],
        ];
    }

    public function testFilterScalarValuesWithResource(): void
    {
        $resource = fopen('php://memory', 'rb');
        $this->assertIsResource($resource);

        try {
            $this->assertSame(
                [0 => 'value1', 2 => 'value3'],
                ScalarValues::filterScalarValues(['value1', $resource, 'value3'])
            );
        } finally {
            fclose($resource);
        }
    }

    #[DataProvider('getNotArrayInputProvider')]
    public function testFilterScalarValuesInputError(mixed $input): void
    {
        $this->expectException(\TypeError::class);
        ScalarValues::filterScalarValues($input); // @phpstan-ignore argument.type, argument.templateType, argument.templateType, staticMethod.resultUnused
    }

    private static function createStringable(): \Stringable
    {
        return new class implements \Stringable {
            public function __toString(): string
            {
                return 'value2';
            }
        };
    }
}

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

namespace Ecommit\ScalarValues\Tests\Types;

use Ecommit\ScalarValues\ScalarValues;

use function PHPStan\Testing\assertType;

/**
 * @param array<string, mixed> $array
 */
function filterScalarValuesKeepsTheKeyType(array $array): void
{
    assertType('array<string, bool|float|int|string>', ScalarValues::filterScalarValues($array));
}

/**
 * @param array<int, int|array<int>|null> $array
 */
function filterScalarValuesKeepsTheScalarValueTypes(array $array): void
{
    assertType('array<int, int>', ScalarValues::filterScalarValues($array));
}

/**
 * @param list<mixed> $array
 */
function filterScalarValuesDoesNotReturnAList(array $array): void
{
    assertType('array<int<0, max>, bool|float|int|string>', ScalarValues::filterScalarValues($array));
}

/**
 * @param list<mixed> $array
 */
function containsOnlyScalarValuesKeepsAList(array $array): void
{
    if (ScalarValues::containsOnlyScalarValues($array)) {
        assertType('list<bool|float|int|string>', $array);
    }
}

/**
 * @param array<string, mixed> $array
 */
function containsOnlyScalarValuesKeepsTheKeyType(array $array): void
{
    if (ScalarValues::containsOnlyScalarValues($array)) {
        assertType('array<string, bool|float|int|string>', $array);
    }
}

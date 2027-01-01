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

namespace Ecommit\ScalarValues;

/**
 * @final since e-commit/scalar-values 1.5, it will be final in 2.0.
 */
class ScalarValues
{
    /**
     * @param array<mixed> $array
     *
     * @phpstan-assert-if-true array<scalar> $array
     */
    public static function containsOnlyScalarValues(array $array): bool
    {
        foreach ($array as $child) {
            if (!\is_scalar($child)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @template TKey of array-key
     * @template TValue
     *
     * @param array<TKey, TValue> $array
     *
     * @return array<TKey, TValue&scalar>
     */
    public static function filterScalarValues(array $array): array
    {
        return array_filter($array, static fn ($child) => \is_scalar($child));
    }
}

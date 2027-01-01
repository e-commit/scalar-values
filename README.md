# Scalar Values Tools

![Tests](https://github.com/e-commit/scalar-values/actions/workflows/tests.yml/badge.svg)

## Installation ##

To install scalar-values with Composer just run:

```bash
$ composer require e-commit/scalar-values
```

> **_NOTE:_** Before version 1.4.0, this package was named `ecommit/scalar-values` (same code and PHP namespace):
> replace it with `e-commit/scalar-values` in your `composer.json`.

## Usage ##

A scalar value is an `int`, a `float`, a `string` or a `bool`, as checked by
[is_scalar()](https://www.php.net/manual/en/function.is-scalar.php). `null`, arrays, objects (including enums and
`Stringable` objects) and resources are not scalar values.

Both methods only check the first level of the array: a nested array is a non-scalar value, its content is not checked.

Test if an array contains only scalar values:

```php
use Ecommit\ScalarValues\ScalarValues;

$array = ['str1', 2, 3];
if (ScalarValues::containsOnlyScalarValues($array)) { //True
    //...
} else {
    //...
}

$array = ['str1', ['tab'], 3];
if (ScalarValues::containsOnlyScalarValues($array)) { //False
    //...
} else {
    //...
}
```

Remove the non-scalar values from an array. The keys are preserved, and the scalar values that are "falsy" (`false`,
`0`, `'0'`, `''`) are kept:

```php
use Ecommit\ScalarValues\ScalarValues;

$array = ['str1', ['tab'], 3];
$newArray = ScalarValues::filterScalarValues($array); //[0 => 'str1', 2 => 3]

$array = ['a' => 0, 'b' => null, 'c' => false, 'd' => '0', 'e' => ''];
$newArray = ScalarValues::filterScalarValues($array); //['a' => 0, 'c' => false, 'd' => '0', 'e' => '']
```

Use `array_values()` to reindex the keys:

```php
$array = ['str1', ['tab'], 3];
$newArray = array_values(ScalarValues::filterScalarValues($array)); //[0 => 'str1', 1 => 3]
```

## License ##

This library is under the MIT license. See the complete license in *LICENSE* file.

<?php

declare(strict_types=1);

namespace Fantasy\Admin\Infrastructure\Form\DataTransformer;

use Symfony\Component\Form\DataTransformerInterface;

/**
 * @implements DataTransformerInterface<int, string>
 */
final readonly class PlayerPriceTransformer implements DataTransformerInterface
{
    public function transform(mixed $value): string
    {
        if (null === $value) {
            return '';
        }

        return number_format($value / 10, 1, '.', '');
    }

    public function reverseTransform(mixed $value): ?int
    {
        if (!$value) {
            return null;
        }

        $numericValue = (float) $value;

        return (int) round($numericValue * 10);
    }
}

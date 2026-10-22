<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Admin\Infrastructure\Form\DataTransformer;

use Fantasy\Admin\Infrastructure\Form\DataTransformer\PlayerPriceTransformer;
use PHPUnit\Framework\TestCase;

final class PlayerPriceTransformerTest extends TestCase
{
    private PlayerPriceTransformer $transformer;

    #[\Override]
    protected function setUp(): void
    {
        $this->transformer = new PlayerPriceTransformer();
    }

    public function testItReturnsEmptyStringIfValueIsNull(): void
    {
        // Arrange
        $result = $this->transformer->transform(null);

        // Assert
        $this->assertEquals(
            $result,
            '',
        );
    }

    public function testItTransformsIntToString(): void
    {
        // Arrange
        $result = $this->transformer->transform(155);

        // Assert
        $this->assertEquals(
            $result,
            '15.5',
        );
    }

    public function testItReturnsNullIfValueIsEmptyString(): void
    {
        // Arrange
        $result = $this->transformer->reverseTransform('');

        // Assert
        $this->assertEquals(
            $result,
            null,
        );
    }

    public function testItTransformsStringToInt(): void
    {
        // Arrange
        $result = $this->transformer->reverseTransform('15.5');

        // Assert
        $this->assertEquals(
            $result,
            155,
        );
    }
}

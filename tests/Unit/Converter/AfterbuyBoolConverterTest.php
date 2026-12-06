<?php

declare(strict_types=1);

namespace Wundii\AfterbuySdk\Tests\Unit\Converter;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Wundii\AfterbuySdk\Attribute\AfterbuyBool;
use Wundii\AfterbuySdk\Converter\AfterbuyBoolConverter;

class AfterbuyBoolConverterTest extends TestCase
{
    /**
     * @return array<string, array{mixed, bool}>
     */
    public static function values(): array
    {
        return [
            'visual basic true' => ['-1', true],
            'one' => ['1', true],
            'true' => ['True', true],
            'zero' => ['0', false],
            'false' => ['false', false],
            'empty element' => ['', false],
            'native bool' => [true, true],
        ];
    }

    #[DataProvider('values')]
    public function testAfterbuyValues(mixed $value, bool $expected): void
    {
        $this->assertSame($expected, (new AfterbuyBoolConverter())->convert($value, new AfterbuyBool(), null));
    }

    public function testUnknownValueIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Invalid Afterbuy boolean '2'");

        (new AfterbuyBoolConverter())->convert('2', new AfterbuyBool(), null);
    }
}

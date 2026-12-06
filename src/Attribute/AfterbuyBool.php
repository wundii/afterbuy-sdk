<?php

declare(strict_types=1);

namespace Wundii\AfterbuySdk\Attribute;

use Attribute;
use Wundii\AfterbuySdk\Converter\AfterbuyBoolConverter;
use Wundii\DataMapper\Interface\ConverterAttributeInterface;

#[Attribute(Attribute::TARGET_METHOD | Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER)]
final readonly class AfterbuyBool implements ConverterAttributeInterface
{
    public function getConverter(): string
    {
        return AfterbuyBoolConverter::class;
    }
}

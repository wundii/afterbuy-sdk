<?php

declare(strict_types=1);

namespace Wundii\AfterbuySdk\Converter;

use InvalidArgumentException;
use Wundii\DataMapper\Interface\ConverterAttributeInterface;
use Wundii\DataMapper\Interface\ConverterInterface;

final class AfterbuyBoolConverter implements ConverterInterface
{
    /**
     * Afterbuy returns -1 for true in some fields, a relic of its Visual Basic origin.
     */
    public function convert(mixed $value, ConverterAttributeInterface $converterAttribute, ?string $targetType): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        $normalized = is_scalar($value) ? strtolower(trim((string) $value)) : null;

        return match ($normalized) {
            '-1', '1', 'true' => true,
            '0', 'false', '' => false,
            default => throw new InvalidArgumentException(sprintf('Invalid Afterbuy boolean %s', var_export($value, true))),
        };
    }
}

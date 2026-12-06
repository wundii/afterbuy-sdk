<?php

declare(strict_types=1);

namespace Wundii\AfterbuySdk\Dto\GetStockInfo;

use Wundii\AfterbuySdk\Attribute\AfterbuyBool;
use Wundii\AfterbuySdk\Interface\ResponseDtoInterface;
use Wundii\Structron\Attribute\Description;

final class Product implements ResponseDtoInterface
{
    public function __construct(
        private int $productId,
        private ?string $name = null,
        private ?int $anr = null,
        private ?string $ean = null,
        private ?int $auctionQuantity = null,
        private ?int $quantity = null,
        private ?int $fullFilmentQuantity = null,
        private ?int $minimumStock = null,
        private bool $discontinued = false,
        #[Description('True if this is a stock-managed product, not whether it is in stock')]
        private bool $stock = false,
        private bool $mergeStock = false,
        #[Description('Only returned with DetailLevel 2')]
        private ?int $availableShop = null,
        #[Description('Availability on marketplaces; only returned with DetailLevel 4')]
        private bool $available = false,
        #[Description('Real (physical) stock; only returned with DetailLevel 8')]
        private ?int $realQuantity = null,
        private ?int $level = null,
    ) {
    }

    public function getAnr(): ?int
    {
        return $this->anr;
    }

    public function setAnr(?int $anr): void
    {
        $this->anr = $anr;
    }

    public function getAuctionQuantity(): ?int
    {
        return $this->auctionQuantity;
    }

    public function setAuctionQuantity(?int $auctionQuantity): void
    {
        $this->auctionQuantity = $auctionQuantity;
    }

    public function isAvailable(): bool
    {
        return $this->available;
    }

    #[AfterbuyBool]
    public function setAvailable(bool $available): void
    {
        $this->available = $available;
    }

    public function getAvailableShop(): ?int
    {
        return $this->availableShop;
    }

    public function setAvailableShop(?int $availableShop): void
    {
        $this->availableShop = $availableShop;
    }

    public function isDiscontinued(): bool
    {
        return $this->discontinued;
    }

    #[AfterbuyBool]
    public function setDiscontinued(bool $discontinued): void
    {
        $this->discontinued = $discontinued;
    }

    public function isStock(): bool
    {
        return $this->stock;
    }

    #[AfterbuyBool]
    public function setStock(bool $stock): void
    {
        $this->stock = $stock;
    }

    public function getEan(): ?string
    {
        return $this->ean;
    }

    public function setEan(?string $ean): void
    {
        $this->ean = $ean;
    }

    public function getFullFilmentQuantity(): ?int
    {
        return $this->fullFilmentQuantity;
    }

    public function setFullFilmentQuantity(?int $fullFilmentQuantity): void
    {
        $this->fullFilmentQuantity = $fullFilmentQuantity;
    }

    public function isMergeStock(): bool
    {
        return $this->mergeStock;
    }

    #[AfterbuyBool]
    public function setMergeStock(bool $mergeStock): void
    {
        $this->mergeStock = $mergeStock;
    }

    public function getMinimumStock(): ?int
    {
        return $this->minimumStock;
    }

    public function setMinimumStock(?int $minimumStock): void
    {
        $this->minimumStock = $minimumStock;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function setProductId(int $productId): void
    {
        $this->productId = $productId;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    public function setQuantity(?int $quantity): void
    {
        $this->quantity = $quantity;
    }

    public function getRealQuantity(): ?int
    {
        return $this->realQuantity;
    }

    public function setRealQuantity(?int $realQuantity): void
    {
        $this->realQuantity = $realQuantity;
    }

    public function getLevel(): ?int
    {
        return $this->level;
    }

    public function setLevel(?int $level): void
    {
        $this->level = $level;
    }
}

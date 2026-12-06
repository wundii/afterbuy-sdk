<?php

declare(strict_types=1);

namespace Wundii\AfterbuySdk\Dto\GetShopCatalogs;

use Wundii\AfterbuySdk\Attribute\AfterbuyBool;
use Wundii\AfterbuySdk\Dto\UpdateCatalogs\Catalog as UpdateCatalog;
use Wundii\AfterbuySdk\Interface\ResponseDtoInterface;
use Wundii\DataMapper\Enum\ApproachEnum;
use Wundii\Structron\Attribute\Approach;
use Wundii\Structron\Attribute\Description;
use Wundii\Structron\Attribute\Structron;

#[Structron('Holds a list of catalogs.')]
#[Approach(ApproachEnum::CONSTRUCTOR)]
final class Catalogs implements ResponseDtoInterface
{
    /**
     * @param Catalog[] $catalogs
     */
    public function __construct(
        #[Description('True if more catalogs exist than were returned (max. 200 per request); continue paging with lastCatalogId')]
        private bool $hasMoreCatalogs = false,
        private array $catalogs = [],
        #[Description('Highest CatalogID in this response; use it as start value for the next request')]
        private ?int $lastCatalogId = null,
    ) {
    }

    /**
     * @return UpdateCatalog[]
     */
    public function serializeToUpdateCatalogs(): array
    {
        return array_map(fn (Catalog $catalog): UpdateCatalog => $catalog->serializeToUpdateCatalog(), $this->catalogs);
    }

    public function hasMoreCatalogs(): bool
    {
        return $this->hasMoreCatalogs;
    }

    #[AfterbuyBool]
    public function setHasMoreCatalogs(bool $hasMoreCatalogs): void
    {
        $this->hasMoreCatalogs = $hasMoreCatalogs;
    }

    /**
     * @return Catalog[]
     */
    public function getCatalogs(): array
    {
        return $this->catalogs;
    }

    /**
     * @param Catalog[] $catalogs
     */
    public function setCatalogs(array $catalogs): void
    {
        $this->catalogs = $catalogs;
    }

    public function getLastCatalogId(): ?int
    {
        return $this->lastCatalogId;
    }

    public function setLastCatalogId(?int $lastCatalogId): void
    {
        $this->lastCatalogId = $lastCatalogId;
    }
}

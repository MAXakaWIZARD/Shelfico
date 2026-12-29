<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Extra\HasTags;
use App\Repo\ProductsRepo;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductsRepo::class)]
#[ORM\Table(name: "products")]
#[ORM\UniqueConstraint(name: "products_sku_idx", columns: ["sku"])]
class Product extends AbstractEntity
{
    use HasTags;

    #[ORM\Id]
    #[ORM\Column(type: "smallint", options: ["unsigned" => true])]
    #[ORM\GeneratedValue]
    private(set) ?int $id = null;

    #[ORM\Column(type: "datetime_immutable")]
    public DateTimeImmutable $createdAt;

    #[ORM\Column(type: "string", length: 100)]
    public string $title = '';

    #[ORM\Column(type: "string", length: 100)]
    public string $sku = '';

    /**
     * Original product URL
     */
    #[ORM\Column(type: "string")]
    public string $url = '';

    /**
     * Supplier product page URL
     */
    #[ORM\Column(type: "string")]
    public string $supplierUrl = '';

    // calculated from orders and restocks
    #[ORM\Column(type: "smallint", options: ["comment" => "Quantity in stock"])]
    public int $quantity = 0;

    // calculated from orders
    #[ORM\Column(type: "smallint", options: ["comment" => "Total sold qty"])]
    public int $totalSoldQuantity = 0;

    // calculated from restocks
    #[ORM\Column(
        type: "decimal",
        precision: 20,
        scale: 2,
        options: ["comment" => "Last buy price"],
    )]
    public string $lastBuyPrice = '0';

    #[ORM\Column(
        type: "decimal",
        precision: 20,
        scale: 2,
        options: ["comment" => "Supplier sale price"],
    )]
    public string $supplierSalePrice = '0';

    #[ORM\Column(type: "boolean", options: ["default" => false])]
    public bool $popular = false;

    /**
     * @var Collection<int, Tag>
     */
    #[ORM\ManyToMany(targetEntity: Tag::class)]
    #[ORM\JoinTable(name: "products_tags")]
    #[ORM\OrderBy(["title" => "ASC"])]
    private(set) Collection $tags;

    public string $salePrice {
        get {
            return $this->supplierSalePrice;
        }
    }

    public bool $needsRestock {
        get {
            if ($this->quantity < 0) {
                return true;
            }

            if ($this->quantity == 0 && $this->popular) {
                return true;
            }

            return false;
        }
    }

    public string $photoFilename {
        get => $this->id ? $this->id . '.jpg' : '';
    }

    public bool $isTuningPart {
        get => $this->title === 'Tuning part';
    }

    public function __construct()
    {
        $this->createdAt = new DateTimeImmutable();
        $this->tags = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->title;
    }

    public function getPhotoDirPath(bool $absolute = false): string
    {
        return $absolute ? PRODUCT_IMAGES_PATH : '';
    }

    public function getPhotoPath(bool $absolute = false): string
    {
        return $this->getPhotoDirPath($absolute) . '/' . $this->photoFilename;
    }

    public function hasPhoto(): bool
    {
        return file_exists($this->getPhotoPath(true));
    }
}

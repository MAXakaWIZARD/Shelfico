<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repo\RestocksRepo;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RestocksRepo::class)]
#[ORM\Table(name: "restocks")]
class Restock
{
    #[ORM\Id]
    #[ORM\Column(type: "smallint", options: ["unsigned" => true])]
    #[ORM\GeneratedValue]
    private(set) ?int $id = null;

    #[ORM\Column(type: "datetime_immutable")]
    public ?DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(targetEntity: Product::class)]
    #[ORM\JoinColumn(name: "product_id", referencedColumnName: "id", nullable: false, onDelete: "CASCADE")]
    public ?Product $product = null;

    #[ORM\Column(type: "decimal", precision: 20, scale: 2, options: ["comment" => "Price"])]
    public string $price = '0';

    #[ORM\Column(type: "smallint", options: ["unsigned" => true])]
    public int $quantity = 0;

    #[ORM\Column(type: "string", length: 255)]
    public string $note = '';

    #[ORM\Column(type: "string", length: 255)]
    public string $url = '';

    public string $amount {
        get {
            return BigDecimal::of($this->price)
                ->multipliedBy($this->quantity)
                ->toScale(2, RoundingMode::HalfUp)
                ->toString();
        }
    }

    public function __construct(?Product $product = null)
    {
        $this->createdAt = new DateTimeImmutable();
        $this->product = $product;
    }
}

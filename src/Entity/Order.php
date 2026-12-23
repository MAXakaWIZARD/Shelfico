<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repo\OrdersRepo;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrdersRepo::class)]
#[ORM\Table(name: "orders")]
class Order
{
    #[ORM\Id]
    #[ORM\Column(type: "smallint", options: ["unsigned" => true])]
    #[ORM\GeneratedValue]
    private(set) ?int $id = null;

    #[ORM\Column(type: "datetime_immutable")]
    public ?DateTimeImmutable $createdAt  = null;

    #[ORM\ManyToOne(targetEntity: Customer::class)]
    #[ORM\JoinColumn(name: "customer_id", referencedColumnName: "id", nullable: false, onDelete: "CASCADE")]
    public ?Customer $customer = null;

    #[ORM\ManyToOne(targetEntity: Product::class)]
    #[ORM\JoinColumn(name: "product_id", referencedColumnName: "id", nullable: false, onDelete: "CASCADE")]
    public ?Product $product = null;

    #[ORM\Column(type: "decimal", precision: 20, scale: 2, options: ["comment" => "Price"])]
    public string $price = '0';

    #[ORM\Column(type: "decimal", precision: 20, scale: 2, options: ["comment" => "Profit"])]
    public string $profit = '0';

    #[ORM\Column(type: "string", length: 255)]
    public string $note = '';

    #[ORM\Column(type: "string", length: 255)]
    public string $url = '';

    #[ORM\Column(type: "smallint", options: ["unsigned" => true])]
    public int $quantity = 0;

    #[ORM\Column(type: "boolean", options: ["default" => false])]
    public bool $paid = false;

    #[ORM\Column(type: "boolean", options: ["default" => false])]
    public bool $shipped = false;

    public string $amount {
        get {
            return BigDecimal::of($this->price)
                ->multipliedBy($this->quantity)
                ->toScale(2, RoundingMode::HalfUp)
                ->toString();
        }
    }

    public string $buyPrice {
        get {
            if (!$this->quantity) {
                return '0';
            }

            return BigDecimal::of($this->amount)
                ->minus($this->profit)
                ->dividedBy($this->quantity, 2, RoundingMode::HalfUp)
                ->toString();
        }
    }

    public string $receiptTitle {
        get {
            if ($this->product->isTuningPart) {
                return $this->note;
            }

            return $this->product->title;
        }
    }

    public function __construct(?Customer $customer = null, ?Product $product = null)
    {
        $this->createdAt = new DateTimeImmutable();
        $this->customer = $customer;
        $this->product = $product;
    }
}

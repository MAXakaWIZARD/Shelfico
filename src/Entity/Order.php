<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repo\OrdersRepo;
use App\Utils\Money;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrdersRepo::class)]
#[ORM\Table(name: "orders")]
class Order extends AbstractEntity
{
    #[ORM\Id]
    #[ORM\Column(type: "smallint", options: ["unsigned" => true])]
    #[ORM\GeneratedValue]
    private(set) ?int $id = null;

    #[ORM\Column(type: "datetime_immutable")]
    public DateTimeImmutable $createdAt;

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

    public Money $amount {
        get {
            return new Money($this->price)->mul($this->quantity);
        }
    }

    public Money $buyPrice {
        get {
            if (!$this->quantity) {
                return new Money();
            }

            return $this->amount
                ->minus($this->profit)
                ->div($this->quantity);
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

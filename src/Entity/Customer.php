<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repo\CustomersRepo;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CustomersRepo::class)]
#[ORM\Table(name: "customers")]
class Customer extends AbstractEntity
{
    #[ORM\Id]
    #[ORM\Column(type: "smallint", options: ["unsigned" => true])]
    #[ORM\GeneratedValue]
    private(set) ?int $id = null;

    #[ORM\Column(type: "datetime_immutable")]
    public DateTimeImmutable $createdAt;

    #[ORM\Column(type: "string", length: 255)]
    public string $name = '';

    #[ORM\Column(type: "string", length: 20)]
    public string $phone = '';

    #[ORM\Column(type: "string", length: 255)]
    public string $shipmentInfo = '';

    #[ORM\Column(type: "integer", options: ["unsigned" => true])]
    public int $deposit = 0;

    #[ORM\Column(type: "integer", options: ["unsigned" => true])]
    public int $debt = 0;

    public function __construct()
    {
        $this->createdAt = new DateTimeImmutable();
    }

    public function __toString(): string
    {
        return $this->name;
    }
}

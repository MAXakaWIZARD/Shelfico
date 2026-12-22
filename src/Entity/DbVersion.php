<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repo\DbVersionsRepo;
use DateTimeImmutable;
use DateTimeInterface;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DbVersionsRepo::class)]
#[ORM\Table(name: "db_versions")]
class DbVersion
{
    #[ORM\Id]
    #[ORM\Column(type: "smallint", options: ["unsigned" => true])]
    #[ORM\GeneratedValue]
    private(set) ?int $id = null;

    #[ORM\Column(type: "datetime_immutable")]
    public ?DateTimeImmutable $createdAt = null;

    #[ORM\Column(type: "string")]
    public string $version = '';

    public function __construct(?string $version = null)
    {
        $this->version = $version ?? '';
        $this->createdAt = new DateTimeImmutable();
    }

    public function __toString(): string
    {
        return $this->version;
    }
}

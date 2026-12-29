<?php

declare(strict_types=1);

namespace App\Entity;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: "db_migrations")]
class DbMigration extends AbstractEntity
{
    #[ORM\Id]
    #[ORM\Column(type: "string", length: 255)]
    public string $version = '';

    #[ORM\Column(type: "datetime_immutable", nullable: true)]
    public ?DateTimeImmutable $executedAt = null;

    #[ORM\Column(type: "integer", nullable: true)]
    public ?int $executionTime = null;
}

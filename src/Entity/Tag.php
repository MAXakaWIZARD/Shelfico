<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\LabelClass;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use JsonSerializable;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: "tags")]
#[ORM\UniqueConstraint(name: "tags_title_idx", columns: ["title"])]
class Tag extends AbstractEntity implements JsonSerializable
{
    #[ORM\Id]
    #[ORM\Column(type: "smallint", options: ["unsigned" => true])]
    #[ORM\GeneratedValue]
    private(set) ?int $id = null;

    #[ORM\Column(type: "datetime_immutable")]
    public DateTimeImmutable $createdAt;

    #[ORM\Column(type: "string")]
    public string $title = '';

    #[Assert\NotBlank]
    #[ORM\Column(type: "string", enumType: LabelClass::class)]
    public LabelClass $color = LabelClass::Secondary;

    public function __construct()
    {
        $this->createdAt = new DateTimeImmutable();
    }

    public function __toString(): string
    {
        return $this->title;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'color' => $this->color->value,
        ];
    }
}

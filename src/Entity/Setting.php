<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\ValueType;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: "settings")]
#[ORM\UniqueConstraint(name: "setting_name_idx", columns: ["name"])]
class Setting extends AbstractEntity
{
    #[ORM\Id]
    #[ORM\Column(type: "smallint", options: ["unsigned" => true])]
    #[ORM\GeneratedValue]
    private(set) ?int $id = null;

    #[Assert\NotBlank]
    #[ORM\Column(type: "string")]
    public string $name = '';

    #[ORM\Column(type: "string")]
    public string $value = '';

    #[ORM\Column(type: "string")]
    public string $description = '';

    #[Assert\NotBlank]
    #[ORM\Column(type: "string", enumType: ValueType::class)]
    public ValueType $type = ValueType::String;

    public mixed $typedValue {
        get {
            return match ($this->type) {
                ValueType::Int => (int) $this->value,
                ValueType::Float => (float) $this->value,
                ValueType::String => $this->value,
            };
        }
    }

    public function __toString(): string
    {
        return $this->name;
    }
}

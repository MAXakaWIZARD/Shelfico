<?php

declare(strict_types=1);

namespace App\Entity\Extra;

use App\Entity\Tag;

trait HasTags
{
    public function addTag(Tag $tag): self
    {
        if (!$this->tags->contains($tag)) {
            $this->tags->add($tag);
        }
        return $this;
    }

    public function removeTag(Tag $tag): self
    {
        $this->tags->removeElement($tag);
        return $this;
    }

    public function hasTag(string $tagTitle): bool
    {
        foreach ($this->tags as $tag) {
            if ($tag->title === $tagTitle) {
                return true;
            }
        }

        return false;
    }
}

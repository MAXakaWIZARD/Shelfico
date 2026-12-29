<?php

declare(strict_types=1);

namespace App\Entity;

abstract class AbstractEntity
{
    // meant to be called right before deleting the etity from the DB
    public function deleteHook(): void
    {
        // nothing here
    }
}

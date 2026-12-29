<?php

declare(strict_types=1);

namespace App\Form\DataTransformer;

use App\Entity\AbstractEntity;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

class IntEntityTransformer implements DataTransformerInterface
{
    /**
     * @var ObjectManager
     */
    protected $em;

    /**
     * @var class-string<AbstractEntity>
     */
    protected $entityType;

    public function __construct(ObjectManager $em, string $entityType)
    {
        $this->em = $em;
        $this->entityType = $entityType;
    }

    /**
     * Transforms entity to int (id).
     *
     * @param object|null $entity
     * @return string
     */
    public function transform(mixed $entity): mixed
    {
        if (null === $entity) {
            return '';
        }

        return $entity->id;
    }

    /**
     * Transforms int (id) to entity.
     *
     * @param  string $entityId
     *
     * @return object|null
     * @throws TransformationFailedException if object (issue) is not found.
     */
    public function reverseTransform(mixed $entityId): mixed
    {
        // No id? It's optional, so that's ok
        if (!$entityId) {
            return null;
        }

        /** @var ?AbstractEntity $entity */
        $entity = $this->em->find($this->entityType, $entityId);

        if (null === $entity) {
            // causes a validation error
            // this message is not shown to the user
            // see the invalid_message option
            throw new TransformationFailedException(sprintf(
                'An entity "%s" with id "%s" does not exist!',
                $this->entityType,
                $entityId,
            ));
        }

        return $entity;
    }
}

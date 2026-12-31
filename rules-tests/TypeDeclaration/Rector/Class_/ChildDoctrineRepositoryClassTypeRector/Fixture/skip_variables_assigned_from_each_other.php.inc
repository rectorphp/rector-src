<?php

namespace Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Fixture;

use Doctrine\ORM\EntityRepository;
use Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Source\SomeObject;

/**
 * @extends EntityRepository<SomeObject>
 */
final class SkipVariablesAssignedFromEachOther extends EntityRepository
{
    public function findLast(array $items)
    {
        foreach ($items as $item) {
            $first = $second->next();
            $second = $first->next();
        }

        return $first->getOneOrNullResult();
    }
}

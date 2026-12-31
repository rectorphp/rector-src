<?php

namespace Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Fixture;

use Doctrine\ORM\EntityRepository;
use Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Source\SomeObject;

/**
 * @extends EntityRepository<SomeObject>
 */
final class SkipChangedVariable extends EntityRepository
{
    public function countAll()
    {
        $queryBuilder = $this->createQueryBuilder('p');
        $queryBuilder->select('COUNT(p.id)');

        return $queryBuilder->getQuery()
            ->getOneOrNullResult();
    }

    public function findFiltered()
    {
        $queryBuilder = $this->createQueryBuilder('p');
        $this->applyFilters($queryBuilder);

        return $queryBuilder->getQuery()
            ->getOneOrNullResult();
    }

    public function findSomeOrFalse($userId)
    {
        $someObject = $this->findOneBy([
            'userId' => $userId,
        ]);
        $someObject ??= false;

        return $someObject;
    }
}

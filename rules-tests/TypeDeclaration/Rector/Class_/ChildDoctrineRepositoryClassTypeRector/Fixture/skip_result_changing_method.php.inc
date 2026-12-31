<?php

namespace Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Fixture;

use Doctrine\ORM\AbstractQuery;
use Doctrine\ORM\EntityRepository;
use Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Source\SomeObject;

/**
 * @extends EntityRepository<SomeObject>
 */
final class SkipResultChangingMethod extends EntityRepository
{
    public function countAll()
    {
        return $this->createQueryBuilder('p')
            ->add('select', 'COUNT(p.id)')
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function countAllInVariable()
    {
        $queryBuilder = $this->createQueryBuilder('p');
        $queryBuilder->add('select', 'COUNT(p.id)');

        return $queryBuilder->getQuery()
            ->getOneOrNullResult();
    }

    public function findSomeAsArray()
    {
        return $this->createQueryBuilder('p')
            ->getQuery()
            ->setHydrationMode(AbstractQuery::HYDRATE_ARRAY)
            ->getOneOrNullResult();
    }
}

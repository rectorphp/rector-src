<?php

namespace Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Fixture;

use Doctrine\ORM\EntityRepository;
use Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Source\SomeObject;

/**
 * @extends EntityRepository<SomeObject>
 */
final class SkipAnotherResultType extends EntityRepository
{
    public function findSomeAsArray($id)
    {
        return $this->createQueryBuilder('p')
            ->getQuery()
            ->getOneOrNullResult(\Doctrine\ORM\AbstractQuery::HYDRATE_ARRAY);
    }

    public function findOwner($id)
    {
        return $this->getEntityManager()->getRepository('Owner')->findOneBy(['id' => $id]);
    }
}

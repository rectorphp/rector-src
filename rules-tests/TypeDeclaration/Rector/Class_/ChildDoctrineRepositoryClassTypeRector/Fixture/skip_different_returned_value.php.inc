<?php

namespace Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Fixture;

use Doctrine\ORM\EntityRepository;
use Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Source\SomeObject;

/**
 * @extends EntityRepository<SomeObject>
 */
final class SkipDifferentReturnedValue extends EntityRepository
{
    public function getMaxOrder($show, $type)
    {
        $role = $this->findOneBy(['type' => $type, 'show' => $show], ['order' => 'DESC']);

        return $role === null ? 0 : $role->getOrder();
    }

    public function getFirstDate()
    {
        $query = $this->createQueryBuilder('p')
            ->select('MIN(p.start_at)')
            ->getQuery();

        return new \DateTime(current($query->getOneOrNullResult()));
    }

    public function getNames($show)
    {
        return implode(', ', $this->findBy(['show' => $show]));
    }

    public function rename($id, $name)
    {
        $this->findOneBy(['id' => $id])->setName($name);
    }
}

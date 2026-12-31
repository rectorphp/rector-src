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

    public function getTotals($year)
    {
        return $this->createQueryBuilder('p')
            ->select('SUM(p.amount) AS amount', 'COUNT(p.id) AS payments')
            ->where('p.year = :year')
            ->setParameter('year', $year)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findCustomer($id)
    {
        return $this->getEntityManager()
            ->createQuery('SELECT c FROM Customer c WHERE c.id = :id')
            ->setParameter('id', $id)
            ->getOneOrNullResult();
    }

    public function findOwner($id)
    {
        return $this->getEntityManager()->getRepository('Owner')->findOneBy(['id' => $id]);
    }
}

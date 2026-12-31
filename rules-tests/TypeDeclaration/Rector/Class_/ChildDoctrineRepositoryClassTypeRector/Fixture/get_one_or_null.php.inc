<?php

namespace Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Fixture;

use Doctrine\ORM\EntityRepository;
use Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Source\SomeObject;

/**
 * @extends EntityRepository<SomeObject>
 */
final class GetOneOrNull extends EntityRepository
{
    public function findSome()
    {
        return $this->createQueryBuilder()
            ->getOneOrNullResult();
    }

    public function findWithCategory($id)
    {
        return $this->createQueryBuilder('p')
            ->addSelect('category')
            ->leftJoin('p.category', 'category')
            ->where('p.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Fixture;

use Doctrine\ORM\EntityRepository;
use Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Source\SomeObject;

/**
 * @extends EntityRepository<SomeObject>
 */
final class GetOneOrNull extends EntityRepository
{
    public function findSome(): ?SomeObject
    {
        return $this->createQueryBuilder()
            ->getOneOrNullResult();
    }

    public function findWithCategory($id): ?SomeObject
    {
        return $this->createQueryBuilder('p')
            ->addSelect('category')
            ->leftJoin('p.category', 'category')
            ->where('p.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }
}

?>

<?php

namespace Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Fixture;

use Doctrine\ORM\EntityRepository;
use Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Source\SomeObject;

/**
 * @extends EntityRepository<SomeObject>
 */
final class AssignedVariable extends EntityRepository
{
    public function findLatest($userId)
    {
        $queryBuilder = $this->createQueryBuilder('p');
        $queryBuilder->where('p.userId = :userId')
            ->setParameter('userId', $userId);

        return $queryBuilder->getQuery()
            ->getOneOrNullResult();
    }

    public function findSome($userId)
    {
        $someObject = $this->findOneBy([
            'userId' => $userId,
        ]);

        return $someObject;
    }

    public function findMany(array $userIds)
    {
        $someObjects = $this->findBy([
            'userId' => $userIds,
        ]);

        return $someObjects;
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
final class AssignedVariable extends EntityRepository
{
    public function findLatest($userId): ?SomeObject
    {
        $queryBuilder = $this->createQueryBuilder('p');
        $queryBuilder->where('p.userId = :userId')
            ->setParameter('userId', $userId);

        return $queryBuilder->getQuery()
            ->getOneOrNullResult();
    }

    public function findSome($userId): ?SomeObject
    {
        $someObject = $this->findOneBy([
            'userId' => $userId,
        ]);

        return $someObject;
    }

    /**
     * @return SomeObject[]
     */
    public function findMany(array $userIds): array
    {
        $someObjects = $this->findBy([
            'userId' => $userIds,
        ]);

        return $someObjects;
    }
}

?>

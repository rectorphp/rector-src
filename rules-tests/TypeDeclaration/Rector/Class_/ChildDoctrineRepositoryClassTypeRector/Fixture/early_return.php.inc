<?php

namespace Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Fixture;

use Doctrine\ORM\EntityRepository;
use Rector\Tests\TypeDeclaration\Rector\Class_\ChildDoctrineRepositoryClassTypeRector\Source\SomeObject;

/**
 * @extends EntityRepository<SomeObject>
 */
final class EarlyReturn extends EntityRepository
{
    public function findSome($userId)
    {
        if ($userId === null) {
            return null;
        }

        return $this->findOneBy([
            'userId' => $userId,
        ]);
    }

    public function findMany(array $userIds)
    {
        if ($userIds === []) {
            return [];
        }

        return $this->findBy([
            'userId' => $userIds,
        ]);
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
final class EarlyReturn extends EntityRepository
{
    public function findSome($userId): ?SomeObject
    {
        if ($userId === null) {
            return null;
        }

        return $this->findOneBy([
            'userId' => $userId,
        ]);
    }

    /**
     * @return SomeObject[]
     */
    public function findMany(array $userIds): array
    {
        if ($userIds === []) {
            return [];
        }

        return $this->findBy([
            'userId' => $userIds,
        ]);
    }
}

?>

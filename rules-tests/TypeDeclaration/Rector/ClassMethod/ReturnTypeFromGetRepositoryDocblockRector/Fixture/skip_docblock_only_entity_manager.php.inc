<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromGetRepositoryDocblockRector\Fixture;

use Doctrine\ORM\EntityManagerInterface;
use Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromGetRepositoryDocblockRector\Source\EventRepository;

final class SkipDocblockOnlyEntityManager
{
    /**
     * @var EntityManagerInterface
     */
    private $em;

    /**
     * @return EventRepository
     */
    public function getRepository()
    {
        return $this->em->getRepository(Event::class);
    }
}

?>

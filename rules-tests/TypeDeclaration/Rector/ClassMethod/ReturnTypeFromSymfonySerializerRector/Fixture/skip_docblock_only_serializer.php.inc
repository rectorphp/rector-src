<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\ReturnTypeFromSymfonySerializerRector\Fixture;

final class SkipDocblockOnlySerializer
{
    /**
     * @var \Symfony\Component\Serializer\Serializer
     */
    private $serializer;

    public function resolveEntity($data)
    {
        return $this->serializer->deserialize($data, \stdClass::class, 'json');
    }
}

?>

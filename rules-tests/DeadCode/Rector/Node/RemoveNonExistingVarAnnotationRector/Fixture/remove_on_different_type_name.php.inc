<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveNonExistingVarAnnotationRector\Fixture;

final class RemoveOnDifferentTypeName
{
    public function run($storage)
    {
        /** @var CustomerInterface $customer */
        $email = $storage->getCustomer()->getEmail();

        /** @var NodeElement $variantRow */
        $variantRows = $storage->findAll();

        /** @var Order $entity */
        $border = $storage->getBorder();

        /** @var Product $entity */
        $product = null;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveNonExistingVarAnnotationRector\Fixture;

final class RemoveOnDifferentTypeName
{
    public function run($storage)
    {
        $email = $storage->getCustomer()->getEmail();

        $variantRows = $storage->findAll();

        $border = $storage->getBorder();

        $product = null;
    }
}

?>

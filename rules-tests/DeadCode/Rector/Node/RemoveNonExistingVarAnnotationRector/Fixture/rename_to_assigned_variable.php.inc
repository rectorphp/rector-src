<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveNonExistingVarAnnotationRector\Fixture;

final class RenameToAssignedVariable
{
    public function run($storage)
    {
        /** @var ProductVariantInterface $product */
        $productVariant = $storage->get('variant');

        /**
         * @var \App\Entity\Order|null $entity
         */
        $firstOrder = $storage->get('order');
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\Node\RemoveNonExistingVarAnnotationRector\Fixture;

final class RenameToAssignedVariable
{
    public function run($storage)
    {
        /** @var ProductVariantInterface $productVariant */
        $productVariant = $storage->get('variant');

        /**
         * @var \App\Entity\Order|null $firstOrder
         */
        $firstOrder = $storage->get('order');
    }
}

?>

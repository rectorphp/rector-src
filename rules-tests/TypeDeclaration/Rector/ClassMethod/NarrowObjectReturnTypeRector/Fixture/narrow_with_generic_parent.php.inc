<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\NarrowObjectReturnTypeRector\Fixture;

use Rector\Tests\TypeDeclaration\Rector\ClassMethod\NarrowObjectReturnTypeRector\Source\AbstractGenericFactory;
use Rector\Tests\TypeDeclaration\Rector\ClassMethod\NarrowObjectReturnTypeRector\Source\ConferenceTalk;

/**
 * @extends AbstractGenericFactory<ConferenceTalk>
 */
final class ConcreteGenericFactory extends AbstractGenericFactory
{
    public function build(): object
    {
        return new ConferenceTalk();
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\NarrowObjectReturnTypeRector\Fixture;

use Rector\Tests\TypeDeclaration\Rector\ClassMethod\NarrowObjectReturnTypeRector\Source\AbstractGenericFactory;
use Rector\Tests\TypeDeclaration\Rector\ClassMethod\NarrowObjectReturnTypeRector\Source\ConferenceTalk;

/**
 * @extends AbstractGenericFactory<ConferenceTalk>
 */
final class ConcreteGenericFactory extends AbstractGenericFactory
{
    public function build(): ConferenceTalk
    {
        return new ConferenceTalk();
    }
}

?>
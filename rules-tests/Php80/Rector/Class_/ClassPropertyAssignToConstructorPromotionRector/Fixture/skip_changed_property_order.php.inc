<?php

namespace Rector\Tests\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector\Fixture;

class SkipChangedPropertyOrder
{
    /**
     * @var string|null
     */
    public $class;

    /**
     * @var mixed
     */
    public $id;

    /**
     * @var array
     */
    public $relations;

    /**
     * @var string|null
     */
    public $connection;

    /**
     * @var string|null
     */
    public $collectionClass;

    public function __construct($class, $id, array $relations, $connection)
    {
        if ($class !== null) {
            $class = strtolower($class);
        }

        $this->class = $class;
        $this->id = $id;
        $this->relations = $relations;
        $this->connection = $connection;
    }
}

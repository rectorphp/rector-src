<?php

namespace Rector\Tests\DeadCode\Rector\If_\ReduceAlwaysFalseIfOrRector\Fixture;

final class CallWithReturnTypeOfTheSelectedVariant
{
    /**
     * @template T of object
     * @param T $value
     * @return T
     */
    private function pass(object $value): object
    {
        return $value;
    }

    public function generic(int $number)
    {
        if (! $this->pass(new \DateTime('now')) || $number > 50) {
            return 'yes';
        }

        return 'no';
    }

    public function pureFunction(int $value, int $number)
    {
        if (! is_int($value) || $number > 50) {
            return 'yes';
        }

        return 'no';
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\If_\ReduceAlwaysFalseIfOrRector\Fixture;

final class CallWithReturnTypeOfTheSelectedVariant
{
    /**
     * @template T of object
     * @param T $value
     * @return T
     */
    private function pass(object $value): object
    {
        return $value;
    }

    public function generic(int $number)
    {
        if ($number > 50) {
            return 'yes';
        }

        return 'no';
    }

    public function pureFunction(int $value, int $number)
    {
        if ($number > 50) {
            return 'yes';
        }

        return 'no';
    }
}

?>

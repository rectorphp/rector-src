<?php

namespace Rector\Tests\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector\FixturePhp85;

final class PipeOperator
{
    public function unknownType($value)
    {
        if ($value |> $this->untyped(...)) {
            return true;
        }

        return false;
    }

    public function bool($value)
    {
        if ($value |> is_string(...)) {
            return true;
        }

        return false;
    }

    private function untyped($value)
    {
        return $value;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector\FixturePhp85;

final class PipeOperator
{
    public function unknownType($value)
    {
        return (bool) ($value
            |> $this->untyped(...));
    }

    public function bool($value)
    {
        return $value |> is_string(...);
    }

    private function untyped($value)
    {
        return $value;
    }
}

?>

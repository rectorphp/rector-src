<?php

namespace Rector\Tests\CodingStyle\Rector\ArrowFunction\ArrowFunctionDelegatingCallToFirstClassCallableRector\Fixture;

final class EventHandlerNamedCall
{
    public function run(array $dates)
    {
        return array_map(fn ($date) => self::on($date), $dates);
    }

    public static function on(string $date): string
    {
        return $date;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\ArrowFunction\ArrowFunctionDelegatingCallToFirstClassCallableRector\Fixture;

final class EventHandlerNamedCall
{
    public function run(array $dates)
    {
        return array_map(self::on(...), $dates);
    }

    public static function on(string $date): string
    {
        return $date;
    }
}

?>

<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\FunctionFirstClassCallableRector\Fixture;

final class StaticMethod
{
    public function run(array $dates): array
    {
        $dates = array_map('DateTimeImmutable::createFromInterface', $dates);

        return array_filter($dates, 'self::isValid');
    }

    private static function isValid(\DateTimeImmutable $date): bool
    {
        return $date->getTimestamp() > 0;
    }
}

?>
-----
<?php

namespace Rector\Tests\CodingStyle\Rector\FuncCall\FunctionFirstClassCallableRector\Fixture;

final class StaticMethod
{
    public function run(array $dates): array
    {
        $dates = array_map(\DateTimeImmutable::createFromInterface(...), $dates);

        return array_filter($dates, self::isValid(...));
    }

    private static function isValid(\DateTimeImmutable $date): bool
    {
        return $date->getTimestamp() > 0;
    }
}

?>

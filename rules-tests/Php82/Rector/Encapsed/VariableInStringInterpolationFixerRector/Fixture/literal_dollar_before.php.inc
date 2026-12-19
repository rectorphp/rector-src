<?php

namespace Rector\Tests\Php82\Rector\Encapsed\VariableInStringInterpolationFixerRector\Fixture;

final class LiteralDollarBefore
{
    public function run(array $item, string $total)
    {
        echo "Total: $${item['price']}";
        echo "Sum: $${total}";
        echo "Escaped: \$${total}";
        echo "Backslash: \\$${total}";
        echo "Newline: $
${total}";
    }
}

?>
-----
<?php

namespace Rector\Tests\Php82\Rector\Encapsed\VariableInStringInterpolationFixerRector\Fixture;

final class LiteralDollarBefore
{
    public function run(array $item, string $total)
    {
        echo "Total: \${$item['price']}";
        echo "Sum: \${$total}";
        echo "Escaped: \${$total}";
        echo "Backslash: \\\${$total}";
        echo "Newline: $
{$total}";
    }
}

?>

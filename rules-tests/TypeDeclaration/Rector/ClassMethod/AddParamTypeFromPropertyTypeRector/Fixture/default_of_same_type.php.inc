<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamTypeFromPropertyTypeRector\Fixture;

final class DefaultOfSameType
{
    private const DEFAULT_PORT = '8080';

    private array $options;

    private string $port;

    private float $ratio;

    private ?string $name;

    public function setOptions($options = [])
    {
        $this->options = $options;
    }

    public function setPort($port = self::DEFAULT_PORT)
    {
        $this->port = $port;
    }

    public function setRatio($ratio = 1)
    {
        $this->ratio = $ratio;
    }

    public function setName($name = null)
    {
        $this->name = $name;
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\AddParamTypeFromPropertyTypeRector\Fixture;

final class DefaultOfSameType
{
    private const DEFAULT_PORT = '8080';

    private array $options;

    private string $port;

    private float $ratio;

    private ?string $name;

    public function setOptions(array $options = [])
    {
        $this->options = $options;
    }

    public function setPort(string $port = self::DEFAULT_PORT)
    {
        $this->port = $port;
    }

    public function setRatio(float $ratio = 1)
    {
        $this->ratio = $ratio;
    }

    public function setName(?string $name = null)
    {
        $this->name = $name;
    }
}

?>

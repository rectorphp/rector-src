<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class PrivateMethodCalledWithArrayArg
{
    public function run(array $data, $unknown): void
    {
        $this->resolveName($data);
        $this->resolveName(['name' => 'value']);
        $this->resolveName($unknown);
    }

    private function resolveName($data)
    {
        return $data['name'];
    }
}

?>
-----
<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class PrivateMethodCalledWithArrayArg
{
    public function run(array $data, $unknown): void
    {
        $this->resolveName($data);
        $this->resolveName(['name' => 'value']);
        $this->resolveName($unknown);
    }

    private function resolveName(array $data)
    {
        return $data['name'];
    }
}

?>

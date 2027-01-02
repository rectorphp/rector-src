<?php

namespace Rector\Tests\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector\Fixture;

final class SkipPrivateMethodCalledWithNonArrayArg
{
    public function run(string $certificate, ?array $nullable): void
    {
        $this->resolveName(openssl_x509_parse($certificate));
        $this->resolveUuid('uuid');
        $this->resolveNullable($nullable);
    }

    private function resolveName($data)
    {
        return $data['name'];
    }

    private function resolveUuid($data)
    {
        return $data['uuid'];
    }

    private function resolveNullable($data)
    {
        return $data['key'];
    }
}

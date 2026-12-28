<?php

namespace Rector\Tests\CodeQuality\Rector\Catch_\ThrowWithPreviousExceptionRector\Fixture;

class SkipChangedVariable
{
    public function reassigned()
    {
        try {
            $someCode = 1;
        } catch (\LogicException $e) {
            $e = 'text';
            throw new \RuntimeException('ups');
        }
    }

    public function unset()
    {
        try {
            $someCode = 1;
        } catch (\LogicException $e) {
            unset($e);
            throw new \RuntimeException('ups');
        }
    }

    public function nestedCatch()
    {
        try {
            $someCode = 1;
        } catch (\LogicException $e) {
            try {
                $someCode = 2;
            } catch (\RuntimeException $e) {
                echo $e->getMessage();
            }

            throw new \RuntimeException('ups');
        }
    }
}

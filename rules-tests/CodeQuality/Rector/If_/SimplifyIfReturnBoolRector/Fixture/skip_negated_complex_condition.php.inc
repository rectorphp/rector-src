<?php

namespace Rector\Tests\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector\Fixture;

trait SkipNegatedComplexCondition
{
    public function validateDimensions()
    {
        if (true || true) {
            return false;
        }

        return true;
    }

    public function function2($value, $secondValue)
    {
        if (($value === true) || ($secondValue === true)) {
            return false;
        }

        return true;
    }

    public function function3($attribute, $value, $parameters)
    {
        if ($this->failsBasicDimensionChecks($parameters, $width, $height) ||
            $this->failsRatioCheck($parameters, $width, $height)) {
            return false;
        }

        return true;
    }

    public function hasValue($value)
    {
        if (is_string($value) && (trim($value) === '' || $value === 'null')) {
            return false;
        }

        return true;
    }
}

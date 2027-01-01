<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveOverriddenAssignBeforeIfElseRector\Fixture;

final class SkipReadAfterThrowInNestedTry
{
    public function inIf(ImageAsset $imageAsset, bool $isPlaceholder, bool $isEnabled): ?string
    {
        try {
            if ($isEnabled) {
                $image = null;
                if ($isPlaceholder) {
                    $image = $imageAsset->getSourceFile();
                } else {
                    $image = $imageAsset->getPath();
                }

                return $image;
            }
        } catch (\Exception) {
            return $image;
        }

        return null;
    }

    public function inForeach(array $imageAssets, bool $isPlaceholder): void
    {
        try {
            foreach ($imageAssets as $imageAsset) {
                $image = null;
                if ($isPlaceholder) {
                    $image = $imageAsset->getSourceFile();
                } else {
                    $image = $imageAsset->getPath();
                }

                echo $image;
            }
        } finally {
            echo $image;
        }
    }

    public function inInnerTry(ImageAsset $imageAsset, bool $isPlaceholder): void
    {
        try {
            try {
                $image = null;
                if ($isPlaceholder) {
                    $image = $imageAsset->getSourceFile();
                } else {
                    $image = $imageAsset->getPath();
                }

                echo $image;
            } finally {
                echo 'done';
            }
        } catch (\Exception) {
            echo $image;
        }
    }
}

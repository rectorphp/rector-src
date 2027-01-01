<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveOverriddenAssignBeforeIfElseRector\Fixture;

final class SkipReadAfterThrow
{
    public function readInFinally(ImageAsset $imageAsset, bool $isPlaceholder): array
    {
        try {
            $image = null;
            if ($isPlaceholder) {
                $image = $imageAsset->getSourceFile();
            } else {
                $image = $imageAsset->getPath();
            }

            $imageProperties = getimagesize($image);

            return $imageProperties;
        } finally {
            if (empty($imageProperties)) {
                throw new \RuntimeException('No information about the picture: ' . $image);
            }
        }
    }

    public function readInCatch(ImageAsset $imageAsset, bool $isPlaceholder): string
    {
        try {
            $image = '';
            if ($isPlaceholder) {
                $image = $imageAsset->getSourceFile();
            } else {
                $image = $imageAsset->getPath();
            }

            return $image;
        } catch (\Exception) {
            return $image;
        }
    }

    public function readAfterCatch(ImageAsset $imageAsset, bool $isPlaceholder): string
    {
        try {
            $image = '';
            if ($isPlaceholder) {
                $image = $imageAsset->getSourceFile();
            } else {
                $image = $imageAsset->getPath();
            }
        } catch (\Exception $exception) {
            echo $exception->getMessage();
        }

        return $image;
    }
}

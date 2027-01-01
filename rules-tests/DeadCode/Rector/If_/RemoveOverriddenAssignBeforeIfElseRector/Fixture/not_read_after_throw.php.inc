<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveOverriddenAssignBeforeIfElseRector\Fixture;

final class NotReadAfterThrow
{
    public function run(ImageAsset $imageAsset, bool $isPlaceholder): ?string
    {
        try {
            $image = null;
            if ($isPlaceholder) {
                $image = $imageAsset->getSourceFile();
            } else {
                $image = $imageAsset->getPath();
            }

            return $image;
        } catch (\InvalidArgumentException) {
            return null;
        } catch (\Exception $exception) {
            throw new \RuntimeException('Not found', 0, $exception);
        }
    }

    public function nothingToThrow(bool $isPlaceholder): string
    {
        try {
            $image = '';
            if ($isPlaceholder) {
                $image = 'placeholder.jpg';
            } else {
                $image = 'image.jpg';
            }

            $this->send($image);
        } catch (\Exception) {
            echo $image;
        }

        return $image;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\If_\RemoveOverriddenAssignBeforeIfElseRector\Fixture;

final class NotReadAfterThrow
{
    public function run(ImageAsset $imageAsset, bool $isPlaceholder): ?string
    {
        try {
            if ($isPlaceholder) {
                $image = $imageAsset->getSourceFile();
            } else {
                $image = $imageAsset->getPath();
            }

            return $image;
        } catch (\InvalidArgumentException) {
            return null;
        } catch (\Exception $exception) {
            throw new \RuntimeException('Not found', 0, $exception);
        }
    }

    public function nothingToThrow(bool $isPlaceholder): string
    {
        try {
            if ($isPlaceholder) {
                $image = 'placeholder.jpg';
            } else {
                $image = 'image.jpg';
            }

            $this->send($image);
        } catch (\Exception) {
            echo $image;
        }

        return $image;
    }
}

?>

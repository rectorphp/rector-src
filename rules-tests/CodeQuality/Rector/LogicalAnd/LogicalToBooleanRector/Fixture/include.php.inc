<?php

(@include_once __DIR__ . '/vendor/autoload.php') or die('Run "composer install" first');

(require 'config.php') or die('Failed to load');

$isLoaded and (@include $file) !== false;

($total + include $file) and $next;

?>
-----
<?php

(@include_once __DIR__ . '/vendor/autoload.php') || die('Run "composer install" first');

(require 'config.php') || die('Failed to load');

$isLoaded && (@include $file) !== false;

$total + (include $file) && $next;

?>

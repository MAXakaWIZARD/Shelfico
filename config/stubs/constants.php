<?php

declare(strict_types=1);

define('IS_WINDOWS', strtoupper(substr(PHP_OS, 0, 3)) === 'WIN');
define('BASE_PATH', dirname(__DIR__));

define('PRODUCT_IMAGES_PATH', '/path/to/images');
define('PRODUCT_IMAGES_SUBDIR', 'subdir');

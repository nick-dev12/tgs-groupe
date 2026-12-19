<?php

declare(strict_types=1);

header_remove('X-Powered-By');

$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->run();

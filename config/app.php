<?php

use App\Core\Env;

return [
    'name' => 'Taysir Group Services',
    'environment' => Env::get('APP_ENV', 'production'),
    'debug' => Env::bool('APP_DEBUG', false),
    'url' => app_url(),
    'timezone' => Env::get('APP_TIMEZONE', 'Africa/Dakar'),
    'locale' => 'fr',
];

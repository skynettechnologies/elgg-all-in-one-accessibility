<?php

return [
    'plugin' => [
        'name' => 'All in One Accessibility®',
        'version' => '1.0.0',
        'activate_on_install' => true,
    ],
    'bootstrap' => \Skynettechnologies\AllinOneAccessibility\Bootstrap::class,
    'view_extensions' => [
        'page/elements/head' => [
            'allinoneaccessibility/aioa_script' => [],
        ],
        'elgg.css' => [
            'allinoneaccessibility/allinoneaccessibility.css' => [],
        ],
        'elgg.js' => [
            'allinoneaccessibility/init.js' => [],
        ],
    ],

    'events' => [
        'init' => [
            'system' => [
                '\Skynettechnologies\AllinOneAccessibility\Bootstrap::init',
            ],
        ],
        'elgg.data' => [
            'page' => [
                '\Skynettechnologies\AllinOneAccessibility\Views::setToolbarConfig' => [],
            ],
        ],
        'to:object' => [
            'entity' => [
                '\Skynettechnologies\AllinOneAccessibility\Views::changeToObjectForLivesearch' => [],
            ],
        ],
    ],

    'routes' => [
        'default:allinoneaccessibility:upload' => [
            'path' => '/allinoneaccessibility/upload',
            'controller' => \Skynettechnologies\AllinOneAccessibility\Upload::class,
            'middleware' => [
                \Elgg\Router\Middleware\Gatekeeper::class,
            ],
        ],
    ],
];

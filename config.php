<?php

use humhub\modules\dashboard\widgets\Sidebar;
use humhub\modules\suggestedfriends\Events;
use humhub\modules\suggestedfriends\Module;

return [
    'id' => 'suggestedfriends',
    'class' => Module::class,
    'namespace' => 'humhub\modules\suggestedfriends',
    'events' => [
        [
            'class' => Sidebar::class,
            'event' => Sidebar::EVENT_INIT,
            'callback' => [Events::class, 'onDashboardSidebarInit'],
        ],
    ],
];

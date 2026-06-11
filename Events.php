<?php

namespace humhub\modules\suggestedfriends;

use humhub\modules\dashboard\widgets\Sidebar;
use humhub\modules\suggestedfriends\widgets\SuggestedfriendsDashboardWidget;
use yii\base\Event;

/**
 * Event handlers for the Suggested Friends module.
 *
 * @package humhub\modules\suggestedfriends
 */
class Events
{
    public static function onDashboardSidebarInit(Event $event): void
    {
        /** @var Sidebar $sidebar */
        $sidebar = $event->sender;

        if (\Yii::$app->user->isGuest) {
            return;
        }

        if (!\Yii::$app->getModule('friendship')) {
            return;
        }

        $sidebar->addWidget(SuggestedfriendsDashboardWidget::class, [], ['sortOrder' => 300]);
    }
}

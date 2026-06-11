<?php

namespace humhub\modules\suggestedfriends\widgets;

use humhub\components\Widget;
use humhub\modules\suggestedfriends\Module;
use humhub\modules\suggestedfriends\services\SuggestedFriendsService;
use Yii;

/**
 * Dashboard sidebar widget displaying top N suggested friends.
 *
 * @package humhub\modules\suggestedfriends\widgets
 */
class SuggestedfriendsDashboardWidget extends Widget
{
    public function run()
    {
        if (Yii::$app->user->isGuest) {
            return '';
        }

        if (!Yii::$app->getModule('friendship')) {
            return '';
        }

        /** @var Module $module */
        $module = Yii::$app->getModule('suggestedfriends');

        $limit = (int) $module->settings->get('maxWidgetSuggestions', $module->maxWidgetSuggestions);

        $service = new SuggestedFriendsService(Yii::$app->user->identity);
        $suggestions = $service->getSuggestions($limit);

        $currentUserId = (int) Yii::$app->user->id;

        $suggestions = array_values(array_filter(
            $suggestions,
            static function ($suggestion) use ($currentUserId) {
                return isset($suggestion->user)
                    && (int) $suggestion->user->id !== $currentUserId;
            }
        ));

        if (empty($suggestions)) {
            return '';
        }

        return $this->render('dashboardWidget', [
            'suggestions' => $suggestions,
        ]);
    }
}

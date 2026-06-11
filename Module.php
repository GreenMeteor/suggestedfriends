<?php

namespace humhub\modules\suggestedfriends;

use humhub\components\Module as BaseModule;
use yii\helpers\Url;

/**
 * Suggested Friends Module
 *
 * @package humhub\modules\suggestedfriends
 */
class Module extends BaseModule
{
    public $resourcesPath = 'resources';

    public int $maxWidgetSuggestions = 5;

    public int $maxPageSuggestions = 20;

    public function getConfigUrl(): string
    {
        return Url::to(['/suggestedfriends/config/index']);
    }
}

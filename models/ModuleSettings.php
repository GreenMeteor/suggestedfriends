<?php

namespace humhub\modules\suggestedfriends\models;

use humhub\modules\suggestedfriends\Module;
use Yii;
use yii\base\Model;

/**
 * Settings form model for the Suggested Friends module.
 *
 * @package humhub\modules\suggestedfriends\models
 */
class ModuleSettings extends Model
{
    public int $maxWidgetSuggestions;
    public int $maxPageSuggestions;

    public function init(): void
    {
        parent::init();

        /** @var Module $module */
        $module = Yii::$app->getModule('suggestedfriends');

        $this->maxWidgetSuggestions = (int) $module->settings->get('maxWidgetSuggestions', $module->maxWidgetSuggestions);
        $this->maxPageSuggestions = (int) $module->settings->get('maxPageSuggestions', $module->maxPageSuggestions);
    }

    public function rules(): array
    {
        return [
            [['maxWidgetSuggestions', 'maxPageSuggestions'], 'required'],
            [['maxWidgetSuggestions', 'maxPageSuggestions'], 'integer', 'min' => 1, 'max' => 50],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'maxWidgetSuggestions' => Yii::t('SuggestedfriendsModule.base', 'Max suggestions in dashboard widget'),
            'maxPageSuggestions' => Yii::t('SuggestedfriendsModule.base', 'Max suggestions on full page'),
        ];
    }

    public function save(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        /** @var Module $module */
        $module = Yii::$app->getModule('suggestedfriends');

        $module->settings->set('maxWidgetSuggestions', $this->maxWidgetSuggestions);
        $module->settings->set('maxPageSuggestions', $this->maxPageSuggestions);

        return true;
    }
}

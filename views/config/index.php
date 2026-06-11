<?php

use humhub\modules\suggestedfriends\models\ModuleSettings;
use humhub\widgets\bootstrap\Button;
use humhub\widgets\form\ActiveForm;

/**
 * @var \yii\web\View $this
 * @var ModuleSettings $model
 */
?>
<div class="panel panel-default">

    <div class="panel-heading">
        <?= Yii::t('SuggestedfriendsModule.base', 'Suggested Friends - Settings') ?>
    </div>

    <div class="panel-body">

        <?php $form = ActiveForm::begin(['id' => 'suggestedfriends-settings-form']) ?>

        <?= $form->field($model, 'maxWidgetSuggestions')->textInput(['type' => 'number']) ?>

        <?= $form->field($model, 'maxPageSuggestions')->textInput(['type' => 'number']) ?>

        <?= Button::save()->submit() ?>

        <?php ActiveForm::end() ?>

    </div>

</div>

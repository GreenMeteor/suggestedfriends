<?php

use humhub\helpers\Html;
use humhub\modules\friendship\widgets\FriendshipButton;
use humhub\modules\suggestedfriends\services\SuggestedFriendResult;
use humhub\modules\user\widgets\Image as UserImage;

/**
 * @var \yii\web\View $this
 * @var SuggestedFriendResult[] $suggestions
 */
?>
<div class="panel panel-default suggested-friends-widget">

    <div class="panel-heading">
        <?= Yii::t('SuggestedfriendsModule.base', '<strong>People</strong> You May Know') ?>
    </div>

    <div class="panel-body">

        <?php foreach ($suggestions as $result): ?>
            <?php $user = $result->user; ?>

            <div class="suggested-friends-item d-flex align-items-center mb-3">

                <div class="flex-shrink-0 me-3">
                    <?= UserImage::widget([
                        'user' => $user,
                        'width' => 40,
                        'htmlOptions' => [
                            'class' => 'rounded',
                            'style' => 'display:block;'
                        ],
                    ]) ?>
                </div>

                <div class="flex-grow-1">

                    <div class="fw-semibold">
                        <?= Html::a(
                            Html::encode($user->displayName),
                            $user->getUrl(),
                            ['class' => 'link-accent']
                        ) ?>
                    </div>

                    <div class="small text-body-secondary">
                        <?= Yii::t(
                            'SuggestedfriendsModule.base',
                            '{n, plural, =1{1 mutual friend} other{# mutual friends}}',
                            ['n' => $result->mutualCount]
                        ) ?>
                    </div>

                </div>

                <div class="flex-shrink-0 ms-2">
                    <?= FriendshipButton::widget([
                        'user' => $user,
                    ]) ?>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>
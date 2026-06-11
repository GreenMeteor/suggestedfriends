<?php

namespace humhub\modules\suggestedfriends\controllers;

use humhub\modules\admin\components\Controller;
use humhub\modules\suggestedfriends\models\ModuleSettings;
use Yii;

/**
 * Config controller for the Suggested Friends module.
 *
 * @package humhub\modules\suggestedfriends\controllers
 */
class ConfigController extends Controller
{
    public function actionIndex()
    {
        $model = new ModuleSettings();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $this->view->saved();
            return $this->redirect(['/suggestedfriends/config/index']);
        }

        return $this->render('index', [
            'model' => $model,
        ]);
    }
}

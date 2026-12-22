<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;

class AdminController extends Controller
{
    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        $user = Yii::$app->user->identity;
        if (!$user || !$user->isAdmin()) {
            Yii::$app->session->setFlash('error', 'У вас нет доступа к административной панели.');
            Yii::$app->response->redirect(['/site/index'])->send();
            return false;
        }
        return true;
    }

    public function actionIndex()
    {
        return $this->render('index');
    }
}

<?php

namespace app\controllers;

use Yii;
use app\models\Rental;
use app\models\RentalSearch;
use app\models\User;
use app\models\Bike;
use app\models\RentalStatus;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class RentalController extends Controller
{
    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['POST']],
            ],
        ]);
    }

    public function actionIndex()
    {
        $searchModel = new RentalSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->checkOwner($model);
        return $this->render('view', ['model' => $model]);
    }

    public function actionCreate()
    {
        $model = new Rental();
        if (!Yii::$app->user->identity->isAdmin()) {
            $model->user_id = Yii::$app->user->id;
        }

        if ($model->load(Yii::$app->request->post())) {
            // Защита от подмены user_id в отправленном POST-запросе.
            if (!Yii::$app->user->identity->isAdmin()) {
                $model->user_id = Yii::$app->user->id;
            }
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Заявка на аренду успешно создана.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'bikes' => ArrayHelper::map(Bike::find()->all(), 'id', 'name'),
            'statuses' => ArrayHelper::map(RentalStatus::find()->all(), 'id', 'status'),
            'users' => ArrayHelper::map(User::find()->all(), 'id', 'email'),
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $this->checkOwner($model);

        if ($this->request->isPost && $model->load($this->request->post())) {
            if (!Yii::$app->user->identity->isAdmin()) {
                $model->user_id = Yii::$app->user->id;
            }
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'bikes' => ArrayHelper::map(Bike::find()->all(), 'id', 'name'),
            'statuses' => ArrayHelper::map(RentalStatus::find()->all(), 'id', 'status'),
            'users' => ArrayHelper::map(User::find()->all(), 'id', 'email'),
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $this->checkOwner($model);
        $model->delete();
        return $this->redirect(['index']);
    }

    protected function checkOwner($model)
    {
        $user = Yii::$app->user->identity;
        if ($user && !$user->isAdmin() && (int)$model->user_id !== (int)$user->id) {
            throw new ForbiddenHttpException('Вы не можете просматривать или изменять чужую заявку.');
        }
    }

    protected function findModel($id)
    {
        if (($model = Rental::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Заявка не найдена.');
    }
}

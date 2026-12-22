<?php

namespace app\controllers;

use app\models\User;
use app\models\UserSearch;
use app\models\Role;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class UserController extends Controller
{
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [
                        [
                            'actions' => ['create'],
                            'allow' => true,
                        ],
                        [
                            'allow' => true,
                            'roles' => ['@'],
                            'matchCallback' => function () {
                                return Yii::$app->user->identity->isAdmin();
                            },
                        ],
                    ],
                ],
                'verbs' => [
                    'class' => VerbFilter::class,
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    public function actionIndex()
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new User();

        $isAdmin = !Yii::$app->user->isGuest
            && Yii::$app->user->identity->isAdmin();

        if (!$isAdmin) {
            $model->role_id = 2;
        }

        if ($model->load(Yii::$app->request->post())) {

            if (!$isAdmin) {
                $model->role_id = 2;
            }

            $password = $model->password_hash;

            $model->password_hash = Yii::$app->security
                ->generatePasswordHash($password);

            if ($model->save()) {
                Yii::$app->session->setFlash(
                    'success',
                    'Регистрация прошла успешно! Теперь войдите в аккаунт.'
                );

                return $this->redirect(['/site/login']);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'roles' => ArrayHelper::map(
                Role::find()->all(),
                'id',
                'role'
            ),
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (
            Yii::$app->request->isPost
            && $model->load(Yii::$app->request->post())
            && $model->save()
        ) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'roles' => ArrayHelper::map(
                Role::find()->all(),
                'id',
                'role'
            ),
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = User::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Пользователь не найден.');
    }
}

<?php
namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use app\models\User;

class UserController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@'], 'matchCallback' => fn() => Yii::$app->user->identity->isAdmin()],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $users = User::find()->all();
        return $this->render('index', ['users' => $users]);
    }

    public function actionCreate()
    {
        $model = new User();
        if ($model->load(Yii::$app->request->post())) {
            $model->setPassword($model->password_hash);
            $model->generateAuthKey();
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Пользователь создан');
                return $this->redirect(['index']);
            }
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $user = User::findOne($id);
        if ($user && $user->id != Yii::$app->user->id) {
            $user->delete();
            Yii::$app->session->setFlash('success', 'Пользователь удалён');
        }
        return $this->redirect(['index']);
    }
}
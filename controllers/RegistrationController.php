<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;

class RegistrationController extends Controller
{
    public $layout = false;
    public $enableCsrfValidation = false;

    public function actionIndex()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['/site/index']);
        }

        $error = null;

        if (Yii::$app->request->isPost) {
            $username = trim(Yii::$app->request->post('username'));
            $password = Yii::$app->request->post('password');
            $name = trim(Yii::$app->request->post('name'));

            if (strlen($username) < 3) {
                $error = 'Логин минимум 3 символа';
            } elseif (strlen($password) < 4) {
                $error = 'Пароль минимум 4 символа';
            } elseif (strlen($name) < 2) {
                $error = 'Имя минимум 2 символа';
            } else {
                $exists = (new \yii\db\Query())
                    ->from('user')
                    ->where(['username' => $username])
                    ->exists();

                if ($exists) {
                    $error = 'Пользователь уже существует';
                } else {
                    $hash = Yii::$app->security->generatePasswordHash($password);
                    $authKey = Yii::$app->security->generateRandomString();
                    $role = 'viewer';

                    Yii::$app->db->createCommand()->insert('user', [
                        'username' => $username,
                        'password_hash' => $hash,
                        'auth_key' => $authKey,
                        'role' => $role,
                        'name' => $name,
                    ])->execute();

                    $user = \app\models\User::findOne(['username' => $username]);
                    Yii::$app->user->login($user);
                    return $this->redirect(['/site/index']);
                }
            }
        }

        return $this->render('register', ['error' => $error]);
    }
}
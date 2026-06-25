<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;

class AuthController extends Controller
{
    public $layout = false;
    public $enableCsrfValidation = false;

    // ========== ВХОД ==========
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['/site/index']);
        }

        if (Yii::$app->request->isPost) {
            $username = Yii::$app->request->post('username');
            $password = Yii::$app->request->post('password');
            $user = \app\models\User::findOne(['username' => $username]);

            if ($user && $user->validatePassword($password)) {
                Yii::$app->user->login($user);
                return $this->redirect(['/site/index']);
            }
            return $this->render('login', ['error' => 'Неверный логин или пароль']);
        }

        return $this->render('login');
    }

    // ========== РЕГИСТРАЦИЯ (ОБЯЗАТЕЛЬНО ЕСТЬ!) ==========
    public function actionRegister()
    {
        // Для теста: если ты увидишь эту надпись — метод работает
        echo "REGISTER PAGE WORKS!";
        exit;
    }

    // ========== ВЫХОД ==========
    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->redirect(['/auth/login']);
    }
}
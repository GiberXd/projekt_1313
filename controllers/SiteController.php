<?php
namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use app\models\Product;
use app\models\Incoming;
use app\models\Outgoing;
use app\models\ActionLog;

class SiteController extends Controller
{
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        Yii::$app->response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate');
        Yii::$app->response->headers->set('Pragma', 'no-cache');
        Yii::$app->response->headers->set('Expires', '0');
        
        $totalProducts = Product::find()->count();
        $recentIncoming = Incoming::find()->with('product')->orderBy(['created_at' => SORT_DESC])->limit(5)->all();
        $recentOutgoing = Outgoing::find()->with('product')->orderBy(['created_at' => SORT_DESC])->limit(5)->all();
        $recentActivity = ActionLog::find()->with('user')->orderBy(['created_at' => SORT_DESC])->limit(10)->all();

        return $this->render('index', [
            'totalProducts' => $totalProducts,
            'recentIncoming' => $recentIncoming,
            'recentOutgoing' => $recentOutgoing,
            'recentActivity' => $recentActivity,
        ]);
    }
}
<?php
namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use app\models\Incoming;
use app\models\Product;
use app\models\Stock;
use app\models\ActionLog;

class IncomingController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->isWorker();
                        }
                    ],
                ],
            ],
        ];
    }

    public function actionCreate()
    {
        $model = new Incoming();
        $products = Product::find()->all();

        if ($model->load(Yii::$app->request->post())) {
            $model->user_id = Yii::$app->user->id;
            $model->created_at = date('Y-m-d H:i:s');
            
            if ($model->save()) {
                $stock = Stock::findOne(['product_id' => $model->product_id]);
                if (!$stock) {
                    $stock = new Stock(['product_id' => $model->product_id, 'quantity' => 0]);
                }
                $stock->quantity += $model->quantity;
                $stock->save();

                // Сохраняем лог
                $log = new ActionLog();
                $log->user_id = Yii::$app->user->id;
                $log->action = 'incoming';
                $log->entity_type = 'incoming';
                $log->entity_id = $model->id;
                $log->created_at = date('Y-m-d H:i:s');
                $log->save();

                Yii::$app->session->setFlash('toast', 'Приход на ' . $model->quantity . ' ед. оформлен');
                return $this->redirect(['site/index']);
            }
        }

        return $this->render('create', ['model' => $model, 'products' => $products]);
    }
}
<?php
namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use app\models\Outgoing;
use app\models\Product;
use app\models\Stock;
use app\models\ActionLog;

class OutgoingController extends Controller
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
        $model = new Outgoing();
        $products = Product::find()->all();

        if ($model->load(Yii::$app->request->post())) {
            $stock = Stock::findOne(['product_id' => $model->product_id]);
            
            if (!$stock || $stock->quantity < $model->quantity) {
                Yii::$app->session->setFlash('error', 'Недостаточно товара на складе');
                return $this->render('create', ['model' => $model, 'products' => $products]);
            }

            $model->user_id = Yii::$app->user->id;
            $model->created_at = date('Y-m-d H:i:s');
            
            if ($model->save()) {
                $stock->quantity -= $model->quantity;
                $stock->save();

                $log = new ActionLog();
                $log->user_id = Yii::$app->user->id;
                $log->action = 'outgoing';
                $log->entity_type = 'outgoing';
                $log->entity_id = $model->id;
                $log->created_at = date('Y-m-d H:i:s');
                $log->save();

                Yii::$app->session->setFlash('toast', 'Расход на ' . $model->quantity . ' ед. оформлен');
                return $this->redirect(['site/index']);
            }
        }

        return $this->render('create', ['model' => $model, 'products' => $products]);
    }
}
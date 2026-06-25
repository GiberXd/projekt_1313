<?php
namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use app\models\Product;
use app\models\Stock;

class ProductController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index'],
                        'roles' => ['@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->isWorker();
                        }
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $products = Product::find()->with('stock')->all();
        return $this->render('index', ['products' => $products]);
    }

    public function actionCreate()
    {
        $model = new Product();
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $stock = new Stock(['product_id' => $model->id, 'quantity' => 0]);
            $stock->save();

            Yii::$app->session->setFlash('success', 'Товар создан');
            return $this->redirect(['index']);
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = Product::findOne($id);
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Товар обновлён');
            return $this->redirect(['index']);
        }
        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $product = Product::findOne($id);
        if ($product) {
            $product->delete();
            Yii::$app->session->setFlash('success', 'Товар удалён');
        }
        return $this->redirect(['index']);
    }
}
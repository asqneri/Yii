<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\FeedbackForm;

class FeedbackController extends Controller
{
    public function actionIndex()
    {
        $model = new FeedbackForm();
        $successMessage = null;

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $successMessage = 'Спасибо, ' . $model->name . '! Ваше сообщение отправлено: ' . $model->message;
        }

        return $this->render('index', [
            'model' => $model,
            'successMessage' => $successMessage,
        ]);
    }
}

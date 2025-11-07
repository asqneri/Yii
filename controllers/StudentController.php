<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Student;

class StudentController extends Controller
{
    public function actionIndex()
    {
        $data = Student::getData();
        return $this->render('index', ['data' => $data]);
    }
}
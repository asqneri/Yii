<?php
namespace app\models;
use yii\base\Model;

class Student extends Model
{
    public $name;
    public $surname;
    public $avg;

    public static function getData()
    {
        return [
            new self(['name' => 'Darya', 'surname' => 'Bochkova', 'avg' => 4.97]),
            new self(['name' => 'Mihail', 'surname' => 'Ivanov', 'avg' => 4.92]),
            new self(['name' => 'Ulia', 'surname' => 'Kovakova', 'avg' => 5.00]),
        ];
    }
    
}
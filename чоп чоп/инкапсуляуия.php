<?php
class cat
{
    public $name;
    public $color;
    public $weight;
    public function __construct( string $name, string $color)
    {
        $this->name = $name;
        $this->color = $color;
    }
    public function sayHello()
    {
        echo ' Хеллоу уебки ' . $this->name . ', моя шерсть цвета ' . $this->color . '<br>';
    }
    public function SetName(string $name)
    {
        $this->name = $name;
    }
    public function setColor(string $color)
    {
    $this->color = $color;
    }
    public function getName():string
    {
        return $this->name;
    }
    public function getColor(): string
    {
        return $this->color;
    }
}
$cat1 = new Cat('Я Кокос', 'пидорас');
$cat1->sayHello();
$cat1->SetName('Я Уебок');
$cat1->setColor('Бело-рыжий-пидорас');
$cat2 = new cat('Я Антон', 'Гомо');
$cat2 -> sayHello();
$cat1-> sayHello();
<?php

abstract class HumanAbstract
{
    private $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    abstract public function getGreetings(): string;
    abstract public function getMyNameIs(): string;

    public function introduceYourself(): string
    {
        return $this->getGreetings() . '! ' . $this->getMyNameIs() . ' ' . $this->getName() . '.';
    }
}

class RussianHuman extends HumanAbstract
{

    public function getGreetings(): string
    {
        return  'Привет заебал';
    }
    public function getMyNameIs(): string
    {
        return    'Я пидорас';
    }
}
class EnglishHuman extends HumanAbstract
{
    public function getGreetings(): string
    {
        return  'Hi';
    }
    public function getMyNameIs(): string
    {
        return  'My name is';
    }
}

$russian = new RussianHuman('Русланчик');

$english = new EnglishHuman('Imposter');

echo $russian->introduceYourself();
echo $english->introduceYourself();


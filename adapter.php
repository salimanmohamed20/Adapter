<?php

interface EatableInterface {
    public function eat();
}

class BigPlate {
    private $food;

    public function __construct($food) {
        $this->food = $food;
    }

    public function getFood() {
        return $this->food;
    }
}

class SmallPlateAdapter implements EatableInterface {

    public function __construct(private BigPlate $bigPlate) {
    }

    public function eat() {
        $food = $this->bigPlate->getFood();
        $smallPieces = explode(' ', $food); 
        return "Eating in small pieces: " . implode(', ', $smallPieces);
    }
}

$bigPlate = new BigPlate("Rice Chicken Vegetables");
$adapter = new SmallPlateAdapter($bigPlate);

echo $adapter->eat();

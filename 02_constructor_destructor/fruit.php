<?php
class Fruit {
    public $name;
    public $color;

    // Constructor
    public function __construct($name, $color) {
        $this->name = $name;
        $this->color = $color;
    }

    // Destructor
    public function __destruct() {
        echo "The fruit is {$this->name} and the color is {$this->color}.";
    }

    // Method to get fruit details
    public function getDetails(): string {
        return "The fruit is {$this->name} and the color is {$this->color}.";
    }
}

// Creating an object of Fruit
$apple = new Fruit("Apple", "red");

echo $apple->getDetails();
?>

<?php
// Parent class
class Animal {
    public $name;

    public function __construct($name) {
        $this->name = $name;
    }

    public function eat() {
        echo "{$this->name} is eating.\n";
    }
}

// Child class
class Dog extends Animal {
    public function bark() {
        echo "{$this->name} is barking.\n";
    }
}

// Usage
$dog = new Dog("Buddy");
$dog->eat();  // Inherited method
$dog->bark(); // Child method
?>

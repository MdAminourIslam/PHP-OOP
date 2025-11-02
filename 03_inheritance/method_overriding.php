<?php
// Parent class
class Vehicle {
    public function start() {
        echo "Vehicle is starting\n";
    }
}

// Child class
class Car extends Vehicle {
    // Override start method
    public function start() {
        echo "Car is starting with ignition\n";
    }
}

$car = new Car();
$car->start(); // Calls the overridden method
?>

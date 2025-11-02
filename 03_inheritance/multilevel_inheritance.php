<?php
// Grandparent class
class Person {
    public $name;

    public function __construct($name) {
        $this->name = $name;
    }

    public function introduce() {
        echo "Hi, my name is {$this->name}\n";
    }
}

// Parent class
class Employee extends Person {
    public $position;

    public function setPosition($position) {
        $this->position = $position;
    }

    public function work() {
        echo "{$this->name} is working as {$this->position}\n";
    }
}

// Child class
class Manager extends Employee {
    public function manage() {
        echo "{$this->name} is managing the team\n";
    }
}

$manager = new Manager("Alice");
$manager->introduce(); // Inherited from Person
$manager->setPosition("Project Manager"); // Inherited from Employee
$manager->work();     // Inherited from Employee
$manager->manage();   // Manager's own method
?>

<?php
class Student {
    public $name;
    function __construct($name) {
        $this->name = $name;
        echo "Welcome, $this->name!\n";
    }
    function __destruct() {
        echo "Goodbye, $this->name!";
    }
}
$st = new Student("Rasel");
?>
<?php
class Person {
    public $name;
    public $age;
    public function introduce() {
        echo "Hi, I'm $this->name and I'm $this->age years old.";
    }
}
$person1 = new Person();
$person1->name = "Aminour";
$person1->age = 22;
$person1->introduce();
?>
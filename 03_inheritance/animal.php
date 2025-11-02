<?php
class Animal {
    public function sound() {
        echo "Animal makes a sound\n";
    }
}
class Dog extends Animal {
    public function sound() {
        echo "Dog barks \n";
    }
}
class Cat extends Animal {
    public function sound() {
        echo "Cat meows \n";
    }
}
$dog = new Dog();
$dog->sound();
$cat = new Cat();
$cat->sound();
?>
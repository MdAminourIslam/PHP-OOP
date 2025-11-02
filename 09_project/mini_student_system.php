<?php
class Student {
    public $id;
    public $name;
    public $gpa;
    public function __construct($id, $name, $gpa) {
        $this->id = $id;
        $this->name = $name;
        $this->gpa = $gpa;
    }
    public function displayInfo() {
        echo "ID: $this->id | Name: $this->name | GPA: $this->gpa\n";
    }
}
class StudentManager {
    private $students = [];
    public function addStudent($student) {
        array_push($this->students, $student);
    }
    public function showAll() {
        foreach ($this->students as $st) {
            $st->displayInfo();
        }
    }
}
$st1 = new Student(1, "Alice", 4.00);
$st2 = new Student(2, "Bob", 3.48);
$st3 = new Student(2, "Jhon", 3.48);
$st4 = new Student(2, "Doe", 3.48);


$manager = new StudentManager();
$manager->addStudent($st1);
$manager->addStudent($st2);
$manager->addStudent($st3);
$manager->addStudent($st4);
$manager->showAll();
?>
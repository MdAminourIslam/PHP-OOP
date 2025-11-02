<?php
abstract class Shape {
    abstract public function area();
}

class Circle extends Shape {
    private $radius;
    public function __construct($radius) {
        $this->radius = $radius;
    }
    public function area() {
        return 3.1416 * $this->radius * $this->radius;
    }
}

class Rectangle extends Shape {
    private $width;
    private $height;
    public function __construct($w, $h) {
        $this->width = $w;
        $this->height = $h;
    }
    public function area() {
        return $this->width * $this->height;
    }
}
$c = new Circle(5);
echo "Circle area: " . $c->area() . "\n";
$r = new Rectangle(4, 6);
echo "Rectangle area: " . $r->area();
?>
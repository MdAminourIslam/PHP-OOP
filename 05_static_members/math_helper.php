<?php
class MathHelper {
    public static $pi = 3.1416;
    public static function add($a, $b) {
        return $a + $b;
    }
}
echo "PI value: " . MathHelper::$pi . "\n";
echo "Sum: " . MathHelper::add(10, 5);
?>


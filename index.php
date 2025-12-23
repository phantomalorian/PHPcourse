<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $radius = $_POST['radius'];
    $circumference = round(2 * pi() * $radius, 2);
    $area = round(pi() * pow($radius, 2), 2);
    $volume = round((4 / 3) * pi() * pow($radius, 3), 2);
    echo "Circumference: {$circumference} cm<br>";
    echo "Area: {$area} cm²<br>";
    echo "Volume: {$volume} cm³<br>";
}
?>
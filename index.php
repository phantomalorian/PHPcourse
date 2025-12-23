<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $counter = $_POST['counter'];
    for ($i = 1; $i <= $counter; $i++) {
        echo $i . "<br>";
    }
}
?>
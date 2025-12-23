<?php
if (isset($_POST['submit'])) {
    if (isset($_POST['foods'])) {
        foreach ($_POST['foods'] as $food) {
            echo "You like {$food}<br>";
        }
    }
}
?>
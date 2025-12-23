<?php
if (isset($_POST['confirm'])) {
    $credit_card = $_POST['credit_card'] ?? null;
    if ($credit_card != null) {
        echo "You selected {$credit_card}.";
    } else {
        echo "Please make a selection.";
    }
}
?>
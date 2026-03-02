<?php
function validateNumber($num) {
    return ($num >= 0);
}

function computeTotal($price, $qty) {
    return $price * $qty;
}

function redirect($page) {
    header("Location: $page");
    exit();
}
?>

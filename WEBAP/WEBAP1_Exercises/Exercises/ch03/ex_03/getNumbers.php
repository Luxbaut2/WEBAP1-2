<?php
if (isset($_GET["number"])) {
    $number = $_GET["number"];
    for ($i = 1; $i <= $number; $i++) {
        echo "<li>" . $i . "</li>";
    }
}
?>
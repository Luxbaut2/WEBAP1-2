<?php
$classes = array("4TPIF", "3TPIF", "2TPIF", "1TPIF", "4GIG", "3GIG", "2GIG", "1GIG");

if (isset($_GET["input"])) {
    $input = $_GET["input"];
    // TODO: output one <li> element per class
    foreach ($classes as $class) {
        if (str_contains($class, $input)) {
            echo "<li>" . $class . "</li>";
        }
    }
}

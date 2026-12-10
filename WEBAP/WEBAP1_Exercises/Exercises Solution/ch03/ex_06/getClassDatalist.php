<?php
$classes = array("4TPIF", "3TPIF", "2TPIF", "1TPIF", "4GIG", "3GIG", "2GIG", "1GIG");

$input = $_GET["input"] ?? "";

foreach ($classes as $class)
{
    // stripos: case-insensitive search, returns false if not found
    if ($input === "" || stripos($class, $input) !== false)
    {
        echo "<option value='$class'>";
    }
}
?>

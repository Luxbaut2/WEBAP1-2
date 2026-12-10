<?php
$max = (int)($_GET["input"] ?? 25);

for ($i = 1; $i <= $max; $i++)
{
    echo "<li>$i</li>";
}
?>

<?php
$start = microtime(true);
echo "Start<br>";
usleep(50000);
echo "PHP Done in " . (microtime(true) - $start) . " detik";
?>

<?php
$path = 'C:\xampp\htdocs\newhamster\resources\views\admin\referral-history.blade.php';
$content = file_get_contents($path);
$content = str_replace('\$', '$', $content);
file_put_contents($path, $content);
echo "Fixed backslashes. File size: " . filesize($path) . " bytes\n";

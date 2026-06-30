<?php
$content = file_get_contents('resources/views/consultation.blade.php');
$content = preg_replace('/\s*dark:[A-Za-z0-9\-]+\/?([0-9]*)/', '', $content);
file_put_contents('resources/views/consultation.blade.php', $content);
echo "Done";

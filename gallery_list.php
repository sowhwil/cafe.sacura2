<?php
$dir = __DIR__ . '/uploads';
if (!is_dir($dir)) { echo json_encode([]); exit; }
$files = array_values(array_filter(scandir($dir), function($f){
    return preg_match('/\.(jpe?g|png|webp)$/i',$f);
}));
header('Content-Type: application/json');
echo json_encode($files);

<?php
$files = [
    'c:\Users\ROG STRIX\mitrareka\resources\views\admin\company-profile.blade.php',
    'c:\Users\ROG STRIX\mitrareka\resources\views\admin\legalities.blade.php'
];

foreach ($files as $file) {
    $content = file_get_contents($file);
    // Remove the remaining problematic CSS
    $content = str_replace('.sidebar-nav a,.sidebar-nav a:hover,.sidebar-services summary:hover{background:rgba(255,255,255,.08);color:#fff}', '', $content);
    $content = str_replace('.sidebar.open{transform:translateX(0)}', '', $content);
    file_put_contents($file, $content);
}
echo "Cleaned up residual sidebar CSS!";

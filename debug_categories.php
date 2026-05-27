<?php
$_SERVER['DOCUMENT_ROOT'] = 'C:/xampp/htdocs';
require 'config/database.php';
require 'includes/functions.php';

$cats = getCategories();
if (!$cats) {
    echo 'query failed: ' . mysqli_error($conn) . "\n";
    exit;
}

echo 'count=' . mysqli_num_rows($cats) . "\n";
while ($c = mysqli_fetch_assoc($cats)) {
    echo $c['id'] . ' ' . $c['name'] . ' ' . $c['slug'] . "\n";
}

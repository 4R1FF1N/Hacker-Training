<?php
// 1. Command Line / Terminal -> "php -S localhost:5000"
//2. Browser > "http://localhost:5000/ssrf1.php?url=file:///etc/passwd"

if (isset($_GET['url'])) {
    $url = $_GET['url'];
    $content = file_get_contents($url);
    echo $content;
} else {
    echo "Please provide a 'url' parameter.";
}
?>

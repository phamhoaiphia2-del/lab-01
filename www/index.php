<?php
$id = isset($_GET['id']) ? $_GET['id'] : '1';
echo "<h1>Web Server (PHP + Apache) đang hoạt động!</h1>";
echo "<p>Tham số ID hiện tại: " . htmlspecialchars($id) . "</p>";
?>
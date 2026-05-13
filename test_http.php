<?php
$response = file_get_contents('http://127.0.0.1:8000/api/cashier/orders/kanban');
echo "Response Length: " . strlen($response) . "\n";
echo "Response Start: " . substr($response, 0, 100) . "\n";

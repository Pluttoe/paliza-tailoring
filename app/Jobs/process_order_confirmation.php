<?php

require_once __DIR__.'/../../config/init.php';

use App\Utils\Utilities;

$response = $orderController->confirmOrder(Utilities::sanitize($_POST['order_id']));

echo $response;
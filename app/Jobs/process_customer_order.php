<?php

require_once __DIR__.'/../../config/init.php';

use App\Utils\Utilities;

$top_keys = ['bust', 'top_waist', 'shoulder', 'sleeve_length', 'armhole', 'neck', 'shirt_length'];
$bottom_keys = ['bottom_waist', 'hips', 'thigh', 'ankle', 'short_length'];

$data = array();
$tops = array();
$bottoms = array();

foreach ($_POST as $key => $value) {
  if (in_array($key, $top_keys)) {
    $tops[$key] = Utilities::sanitize($value);
  } elseif (in_array($key, $bottom_keys)) {
    $bottoms[$key] = Utilities::sanitize($value);
  } else {
    $data[$key] = Utilities::sanitize($value);
  }
}

$data['top_measurement'] = $tops;
$data['bottom_measurement'] = $bottoms;

$response = $orderController->insertCustomerOrder($data);

echo $response;
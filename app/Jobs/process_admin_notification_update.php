<?php

require_once __DIR__.'/../../config/init.php';

use App\Utils\Utilities;

$helper->query("SELECT * FROM `admin_notifications` WHERE `notif_id` = ?", [Utilities::sanitize($_POST['notif_id'])]);

if($helper->rowCount() > 0){
  $message_data = $helper->fetch();

  $helper->query("UPDATE `admin_notifications` SET `notif_status` = ? WHERE `notif_id` = ?", ['Read', Utilities::sanitize($_POST['notif_id'])]);

  $message = $message_data->notif_type == 'New Order' ? 'update-order/'.$message_data->order_id : 'order/'.$message_data->order_id;

  echo Utilities::response('success', $message);
} else{
  echo Utilities::response('error', 'An erro occurred');
}
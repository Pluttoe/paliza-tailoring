<?php

require_once __DIR__.'/../../config/init.php';

use App\Utils\Utilities;

if(empty($_POST['gcash_acc_name']) || empty($_POST['gcash_acc_number'])){
  echo Utilities::response('error', 'Fill up all fields');
} else{
  $helper->query("SELECT * FROM `system_settings`");
  
  if($helper->rowCount() > 0){
    $helper->query("UPDATE `system_settings` SET `gcash_acc_name` = ?, `gcash_acc_no` = ?", [Utilities::sanitize($_POST['gcash_acc_name']), Utilities::sanitize($_POST['gcash_acc_number'])]);
  } else{
    $helper->query("INSERT INTO `system_settings` (`gcash_acc_name`, `gcash_acc_no`) VALUES (?, ?)", [Utilities::sanitize($_POST['gcash_acc_name']), Utilities::sanitize($_POST['gcash_acc_number'])]);
  }

  echo Utilities::response('success', 'GCash was set up successfully');
}


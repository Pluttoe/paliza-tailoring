<?php

require_once __DIR__.'/../../config/init.php';

use App\Utils\Utilities;

$helper->query("SELECT * FROM `notifications` WHERE `user_id` = ? AND `notif_status` = ?", [$_SESSION['uid'], 'Unread']);

if($helper->rowCount() > 0){
  $helper->query("UPDATE `notifications` SET `notif_status` = ? WHERE `user_id` = ?", ['Read', $_SESSION['uid']]);
}

echo Utilities::response('success', 'success');
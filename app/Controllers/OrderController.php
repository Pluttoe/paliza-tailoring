<?php

namespace App\Controllers;

use stdClass;
use App\Utils\DbHelper;
use App\Utils\Utilities;

class OrderController
{
  private $helper;

  public function __construct(DbHelper $helper)
  {
    $this->helper = $helper;
  }

  public function show(): array
  {
    if(Utilities::isAdmin()) $this->helper->query("SELECT * FROM `orders` ORDER BY CASE WHEN `order_status` = 'Confirmed' OR `order_status` = 'On Going' THEN 1 WHEN `order_status` = 'Declined' OR `order_status` = 'Completed' THEN 2 ELSE 0 END, `order_status` DESC");
    else $this->helper->query("SELECT * FROM `orders` WHERE `user_id` = ? ORDER BY `id` DESC", [$_SESSION['uid']]);

    return $this->helper->fetchAll();
  }

  public function showOne(string $id): stdClass
  {
    $this->helper->query("SELECT * FROM `orders` WHERE `order_id` = ?", [$id]);
    return $this->helper->fetch();
  }

  public function insertNewOrder(array $data): string
  {
    $order_id = Utilities::uuid();

    $referrence_number = $data['referrence_no'];
    $bottom_type = $data['bottom_type'];
    $top_measurements = $data['top_measurement'];
    $bottom_measurements = $data['bottom_measurement'];
    unset($data['bottom_type'], $data['referrence_no'], $data['top_measurement'], $data['bottom_measurement']);

    foreach($data as $field){
      if(empty($field)) return Utilities::response('error', 'Fill up all fields');
    }

    if($data['payment_method'] == "GCash" && empty($referrence_number)) return Utilities::response('error', 'Provide the gcash referrence no');

    if($data['package_type'] == "Pair" || $data['package_type'] == "Bottoms only"){
      if(empty($bottom_type)) return Utilities::response('error', 'Select a bottom type');
    }

    $this->helper->startTransaction();

    if($data['package_type'] == "Pair" || $data['package_type'] == "Tops only"){
      foreach($top_measurements as $top_measurement){
        if(empty($top_measurement)) return Utilities::response('error', 'Fill all of the top measurements');
      }
    }

    if($data['package_type'] == "Pair" || $data['package_type'] == "Bottoms only"){
      foreach($bottom_measurements as $bottom_measurement){
        if(empty($bottom_measurement)) return Utilities::response('error', 'Fill all of the bottom measurements');
      }
    }

    $this->helper->query("INSERT INTO `orders` (`order_id`, `order_no`, `customer_name`, `gender`, `contact_number`, `deadline`, `amount`, `paid_amount`, `payment_method`, `referrence_no`, `order_type`, `labor_type`, `package_type`, `bottom_type`, `school`, `quantity`, `order_status`, `date_created`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, current_timestamp())", [$order_id, Utilities::generateOrderNo(), $data['customer_name'], $data['gender'], $data['contact_number'], $data['deadline'], $data['amount'], $data['paid_amount'], $data['payment_method'], $referrence_number, $data['type'], $data['labor_type'], $data['package_type'], $bottom_type, $data['school'], $data['quantity'], 'Confirmed']);
    if($this->helper->rowCount() < 1) return Utilities::response('error', 'Order cannot be processed');

    if($data['package_type'] == "Pair" || $data['package_type'] == "Tops only"){
      $this->helper->query("INSERT INTO `order_top_measurement` (`order_id`, `bust`, `top_waist`, `shoulder_width`, `sleeve_length`, `armhole`, `neck`, `top_length`, `date_created`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, current_timestamp())", [$order_id, $top_measurements['bust'], $top_measurements['top_waist'], $top_measurements['shoulder'], $top_measurements['sleeve_length'], $top_measurements['armhole'], $top_measurements['neck'], $top_measurements['shirt_length']]);

      if($this->helper->rowCount() < 1){
        $this->helper->rollback();
        return Utilities::response('error', 'Order cannot be processed');
      }
    }

    if($data['package_type'] == "Pair" || $data['package_type'] == "Bottoms only"){
      $this->helper->query("INSERT INTO `order_bottom_measurement` (`order_id`, `bottom_waist`, `hips`, `thigh`, `ankle`, `bottom_length`, `date_created`) VALUES (?, ?, ?, ?, ?, ?, current_timestamp())", [$order_id, $bottom_measurements['bottom_waist'], $bottom_measurements['hips'], $bottom_measurements['thigh'], $bottom_measurements['ankle'], $bottom_measurements['short_length']]);

      if($this->helper->rowCount() < 1){
        $this->helper->rollback();
        return Utilities::response('error', 'Order cannot be processed');
      }
    }

    $this->helper->commit();
    return Utilities::response('success', 'Order created');
  }

  public function updateOrder(array $data): string
  {
    $bottom_type = $data['bottom_type'];
    $top_measurements = $data['top_measurement'];
    $bottom_measurements = $data['bottom_measurement'];
    unset($data['bottom_type'], $data['top_measurement'], $data['bottom_measurement']);

    foreach($data as $field){
      if(empty($field)) return Utilities::response('error', 'Fill up all fields');
    }

    if($data['package_type'] == "Pair" || $data['package_type'] == "Bottoms only"){
      if(empty($bottom_type)) return Utilities::response('error', 'Select a bottom type');
    }

    if($data['package_type'] == "Pair" || $data['package_type'] == "Tops only"){
      foreach($top_measurements as $top_measurement){
        if(empty($top_measurement)) return Utilities::response('error', 'Fill all of the top measurements');
      }
    }

    if($data['package_type'] == "Pair" || $data['package_type'] == "Bottoms only"){
      foreach($bottom_measurements as $bottom_measurement){
        if(empty($bottom_measurement)) return Utilities::response('error', 'Fill all of the bottom measurements');
      }
    }

    $this->helper->query("UPDATE `orders` SET `customer_name` = ?, `gender` = ?, `contact_number` = ?, `deadline` = ?, `amount` = ?, `paid_amount` = ?, `payment_method` = ?, `order_type` = ?, `labor_type` = ?, `package_type` = ?, `bottom_type` = ?, `school` = ?, `quantity` = ?, `order_status` = ? WHERE `order_id` = ?", [$data['customer_name'], $data['gender'], $data['contact_number'], $data['deadline'], $data['amount'], $data['paid_amount'], $data['payment_method'], $data['type'], $data['labor_type'], $data['package_type'], $bottom_type, $data['school'], $data['quantity'], $data['status'], $data['oid']]);

    if($data['package_type'] == "Pair" || $data['package_type'] == "Tops only"){
      $this->helper->query("UPDATE `order_top_measurement` SET `bust` = ?, `top_waist` = ?, `shoulder_width` = ?, `sleeve_length` = ?, `armhole` = ?, `neck` = ?, `top_length` = ? WHERE `order_id` = ?", [$top_measurements['bust'], $top_measurements['top_waist'], $top_measurements['shoulder'], $top_measurements['sleeve_length'], $top_measurements['armhole'], $top_measurements['neck'], $top_measurements['shirt_length'], $data['oid']]);
    }

    if($data['package_type'] == "Pair" || $data['package_type'] == "Bottoms only"){
      $this->helper->query("UPDATE `order_bottom_measurement` SEt `bottom_waist` = ?, `hips` = ?, `thigh` = ?, `ankle` = ?, `bottom_length` = ? WHERE `order_id` = ?", [$bottom_measurements['bottom_waist'], $bottom_measurements['hips'], $bottom_measurements['thigh'], $bottom_measurements['ankle'], $bottom_measurements['short_length'], $data['oid']]);
    }

    return Utilities::response('success', 'Order updated');
  }
  
  public function insertCustomerOrder(array $data): string
  {
    $bottom_type = $data['bottom_type'];
    $top_measurements = $data['top_measurement'];
    $bottom_measurements = $data['bottom_measurement'];
    unset($data['bottom_type'], $data['top_measurement'], $data['bottom_measurement']);

    if (Utilities::isArrayValueEmpty($data)) {
      return Utilities::response('error', 'Fill up all fields');
    }

    if (
      in_array($data['package_type'], ['Pair', 'Bottoms only'])
      && empty($bottom_type)
    ) {
      return Utilities::response('error', 'Select a bottom type');
    }

    if (
      in_array($data['package_type'], ['Pair', 'Tops only'])
      && Utilities::isArrayValueEmpty($top_measurements)
    ) {
      return Utilities::response('error', 'Fill all of the top measurements');
    }

    if (
      in_array($data['package_type'], ['Pair', 'Bottoms only'])
      && Utilities::isArrayValueEmpty($bottom_measurements)
    ) {
      return Utilities::response('error', 'Fill all of the bottom measurements');
    }

    $this->helper->startTransaction();
    $order_id = Utilities::uuid();
    $order_no = Utilities::generateOrderNo();
    $user_id = $_SESSION['uid'];

    $insert_order_query = 'INSERT INTO `orders` (`order_id`, `order_no`, `user_id`, `order_type`, `labor_type`, `package_type`, `bottom_type`, `school`, `quantity`, `date_created`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, current_timestamp())';
    $insert_order_params = [$order_id, $order_no, $user_id, $data['type'], $data['labor_type'], $data['package_type'], $bottom_type, $data['school'], $data['quantity']];
    $this->helper->query($insert_order_query, $insert_order_params);

    if ($this->helper->rowCount() < 1) {
      return Utilities::response('error', 'Order cannot be processed');
    } 

    if (in_array($data['package_type'], ['Pair', 'Tops only'])) {
      $insert_top_measurement_query = 'INSERT INTO `order_top_measurement` (`order_id`, `bust`, `top_waist`, `shoulder_width`, `sleeve_length`, `armhole`, `neck`, `top_length`, `date_created`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, current_timestamp())';
      $insert_top_measurement_params = [$order_id, $top_measurements['bust'], $top_measurements['top_waist'], $top_measurements['shoulder'], $top_measurements['sleeve_length'], $top_measurements['armhole'], $top_measurements['neck'], $top_measurements['shirt_length']];
      $this->helper->query($insert_top_measurement_query, $insert_top_measurement_params);

      if ($this->helper->rowCount() < 1) {
        $this->helper->rollback();
        return Utilities::response('error', 'Order cannot be processed');
      }
    }

    if (in_array($data['package_type'], ['Pair', 'Bottoms only'])) {
      $insert_bottom_measurement_query = 'INSERT INTO `order_bottom_measurement` (`order_id`, `bottom_waist`, `hips`, `thigh`, `ankle`, `bottom_length`, `date_created`) VALUES (?, ?, ?, ?, ?, ?, current_timestamp())';
      $insert_bottom_measurement_params = [$order_id, $bottom_measurements['bottom_waist'], $bottom_measurements['hips'], $bottom_measurements['thigh'], $bottom_measurements['ankle'], $bottom_measurements['short_length']];
      $this->helper->query($insert_bottom_measurement_query, $insert_bottom_measurement_params);

      if ($this->helper->rowCount() < 1) {
        $this->helper->rollback();
        return Utilities::response('error', 'Order cannot be processed');
      }
    }

    $notification_id = Utilities::uuid();
    $notif_type = 'New Order';
    $status = 'Unread';

    $insert_notification_query = 'INSERT INTO `admin_notifications` (`notif_id`, `user_id`, `order_id`, `notif_type`, `notif_status`, `date_created`) VALUES (?, ?, ?, ?, ?, current_timestamp())';
    $insert_notification_params = [$notification_id, $user_id, $order_id, $notif_type, $status];
    $this->helper->query($insert_notification_query, $insert_notification_params);

    if ($this->helper->rowCount() < 1) {
      $this->helper->rollback();
      return Utilities::response('error', 'Order cannot be processed');
    }

    $this->helper->commit();
    return Utilities::response('success', 'We received your order');
  }

  public function updateCustomerOrder(array $data): string
  {
    $bottom_type = $data['bottom_type'];
    $top_measurements = $data['top_measurement'];
    $bottom_measurements = $data['bottom_measurement'];
    unset($data['bottom_type'], $data['top_measurement'], $data['bottom_measurement']);

    foreach($data as $field){
      if(empty($field)) return Utilities::response('error', 'Fill up all fields');
    }

    if($data['package_type'] == "Pair" || $data['package_type'] == "Bottoms only"){
      if(empty($bottom_type)) return Utilities::response('error', 'Select a bottom type');
    }

    if($data['package_type'] == "Pair" || $data['package_type'] == "Tops only"){
      foreach($top_measurements as $top_measurement){
        if(empty($top_measurement)) return Utilities::response('error', 'Fill all of the top measurements');
      }
    }

    if($data['package_type'] == "Pair" || $data['package_type'] == "Bottoms only"){
      foreach($bottom_measurements as $bottom_measurement){
        if(empty($bottom_measurement)) return Utilities::response('error', 'Fill all of the bottom measurements');
      }
    }

    $this->helper->query("UPDATE `orders` SET `deadline` = ?, `order_type` = ?, `labor_type` = ?, `package_type` = ?, `bottom_type` = ?, `school` = ?, `quantity` = ? WHERE `order_id` = ?", [$data['deadline'], $data['type'], $data['labor_type'], $data['package_type'], $bottom_type, $data['school'], $data['quantity'], $data['oid']]);

    if($data['package_type'] == "Pair" || $data['package_type'] == "Tops only"){
      $this->helper->query("UPDATE `order_top_measurement` SET `bust` = ?, `top_waist` = ?, `shoulder_width` = ?, `sleeve_length` = ?, `armhole` = ?, `neck` = ?, `top_length` = ? WHERE `order_id` = ?", [$top_measurements['bust'], $top_measurements['top_waist'], $top_measurements['shoulder'], $top_measurements['sleeve_length'], $top_measurements['armhole'], $top_measurements['neck'], $top_measurements['shirt_length'], $data['oid']]);
    }

    if($data['package_type'] == "Pair" || $data['package_type'] == "Bottoms only"){
      $this->helper->query("UPDATE `order_bottom_measurement` SET `bottom_waist` = ?, `hips` = ?, `thigh` = ?, `ankle` = ?, `bottom_length` = ? WHERE `order_id` = ?", [$bottom_measurements['bottom_waist'], $bottom_measurements['hips'], $bottom_measurements['thigh'], $bottom_measurements['ankle'], $bottom_measurements['short_length'], $data['oid']]);
    }

    return Utilities::response('success', 'Order was updated');
  }

  public function updateCustomerOrderStatus(array $data): string
  {
    foreach($data as $field){
      if(empty($field)) return Utilities::response('error', 'Fill up all fields');
    }

    $this->helper->startTransaction();

    $this->helper->query("UPDATE `orders` SET `paid_amount` = ?, `order_status` = ? WHERE `order_id` = ?", [$data['paid_amount'], $data['status'], $data['oid']]);

    if($data['status'] == "Ongoing"){
      $this->helper->query("INSERT INTO `notifications` (`user_id`, `order_id`, `notif_type`, `notif_status`, `date_created`) VALUES (?, ?, ?, ?, current_timestamp())", [$data['uid'], $data['oid'], 'Ongoing', 'Unread']);
    }
    
    if($data['status'] == "Completed"){
      $this->helper->query("INSERT INTO `notifications` (`user_id`, `order_id`, `notif_type`, `notif_status`, `date_created`) VALUES (?, ?, ?, ?, current_timestamp())", [$data['uid'], $data['oid'], 'Completed', 'Unread']);
    }

    if($this->helper->rowCount() < 1){
      $this->helper->rollback();
      return Utilities::response('error', 'An error occurred');
    } 

    $this->helper->commit();
    return Utilities::response('success', 'Update success');
  }

  public function setOrderAmount(array $data): string
  {
    foreach($data as $field){
      if(empty($field)) return Utilities::response('error', 'Enter order amount');
    }

    $this->helper->startTransaction();

    $this->helper->query("UPDATE `orders` SET `amount` = ? WHERE `order_id` = ?", [$data['amount'], $data['oid']]);

    $this->helper->query("INSERT INTO `notifications` (`user_id`, `order_id`, `notif_type`, `notif_status`, `date_created`) VALUES (?, ?, ?, ?, current_timestamp())", [$data['uid'], $data['oid'], 'Set Amount', 'Unread']);
    if($this->helper->rowCount() < 1){
      $this->helper->rollback();
      return Utilities::response('error', 'An error occurred');
    } 

    $this->helper->commit();
    return Utilities::response('success', 'Order amount set');
  }

  public function sendPayment(array $data): string
  {
    $referrence_number = $data['referrence_no'];
    unset($data['referrence_no']);

    foreach($data as $field){
      if(empty($field)) return Utilities::response('error', 'Fill up all fields');
    }

    if($data['payment_method'] == "GCash" && empty($referrence_number)) return Utilities::response('error', 'Provide gcash referrence no');

    $this->helper->startTransaction();

    $this->helper->query("UPDATE `orders` SET `paid_amount` = ?, `payment_method` = ?, `referrence_no` = ? WHERE `order_id` = ?", [$data['amount'], $data['payment_method'], $referrence_number, $data['oid']]);

    $this->helper->query("INSERT INTO `admin_notifications` (`notif_id`, `user_id`, `order_id`, `notif_type`, `notif_status`, `date_created`) VALUES (?, ?, ?, ?, ?, current_timestamp())", [Utilities::uuid(), $_SESSION['uid'], $data['oid'], 'Payment Sent', 'Unread']);
    if($this->helper->rowCount() < 1){
      $this->helper->rollback();
      return Utilities::response('error', 'An error occurred');
    } 

    $this->helper->commit();
    return Utilities::response('success', 'Payment sent. Wait for confirmation');
  }

  public function confirmOrder(string $id): string
  {
    if(empty($id)) return Utilities::response('error', 'An error occurred');

    $this->helper->query("SELECT * FROM `orders` WHERE `order_id` = ?", [$id]);
    if($this->helper->rowCount() < 1) return Utilities::response('error', 'An error occurred');

    $order_data = $this->helper->fetch();
    $this->helper->startTransaction();

    $this->helper->query("UPDATE `orders` SET `order_status` = ? WHERE `order_id` = ?", ['Confirmed', $id]);

    $this->helper->query("INSERT INTO `notifications` (`user_id`, `order_id`, `notif_type`, `notif_status`, `date_created`) VALUES (?, ?, ?, ?, current_timestamp())", [$order_data->user_id, $id, 'Order Confirmed', 'Unread']);
    if($this->helper->rowCount() < 1){
      $this->helper->rollback();
      return Utilities::response('error', 'An error occurred');
    } 

    $this->helper->commit();
    return Utilities::response('success', 'Order confirmed');
  }

  public function declineOrder(string $id): string
  {
    if (empty($id)) {
      return Utilities::response('error', 'An error occurred');
    }

    $this->helper->query("SELECT * FROM `orders` WHERE `order_id` = ?", [$id]);
    if ($this->helper->rowCount() < 1) {
      return Utilities::response('error', 'An error occurred');
    } 

    $order_data = $this->helper->fetch();
    $this->helper->startTransaction();

    $this->helper->query("UPDATE `orders` SET `order_status` = ? WHERE `order_id` = ?", ['Declined', $id]);

    $this->helper->query("INSERT INTO `notifications` (`user_id`, `order_id`, `notif_type`, `notif_status`, `date_created`) VALUES (?, ?, ?, ?, current_timestamp())", [$order_data->user_id, $id, 'Order Declined', 'Unread']);
    if ($this->helper->rowCount() < 1) {
      $this->helper->rollback();
      return Utilities::response('error', 'An error occurred');
    } 

    $this->helper->commit();
    return Utilities::response('success', 'Order Declined');
  }

  public function getCustomerOrderHistory(string $id): array
  {
    $this->helper->query('SELECT * FROM `orders` o LEFT JOIN `accounts` a ON o.user_id=a.user_id WHERE o.user_id = ? ORDER BY o.id DESC', [$id]);
    return $this->helper->fetchAll();
  }
}
<?php

namespace App\Controllers;

use stdClass;
use App\Utils\DbHelper;
use App\Utils\Email;
use App\Utils\Utilities;

class MessageController
{
  private $helper;
  private $mail;

  public function __construct(DbHelper $helper)
  {
    $this->helper = $helper;
    $this->mail = new Email();
  }

  public function show(): array
  {
    $this->helper->query("SELECT * FROM `messages` ORDER BY `id` DESC");
    return $this->helper->fetchAll();
  }

  public function showOne(string $id): stdClass
  {
    $this->helper->query("SELECT * FROM `messages` WHERE `message_id` = ?", [$id]);
    return $this->helper->fetch();
  }
  
  public function insert(array $data): string
  {
    foreach($data as $field){
      if(empty($field)) return Utilities::response('error', 'Fill up all fields');
    }

    $this->helper->query("INSERT INTO messages (message_id, fullname, email, contact_number, message, message_status, date_created) VALUES (?, ?, ?, ?, ?, ?, current_timestamp())", [Utilities::uuid(), $data['fullname'], $data['email'], $data['contact_number'], $data['message'], 'Unread']);
    if($this->helper->rowCount() < 1) return Utilities::response('error', 'Message not sent');

    return Utilities::response('success', 'Thankyou for reaching out');
  }

  public function update(array $data): string
  {
    foreach($data as $field){
      if(empty($field)) return Utilities::response('error', 'Write your reply');
    }

    $this->helper->query("SELECT * FROM `messages` WHERE `message_id` = ?", [$data['mid']]);
    if($this->helper->rowCount() < 1) return Utilities::response('error', 'An error occurred');

    $message_data = $this->helper->fetch();
    $this->helper->startTransaction();

    $this->helper->query("UPDATE `messages` SET `reply` = ?, `message_status` = ? WHERE `message_id` = ?", [$data['reply'], 'Read', $data['mid']]);
    if($this->helper->rowCount() < 1) return Utilities::response('error', 'An error occurred');

    $body = '
      <div">
        <p style="margin-bottom: 30px;">Dear <b>'.$message_data->fullname.'</b>,</p>
        <p style="text-indent: 20px;">I hope this message finds you well. Thank you for reaching out to us through our "Get in Touch" form. We greatly appreciate your interest in Paliza Tailoring and for taking the time to contact us.</p>
        <p style="text-indent: 20px;">'.$data['reply'].'</p>
        <p style="text-indent: 20px; margin-bottom: 30px;">If you have any further questions or if there`s anything else we can assist you with, please don`t hesitate to let us know. We value your feedback and the opportunity to serve you.</p>
        <p style="line-height: 0;">Warm regards,</p>
        <p><b>Paliza Tailoring Management</b></p>
      </div>
    ';

    $altbody = 'I hope this message finds you well. Thank you for reaching out to us through our "Get in Touch" form. We greatly appreciate your interest in Cyprin Inspired Closet and for taking the time to contact us. '.$data['reply'].'. If you have any further questions or if there`s anything else we can assist you with, please don`t hesitate to let us know. We value your feedback and the opportunity to serve you..';

    $params = array(
      'email' => $message_data->email,
      'fullname' => $message_data->fullname,
      'subject' => 'Thank You for Getting In Touch',
      'body' => $body,
      'altbody' => $altbody
    );

    if(!$this->mail->sendEmail($params)){
      $this->helper->rollback();
      return Utilities::response('error', 'Message not sent');
    }

    $this->helper->commit();
    return Utilities::response('success', 'Message sent');
  }
}
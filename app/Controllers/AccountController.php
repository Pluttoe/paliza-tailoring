<?php

namespace App\Controllers;

use stdClass;
use App\Utils\DbHelper;
use App\Utils\Utilities;
use App\Utils\FileUpload;

class AccountController extends FileUpload
{
  private $helper;

  public function __construct(DbHelper $helper)
  {
    parent::__construct('../../uploads/users/');
    $this->helper = $helper;
  }

  public function show(): array
  {
    $this->helper->query("SELECT * FROM `accounts` WHERE NOT `role_id` = ? ORDER BY `id` DESC", ['ef538a03-5045-11ee-9f3e-088fc30176f9']);
    return $this->helper->fetchAll();
  }

  public function showOne(string $id): stdClass
  {
    $this->helper->query("SELECT * FROM `accounts` a LEFT JOIN `roles` r ON a.role_id=r.role_id WHERE a.user_id = ?", [$id]);
    return $this->helper->fetch();
  }
  
  public function update(array $data): string
  {
    foreach($data as $field){
      if(empty($field)) return Utilities::response('error', 'Fill up all fields');
    }

    if(strlen($data['contact_number']) < 11) return Utilities::response('error', 'Input 11 digit number');
    if(!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) return Utilities::response('error', 'Invalid email address');

    $this->helper->query("SELECT * FROM `accounts` WHERE NOT `user_id` = ? AND `contact_number` = ?", [$_SESSION['uid'], $data['contact_number']]);
    if($this->helper->rowCount() > 0) return Utilities::response('error', 'Phone number already exist');

    $this->helper->query("SELECT * FROM `accounts` WHERE NOT `user_id` = ? AND `email` = ?", [$_SESSION['uid'], $data['email']]);
    if($this->helper->rowCount() > 0) return Utilities::response('error', 'Email already exist');

    $this->helper->query("UPDATE `accounts` SET `firstname` = ?, `middlename` = ?, `lastname` = ?, `gender` = ?, `contact_number` = ?, `email` = ?, `address` = ? WHERE `user_id` = ?", [$data['firstname'], $data['middlename'], $data['lastname'], $data['gender'], $data['contact_number'], $data['email'], $data['address'], $_SESSION['uid']]);

    return Utilities::response('success', 'Account details was updated');
  }

  public function changePassword(array $data): string
  {
    foreach($data as $field){
      if(empty($field)) return Utilities::response('error', 'Fill up all fields');
    }

    if($data['new_password'] != $data['confirm_password']) return Utilities::response('error', 'Password not macthed');

    $this->helper->query("SELECT * FROM `accounts` WHERE `user_id` = ?", [$_SESSION['uid']]);
    if($this->helper->rowCount() < 1) return Utilities::response('error', 'An error occurred');

    $account_data = $this->helper->fetch();

    if(!password_verify($data['current_password'], $account_data->password)) return Utilities::response('error', 'Incorrect account password');

    $this->helper->query("UPDATE `accounts` SET `password` = ? WHERE `user_id` = ?", [Utilities::hashPassword($data['new_password']), $_SESSION['uid']]);

    return Utilities::response('success', 'Password was changed');
  }

  public function uploadProfile(): string
  {
    $this->setFile($_FILES['profile']);

    if(!$this->isUploading()) return Utilities::response('error', 'Upload an image');

    $this->helper->startTransaction();
    $file = $_SESSION['uid'].".jpg";

    $this->helper->query("UPDATE `accounts` SET `profile` = ? WHERE `user_id` = ?", [1, $_SESSION['uid']]);

    if(!$this->isUploadSuccess($file)){
      $this->helper->rollback();
      return Utilities::response('error', 'Upload failed');
    } 

    $this->helper->commit();
    return Utilities::response('success', 'Upload success');
  }

  public function changeAccountStatus(string $id): string
  {
    if(empty($id)) return Utilities::response('error', 'An error occurred');

    $this->helper->query("SELECT * FROM `accounts` WHERE `user_id` = ?", [$id]);
    if($this->helper->rowCount() < 1) return Utilities::response('error', 'An error occurred');

    $account_data = $this->helper->fetch();
    $status = $account_data->is_block == 0 ? 1 : 0;
    $message = $account_data->is_block == 0 ? 'blocked' : 'unblocked';

    $this->helper->query("UPDATE `accounts` SET `is_block` = ? WHERE `user_id` = ?", [$status, $id]);

    return Utilities::response('success', 'Account was '.$message);
  }
}
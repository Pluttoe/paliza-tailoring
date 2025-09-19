<?php

namespace App\Providers;

use App\Utils\Utilities;
use App\Utils\DbHelper;
use App\Utils\FileUpload;

class AuthProvider
{
  private $helper;
  private $idUpload;
  private $selfieUpload;

  public function __construct(DbHelper $helper)
  {
    $this->helper = $helper;
    $this->idUpload = new FileUpload('../../uploads/id/');
    $this->selfieUpload = new FileUpload('../../uploads/selfie/');
  }

  public function register(array $data): string
  {
    if (Utilities::isArrayValueEmpty($data)) {
      return Utilities::response('error', 'Fill up all fields');
    }

    if (strlen($data['contact_number']) < 11) {
      return Utilities::response('error', 'Input 11 digit number');
    } 

    $isContactExistQuery = "SELECT * FROM `accounts` WHERE `contact_number` = ?";
    $isContactExistParams = [$data['contact_number']];
    $this->helper->query($isContactExistQuery, $isContactExistParams);

    if ($this->helper->rowCount() > 0) {
      return Utilities::response('error', 'Phone number already exist');
    } 

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
      return Utilities::response('error', 'Invalid email address');
    } 

    $isEmailExistQuery = "SELECT * FROM `accounts` WHERE `email` = ?";
    $isEmailExistParams = [$data['email']];
    $this->helper->query($isEmailExistQuery, $isEmailExistParams);

    if ($this->helper->rowCount() > 0) {
      return Utilities::response('error', 'Email already exist');
    } 

    if ($data['password'] != $data['confirm_password']) {
      return Utilities::response('error', 'Password not matched');
    } 

    $acceptedFileExtensions = ['jpg', 'png'];
    $this->idUpload->setFile($_FILES['valid_id']);
    $this->selfieUpload->setFile($_FILES['selfie']);
    $idFileExtension = $this->idUpload->getExtension();
    $selfieFileExtension = $this->selfieUpload->getExtension();

    if (!$this->idUpload->isUploading()) {
      return Utilities::response('error', 'Upload a valid id');
    }

    if (!in_array($idFileExtension, $acceptedFileExtensions)) {
      return Utilities::response('error', 'Upload jpg or png image format');
    }

    if (!$this->selfieUpload->isUploading()) {
      return Utilities::response('error', 'Upload a selfie holding the id');
    }

    if (!in_array($selfieFileExtension, $acceptedFileExtensions)) {
      return Utilities::response('error', 'Upload jpg or png image format');
    }

    $this->helper->startTransaction();

    $userId = Utilities::uuid();
    $roleId = 'ef539711-5045-11ee-9f3e-088fc30176f9';
    $hashPassword = Utilities::hashPassword($data['password']);

    $insertAccountQuery = "INSERT INTO `accounts` (`user_id`, `firstname`, `middlename`, `lastname`, `gender`, `contact_number`, `email`, `address`, `password`, `role_id`, `date_joined`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, current_timestamp())";
    $insertAccountParams = [$userId, $data['firstname'], $data['middlename'], $data['lastname'], $data['gender'], $data['contact_number'], $data['email'], $data['address'], $hashPassword, $roleId];
    $this->helper->query($insertAccountQuery, $insertAccountParams);

    if ($this->helper->rowCount() < 1) {
      return Utilities::response('error', 'Registration failed');
    } 

    $filename = $userId.'.jpg';

    if (!$this->idUpload->isUploadSuccess($filename)) {
      $this->helper->rollback();
      return Utilities::response('error', 'An error occur. Try again');
    }

    if (!$this->selfieUpload->isUploadSuccess($filename)) {
      $this->helper->rollback();
      return Utilities::response('error', 'An error occur. Try again');
    }

    $this->helper->commit();
    return Utilities::response('success', 'Account created');
  }
  public function signIn(array $data): string
  {
    if (Utilities::isArrayValueEmpty($data)) {
      return Utilities::response('error', 'Fill up all fields');
    }

    $isAccountExistQuery = "SELECT * FROM `accounts` WHERE `email` = ?";
    $isAccountExistParams = [$data['email']];
    $this->helper->query($isAccountExistQuery, $isAccountExistParams);

    if ($this->helper->rowCount() < 1) {
      return Utilities::response('error', 'Incorrect account credentials');
    } 

    $accountData = $this->helper->fetch();

    if (!password_verify($data['password'], $accountData->password)) {
      return Utilities::response('error', 'Incorrect account password');
    } 

    if ($accountData->is_block == 1) {
      return Utilities::response('error', 'Account is unavailable. Contact the provider');
    } 

    $_SESSION['uid'] = $accountData->user_id;
    $_SESSION['role'] = $accountData->role_id;

    $adminRoleId = 'ef538a03-5045-11ee-9f3e-088fc30176f9';
    if ($accountData->role_id == $adminRoleId) {
      return Utilities::response('success', SYSTEM_URL.'home');
    } 

    return Utilities::response('success', SYSTEM_URL.'orders');
  }

  public function signOut(): void
  {
    session_destroy();
    echo '<script>window.location.href = "'.SYSTEM_URL.'login"</script>';
  }
}
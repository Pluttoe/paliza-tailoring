<?php
session_start();

require_once __DIR__.'/../vendor/autoload.php';

date_default_timezone_set('Asia/Hong_Kong');

use Dotenv\Dotenv;
use Config\Database;
use App\Utils\DbHelper;
use App\Providers\AuthProvider;
use App\Controllers\OrderController;
use App\Controllers\AccountController;
use App\Controllers\MessageController;

$dotenv = Dotenv::createImmutable(__DIR__.'/../');
$dotenv->load();

$database = new Database();
$conn = $database->getConnetion($_ENV['DB_HOST'], $_ENV['DB_NAME'], $_ENV['DB_USERNAME'], $_ENV['DB_PASSWORD']);

$helper = new DbHelper($conn);
$authProvider = new AuthProvider($helper);
$orderController = new OrderController($helper);
$accountController = new AccountController($helper);
$messageController = new MessageController($helper);

define('SYSTEM_URL', $_ENV['SYSTEM_URL']);

if(isset($_SESSION['uid'])){
  $user_data = $accountController->showOne($_SESSION['uid']);
} 
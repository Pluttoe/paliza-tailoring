<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Login';

use App\Utils\Utilities;

if(Utilities::isAdmin()) Utilities::redirectAuthorize('home');
if(Utilities::isCustomer()) Utilities::redirectAuthorize('orders');

require('./app/Views/partials/_header.php');
require('./app/Views/partials/_loader.php');
require('./app/Views/partials/_toast.php');

?>

  <main class="min-h-screen flex flex-col items-center justify-center py-8 bg-light-gray overflow-hidden bg-[url('../../public/images/bg-image.svg')] bg-cover">
    <div class="w-[min(25rem,90%)] p-4 rounded-sm">
      <a href="<?php echo SYSTEM_URL ?>" class="w-max flex justify-center items-center gap-2 mb-10 mx-auto">
        <img src="<?php echo SYSTEM_URL ?>public/images/logo.svg" alt="logo" class="w-10 h-10">
        <p class="text-xl font-bold text-black">Paliza</p>
      </a>
      <p class="text-xl font-bold text-black text-center">Login to Your Account</p>
      <p class="text-xs font-medium font-roboto text-black text-center mb-10">Welcome back: Log into your account for access to offered services</p>
      <form autocomplete="off" id="login-form">
        <div class="mb-3">
          <label for="email" class="block text-xs font-medium mb-1">Email</label>
          <input type="text" name="email" class="w-full h-10 bg-white text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter account email address">
        </div>
        <div class="mb-3">
          <label for="password" class="block text-xs font-medium mb-1">Password</label>
          <div class="flex items-center gap-2 h-10 bg-white rounded-sm px-4 mb-3">
            <input type="password" name="password" class="w-full h-full text-[10px] font-medium text-black placeholder:text-black/60 bg-transparent" placeholder="Enter account password">
            <i role="button" class="show-password ri-eye-line text-xs text-black/60"></i>
          </div>
        </div>
        <button type="submit" id="login-btn" class="w-full h-10 bg-primary text-white text-[10px] font-medium rounded-sm">Log In</button>
      </form>
      <p class="text-xs font-medium font-roboto text-black text-center mt-6">Does not have an account? <a href="<?php echo SYSTEM_URL ?>register" class="font-bold">Register</a></p>
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
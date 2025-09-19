<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Register';

use App\Utils\Utilities;

if(Utilities::isAdmin()) Utilities::redirectAuthorize('home');
if(Utilities::isCustomer()) Utilities::redirectAuthorize('orders');

require('./app/Views/partials/_header.php');
require('./app/Views/partials/_loader.php');
require('./app/Views/partials/_toast.php');

?>

  <main class="min-h-screen flex flex-col items-center justify-center py-8 bg-light-gray overflow-hidden bg-[url('../../public/images/bg-image.svg')] bg-cover">
    <div class="w-[min(35rem,90%)] p-4 rounded-sm">
      <a href="<?php echo SYSTEM_URL ?>" class="w-max flex justify-center items-center gap-2 mb-10 mx-auto">
        <img src="<?php echo SYSTEM_URL ?>public/images/logo.svg" alt="logo" class="w-10 h-10">
        <p class="text-xl font-bold text-black">Paliza</p>
      </a>
      <p class="text-xl font-bold text-black text-center">Create Your Account</p>
      <p class="text-xs font-medium font-roboto text-black text-center mb-8">Creating your account for exclusive access and seamless services</p>
      <form autocomplete="off" id="register-form" enctype="multipart/form-data">
        <div class="grid md:grid-cols-3 gap-3 mb-3">
          <div>
            <label for="firstname" class="block text-xs font-medium mb-1">Firstname</label>
            <input type="text" name="firstname" class="w-full h-10 bg-white text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter your firstname">
          </div>
          <div>
            <label for="middlename" class="block text-xs font-medium mb-1">Middlename</label>
            <input type="text" name="middlename" class="w-full h-10 bg-white text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter your middlename">
          </div>
          <div>
            <label for="lastname" class="block text-xs font-medium mb-1">Lastname</label>
            <input type="text" name="lastname" class="w-full h-10 bg-white text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter your lastname">
          </div>
        </div>
        <div class="grid md:grid-cols-2 gap-3 mb-3">
          <div>
            <label for="gender" class="block text-xs font-medium mb-1">Gender</label>
            <select name="gender" class="appearance-none w-full h-10 bg-white text-[10px] font-medium text-black px-4">
              <option value="">Select Gender</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
            </select>
          </div>
          <div>
            <label for="contact_number" class="block text-xs font-medium mb-1">Contact Number</label>
            <input type="text" name="contact_number" class="numeric-input w-full h-10 bg-white text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter your contact number" maxlength="11">
          </div>
          <div>
            <label for="email" class="block text-xs font-medium mb-1">Email</label>
            <input type="text" name="email" class="w-full h-10 bg-white text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter your email">
          </div>
          <div>
            <label for="address" class="block text-xs font-medium mb-1">Address</label>
            <input type="text" name="address" class="w-full h-10 bg-white text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter your address">
          </div>
          <div>
            <label for="password" class="block text-xs font-medium mb-1">Password</label>
            <div class="flex items-center gap-2 h-10 bg-white rounded-sm px-4">
              <input type="password" name="password" class="w-full h-full text-[10px] font-medium text-black placeholder:text-black/60 bg-transparent" placeholder="Enter account password">
              <i role="button" class="show-password ri-eye-line text-xs text-black/60"></i>
            </div>
          </div>
          <div>
            <label for="confirm_password" class="block text-xs font-medium mb-1">Confirm Password</label>
            <div class="flex items-center gap-2 h-10 bg-white rounded-sm px-4">
              <input type="password" name="confirm_password" class="w-full h-full text-[10px] font-medium text-black placeholder:text-black/60 bg-transparent" placeholder="Confirm password">
              <i role="button" class="show-password ri-eye-line text-xs text-black/60"></i>
            </div>
          </div>
          <div>
            <label for="front_id" class="block text-xs font-medium mb-1">Upload your ID</label>
            <div class="flex items-center gap-2 h-10 bg-white rounded-sm px-4 mb-3">
              <input type="file" name="valid_id" class="upload-input w-full bg-white text-[10px] font-medium text-black placeholder:text-black/60 bg-transparent">
            </div>
          </div>
          <div>
            <label for="front_id" class="block text-xs font-medium mb-1">Selfie holding your ID</label>
            <div class="flex items-center gap-2 h-10 bg-white rounded-sm px-4 mb-3">
              <input type="file" name="selfie" class="upload-input w-full bg-white text-[10px] font-medium text-black placeholder:text-black/60 bg-transparent">
            </div>
          </div>
        </div>
        <button type="submit" id="register-btn" class="w-full h-10 bg-primary text-white text-[10px] font-medium rounded-sm">Create Account</button>
      </form>
      <p class="text-xs font-medium font-roboto text-black text-center mt-6">Already have an account? <a href="<?php echo SYSTEM_URL ?>login" class="font-bold">Login</a></p>
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
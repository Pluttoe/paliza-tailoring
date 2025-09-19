<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Settings';

use App\Utils\Utilities;

Utilities::redirectUnauthorize();

require('./app/Views/partials/_header.php');
require('./app/Views/partials/_loader.php');
require('./app/Views/partials/_toast.php');

?>

  <main class="min-h-screen bg-grey">

    <?php require('./app/Views/partials/_topnav.php') ?>

    <div class="min-h-[calc(100vh-7.6rem)] flex flex-col md:flex-row items-center justify-center gap-4 py-24 sm:py-8 padding-x">
      <div class="w-[min(25rem,100%)] bg-white rounded-sm p-6">
        <p class="text-sm font-semibold text-black">Account Security</p>
        <p class="text-[11px] font-medium text-black/60 mb-6">Manage your account security</p>
        <form autocomplete="off" id="security-form">
          <div>
            <label for="current_password" class="block text-[11px] font-medium mb-1">Current Password</label>
            <div class="flex items-center gap-2 h-10 bg-grey rounded-sm px-4 mb-3">
              <input type="password" name="current_password" class="w-full h-full text-[10px] font-medium text-black placeholder:text-black/60 bg-transparent" placeholder="Enter current password">
              <i role="button" class="show-password ri-eye-line text-xs text-black/60"></i>
            </div>
          </div>
          <div>
            <label for="new_password" class="block text-[11px] font-medium mb-1">New Password</label>
            <div class="flex items-center gap-2 h-10 bg-grey rounded-sm px-4 mb-3">
              <input type="password" name="new_password" class="w-full h-full text-[10px] font-medium text-black placeholder:text-black/60 bg-transparent" placeholder="Enter new password">
              <i role="button" class="show-password ri-eye-line text-xs text-black/60"></i>
            </div>
          </div>
          <div>
            <label for="confirm_password" class="block text-[11px] font-medium mb-1">Confirm Password</label>
            <div class="flex items-center gap-2 h-10 bg-grey rounded-sm px-4 mb-3">
              <input type="password" name="confirm_password" class="w-full h-full text-[10px] font-medium text-black placeholder:text-black/60 bg-transparent" placeholder="Confirm password">
              <i role="button" class="show-password ri-eye-line text-xs text-black/60"></i>
            </div>
          </div>
          <button type="submit" id="security-btn" class="w-full h-10 bg-primary text-white text-[10px] font-medium rounded-sm">Change Password</button>
        </form>
      </div>

      <?php 
        if(Utilities::isAdmin()){ 
          $helper->query("SELECT * FROM `system_settings`");
          if($helper->rowCount() > 0) $setting = $helper->fetch();
      ?>

      <div class="w-[min(25rem,100%)] bg-white rounded-sm p-6">
        <p class="text-sm font-semibold text-black">GCash Account</p>
        <p class="text-[11px] font-medium text-black/60 mb-6">Set up the gcash account for e-wallet transactions</p>
        <form autocomplete="off" id="gcash-form" class="flex flex-col h-max md:h-[255px]">
          <div class="mb-3">
            <label for="gcash_acc_name" class="block text-[11px] font-medium mb-1">GCash Account Name</label>
            <input type="text" name="gcash_acc_name" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter GCash account name" value="<?php echo isset($setting) ? $setting->gcash_acc_name : "" ?>">
          </div>
          <div class="mb-3">
            <label for="gcash_acc_number" class="block text-[11px] font-medium mb-1">GCash Account Number</label>
            <input type="text" name="gcash_acc_number" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter GCash account number" maxLength="11" value="<?php echo isset($setting) ? $setting->gcash_acc_no : "" ?>">
          </div>
          <button type="submit" id="gcash-btn" class="w-full h-10 bg-primary text-white text-[10px] font-medium rounded-sm mt-auto">Set Up Account</button>
        </form>
      </div>

      <?php } ?>
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
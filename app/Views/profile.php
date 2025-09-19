<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Profile';

use App\Utils\Utilities;

Utilities::redirectUnauthorize();

require('./app/Views/partials/_header.php');
require('./app/Views/partials/_loader.php');
require('./app/Views/partials/_toast.php');

?>

  <main class="min-h-screen bg-grey">

    <?php require('./app/Views/partials/_topnav.php') ?>

    <div class="min-h-[calc(100vh-7.6rem)] flex items-center justify-center py-24 sm:py-8 padding-x">
      <div class="w-[min(28rem,100%)] bg-white rounded-sm mx-auto p-6">
        <p class="text-sm font-semibold text-black">Manage Account Details</p>
        <p class="text-[11px] font-medium text-black/60 mb-6">Manage your account profile. Make sure its up to date</p>
        <div class="w-max relative mx-auto mb-8">
          <input type="file" id="profile-input" class="profile-input" hidden>
          <img src="<?php echo SYSTEM_URL ?>uploads/users/<?php echo $user_data->profile == 1 ? $user_data->user_id.".jpg" : $user_data->gender.".svg" ?>" alt="profile" class="profile-photo w-[100px] h-[100px] object-cover rounded-full">
          <i role="button" class="ri-upload-cloud-line profile-upload absolute bottom-0 right-2 grid place-items-center w-7 h-7 bg-white rounded-full border-2 border-gray-300/40"></i>
        </div>
        <form autocomplete="off" id="profile-form">
          <div class="grid md:grid-cols-3 gap-3 mb-3">
            <div>
              <label for="firstname" class="block text-[11px] font-medium mb-1">Firstname</label>
              <input type="text" name="firstname" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter your firstname" value="<?php echo $user_data->firstname ?>">
            </div>
            <div>
              <label for="middlename" class="block text-[11px] font-medium mb-1">Middlename</label>
              <input type="text" name="middlename" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter your middlename" value="<?php echo $user_data->middlename ?>">
            </div>
            <div>
              <label for="lastname" class="block text-xs font-medium mb-1">Lastname</label>
              <input type="text" name="lastname" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter your lastname" value="<?php echo $user_data->lastname ?>">
            </div>
          </div>
          <div class="grid md:grid-cols-2 gap-3 mb-3">
            <div>
              <label for="gender" class="block text-[11px] font-medium mb-1">Gender</label>
              <select name="gender" class="appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black px-4">
                <option value="">Select Gender</option>
                <option value="Male" <?php echo $user_data->gender == "Male" ? "selected" : "" ?>>Male</option>
                <option value="Female" <?php echo $user_data->gender == "Female" ? "selected" : "" ?>>Female</option>
              </select>
            </div>
            <div>
              <label for="contact_number" class="block text-[11px] font-medium mb-1">Contact Number</label>
              <input type="text" name="contact_number" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter your contact number" maxlength="11" value="<?php echo $user_data->contact_number ?>">
            </div>
            <div>
              <label for="email" class="block text-[11px] font-medium mb-1">Email</label>
              <input type="text" name="email" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter your email" value="<?php echo $user_data->email ?>">
            </div>
            <div>
              <label for="address" class="block text-[11px] font-medium mb-1">Address</label>
              <input type="text" name="address" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter your address" value="<?php echo $user_data->address ?>">
            </div>
          </div>
          <button type="submit" id="profile-btn" class="w-full h-10 bg-primary text-white text-[10px] font-medium rounded-sm">Save Changes</button>
        </form>
      </div>
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
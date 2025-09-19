<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Send Payment';

use App\Utils\Utilities;

Utilities::redirectUnauthorize();
if(Utilities::isAdmin()) Utilities::redirectAuthorize('home');

require('./app/Views/partials/_header.php');
require('./app/Views/partials/_loader.php');
require('./app/Views/partials/_toast.php');

$order_data = $orderController->showOne(Utilities::sanitize($id));

?>

  <main class="min-h-screen bg-grey">

    <?php require('./app/Views/partials/_topnav.php') ?>

    <div class="min-h-[calc(100vh-7.6rem)] flex items-center justify-center py-24 sm:py-8 padding-x">
      <div class="w-[min(20rem,100%)] bg-white rounded-sm mx-auto p-6">
        <p class="text-sm font-semibold text-black mb-1">Send Payment</p>
        <p class="text-[11px] font-medium text-black/60 mb-6">The total amount of your order is <span class="font-semibold text-dark">P<?php echo $order_data->amount ?></span>. You can send your full or partial payment which will be confirmed by us for processing your order.</p>
        <form autocomplete="off" id="payment-form">
          <input type="hidden" name="oid" value="<?php echo $order_data->order_id ?>">
          <div class="grid gap-3 mb-4">
            <div>
              <label for="amount" class="block text-[11px] font-medium mb-1">Payment Amount</label>
              <input type="text" name="amount" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4 disabled:bg-gray-100 disabled:cursor-not-allowed" placeholder="Enter your paid amount" value="<?php echo !empty($order_data->paid_amount) ? $order_data->paid_amount : "" ?>" <?php echo !empty($order_data->paid_amount) ? "disabled" : "" ?>>
            </div>
            <div>
              <label for="payment_method" class="block text-xs font-medium mb-1">Payment Method</label>
              <select name="payment_method" class="user-payment-method appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4 disabled:bg-gray-100 disabled:cursor-not-allowed" <?php echo !empty($order_data->payment_method) ? "disabled" : "" ?>>
                <option value="">Select Type</option>
                <option value="Cash" <?php echo !empty($order_data->payment_method) && $order_data->payment_method == "Cash" ? "selected" : "" ?>>Cash</option>
                <option value="GCash" <?php echo !empty($order_data->payment_method) && $order_data->payment_method == "GCash" ? "selected" : "" ?>>GCash</option>
              </select>
            </div>
            <div class="gcash-details hidden mt-4">
              <p class="text-xs font-medium text-black/60 mb-2">
                Send your gcash payment into this account
              </p>

              <?php 
                $helper->query("SELECT * FROM `system_settings`");
                if($helper->rowCount() > 0) $setting = $helper->fetch();
              ?>

              <div class="flex items-center justify-between gap-4 mb-2">
                <p class="text-[11px] text-black/60 font-semibold">Account Name</p>
                <p class="text-[11px] text-black font-semibold"><?php echo $setting->gcash_acc_name ?></p>
              </div>
              <div class="flex items-center justify-between gap-4 mb-4">
                <p class="text-[11px] text-black/60 font-semibold">Account Number</p>
                <p class="text-[11px] text-black font-semibold"><?php echo $setting->gcash_acc_no ?></p>
              </div>
              <div>
                <label for="referrence_no" class="block text-[11px] font-medium mb-1">Referrence No</label>
                <input type="text" name="referrence_no" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter gcash referrence no">
              </div>
            </div>
          <button type="submit" id="payment-btn" class="w-full h-10 bg-primary text-white text-[10px] font-medium rounded-sm mt-4 disabled:hidden" <?php echo !empty($order_data->paid_amount) ? "disabled" : "" ?>>Confirm Payment</button>
        </form>
      </div>
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
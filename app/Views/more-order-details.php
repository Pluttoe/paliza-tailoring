<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Order Details';

use App\Utils\Utilities;

Utilities::redirectUnauthorize();
if(Utilities::isCustomer()) Utilities::redirectAuthorize('orders');

require('./app/Views/partials/_header.php');
require('./app/Views/partials/_loader.php');
require('./app/Views/partials/_toast.php');

$order_data = $orderController->showOne(Utilities::sanitize($id));

?>

  <main class="min-h-screen bg-grey">

    <?php require('./app/Views/partials/_topnav.php') ?>

    <div class="min-h-[calc(100vh-7.6rem)] flex items-center justify-center py-24 sm:py-8 padding-x">
      <div class="w-[min(30rem,100%)] bg-white rounded-sm mx-auto p-6">
        <div class="flex items-center justify-between gap-4 border-b border-b-gray-300/40 pb-3">
          <div>
            <p class="text-sm font-semibold text-black">Order Details</p>
            <p class="text-[11px] font-medium text-black/60">View customer information, payments, measurements and other order information.</p>
          </div>

          <?php if($order_data->paid_amount > 0 && $order_data->order_status == "Pending"){ ?>

            <button type="button" class="shrink-0 confirm-btn h-10 text-[10px] font-medium text-white bg-primary px-4 rounded-sm" data-id="<?php echo $order_data->order_id ?>">Confirm Order</button>

          <?php } ?>
        </div>

        <?php if(!empty($order_data->payment_method) && $order_data->payment_method == "GCash"){ ?>

          <div class="py-3">
            <p class="text-[11px] font-medium text-black/60">GCash Referrence Number is <span class="text-black font-semibold"><?php echo $order_data->referrence_no ?></span></p>
          </div>

        <?php } ?>

        <div class="flex justify-between items-center gap-4 py-3 border-b border-b-gray-300/40 pb-3">
          <div class="flex items-center gap-2">

            <?php 
              if(!empty($order_data->user_id)){ 
                $helper->query("SELECT * FROM `accounts` WHERE `user_id` = ?", [$order_data->user_id]);
                $user_data = $helper->fetch();
                $user_id = $user_data->user_id;
                $profile = $user_data->profile;
                $gender = $user_data->gender;
                $contact_number = $user_data->contact_number;
                $fullname = $user_data->firstname." ".$user_data->middlename." ".$user_data->lastname;
              } else{
                $profile = 0;
                $gender = $order_data->gender;
                $fullname = $order_data->customer_name;
              }
            ?>

            <img src="<?php echo SYSTEM_URL ?>uploads/users/<?php echo isset($user_id) && $profile == 1 ? $user_id.".jpg" : $gender.".svg" ?>" alt="profile" class="w-12 h-12 object-cover rounded-full">
            <div>
              <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $fullname ?></p>
              <p class="text-[9px] normal-case font-bold text-black/60"><?= count($orderController->getCustomerOrderHistory($user_id)) > 2 ? 'Regular Customer' : 'Customer' ?></p>
              <p class="text-[9px] normal-case font-bold text-black/60"><?php echo isset($contact_number) ? $contact_number : $order_data->contact_number ?></p>
            </div>
          </div>
          <div class="text-right">
            <span class="order-status text-[10px] font-semibold order-<?php echo strtolower($order_data->order_status) ?>"><?php echo $order_data->order_status ?></span>
            <p class="text-xs normal-case font-semibold text-black leading-none mt-1"><?php echo $order_data->amount > 0 ? "P".$order_data->amount : "Not Set" ?></p>
            <p class="text-[9px] normal-case font-bold text-black/60">Amount</p>
          </div>
        </div>
        <div class="py-3 border-b border-b-gray-300/40">
          <p class="text-[11px] font-semibold text-black mb-4">Order Data</p>
          <div class="grid grid-cols-2 md:grid-cols-4 gap-y-6 gap-x-4">
            <div class="text-left md:text-center">
              <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo !empty($order_data->payment_method) ? $order_data->payment_method : "Not Set" ?></p>
              <p class="text-[9px] normal-case font-bold text-black/60">Payment Method</p>
            </div>
            <div class="text-left md:text-center">
              <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $order_data->paid_amount > 0 ? "P".$order_data->paid_amount : "Not Set" ?></p>
              <p class="text-[9px] normal-case font-bold text-black/60">Paid Amount</p>
            </div>
            <div class="text-left md:text-center">
              <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo Utilities::formatDate($order_data->deadline, "M d, Y") ?></p>
              <p class="text-[9px] normal-case font-bold text-black/60">Deadline</p>
            </div>
            <div class="text-left md:text-center">
              <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $order_data->order_type ?></p>
              <p class="text-[9px] normal-case font-bold text-black/60">Type</p>
            </div>
            <div class="text-left md:text-center">
              <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $order_data->labor_type ?></p>
              <p class="text-[9px] normal-case font-bold text-black/60">Labor Type</p>
            </div>
            <div class="text-left md:text-center">
              <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $order_data->package_type ?></p>
              <p class="text-[9px] normal-case font-bold text-black/60">Package Type</p>
            </div>
            <div class="text-left md:text-center">
              <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo !empty($order_data->bottom_type) ? $order_data->bottom_type : "Not Applicable" ?></p>
              <p class="text-[9px] normal-case font-bold text-black/60">Bottom Type</p>
            </div>
            <div class="text-left md:text-center">
              <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $order_data->school ?></p>
              <p class="text-[9px] normal-case font-bold text-black/60">School</p>
            </div>
            <div class="text-left md:text-center">
              <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $order_data->quantity ?></p>
              <p class="text-[9px] normal-case font-bold text-black/60">Quantity</p>
            </div>
          </div>
        </div>
        <div class="pt-3">
          <p class="text-[11px] font-semibold text-black mb-4">Measurements</p>

          <?php  
            $helper->query("SELECT * FROM `order_top_measurement` WHERE `order_id` = ?", [$order_data->order_id]);
            
            if($helper->rowCount() > 0){
              $top_measurement = $helper->fetch();
          ?>

            <p class="text-[9px] font-semibold text-black/60 mb-2">Tops measurements</p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-y-6 gap-x-4 mb-6">
              <div class="text-left md:text-center">
                <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $top_measurement->bust ?>cm</p>
                <p class="text-[9px] normal-case font-bold text-black/60">Bust</p>
              </div>
              <div class="text-left md:text-center">
                <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $top_measurement->top_waist ?>cm</p>
                <p class="text-[9px] normal-case font-bold text-black/60">Waist</p>
              </div>
              <div class="text-left md:text-center">
                <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $top_measurement->shoulder_width ?>cm</p>
                <p class="text-[9px] normal-case font-bold text-black/60">Shoulder Width</p>
              </div>
              <div class="text-left md:text-center">
                <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $top_measurement->sleeve_length ?>cm</p>
                <p class="text-[9px] normal-case font-bold text-black/60">Sleeve Length</p>
              </div>
              <div class="text-left md:text-center">
                <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $top_measurement->sleeve_length ?>cm</p>
                <p class="text-[9px] normal-case font-bold text-black/60">Armhole</p>
              </div>
              <div class="text-left md:text-center">
                <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $top_measurement->neck ?>cm</p>
                <p class="text-[9px] normal-case font-bold text-black/60">Neck</p>
              </div>
              <div class="text-left md:text-center">
                <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $top_measurement->top_length ?>cm</p>
                <p class="text-[9px] normal-case font-bold text-black/60">Length</p>
              </div>
            </div>

          <?php } ?>

          <?php  
            $helper->query("SELECT * FROM `order_bottom_measurement` WHERE `order_id` = ?", [$order_data->order_id]);
            
            if($helper->rowCount() > 0){
              $bottom_measurement = $helper->fetch();
          ?>

            <p class="text-[9px] font-semibold text-black/60 mb-2">Bottoms measurements</p>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-y-6 gap-x-4">
              <div class="text-left md:text-center">
                <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $bottom_measurement->bottom_waist ?>cm</p>
                <p class="text-[9px] normal-case font-bold text-black/60">Waist</p>
              </div>
              <div class="text-left md:text-center">
                <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $bottom_measurement->hips ?>cm</p>
                <p class="text-[9px] normal-case font-bold text-black/60">Hips</p>
              </div>
              <div class="text-left md:text-center">
                <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $bottom_measurement->thigh ?>cm</p>
                <p class="text-[9px] normal-case font-bold text-black/60">Thigh</p>
              </div>
              <div class="text-left md:text-center">
                <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $bottom_measurement->ankle ?>cm</p>
                <p class="text-[9px] normal-case font-bold text-black/60">Ankle</p>
              </div>
              <div class="text-left md:text-center">
                <p class="text-xs normal-case font-semibold text-black leading-none"><?php echo $bottom_measurement->bottom_length ?>cm</p>
                <p class="text-[9px] normal-case font-bold text-black/60">Length</p>
              </div>
            </div>

        <?php } ?>
           
        </div>
      </div>
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
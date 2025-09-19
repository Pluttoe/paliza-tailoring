<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Home';

use App\Utils\Utilities;

Utilities::redirectUnauthorize();
if(Utilities::isCustomer()) Utilities::redirectAuthorize('orders');

require('./app/Views/partials/_header.php');
require('./app/Views/partials/_loader.php');
require('./app/Views/partials/_toast.php');

?>

  <main class="min-h-screen bg-grey">

    <?php require('./app/Views/partials/_topnav.php') ?>

    <div class="py-24 sm:py-8 padding-x">
      <div class="w-[min(60rem,100%)] mx-auto">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-3">
          <div class="relative bg-white flex items-center justify-between gap-4 rounded-sm p-6 overflow-hidden z-[2]">
            <div class="flex items-center gap-2">
              <div class="w-10 h-10 rounded-full text-center leading-10 bg-sky-100 text-sky-600">
                <i class="ri-refund-2-line"></i>
              </div>
              <p class="text-[11px] font-semibold text-black leading-none">Total <br> Sales</p>
            </div>

            <?php  
              $helper->query("SELECT SUM(paid_amount) AS total_sales FROM `orders`");
              $sales_data = $helper->fetch();
            ?>

            <p class="text-sm text-right font-bold text-black leading-none">P<?php echo number_format($sales_data->total_sales) ?></p>
            <div class="absolute top-1/2 -translate-y-1/2 -right-9 w-28 h-28 bg-sky-100 rotate-45 rounded-xl -z-[1]"></div>
          </div>
          <div class="relative bg-white flex items-center justify-between gap-4 rounded-sm p-6 overflow-hidden z-[2]">
            <div class="flex items-center gap-2">
              <div class="w-10 h-10 rounded-full text-center leading-10 bg-indigo-100 text-indigo-600">
                <i class="ri-t-shirt-2-line"></i>
              </div>
              <p class="text-[11px] font-semibold text-black leading-none">Total <br> Orders</p>
            </div>
            <p class="text-sm text-right font-bold text-black leading-none"><?php echo count($orderController->show()) ?></p>
            <div class="absolute top-1/2 -translate-y-1/2 -right-9 w-28 h-28 bg-indigo-100 rotate-45 rounded-xl -z-[1]"></div>
          </div>
          <div class="relative bg-white flex items-center justify-between gap-4 rounded-sm p-6 overflow-hidden z-[2]">
            <div class="flex items-center gap-2">
              <div class="w-10 h-10 rounded-full text-center leading-10 bg-orange-100 text-orange-600">
                <i class="ri-t-shirt-2-line"></i>
              </div>
              <p class="text-[11px] font-semibold text-black leading-none">Ongoing <br> Orders</p>
            </div>

            <?php  
              $helper->query("SELECT * FROM `orders` WHERE `order_status` = ?", ["Ongoing"]);
              $ongoing_count = $helper->rowCount();
            ?>

            <p class="text-sm text-right font-bold text-black leading-none"><?php echo $ongoing_count ?></p>
            <div class="absolute top-1/2 -translate-y-1/2 -right-9 w-28 h-28 bg-orange-100 rotate-45 rounded-xl -z-[1]"></div>
          </div>
          <div class="relative bg-white flex items-center justify-between gap-4 rounded-sm p-6 overflow-hidden z-[2]">
            <div class="flex items-center gap-2">
              <div class="w-10 h-10 rounded-full text-center leading-10 bg-emerald-100 text-emerald-600">
                <i class="ri-t-shirt-2-line"></i>
              </div>
              <p class="text-[11px] font-semibold text-black leading-none">Completed <br> Orders</p>
            </div>

            <?php  
              $helper->query("SELECT * FROM `orders` WHERE `order_status` = ?", ["Completed"]);
              $completed_count = $helper->rowCount();
            ?>

            <p class="text-sm text-right font-bold text-black leading-none"><?php echo $completed_count ?></p>
            <div class="absolute top-1/2 -translate-y-1/2 -right-9 w-28 h-28 bg-emerald-100 rotate-45 rounded-xl -z-[1]"></div>
          </div>
        </div>
        <div class="grid md:grid-cols-3 gap-3">
          <div class="bg-white p-4 rounded-sm">
            <p class="text-xs font-semibold text-black">Recent Orders</p>
            <p class="text-[10px] font-medium text-black/60 mb-1">Keep track of the latest orders</p>

            <?php  
              $helper->query("SELECT * FROM `orders` ORDER BY `id` DESC LIMIT 8");
              
              if($helper->rowCount() > 0){
                foreach($helper->fetchAll() as $recent_order):
                  if(!empty($recent_order->user_id)){ 
                    $helper->query("SELECT * FROM `accounts` WHERE `user_id` = ?", [$recent_order->user_id]);
                    $user_data = $helper->fetch();
                    $user_id = $user_data->user_id;
                    $profile = $user_data->profile;
                    $gender = $user_data->gender;
                    $contact_number = $user_data->contact_number;
                    $fullname = $user_data->firstname." ".$user_data->lastname;
                  } else{
                    $profile = 0;
                    $gender = $recent_order->gender;
                    $fullname = $recent_order->customer_name;
                  }
            ?>

              <div class="flex items-center justify-between gap-4 py-3 border-b border-b-gray-300/60 last:border-none">
                <div class="w-max flex items-center gap-2">
                  <img src="<?php echo SYSTEM_URL ?>uploads/users/<?= isset($user_id) && $profile == 1 ? $user_id.".jpg" : $gender.".svg" ?>" alt="profile" class="w-6 h-6 object-cover rounded-full">
                  <div>
                    <p class="text-[11px] normal-case font-semibold text-black leading-none"><?= $fullname ?></p>
                    <p class="text-[8px] normal-case font-bold text-black/60"><?= count($orderController->getCustomerOrderHistory($user_id)) > 2 ? 'Regular Customer' : 'Customer' ?></p>
                  </div>
                </div>
                <div class="text-right">
                  <p class="text-[11px] normal-case font-semibold text-black leading-none">Deadline</p>
                  <p class="text-[8px] normal-case font-bold text-black/60"><?= $recent_order->deadline != "0000-00-00" ? Utilities::formatDate($recent_order->deadline, "M d, Y") : "Not Set" ?></p>
                </div>
              </div>

            <?php 
                endforeach;
              } else{ 
            ?>

              <div class="min-h-[calc(100vh-22rem)] flex flex-col items-center justify-center">
                <img src="<?php echo SYSTEM_URL ?>public/images/empty 1.svg" alt="empty" class="w-9 h-9 mb-1">
                <p class="text-[10px] font-medium text-black/60">No recent orders</p>
              </div>

            <?php } ?>

          </div>
          <div class="bg-white p-4 rounded-sm">
            <p class="text-xs font-semibold text-black">Ongoing Orders</p>
            <p class="text-[10px] font-medium text-black/60 mb-1">Keep track of the ongoing orders</p>

            <?php  
              $helper->query("SELECT * FROM `orders` WHERE `order_status` = ? ORDER BY `id` DESC LIMIT 8", ["Ongoing"]);
              
              if($helper->rowCount() > 0){
                foreach($helper->fetchAll() as $recent_order):
                  if(!empty($recent_order->user_id)){ 
                    $helper->query("SELECT * FROM `accounts` WHERE `user_id` = ?", [$recent_order->user_id]);
                    $user_data = $helper->fetch();
                    $user_id = $user_data->user_id;
                    $profile = $user_data->profile;
                    $gender = $user_data->gender;
                    $contact_number = $user_data->contact_number;
                    $fullname = $user_data->firstname." ".$user_data->lastname;
                  } else{
                    $profile = 0;
                    $gender = $recent_order->gender;
                    $fullname = $recent_order->customer_name;
                  }
            ?>

              <div class="flex items-center justify-between gap-4 py-3 border-b border-b-gray-300/60 last:border-none">
                <div class="w-max flex items-center gap-2">
                  <img src="<?php echo SYSTEM_URL ?>uploads/users/<?= isset($user_id) && $profile == 1 ? $user_id.".jpg" : $gender.".svg" ?>" alt="profile" class="w-6 h-6 object-cover rounded-full">
                  <div>
                    <p class="text-[11px] normal-case font-semibold text-black leading-none"><?= $fullname ?></p>
                    <p class="text-[8px] normal-case font-bold text-black/60"><?= count($orderController->getCustomerOrderHistory($user_id)) > 2 ? 'Regular Customer' : 'Customer' ?></p>
                  </div>
                </div>
                <div class="text-right">
                  <p class="text-[11px] normal-case font-semibold text-black leading-none">Deadline</p>
                  <p class="text-[8px] normal-case font-bold text-black/60"><?= $recent_order->deadline != "0000-00-00" ? Utilities::formatDate($recent_order->deadline, "M d, Y") : "Not Set" ?></p>
                </div>
              </div>

            <?php 
                endforeach;
              } else{ 
            ?>

              <div class="min-h-[calc(100vh-22rem)] flex flex-col items-center justify-center">
                <img src="<?php echo SYSTEM_URL ?>public/images/empty 1.svg" alt="empty" class="w-9 h-9 mb-1">
                <p class="text-[10px] font-medium text-black/60">No recent orders</p>
              </div>

            <?php } ?>

          </div>
          <div class="bg-white p-4 rounded-sm">
            <p class="text-xs font-semibold text-black">Completed Orders</p>
            <p class="text-[10px] font-medium text-black/60 mb-1">Here are the completed orders</p>

            <?php  
              $helper->query("SELECT * FROM `orders` WHERE `order_status` = ? ORDER BY `id` DESC LIMIT 8", ["Completed"]);
              
              if($helper->rowCount() > 0){
                foreach($helper->fetchAll() as $recent_order):
                  if(!empty($recent_order->user_id)){ 
                    $helper->query("SELECT * FROM `accounts` WHERE `user_id` = ?", [$recent_order->user_id]);
                    $user_data = $helper->fetch();
                    $user_id = $user_data->user_id;
                    $profile = $user_data->profile;
                    $gender = $user_data->gender;
                    $contact_number = $user_data->contact_number;
                    $fullname = $user_data->firstname." ".$user_data->lastname;
                  } else{
                    $profile = 0;
                    $gender = $recent_order->gender;
                    $fullname = $recent_order->customer_name;
                  }
            ?>

              <div class="flex items-center justify-between gap-4 py-3 border-b border-b-gray-300/60 last:border-none">
                <div class="w-max flex items-center gap-2">
                  <img src="<?php echo SYSTEM_URL ?>uploads/users/<?= isset($user_id) && $profile == 1 ? $user_id.".jpg" : $gender.".svg" ?>" alt="profile" class="w-6 h-6 object-cover rounded-full">
                  <div>
                    <p class="text-[11px] normal-case font-semibold text-black leading-none"><?= $fullname ?></p>
                    <p class="text-[8px] normal-case font-bold text-black/60"><?= count($orderController->getCustomerOrderHistory($user_id)) > 2 ? 'Regular Customer' : 'Customer' ?></p>
                  </div>
                </div>
                <div class="text-right">
                  <p class="text-[11px] normal-case font-semibold text-black leading-none">Deadline</p>
                  <p class="text-[8px] normal-case font-bold text-black/60"><?= $recent_order->deadline != "0000-00-00" ? Utilities::formatDate($recent_order->deadline, "M d, Y") : "Not Set" ?></p>
                </div>
              </div>

            <?php 
                endforeach;
              } else{ 
            ?>

              <div class="min-h-[calc(100vh-22rem)] flex flex-col items-center justify-center">
                <img src="<?php echo SYSTEM_URL ?>public/images/empty 1.svg" alt="empty" class="w-9 h-9 mb-1">
                <p class="text-[10px] font-medium text-black/60">No recent orders</p>
              </div>

            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
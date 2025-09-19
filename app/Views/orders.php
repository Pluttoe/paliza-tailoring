<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Orders';

use App\Utils\Utilities;

Utilities::redirectUnauthorize();

require('./app/Views/partials/_header.php');
require('./app/Views/partials/_loader.php');
require('./app/Views/partials/_toast.php');

?>

  <main class="min-h-screen bg-grey">
    <?php require('./app/Views/partials/_topnav.php') ?>
    <div class="py-24 sm:py-8 padding-x">
      <div class="flex items-center justify-between gap-4 mb-4">
        <div class="flex items-center h-10 bg-white gap-3 px-4 rounded-sm mr-2">
          <img src="<?php echo SYSTEM_URL ?>public/icons/search-normal-linear.svg" alt="search" class="w-4 h-4">
          <input type="text" id="search-input" class="w-full bg-transparent text-[10px] font-medium text-black placeholder:text-black/60" placeholder="Search something" autocomplete="off">
        </div>

        <div class="flex items-center gap-3">
        <?php 
          if (Utilities::isAdmin()) : 
        ?>
          <a href="<?php echo SYSTEM_URL ?>report" class="w-max h-10 flex items-center gap-2 font-medium text-black bg-white px-4 rounded-full" title="Generate Report">
            <i class="ri-file-list-3-line"></i>
          </a>
          <a href="<?php echo SYSTEM_URL ?>add-order" class="w-max h-10 flex items-center gap-2 text-[10px] font-medium text-white bg-primary px-4 rounded-sm">
            <i class="ri-add-line"></i>
            Add Order
          </a>
        <?php 
          else : 
        ?>
            <a href="<?php echo SYSTEM_URL ?>create-order" class="w-max h-10 flex items-center gap-2 text-[10px] font-medium text-white bg-primary px-4 rounded-sm">
              <i class="ri-add-line"></i>
              Create Order
            </a>
        <?php  
          endif
        ?>
        </div>
      </div>

      <?php 
        if (Utilities::isAdmin()) : 
      ?>
        <div class="bg-white rounded-sm overflow-x-auto">
          <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
              <th>Customer</th>
              <th>Contact No</th>
              <th>Deadline</th>
              <th>Amount</th>
              <th>Paid</th>
              <th>Balance</th>
              <th>Status</th>
              <th width="5%"></th>
            </thead>
            <tbody>
              <?php 
                if (count($orderController->show()) > 0) : 
                  foreach($orderController->show() as $order):
              ?>
                  <tr class="search-area">
                    <td>
                      <div class="w-max flex items-center gap-2">

                        <?php 
                          if(!empty($order->user_id)){ 
                            $helper->query("SELECT * FROM `accounts` WHERE `user_id` = ?", [$order->user_id]);
                            $user_data = $helper->fetch();
                            $user_id = $user_data->user_id;
                            $profile = $user_data->profile;
                            $gender = $user_data->gender;
                            $contact_number = $user_data->contact_number;
                            $fullname = $user_data->firstname." ".$user_data->middlename." ".$user_data->lastname;
                          } else{
                            $profile = 0;
                            $gender = $order->gender;
                            $fullname = $order->customer_name;
                          }
                        ?>
                        <img src="<?php echo SYSTEM_URL ?>uploads/users/<?= isset($user_id) && $profile == 1 ? $user_id.".jpg" : $gender.".svg" ?>" alt="profile" class="w-6 h-6 object-cover rounded-full">
                        <div>
                          <p class="finder1 text-[11px] normal-case font-semibold text-black leading-none"><?= $fullname ?></p>
                          <p class="text-[8px] normal-case font-bold text-black/60"><?= count($orderController->getCustomerOrderHistory($user_id)) > 2 ? 'Regular Customer' : 'Customer' ?></p>
                        </div>
                      </div>
                    </td>
                    <td class="finder2"><?= isset($contact_number) ? $contact_number : $order->contact_number ?></td>
                    <td class="finder3"><?= $order->deadline != "0000-00-00" ? Utilities::formatDate($order->deadline, "M d, Y") : "Not Set" ?></td>
                    <td class="finder4"><?= $order->amount > 0 ? "P".$order->amount : "Not Set" ?></td>
                    <td class="finder5"><?= $order->paid_amount > 0 ? "P".$order->paid_amount : "Not Set" ?></td>
                    <td><?= $order->amount > 0 && $order->paid_amount > 0 ? "P".($order->amount - $order->paid_amount) : "Not Set" ?></td>
                    <td>
                      <span class="finder6 order-status order-<?= strtolower($order->order_status) ?>"><?= $order->order_status ?></span>
                    </td>
                    <td>
                      <div class="w-max flex items-center gap-2">
                        <a href="<?php echo SYSTEM_URL ?>order/<?= $order->order_id ?>" class="text-sm text-black font-medium py-[2px] px-[6px] rounded-full border-2 border-gray-300/40" title="More Details"><i class="ri-more-fill"></i></a>
                        <a href="<?php echo SYSTEM_URL ?>update-order/<?= $order->order_id ?>" class="text-sm text-black font-medium py-[2px] px-[6px] rounded-full border-2 border-gray-300/40" title="Update Order"><i class="ri-pencil-line"></i></a>
                      </div>
                    </td>
                  </tr>
              <?php 
                  endforeach;
                else :
              ?>
                <tr>
                  <td colspan="8">No orders found</td>
                </tr>
              <?php 
                endif
              ?>
            </tbody>
          </table>
        </div>

      <?php   
        else :
          if (count($orderController->show()) > 0) :
      ?>
          <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-3">
            <?php 
              foreach ($orderController->show() as $order) : 
            ?>
              <div class="search-area bg-white rounded-sm p-6">
                <div class="flex justify-between items-center gap-4 border-b border-b-gray-300/40 pb-3">
                  <div class="flex items-center gap-2">
                    <div>
                      <span class="finder1 order-status text-[10px] font-semibold order-<?= strtolower($order->order_status) ?>"><?= $order->order_status ?></span>
                      <p class="finder2 text-[9px] normal-case font-bold text-black/60 mt-1"><?= Utilities::formatDate($order->date_created, "M d, Y h:i A") ?></p>
                    </div>
                  </div>

                  <?php if($order->order_status == "Pending"){ ?>

                    <!-- <button class="cancel-btn" title="Cancel Order" data-id="<?= $order->order_id ?>"><i class="ri-close-line pointer-events-none"></i></button> -->

                  <?php } ?>

                </div>
                <div class="py-3 border-b border-b-gray-300/40">
                  <p class="text-[11px] font-semibold text-black mb-2">Order Information</p>
                  <div class="flex items-center justify-between gap-4 py-[4px]">
                    <p class="text-[10px] normal-case font-bold text-black/60">Order Amount</p>
                    <p class="finder3 text-[10px] normal-case font-semibold text-black leading-none"><?= $order->amount > 0 ? $order->amount : "Not Set" ?></p>
                  </div>
                  <div class="flex items-center justify-between gap-4 py-[4px]">
                    <p class="text-[10px] normal-case font-bold text-black/60">Pyment Method</p>
                    <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= !empty($order->payment_method) ? $order->payment_method : "Not Set" ?></p>
                  </div>
                  <div class="flex items-center justify-between gap-4 py-[4px]">
                    <p class="text-[10px] normal-case font-bold text-black/60">Paid Amount</p>
                    <?php 
                      if ($order->amount < 1 && $order->paid_amount < 1) : 
                    ?>
                      <p class="text-[10px] normal-case font-semibold text-black leading-none">Not Set</p>
                    <?php 
                      elseif ($order->amount > 0 && $order->paid_amount > 0) : 
                    ?>
                      <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= 'P'.$order->paid_amount ?></p>
                    <?php 
                      else : 
                    ?>
                      <a href="<?php echo SYSTEM_URL ?>send-payment/<?= $order->order_id ?>" class="bg-primary py-[3px] px-[6px] text-[9px] normal-case font-medium text-white rounded-sm">Send Payment</a>
                    <?php 
                      endif
                    ?>

                  </div>
                  <div class="flex items-center justify-between gap-4 py-[4px]">
                    <p class="text-[10px] normal-case font-bold text-black/60">Deadline</p>
                    <p class="finder4 text-[10px] normal-case font-semibold text-black leading-none"><?= $order->deadline != "0000-00-00" ? Utilities::formatDate($order->deadline, "M d, Y") : "Not Set" ?></p>
                  </div>
                  <div class="flex items-center justify-between gap-4 py-[4px]">
                    <p class="text-[10px] normal-case font-bold text-black/60">Type</p>
                    <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $order->order_type ?></p>
                  </div>
                  <div class="flex items-center justify-between gap-4 py-[4px]">
                    <p class="text-[10px] normal-case font-bold text-black/60">Labor Type</p>
                    <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $order->labor_type ?></p>
                  </div>
                  <div class="flex items-center justify-between gap-4 py-[4px]">
                    <p class="text-[10px] normal-case font-bold text-black/60">Package Type</p>
                    <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $order->package_type ?></p>
                  </div>
                  <div class="flex items-center justify-between gap-4 py-[4px]">
                    <p class="text-[10px] normal-case font-bold text-black/60">Bottom Type</p>
                    <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= !empty($order->bottom_type) ? $order->bottom_type : 'Not Applicable' ?></p>
                  </div>
                  <div class="flex items-center justify-between gap-4 py-[4px]">
                    <p class="text-[10px] normal-case font-bold text-black/60">School</p>
                    <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $order->school ?></p>
                  </div>
                  <div class="flex items-center justify-between gap-4 py-[4px]">
                    <p class="text-[10px] normal-case font-bold text-black/60">Quantity</p>
                    <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $order->quantity ?></p>
                  </div>
                </div>
                <div class="pt-3">
                  <p class="text-[11px] font-semibold text-black mb-4">Measurements</p>

                  <?php  
                    $helper->query("SELECT * FROM `order_top_measurement` WHERE `order_id` = ?", [$order->order_id]);
                    
                    if ($helper->rowCount() > 0) :
                      $top_measurement = $helper->fetch();
                  ?>

                  <p class="text-[9px] font-semibold text-black/60 mb-2">Tops measurements</p>
                  <div class="grid md:grid-cols-2 gap-y-4 gap-x-6 mb-6">
                    <div class="flex items-center justify-between gap-4">
                      <p class="text-[10px] normal-case font-bold text-black/60">Bust</p>
                      <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $top_measurement->bust ?></p>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                      <p class="text-[10px] normal-case font-bold text-black/60">Waist</p>
                      <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $top_measurement->top_waist ?></p>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                      <p class="text-[10px] normal-case font-bold text-black/60">Shoulder Width</p>
                      <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $top_measurement->shoulder_width ?></p>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                      <p class="text-[10px] normal-case font-bold text-black/60">Sleeve Length</p>
                      <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $top_measurement->sleeve_length ?></p>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                      <p class="text-[10px] normal-case font-bold text-black/60">Armhole</p>
                      <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $top_measurement->armhole ?></p>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                      <p class="text-[10px] normal-case font-bold text-black/60">Neck</p>
                      <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $top_measurement->neck ?></p>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                      <p class="text-[10px] normal-case font-bold text-black/60">Length</p>
                      <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $top_measurement->top_length ?></p>
                    </div>
                  </div>

                  <?php 
                    endif
                  ?>

                  <?php  
                    $helper->query("SELECT * FROM `order_bottom_measurement` WHERE `order_id` = ?", [$order->order_id]);
                    
                    if ($helper->rowCount() > 0) :
                      $bottom_measurement = $helper->fetch();
                  ?>

                  <p class="text-[9px] font-semibold text-black/60 mb-2">Bottoms measurements</p>
                  <div class="grid md:grid-cols-2 gap-y-4 gap-x-6">
                    <div class="flex items-center justify-between gap-4">
                      <p class="text-[10px] normal-case font-bold text-black/60">Waist</p>
                      <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $bottom_measurement->bottom_waist ?></p>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                      <p class="text-[10px] normal-case font-bold text-black/60">Hips</p>
                      <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $bottom_measurement->hips ?></p>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                      <p class="text-[10px] normal-case font-bold text-black/60">Thigh</p>
                      <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $bottom_measurement->thigh ?></p>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                      <p class="text-[10px] normal-case font-bold text-black/60">Ankle</p>
                      <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $bottom_measurement->ankle ?></p>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                      <p class="text-[10px] normal-case font-bold text-black/60">Length</p>
                      <p class="text-[10px] normal-case font-semibold text-black leading-none"><?= $bottom_measurement->bottom_length ?></p>
                    </div>
                  </div>

                <?php 
                  endif
                ?>

                </div>
              </div>
            <?php 
              endforeach 
            ?> 
          </div>
        <?php 
          else :
        ?>
          <div class="min-h-[calc(100vh-16rem)] flex flex-col items-center justify-center">
            <img src="<?php echo SYSTEM_URL ?>public/images/empty 1.svg" alt="empty" class="w-14 h-14 mb-1">
            <p class="text-xs font-medium text-black/60">No records found</p>
          </div>
      <?php 
          endif;
        endif
      ?>
      
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
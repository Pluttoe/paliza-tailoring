<?php

use App\Utils\Utilities;

?>

<header class="fixed sm:static top-0 inset-x-0 bg-white z-[3]">
  <div class="flex items-center justify-between gap-4 border-b border-b-gray-300/40 py-4 padding-x">
    <div class="flex items-center gap-2">
      <img src="<?php echo SYSTEM_URL ?>public/images/logo.svg" alt="logo" class="w-8 h-8">
      <div>
        <p class="text-sm font-bold text-black leading-none">Paliza</p>
        <p class="text-xs font-medium text-black">Tailoring</p>
      </div>
    </div>
    <div class="flex items-center gap-2">
      <div class="relative w-9 h-9 grid place-items-center bg-grey text-sm font-medium rounded-full" title="Notifications">
        <img src="<?php echo SYSTEM_URL ?>public/icons/notification-bing-linear.svg" alt="notification" role="button" id="<?php echo Utilities::isCustomer() ? "customer-notification" : "admin-notification" ?>" class="show-notification w-4 h-4">

        <?php

          if(Utilities::isAdmin()){
            $helper->query("SELECT * FROM `admin_notifications` n LEFT JOIN `accounts` a ON n.user_id=a.user_id LEFT JOIN `orders` o ON n.order_id=o.order_id WHERE n.notif_status = ? ORDER BY n.id DESC", ['Unread']);
            $notif_count = $helper->rowCount();

            $helper->query("SELECT * FROM `admin_notifications` n LEFT JOIN `accounts` a ON n.user_id=a.user_id LEFT JOIN `orders` o ON n.order_id=o.order_id ORDER BY n.id DESC");
          } else{
            $helper->query("SELECT * FROM `notifications` n LEFT JOIN `orders` o ON n.order_id=o.order_id WHERE n.user_id = ? AND n.notif_status = ? ORDER BY n.id DESC", [$_SESSION['uid'], "Unread"]);
            $notif_count = $helper->rowCount();

            $helper->query("SELECT * FROM `notifications` n LEFT JOIN `orders` o ON n.order_id=o.order_id WHERE n.user_id = ? ORDER BY n.id DESC", [$_SESSION['uid']]);
          }

        ?>

        <?php if($notif_count > 0){ ?>

          <span class="absolute top-1 right-0 w-4 h-4 flex items-center justify-center text-[8px] font-medium text-white bg-pink-600 rounded-full pointer-events-none"><?php echo $notif_count ?></span>

        <?php } ?>

        <div class="notification absolute top-full right-0 w-[14rem] bg-white rounded-xl py-4 opacity-0 invisible shadow-md z-[2]">
          <div class="px-6 pb-2 border-b border-b-gray-300/40">
            <p class="text-[11px] font-semibold text-black leading-none">Notifications</p>
            <p class="text-[9px] font-semibold text-black/60">Stay connected and informed</p>
          </div>
          <div class="custom-scroll max-h-[210px] overflow-y-auto">

            <?php 

              if(Utilities::isCustomer() && $helper->rowCount() > 0){ 
                foreach($helper->fetchAll() as $notif):
            ?>

                <?php if($notif->notif_type == "Set Amount"){ ?>

                  <a href="<?php echo SYSTEM_URL ?>send-payment/<?= $notif->order_id ?>" class="notif <?= strtolower($notif->notif_status) ?>">
                    <p class="text-[9.5px] font-semibold text-black/60 leading-tight">The amount for order number <?= $notif->order_no ?> has been set. Send payment now</p>
                  </a>

                <?php } elseif($notif->notif_type == "Order Confirmed"){ ?>

                  <p class="notif <?= strtolower($notif->notif_status) ?> text-[9.5px] font-semibold text-black/60 leading-tight">Your order with order number <?= $notif->order_no ?> has been confirmed. We will start crafting your order.
                  </p>

                <?php } elseif($notif->notif_type == "Ongoing"){ ?>

                  <p class="notif <?= strtolower($notif->notif_status) ?> text-[9.5px] font-semibold text-black/60 leading-tight">We are now starting to craft your order with order number <?= $notif->order_no ?>.
                  </p>

                <?php } elseif($notif->notif_type == "Order Declined"){ ?>

                  <p class="notif <?= strtolower($notif->notif_status) ?> text-[9.5px] font-semibold text-black/60 leading-tight">Your order with order number <?= $notif->order_no ?> has been declined due to surge of orders.
                  </p>

                <?php } else{ ?>

                  <p class="notif <?= strtolower($notif->notif_status) ?> text-[9.5px] font-semibold text-black/60 leading-tight">Your order with order number <?= $notif->order_no ?> is have been crafted. You can now claim it in our shop.
                  </p>

                <?php } ?>

            <?php 
                endforeach; 
              } else{
                foreach($helper->fetchAll() as $notif):
            ?>

                <?php if($notif->notif_type == "New Order"){ ?>

                  <span class="notif admin-notif <?= strtolower($notif->notif_status) ?> text-[9.5px] font-semibold text-black/60 leading-tight cursor-pointer" data-id="<?= $notif->notif_id ?>">
                    A new order from <?= $notif->firstname." ".$notif->lastname ?> has been placed. Set order amount now
                  </span>

                <?php } elseif($notif->notif_type == "Payment Sent"){ ?>

                  <span class="notif admin-notif <?= strtolower($notif->notif_status) ?> text-[9.5px] font-semibold text-black/60 leading-tight cursor-pointer" data-id="<?= $notif->notif_id ?>">
                    <?= $notif->firstname." ".$notif->lastname ?> send a payment for the order number <?= $notif->order_no ?>. Confirm it now
                  </span>

                <?php } ?>

            <?php 
                endforeach;
              } 
            ?>
            
          </div>
        </div>
      </div>

      <?php 
        if(Utilities::isAdmin()){ 
          $helper->query("SELECT * FROM `messages` WHERE `message_status` = ?", ["Unread"]);
          $unread_message_count = $helper->rowCount();
      ?>

        <a href="<?php echo SYSTEM_URL ?>messages" class="relative bg-grey text-sm font-medium py-2 px-3 rounded-full" title="Messages">
          <i class="ri-chat-1-line"></i>

          <?php if($unread_message_count > 0){ ?>

            <span class="absolute top-1 right-0 w-4 h-4 flex items-center justify-center text-[8px] font-medium text-white bg-pink-600 rounded-full"><?php echo $unread_message_count ?></span>

          <?php } ?>

        </a>

      <?php } ?>

      <a href="<?php echo SYSTEM_URL ?>logout" class="bg-grey text-sm font-medium py-2 px-3 rounded-full" title="Logout">
        <i class="ri-logout-circle-line"></i>
      </a>
      <a href="<?php echo SYSTEM_URL ?>profile" class="flex items-center gap-2">
        <div class="hidden sm:block text-right">
          <p class="text-xs font-semibold text-black leading-none"><?php echo $user_data->firstname." ".$user_data->lastname ?></p>
          <p class="text-[10px] font-medium text-black/60"><?php echo $user_data->role_name == "Administrator" ? $user_data->role_name : (count($orderController->getCustomerOrderHistory($user_data->user_id)) > 2 ? 'Regular Customer' : 'Customer') ?></p>
        </div>
        <img src="<?php echo SYSTEM_URL ?>uploads/users/<?php echo $user_data->profile == 1 ? $user_data->user_id.".jpg" : $user_data->gender.".svg" ?>" alt="profile" class="w-8 h-8 object-cover rounded-full">
      </a>
    </div>
  </div>
  <nav class="fixed sm:static bottom-0 inset-x-0 bg-white z-[3]">
    <ul class="flex justify-center items-center gap-8">

      <?php if(Utilities::isAdmin()){ ?>

        <li>
          <a href="<?php echo SYSTEM_URL ?>home" class="navigation__link <?php echo $title == "Home" ? "active" : "" ?>">
            <i class="ri-home-4-line text-base"></i>
            Home
          </a>
        </li>

      <?php }?>

      <li>
        <a href="<?php echo SYSTEM_URL ?>orders" class="navigation__link <?php echo $title == "Orders" || $title == "Order Details" || $title == "Add New Order" || $title == "Update Order" ? "active" : "" ?>">
          <i class="ri-t-shirt-2-line text-base"></i>
          Orders
        </a>
      </li>
      <li>
        <a href="<?php echo SYSTEM_URL ?>size-chart" class="navigation__link <?php echo $title == "Size Chart" ? "active" : "" ?>">
          <i class="ri-pencil-ruler-line text-base"></i>
          Size Chart
        </a>
      </li>

      <?php if(Utilities::isAdmin()){ ?>

        <li>
          <a href="<?php echo SYSTEM_URL ?>accounts" class="navigation__link <?php echo $title == "Accounts" ? "active" : "" ?>">
            <i class="ri-user-line text-sm"></i>
            Accounts
          </a>
        </li>

      <?php }?>

      <li>
        <a href="<?php echo SYSTEM_URL ?>settings" class="navigation__link <?php echo $title == "Settings" ? "active" : "" ?>">
          <i class="ri-settings-3-line text-base"></i>
          Settings
        </a>
      </li>
    </ul>
  </nav>
</header>
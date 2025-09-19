<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Customer History';

use App\Utils\Utilities;

Utilities::redirectUnauthorize();
if(Utilities::isCustomer()) Utilities::redirectAuthorize('orders');

require('./app/Views/partials/_header.php');
require('./app/Views/partials/_loader.php');
require('./app/Views/partials/_toast.php');

$customer_id = Utilities::sanitize($id);
$customer_data = $orderController->getCustomerOrderHistory($customer_id);

?>

  <main class="min-h-screen bg-grey">
    <?php require('./app/Views/partials/_topnav.php') ?>
    <div class="py-24 sm:py-8 padding-x">
      <p class="text-sm font-semibold mb-6"><?= $customer_data[0]->firstname.' '.$customer_data[0]->lastname ?> Order History</p>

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
              if (count($customer_data) > 0) : 
                foreach($customer_data as $history):
            ?>
                <tr class="search-area">
                  <td>
                    <div class="w-max flex items-center gap-2">

                      <?php 
                        if(!empty($history->user_id)){ 
                          $helper->query("SELECT * FROM `accounts` WHERE `user_id` = ?", [$history->user_id]);
                          $user_data = $helper->fetch();
                          $user_id = $user_data->user_id;
                          $profile = $user_data->profile;
                          $gender = $user_data->gender;
                          $contact_number = $user_data->contact_number;
                          $fullname = $user_data->firstname." ".$user_data->middlename." ".$user_data->lastname;
                        } else{
                          $profile = 0;
                          $gender = $history->gender;
                          $fullname = $history->customer_name;
                        }
                      ?>
                      <img src="<?php echo SYSTEM_URL ?>uploads/users/<?= isset($user_id) && $profile == 1 ? $user_id.".jpg" : $gender.".svg" ?>" alt="profile" class="w-6 h-6 object-cover rounded-full">
                      <div>
                        <p class="finder1 text-[11px] normal-case font-semibold text-black leading-none"><?= $fullname ?></p>
                        <p class="text-[8px] normal-case font-bold text-black/60"><?= count($customer_data) > 2 ? 'Regular Customer' : 'Customer' ?></p>
                      </div>
                    </div>
                  </td>
                  <td class="finder2"><?= isset($contact_number) ? $contact_number : $history->contact_number ?></td>
                  <td class="finder3"><?= $history->deadline != "0000-00-00" ? Utilities::formatDate($history->deadline, "M d, Y") : "Not Set" ?></td>
                  <td class="finder4"><?= $history->amount > 0 ? "P".$history->amount : "Not Set" ?></td>
                  <td class="finder5"><?= $history->paid_amount > 0 ? "P".$history->paid_amount : "Not Set" ?></td>
                  <td><?= $history->amount > 0 && $history->paid_amount > 0 ? "P".($history->amount - $history->paid_amount) : "Not Set" ?></td>
                  <td>
                    <span class="finder6 order-status order-<?= strtolower($history->order_status) ?>"><?= $history->order_status ?></span>
                  </td>
                  <td>
                    <div class="w-max flex items-center gap-2">
                      <a href="<?php echo SYSTEM_URL ?>order/<?= $history->order_id ?>" class="text-sm text-black font-medium py-[2px] px-[6px] rounded-full border-2 border-gray-300/40" title="More Details"><i class="ri-more-fill"></i></a>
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
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
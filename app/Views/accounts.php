<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Accounts';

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
      <div class="flex items-center justify-between gap-4 mb-4">
        <div class="flex items-center h-10 bg-white gap-3 px-4 rounded-sm mr-2">
          <img src="<?php echo SYSTEM_URL ?>public/icons/search-normal-linear.svg" alt="search" class="w-4 h-4">
          <input type="text" id="search-input" class="w-full bg-transparent text-[10px] font-medium text-black placeholder:text-black/60" placeholder="Search something" autocomplete="off">
        </div>
        <!-- <div class="flex-1 md:flex-initial flex items-start md:items-center justify-between md:justify-start gap-2">
          <div role="button" class="filter-box" data-id="">All</div>
          <div role="button" class="filter-box" data-id="Active">Active</div>
          <div role="button" class="filter-box" data-id="Blocked">Blocked</div>
        </div> -->
      </div>
      <div class="bg-white rounded-sm overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
          <thead>
            <th>Customer</th>
            <th>Gender</th>
            <th>Contact No</th>
            <th>Email</th>
            <th>Address</th>
            <th>Status</th>
            <th width="10%"></th>
          </thead>
          <tbody>

            <?php 
              if(count($accountController->show()) > 0){ 
                foreach($accountController->show() as $account):
            ?>

                <tr class="search-area">
                  <td>
                    <div class="w-max flex items-center gap-2">
                      <img src="<?php echo SYSTEM_URL ?>uploads/users/<?= $account->profile == 1 ? $account->user_id.".jpg" : $account->gender.".svg" ?>" alt="profile" class="w-6 h-6 object-cover rounded-full">
                      <div>
                        <p class="finder1 text-[11px] normal-case font-semibold text-black leading-none"><?= $account->firstname." ".$account->middlename." ".$account->lastname ?></p>
                        <p class="text-[8px] normal-case font-bold text-black/60"><?= count($orderController->getCustomerOrderHistory($account->user_id)) > 2 ? 'Regular Customer' : 'Customer' ?></p>
                      </div>
                    </div>
                  </td>
                  <td class="finder2"><?= $account->gender ?></td>
                  <td class="finder3"><?= $account->contact_number ?></td>
                  <td class="finder4"><?= $account->email ?></td>
                  <td class="finder5"><?= $account->address ?></td>
                  <td>
                    <span class="finder6 account-status account-<?= $account->is_block == 1 ? "block" : "active" ?>"><?= $account->is_block == 1 ? "Blocked" : "Active" ?></span>
                  </td>
                  <!-- <td>
                    <div class="w-max flex items-center gap-2">

                      <?php if($account->is_block == 0){ ?>

                        <button type="button" class="block-btn text-sm text-black font-medium w-7 h-7 grid place-items-center rounded-full border-2 border-gray-300/40 hover:bg-gray-100 transition-all" title="Block Account" data-id="<?= $account->user_id ?>"><i class="ri-indeterminate-circle-line pointer-events-none"></i></button>

                      <?php } else{ ?>

                        <button type="button" class="unblock-btn text-sm text-black font-medium w-7 h-7 grid place-items-center rounded-full border-2 border-gray-300/40 hover:bg-gray-100 transition-all" title="Unblock Account" data-id="<?= $account->user_id ?>"><i class="ri-checkbox-circle-line pointer-events-none"></i></button>

                      <?php } ?>

                    </div>
                  </td> -->
                  <td>
                    <a href="<?= SYSTEM_URL ?>customer/history/<?= $account->user_id ?>" class="border-2 border-gray-200 hover:border-black hover:bg-black hover:text-white py-1 px-3 transition-all duration-200">Customer History</a>
                  </td>
                </tr>

            <?php 
                endforeach;
              } else{ 
            ?>

                <tr>
                  <td colspan="7">No accounts found</td>
                </tr>

            <?php } ?>

          </tbody>
        </table>
      </div>
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Generate Report';

use App\Utils\Utilities;

Utilities::redirectUnauthorize();
if(Utilities::isCustomer()) Utilities::redirectAuthorize('orders');

require('./app/Views/partials/_header.php');
require('./app/Views/partials/_loader.php');
require('./app/Views/partials/_toast.php');

?>

  <main class="min-h-screen bg-grey">

    <?php require('./app/Views/partials/_topnav.php') ?>

    <div class="min-h-[calc(100vh-7.6rem)] flex items-center justify-center py-24 sm:py-8 padding-x">
      <div class="w-[min(20rem,100%)] bg-white rounded-sm mx-auto p-6">
        <p class="text-sm font-semibold text-black mb-1">Generate Sales Report</p>
        <p class="text-[11px] font-medium text-black/60 mb-6">Kindly fill out the fields below. Select what specific date range you want to generate</p>
        <p class="text-[11px] font-medium text-black/60 mb-6"><span class="text-rose-500">Take note</span> : To generate daily report you can just specify the start date.</p>
        <label for="start_date" class="block text-[11px] font-medium mb-1">Start Date</label>
        <div class="relative mb-4">
          <input type="date" id="start-date-input" class="w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed uppercase">
          <img src="<?= SYSTEM_URL ?>public/icons/calendar-gray.svg" alt="calendar" class="absolute top-1/2 -translate-y-1/2 right-4 w-3 h-3 pointer-events-none bg-white">
        </div>
        <label for="end_date" class="block text-[11px] font-medium mb-1">End Date</label>
        <div class="relative mb-4">
          <input type="date" id="end-date-input" class="w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed uppercase">
          <img src="<?= SYSTEM_URL ?>public/icons/calendar-gray.svg" alt="calendar" class="absolute top-1/2 -translate-y-1/2 right-4 w-3 h-3 pointer-events-none bg-white">
        </div>
        <button type="button" id="generate-btn" class="w-full h-10 bg-primary text-white text-[10px] font-medium rounded-sm disabled:hidden">Generate Report</button>
      </div>
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
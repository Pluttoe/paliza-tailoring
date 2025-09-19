<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Messages';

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
        <div class="flex-1 md:flex-initial flex items-start md:items-center justify-between md:justify-start gap-2">
          <div role="button" class="filter-box">All</div>
          <div role="button" class="filter-box">Read</div>
          <div role="button" class="filter-box">Unread</div>
        </div>
        <div class="relative flex-1 md:flex-initial h-10 px-4 bg-white rounded-md">
          <input type="date" class="w-full h-full text-[10px] font-medium text-dark bg-transparent uppercase">
          <img src="<?php echo SYSTEM_URL ?>public/icons/calendar-linear.svg" alt="calendar" class="absolute top-1/2 -translate-y-1/2 right-4 bg-white w-3 h-3 pointer-events-none">
        </div>
      </div>

      <?php if(count($messageController->show()) > 0){ ?>

        <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3">

          <?php foreach($messageController->show() as $message):  ?>

            <div class="message-card <?= strtolower($message->message_status) ?>">
              <div class="flex items-center justify-between gap-4 px-4">
                <div>
                  <p class="text-[11px] font-semibold text-black"><?= $message->fullname ?></p>
                  <p class="text-[9px] font-bold text-black/60"><?= $message->email ?></p>
                </div>
              </div>
              <div class="pt-4 px-4">
                <p class="text-[9px] font-semibold text-black/60"><?= Utilities::ellipsis($message->message, 265) ?></p>
              </div>
              <div class="flex items-center justify-between gap-4 px-4 pt-3">
                <div>
                  <p class="text-black text-[8px] font-semibold leading-none"><?= $message->message_status ?></p>
                  <p class="text-[8px] font-semibold text-black"><?= Utilities::formatDate($message->date_created, "M d, Y h:i A") ?></p>
                </div>
                <a href="<?php echo SYSTEM_URL ?>message/<?= $message->message_id ?>" class="text-[10px] text-white font-normal bg-primary py-1 px-2 rounded-sm"><?php echo $message->message_status == "Unread" ? "Reply" : "View" ?></a>
              </div>
            </div>

          <?php endforeach ?>

        </div>

      <?php } else{ ?>

        <div class="min-h-[calc(100vh-16rem)] flex flex-col items-center justify-center">
          <img src="<?php echo SYSTEM_URL ?>public/icons/sms-linear.svg" alt="empty" class="w-14 h-14 mb-1">
          <p class="text-xs font-medium text-black/60">No message found</p>
        </div>

      <?php } ?>
      
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
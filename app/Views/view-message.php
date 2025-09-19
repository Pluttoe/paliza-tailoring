<?php

require_once __DIR__.'/../../config/init.php';
$title = 'View Message';

use App\Utils\Utilities;

Utilities::redirectUnauthorize();
if(Utilities::isCustomer()) Utilities::redirectAuthorize('orders');

require('./app/Views/partials/_header.php');
require('./app/Views/partials/_loader.php');
require('./app/Views/partials/_toast.php');

$message_data = $messageController->showOne(Utilities::sanitize($id));

?>

  <main class="min-h-screen bg-grey">

    <?php require('./app/Views/partials/_topnav.php') ?>

    <div class="min-h-[calc(100vh-7.6rem)] flex flex-col md:flex-row items-center justify-center gap-4 py-24 sm:py-8 padding-x">
      <div class="w-[min(25rem,100%)] bg-white rounded-sm p-6">
        <div class="flex items-center justify-between gap-4 mb-6">
          <div>
            <p class="text-xs font-semibold text-black"><?php echo $message_data->fullname ?></p>
            <p class="text-[10px] font-bold text-black/60"><?php echo $message_data->email ?></p>
          </div>
          <div class="text-right">
            <p class="text-[10px] font-semibold text-black"><?php echo Utilities::formatDate($message_data->date_created, "M d, Y h:i A") ?></p>
            <p class="text-[10px] font-bold text-black/60">Date Sent</p>
          </div>
        </div>
        <p class="text-[11px] font-semibold text-black/60 mb-6"><?php echo $message_data->message ?></p>

        <?php if(!empty($message_data->reply)){ ?>

          <p class="text-[11px] font-semibold text-black mb-2">Message Reply</p>
          <div class="bg-grey p-4 rounded-sm">
            <p class="text-[11px] font-semibold text-black/60"><?php echo $message_data->reply ?></p>
          </div>

        <?php } else{ ?>

          <form autocomplete="off" id="reply-form">
            <input type="hidden" name="mid" value="<?php echo $message_data->message_id ?>">
            <textarea name="reply" cols="30" rows="10" class="resize-none w-full h-24 bg-grey rounded-sm p-4 text-[10px] font-medium text-black placeholder:text-black/60 overflow-y-hidden mb-3" placeholder="Write here your reply"></textarea>
            <button type="submit" id="reply-btn" class="w-full h-10 bg-primary text-white text-[10px] font-medium rounded-sm disabled:cursor-wait">Send Reply</button>
          </form>

        <?php } ?>

      </div>
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
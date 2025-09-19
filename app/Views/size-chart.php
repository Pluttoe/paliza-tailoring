<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Size Chart';

use App\Utils\Utilities;

Utilities::redirectUnauthorize();

require('./app/Views/partials/_header.php');
require('./app/Views/partials/_loader.php');
require('./app/Views/partials/_toast.php');

?>

  <main class="min-h-screen bg-grey">

    <?php require('./app/Views/partials/_topnav.php') ?>

    <div class="py-24 sm:py-8 padding-x">
      <div class="grid lg:grid-cols-3 gap-3">
        <div class="flex flex-col bg-white p-6 rounded-sm">
          <p class="text-sm font-semibold text-black text-center">Tops Size Chart Guide</p>
          <p class="text-[10px] font-medium text-black/60 text-center mb-4">Here is the size chart guide to properly get the measurement in each part. You should used the cm unit in your tape measure.</p>
          <img src="<?php echo SYSTEM_URL ?>public/images/Tops Measurement.svg" alt="top chart" class="h-[370px] mb-1">
          <div class="flex items-center py-2 gap-3">
            <div class="w-6 h-6 bg-primary text-white text-xs font-semibold grid place-items-center rounded-full shrink-0">1</div>
            <div>
              <p class="text-xs font-semibold text-black">Shoulder Width</p>
              <p class="text-[10px] font-semibold text-black/60">The distance between the edges of the shoulders.</p>
            </div>
          </div>
          <div class="flex items-center py-2 gap-3">
            <div class="w-6 h-6 bg-primary text-white text-xs font-semibold grid place-items-center rounded-full shrink-0">2</div>
            <div>
              <p class="text-xs font-semibold text-black">Neck Circumference</p>
              <p class="text-[10px] font-semibold text-black/60">The circumference around the base of the neck.</p>
            </div>
          </div>
          <div class="flex items-center py-2 gap-3">
            <div class="w-6 h-6 bg-primary text-white text-xs font-semibold grid place-items-center rounded-full shrink-0">3</div>
            <div>
              <p class="text-xs font-semibold text-black">Sleeve Length</p>
              <p class="text-[10px] font-semibold text-black/60">The length of the sleeve from the shoulder to the wrist.</p>
            </div>
          </div>
          <div class="flex items-center py-2 gap-3">
            <div class="w-6 h-6 bg-primary text-white text-xs font-semibold grid place-items-center rounded-full shrink-0">4</div>
            <div>
              <p class="text-xs font-semibold text-black">Bust</p>
              <p class="text-[10px] font-semibold text-black/60">The fullest part of the bust or chest.</p>
            </div>
          </div>
          <div class="flex items-center py-2 gap-3">
            <div class="w-6 h-6 bg-primary text-white text-xs font-semibold grid place-items-center rounded-full shrink-0">5</div>
            <div>
              <p class="text-xs font-semibold text-black">Armhole</p>
              <p class="text-[10px] font-semibold text-black/60">The circumference around the arm at the shoulder joint.</p>
            </div>
          </div>
          <div class="flex items-center py-2 gap-3">
            <div class="w-6 h-6 bg-primary text-white text-xs font-semibold grid place-items-center rounded-full shrink-0">6</div>
            <div>
              <p class="text-xs font-semibold text-black">Waist</p>
              <p class="text-[10px] font-semibold text-black/60">The natural waistline, typically the narrowest part of the torso.</p>
            </div>
          </div>
          <div class="flex items-center py-2 gap-3">
            <div class="w-6 h-6 bg-primary text-white text-xs font-semibold grid place-items-center rounded-full shrink-0">7</div>
            <div>
              <p class="text-xs font-semibold text-black">Length</p>
              <p class="text-[10px] font-semibold text-black/60">The length of the shirt from the shoulder to the hem.</p>
            </div>
          </div>
        </div> 
        <div class="h-max flex flex-col bg-white p-6 rounded-sm">
          <p class="text-sm font-semibold text-black text-center">Pants Size Chart Guide</p>
          <p class="text-[10px] font-medium text-black/60 text-center mb-4">Here is the size chart guide to properly get the measurement in each part. You should used the cm unit in your tape measure.</p>
          <img src="<?php echo SYSTEM_URL ?>public/images/Pants Measurement.svg" alt="pants chart" class="h-[370px] mb-1">
          <div class="flex items-center py-2 gap-3">
            <div class="w-6 h-6 bg-primary text-white text-xs font-semibold grid place-items-center rounded-full shrink-0">1</div>
            <div>
              <p class="text-xs font-semibold text-black">Waist</p>
              <p class="text-[10px] font-semibold text-black/60">The narrowest part of the torso, usually above the hips.</p>
            </div>
          </div>
          <div class="flex items-center py-2 gap-3">
            <div class="w-6 h-6 bg-primary text-white text-xs font-semibold grid place-items-center rounded-full shrink-0">2</div>
            <div>
              <p class="text-xs font-semibold text-black">Hips</p>
              <p class="text-[10px] font-semibold text-black/60">The fullest part of the hips and buttocks.</p>
            </div>
          </div>
          <div class="flex items-center py-2 gap-3">
            <div class="w-6 h-6 bg-primary text-white text-xs font-semibold grid place-items-center rounded-full shrink-0">3</div>
            <div>
              <p class="text-xs font-semibold text-black">Thigh Circumference</p>
              <p class="text-[10px] font-semibold text-black/60">The circumference around the thickest part of the thigh.
              </p>
            </div>
          </div>
          <div class="flex items-center py-2 gap-3">
            <div class="w-6 h-6 bg-primary text-white text-xs font-semibold grid place-items-center rounded-full shrink-0">4</div>
            <div>
              <p class="text-xs font-semibold text-black">Ankle</p>
              <p class="text-[10px] font-semibold text-black/60">The circumference of the bottom of the pant leg.</p>
            </div>
          </div>
          <div class="flex items-center py-2 gap-3">
            <div class="w-6 h-6 bg-primary text-white text-xs font-semibold grid place-items-center rounded-full shrink-0">5</div>
            <div>
              <p class="text-xs font-semibold text-black">Length</p>
              <p class="text-[10px] font-semibold text-black/60">The desired length of the skirt or shorts.</p>
            </div>
          </div>
        </div>
        <div class="h-max flex flex-col bg-white p-6 rounded-sm">
          <p class="text-sm font-semibold text-black text-center">Skirt Size Chart Guide</p>
          <p class="text-[10px] font-medium text-black/60 text-center mb-4">Here is the size chart guide to properly get the measurement in each part. You should used the cm unit in your tape measure.</p>
          <img src="<?php echo SYSTEM_URL ?>public/images/Skirt Measurement.svg" alt="skirt chart" class="h-[370px] mb-1">
          <div class="flex items-center py-2 gap-3">
            <div class="w-6 h-6 bg-primary text-white text-xs font-semibold grid place-items-center rounded-full shrink-0">1</div>
            <div>
              <p class="text-xs font-semibold text-black">Waist</p>
              <p class="text-[10px] font-semibold text-black/60">The narrowest part of the torso, usually above the hips.</p>
            </div>
          </div>
          <div class="flex items-center py-2 gap-3">
            <div class="w-6 h-6 bg-primary text-white text-xs font-semibold grid place-items-center rounded-full shrink-0">2</div>
            <div>
              <p class="text-xs font-semibold text-black">Hips</p>
              <p class="text-[10px] font-semibold text-black/60">The fullest part of the hips and buttocks.</p>
            </div>
          </div>
          <div class="flex items-center py-2 gap-3">
            <div class="w-6 h-6 bg-primary text-white text-xs font-semibold grid place-items-center rounded-full shrink-0">3</div>
            <div>
              <p class="text-xs font-semibold text-black">Length</p>
              <p class="text-[10px] font-semibold text-black/60">The desired length of the skirt or shorts.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
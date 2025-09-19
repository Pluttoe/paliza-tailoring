<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Order Now';

use App\Utils\Utilities;

Utilities::redirectUnauthorize();
if(Utilities::isAdmin()) Utilities::redirectAuthorize('home');

require('./app/Views/partials/_header.php');
require('./app/Views/partials/_loader.php');
require('./app/Views/partials/_toast.php');

?>

  <main class="min-h-screen bg-grey">
    <?php require('./app/Views/partials/_topnav.php') ?>
    <div class="min-h-[calc(100vh-7.6rem)] flex items-center justify-center py-24 sm:py-8 padding-x">
      <div class="w-[min(30rem,100%)] bg-white rounded-sm mx-auto p-6">
        <p class="text-sm font-semibold text-black">Create New Order</p>
        <p class="text-[11px] font-medium text-black/60 mb-6">Crafting custom garments tailored to perfection: initiate a new customer order with care.</p>
        <form autocomplete="off" id="customer-order-form">
          <div class="grid md:grid-cols-2 gap-3 mb-4">
            <div>
              <label for="type" class="block text-xs font-medium mb-1">Type</label>
              <select name="type" class="appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4">
                <option value="">Select Type</option>
                <option value="Craft">Craft</option>
                <option value="Repair">Repair</option>
              </select>
            </div>
            <div>
              <label for="labor_type" class="block text-xs font-medium mb-1">Labor Type</label>
              <select name="labor_type" class="appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4">
                <option value="">Select Labor Type</option>
                <option value="Labor only">Labor only</option>
                <option value="Labor with materials">Labor with materials</option>
              </select>
            </div>
            <div>
              <label for="package_type" class="block text-xs font-medium mb-1">Package Type</label>
              <select name="package_type" class="package-type appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4">
                <option value="">Select Package Type</option>
                <option value="Pair">Pair</option>
                <option value="Tops only">Tops only</option>
                <option value="Bottoms only">Bottoms only</option>
              </select>
            </div>
            <div class="bottom-type-cont hidden">
              <label for="bottom_type" class="block text-xs font-medium mb-1">Bottom Type</label>
              <select name="bottom_type" class="bottom-type appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4">
                <option value="">Select Bottom Type</option>
                <option value="Pants">Pants</option>
                <option value="Mini Skirt">Mini Skirt</option>
                <option value="Midi Skirt">Midi Skirt</option>
              </select>
            </div>
            <div>
              <label for="school" class="block text-[11px] font-medium mb-1">School</label>
              <input type="text" name="school" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter school name">
            </div>
            <div>
              <label for="quantity" class="block text-[11px] font-medium mb-1">Quantity</label>
              <input type="text" name="quantity" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter order quantity">
            </div>
          </div>
          <p class="text-[11px] font-semibold text-black">Measurements</p>
          <p class="text-[9px] font-semibold text-black/60">Kindly provide the measurements</p>
          <div class="tops hidden mt-6">
            <p class="text-[9px] font-semibold text-black/60 mb-2">Tops measurements</p>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
              <div>
                <label for="bust" class="block text-[11px] font-medium mb-1">Bust</label>
                <input type="text" name="bust" class="measure-input w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4">
              </div>
              <div>
                <label for="top_waist" class="block text-[11px] font-medium mb-1">Waist</label>
                <input type="text" name="top_waist" class="measure-input w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4">
              </div>
              <div>
                <label for="shoulder" class="block text-[11px] font-medium mb-1">Shoulder Width</label>
                <input type="text" name="shoulder" class="measure-input w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4">
              </div>
              <div>
                <label for="sleeve_length" class="block text-[11px] font-medium mb-1">Sleeve Length</label>
                <input type="text" name="sleeve_length" class="measure-input w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4">
              </div>
              <div>
                <label for="armhole" class="block text-[11px] font-medium mb-1">Armhole</label>
                <input type="text" name="armhole" class="measure-input w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4">
              </div>
              <div>
                <label for="neck" class="block text-[11px] font-medium mb-1">Neck</label>
                <input type="text" name="neck" class="measure-input w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4">
              </div>
              <div>
                <label for="shirt_length" class="block text-[11px] font-medium mb-1">Length</label>
                <input type="text" name="shirt_length" class="measure-input w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4">
              </div>
            </div>
          </div>
          <div class="bottoms hidden mt-6">
            <p class="text-[9px] font-semibold text-black/60 mb-2">Bottoms measurements</p>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
              <div>
                <label for="bottom_waist" class="block text-[11px] font-medium mb-1">Waist</label>
                <input type="text" name="bottom_waist" class="measure-input w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4">
              </div>
              <div>
                <label for="hips" class="block text-[11px] font-medium mb-1">Hips</label>
                <input type="text" name="hips" class="measure-input w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4">
              </div>
              <div>
                <label for="thigh" class="block text-[11px] font-medium mb-1">Thigh</label>
                <input type="text" name="thigh" class="measure-input w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4">
              </div>
              <div>
                <label for="ankle" class="block text-[11px] font-medium mb-1">Ankle</label>
                <input type="text" name="ankle" class="measure-input w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4">
              </div>
              <div>
                <label for="short_length" class="block text-[11px] font-medium mb-1">Length</label>
                <input type="text" name="short_length" class="measure-input w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4">
              </div>
            </div>
          </div>
          <button type="submit" id="customer-order-form" class="w-full h-10 bg-primary text-white text-[10px] font-medium rounded-sm mt-6">Save Order</button>
        </form>
      </div>
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
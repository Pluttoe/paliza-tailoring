<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Update Order';

use App\Utils\Utilities;

Utilities::redirectUnauthorize();
if(Utilities::isCustomer()) Utilities::redirectAuthorize('orders');

require('./app/Views/partials/_header.php');
require('./app/Views/partials/_loader.php');
require('./app/Views/partials/_toast.php');

$order_data = $orderController->showOne(Utilities::sanitize($id));

?>

  <main class="min-h-screen bg-grey">

    <?php require('./app/Views/partials/_topnav.php') ?>

    <div class="min-h-[calc(100vh-7.6rem)] flex items-center justify-center py-24 sm:py-8 padding-x">

      <?php if(!empty($order_data->user_id)){ ?>

        <div class="w-[min(30rem,100%)] mx-auto">

          <?php 
            if ($order_data->order_status != "Declined" && $order_data->amount > 0) :
          ?>
            <div class="bg-white rounded-sm p-6 mb-4">
              <p class="text-sm font-semibold text-black">Update Order Status</p>
              <p class="text-[11px] font-medium text-black/60 mb-6">Always update the order status</p>
              <form autocomplete="off" id="update-order-status-form">
                <input type="hidden" name="uid" value="<?= $order_data->user_id ?>">
                <input type="hidden" name="oid" value="<?= $order_data->order_id ?>">
                <div class="grid grid-cols-2 gap-3">
                  <div>
                    <label for="paid_amount" class="block text-[11px] font-medium mb-1">Paid Amount</label>
                    <input type="text" name="paid_amount" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter order amount" value="<?= $order_data->paid_amount ?>">
                  </div>
                  <div>
                    <label for="status" class="block text-xs font-medium mb-1">Status</label>
                    <select name="status" class="appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4">
                      <option value="">Select Status</option>
                      <option value="Pending" <?= $order_data->order_status == "Pending" ? "selected" : "" ?>>Pending</option>
                      <option value="Confirmed" <?= $order_data->order_status == "Confirmed" ? "selected" : "" ?>>Confirmed</option>
                      <option value="Ongoing" <?= $order_data->order_status == "Ongoing" ? "selected" : "" ?>>Ongoing</option>
                      <option value="Completed" <?= $order_data->order_status == "Completed" ? "selected" : "" ?>>Completed</option>
                    </select>
                  </div>
                  <button type="submit" id="update-order-status-btn" class="col-span-2 w-full h-10 bg-primary text-white text-[10px] font-medium rounded-sm">Update Paid Amount & Status</button>
                </div>
              </form>
            </div>
          <?php 
            elseif ($order_data->order_status != "Declined" && $order_data->amount < 1) :
          ?>
            <div class="bg-white rounded-sm p-6 mb-4">
              <form autocomplete="off" id="amount-form">
                <input type="hidden" name="uid" value="<?= $order_data->user_id ?>">
                <input type="hidden" name="oid" value="<?= $order_data->order_id ?>">
                <div class="mb-4">
                  <label for="amount" class="block text-[11px] font-medium mb-1">Amount</label>
                  <input type="text" name="amount" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter order amount">
                </div>
                <div class="flex gap-2">
                  <button type="submit" id="amount-btn" class="w-full h-10 bg-primary text-white text-[10px] font-medium rounded-sm">Accept</button>
                  <button type="button" id="declined-btn" class="w-full h-10 bg-rose-500 text-white text-[10px] font-medium rounded-sm" data-id="<?= $order_data->order_id ?>">Declined</button>
                </div>
              </form>
            </div>
          <?php 
            else :
          ?> 
            <div class="bg-white rounded-sm p-4 mb-4">
              <p class="text-xs text-black font-semibold">Status</p>
              <p class="text-xs text-rose-500 font-semibold">Declined</p>
            </div>
          <?php 
            endif
          ?> 

          <div class="bg-white rounded-sm p-6">
            <div class="flex items-center justify-between gap-4 mb-6">
              <div>
                <p class="text-sm font-semibold text-black">Update Order</p>
                <p class="text-[11px] font-medium text-black/60">Make order revisions</p>
              </div>
              <?php
                if ($order_data->order_status != "Declined") :
              ?>
                <button class="edit-btn text-sm border-2 border-gray-300/40 hover:bg-gray-200 shrink-0 w-8 h-8 rounded-full transition-all" title="Edit Details" data-target="#update-customer-order-form"><i class="ri-pencil-line pointer-events-none"></i></button>
              <?php
                endif
              ?>
            </div>
            <form autocomplete="off" id="update-customer-order-form">
              <input type="hidden" name="oid" value="<?= $order_data->order_id ?>">
              <div class="grid md:grid-cols-2 gap-3 mb-4">
                <div>
                  <label for="deadline" class="block text-[11px] font-medium mb-1">Deadline</label>
                  <div class="relative">
                    <input type="date" name="deadline" class="w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed uppercase" value="<?= Utilities::formatDate($order_data->deadline, "Y-m-d") ?>" disabled>
                    <img src="<?= SYSTEM_URL ?>public/icons/calendar-gray.svg" alt="calendar" class="absolute top-1/2 -translate-y-1/2 right-4 w-3 h-3 pointer-events-none bg-white">
                  </div>
                </div>
                <div>
                  <label for="type" class="block text-xs font-medium mb-1">Type</label>
                  <select name="type" class="appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" disabled>
                    <option value="">Select Type</option>
                    <option value="Craft" <?= $order_data->order_type == "Craft" ? "selected" : "" ?>>Craft</option>
                    <option value="Repair" <?= $order_data->order_type == "Repair" ? "selected" : "" ?>>Repair</option>
                  </select>
                </div>
                <div>
                  <label for="labor_type" class="block text-xs font-medium mb-1">Labor Type</label>
                  <select name="labor_type" class="appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" disabled>
                    <option value="">Select Labor Type</option>
                    <option value="Labor only" <?= $order_data->labor_type == "Labor only" ? "selected" : "" ?>>Labor only</option>
                    <option value="Labor with materials" <?= $order_data->labor_type == "Labor with materials" ? "selected" : "" ?>>Labor with materials</option>
                  </select>
                </div>
                <div>
                  <label for="package_type" class="block text-xs font-medium mb-1">Package Type</label>
                  <select name="package_type" class="package-type appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" disabled>
                    <option value="">Select Package Type</option>
                    <option value="Pair" <?= $order_data->package_type == "Pair" ? "selected" : "" ?>>Pair</option>
                    <option value="Tops only" <?= $order_data->package_type == "Tops only" ? "selected" : "" ?>>Tops only</option>
                    <option value="Bottoms only" <?= $order_data->package_type == "Bottoms only" ? "selected" : "" ?>>Bottoms only</option>
                  </select>
                </div>
  
                <div class="bottom-type-cont <?= empty($order_data->bottom_type) ? "hidden" : "" ?>">
                  <label for="bottom_type" class="block text-xs font-medium mb-1">Bottom Type</label>
                  <select name="bottom_type" class="bottom-type appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" disabled>
                    <option value="">Select Bottom Type</option>
                    <option value="Pants" <?= !empty($order_data->bottom_type) && $order_data->bottom_type == "Pants" ? "selected" : "" ?>>Pants</option>
                    <option value="Mini Skirt" <?= !empty($order_data->bottom_type) && $order_data->bottom_type == "Mini Skirt" ? "selected" : "" ?>>Mini Skirt</option>
                    <option value="Midi Skirt" <?= !empty($order_data->bottom_type) && $order_data->bottom_type == "Midi Skirt" ? "selected" : "" ?>>Midi Skirt</option>
                  </select>
                </div>
                <div>
                  <label for="school" class="block text-[11px] font-medium mb-1">School</label>
                  <input type="text" name="school" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" placeholder="Enter school name" value="<?= $order_data->school ?>" disabled>
                </div>
                <div>
                  <label for="quantity" class="block text-[11px] font-medium mb-1">Quantity</label>
                  <input type="text" name="quantity" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" placeholder="Enter order quantity" value="<?= $order_data->quantity ?>" disabled>
                </div>
              </div>
              <p class="text-[11px] font-semibold text-black">Measurements</p>
              <p class="text-[9px] font-semibold text-black/60">Kindly provide the measurements</p>
  
              <?php  
                $helper->query("SELECT * FROM `order_top_measurement` WHERE `order_id` = ?", [$order_data->order_id]);
                
                if($helper->rowCount() > 0){
                  $top_measurement = $helper->fetch();
                }
              ?>
  
              <div class="tops <?= !isset($top_measurement) ? "hidden" : "" ?> mt-6">
                <p class="text-[9px] font-semibold text-black/60 mb-2">Tops measurements</p>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
                  <div>
                    <label for="bust" class="block text-[11px] font-medium mb-1">Bust</label>
                    <input type="text" name="bust" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" value="<?= isset($top_measurement) ? $top_measurement->bust : "" ?>" disabled>
                  </div>
                  <div>
                    <label for="top_waist" class="block text-[11px] font-medium mb-1">Waist</label>
                    <input type="text" name="top_waist" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" value="<?= isset($top_measurement) ? $top_measurement->top_waist : "" ?>" disabled>
                  </div>
                  <div>
                    <label for="shoulder" class="block text-[11px] font-medium mb-1">Shoulder Width</label>
                    <input type="text" name="shoulder" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" value="<?= isset($top_measurement) ? $top_measurement->shoulder_width : "" ?>" disabled>
                  </div>
                  <div>
                    <label for="sleeve_length" class="block text-[11px] font-medium mb-1">Sleeve Length</label>
                    <input type="text" name="sleeve_length" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" value="<?= isset($top_measurement) ? $top_measurement->sleeve_length : "" ?>" disabled>
                  </div>
                  <div>
                    <label for="armhole" class="block text-[11px] font-medium mb-1">Armhole</label>
                    <input type="text" name="armhole" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" value="<?= isset($top_measurement) ? $top_measurement->armhole : "" ?>" disabled>
                  </div>
                  <div>
                    <label for="neck" class="block text-[11px] font-medium mb-1">Neck</label>
                    <input type="text" name="neck" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" value="<?= isset($top_measurement) ? $top_measurement->neck : "" ?>" disabled>
                  </div>
                  <div>
                    <label for="shirt_length" class="block text-[11px] font-medium mb-1">Length</label>
                    <input type="text" name="shirt_length" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" value="<?= isset($top_measurement) ? $top_measurement->top_length : "" ?>" disabled>
                  </div>
                </div>
              </div>
  
              <?php  
                $helper->query("SELECT * FROM `order_bottom_measurement` WHERE `order_id` = ?", [$order_data->order_id]);
                
                if($helper->rowCount() > 0){
                  $bottom_measurement = $helper->fetch();
                }
              ?>
              <div class="bottoms <?= !isset($bottom_measurement) ? "hidden" : "" ?> mt-6">
                <p class="text-[9px] font-semibold text-black/60 mb-2">Bottoms measurements</p>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                  <div>
                    <label for="bottom_waist" class="block text-[11px] font-medium mb-1">Waist</label>
                    <input type="text" name="bottom_waist" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" value="<?= isset($bottom_measurement) ? $bottom_measurement->bottom_waist : "" ?>" disabled>
                  </div>
                  <div>
                    <label for="hips" class="block text-[11px] font-medium mb-1">Hips</label>
                    <input type="text" name="hips" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" value="<?= isset($bottom_measurement) ? $bottom_measurement->hips : "" ?>" disabled>
                  </div>
                  <div>
                    <label for="thigh" class="block text-[11px] font-medium mb-1">Thigh</label>
                    <input type="text" name="thigh" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" value="<?= isset($bottom_measurement) ? $bottom_measurement->thigh : "" ?>" disabled>
                  </div>
                  <div>
                    <label for="ankle" class="block text-[11px] font-medium mb-1">Ankle</label>
                    <input type="text" name="ankle" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" value="<?= isset($bottom_measurement) ? $bottom_measurement->ankle : "" ?>" disabled>
                  </div>
                  <div>
                    <label for="short_length" class="block text-[11px] font-medium mb-1">Length</label>
                    <input type="text" name="short_length" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4 disabled:bg-gray-200 disabled:cursor-not-allowed" value="<?= isset($bottom_measurement) ? $bottom_measurement->bottom_length : "" ?>" disabled>
                  </div>
                </div>
              </div>
              <button type="submit" id="update-customer-order-btn" class="w-full h-10 bg-primary text-white text-[10px] font-medium rounded-sm mt-6 disabled:hidden" disabled>Update Order Details</button>
            </form>
          </div>

        </div>

      <?php } else{ ?>

        <div class="w-[min(50rem,100%)] bg-white rounded-sm mx-auto p-6">
          <p class="text-sm font-semibold text-black">Update Order Details</p>
          <p class="text-[11px] font-medium text-black/60 mb-6">Make revisions and enhancements with precision</p>
          <form autocomplete="off" id="update-order-form">
            <input type="hidden" name="oid" value="<?= $order_data->order_id ?>">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
              <div>
                <label for="customer_name" class="block text-[11px] font-medium mb-1">Customer Name</label>
                <input type="text" name="customer_name" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter customer's fullname" value="<?= $order_data->customer_name ?>">
              </div>
              <div>
                <label for="gender" class="block text-xs font-medium mb-1">Gender</label>
                <select name="gender" class="appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4">
                  <option value="">Select Gender</option>
                  <option value="Male" <?= $order_data->gender == "Male" ? "selected" : "" ?>>Male</option>
                  <option value="Female" <?= $order_data->gender == "Female" ? "selected" : "" ?>>Female</option>
                </select>
              </div>
              <div>
                <label for="contact_number" class="block text-[11px] font-medium mb-1">Contact Number</label>
                <input type="text" name="contact_number" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter contact number" maxlength="11" value="<?= $order_data->contact_number ?>">
              </div>
              <div>
                <label for="deadline" class="block text-[11px] font-medium mb-1">Deadline</label>
                <div class="relative">
                  <input type="date" name="deadline" class="w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4 uppercase" value="<?= $order_data->deadline ?>">
                  <img src="<?= SYSTEM_URL ?>public/icons/calendar-gray.svg" alt="calendar" class="absolute top-1/2 -translate-y-1/2 right-4 w-3 h-3 pointer-events-none bg-white">
                </div>
              </div>
              <div>
                <label for="amount" class="block text-[11px] font-medium mb-1">Amount</label>
                <input type="text" name="amount" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter order amount" value="<?= $order_data->amount ?>">
              </div>
              <div>
                <label for="paid_amount" class="block text-[11px] font-medium mb-1">Paid Amount</label>
                <input type="text" name="paid_amount" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter paid amount" value="<?= $order_data->paid_amount ?>">
              </div>
              <div>
                <label for="payment_method" class="block text-xs font-medium mb-1">Payment Method</label>
                <select name="payment_method" class="payment-method appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4">
                  <option value="">Select Payment Method</option>
                  <option value="Cash" <?= $order_data->payment_method == "Cash" ? "selected" : "" ?>>Cash</option>
                  <option value="GCash" <?= $order_data->payment_method == "GCash" ? "selected" : "" ?>>GCash</option>
                </select>
              </div>
              <div>
                <label for="type" class="block text-xs font-medium mb-1">Type</label>
                <select name="type" class="appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4">
                  <option value="">Select Type</option>
                  <option value="Craft" <?= $order_data->order_type == "Craft" ? "selected" : "" ?>>Craft</option>
                  <option value="Repair" <?= $order_data->order_type == "Repair" ? "selected" : "" ?>>Repair</option>
                </select>
              </div>
              <div>
                <label for="labor_type" class="block text-xs font-medium mb-1">Labor Type</label>
                <select name="labor_type" class="appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4">
                  <option value="">Select Labor Type</option>
                  <option value="Labor only" <?= $order_data->labor_type == "Labor only" ? "selected" : "" ?>>Labor only</option>
                  <option value="Labor with materials" <?= $order_data->labor_type == "Labor with materials" ? "selected" : "" ?>>Labor with materials</option>
                </select>
              </div>
              <div>
                <label for="package_type" class="block text-xs font-medium mb-1">Package Type</label>
                <select name="package_type" class="package-type appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4">
                  <option value="">Select Package Type</option>
                  <option value="Pair" <?= $order_data->package_type == "Pair" ? "selected" : "" ?>>Pair</option>
                  <option value="Tops only" <?= $order_data->package_type == "Tops only" ? "selected" : "" ?>>Tops only</option>
                  <option value="Bottoms only" <?= $order_data->package_type == "Bottoms only" ? "selected" : "" ?>>Bottoms only</option>
                </select>
              </div>
              <div class="bottom-type-cont hidden">
                <label for="bottom_type" class="block text-xs font-medium mb-1">Bottom Type</label>
                <select name="bottom_type" class="bottom-type appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4">
                  <option value="">Select Bottom Type</option>
                  <option value="Pants" <?= $order_data->bottom_type == "Pants" ? "selected" : "" ?>>Pants</option>
                  <option value="Mini Skirt" <?= $order_data->bottom_type == "Mini Skirt" ? "selected" : "" ?>>Mini Skirt</option>
                  <option value="Midi Skirt" <?= $order_data->bottom_type == "Midi Skirt" ? "selected" : "" ?>>Midi Skirt</option>
                </select>
              </div>
              <div>
                <label for="school" class="block text-[11px] font-medium mb-1">School</label>
                <input type="text" name="school" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter school name" value="<?= $order_data->school ?>">
              </div>
              <div>
                <label for="quantity" class="block text-[11px] font-medium mb-1">Quantity</label>
                <input type="text" name="quantity" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter order quantity" value="<?= $order_data->quantity ?>">
              </div>
              <div>
                <label for="status" class="block text-xs font-medium mb-1">Status</label>
                <select name="status" class="appearance-none w-full h-10 bg-grey text-[10px] font-medium text-black/60 px-4">
                  <option value="">Select Status</option>
                  <option value="Pending" <?= $order_data->order_status == "Pending" ? "selected" : "" ?>>Pending</option>
                  <option value="Confirmed" <?= $order_data->order_status == "Confirmed" ? "selected" : "" ?>>Confirmed</option>
                  <option value="Ongoing" <?= $order_data->order_status == "Ongoing" ? "selected" : "" ?>>Ongoing</option>
                  <option value="Completed" <?= $order_data->order_status == "Completed" ? "selected" : "" ?>>Completed</option>
                </select>
              </div>
            </div>
            <p class="text-[11px] font-semibold text-black">Measurements</p>

            <?php  
              $helper->query("SELECT * FROM `order_top_measurement` WHERE `order_id` = ?", [$order_data->order_id]);
              
              if($helper->rowCount() > 0){
                $top_measurement = $helper->fetch();
              }
            ?>

            <div class="tops <?= !isset($top_measurement) ? "hidden" : "" ?> mt-6">
              <p class="text-[9px] font-semibold text-black/60 mb-2">Tops measurements</p>
              <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 xl:grid-cols-7 gap-3">
                <div>
                  <label for="bust" class="block text-[11px] font-medium mb-1">Bust</label>
                  <input type="text" name="bust" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" value="<?= isset($top_measurement) ? $top_measurement->bust : "" ?>">
                </div>
                <div>
                  <label for="top_waist" class="block text-[11px] font-medium mb-1">Waist</label>
                  <input type="text" name="top_waist" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" value="<?= isset($top_measurement) ? $top_measurement->top_waist : "" ?>">
                </div>
                <div>
                  <label for="shoulder" class="block text-[11px] font-medium mb-1">Shoulder Width</label>
                  <input type="text" name="shoulder" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" value="<?= isset($top_measurement) ? $top_measurement->shoulder_width : "" ?>">
                </div>
                <div>
                  <label for="sleeve_length" class="block text-[11px] font-medium mb-1">Sleeve Length</label>
                  <input type="text" name="sleeve_length" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" value="<?= isset($top_measurement) ? $top_measurement->sleeve_length : "" ?>">
                </div>
                <div>
                  <label for="armhole" class="block text-[11px] font-medium mb-1">Armhole</label>
                  <input type="text" name="armhole" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" value="<?= isset($top_measurement) ? $top_measurement->armhole : "" ?>">
                </div>
                <div>
                  <label for="neck" class="block text-[11px] font-medium mb-1">Neck</label>
                  <input type="text" name="neck" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" value="<?= isset($top_measurement) ? $top_measurement->neck : "" ?>">
                </div>
                <div>
                  <label for="shirt_length" class="block text-[11px] font-medium mb-1">Length</label>
                  <input type="text" name="shirt_length" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" value="<?= isset($top_measurement) ? $top_measurement->top_length : "" ?>">
                </div>
              </div>
            </div>

            <?php  
              $helper->query("SELECT * FROM `order_bottom_measurement` WHERE `order_id` = ?", [$order_data->order_id]);
              
              if($helper->rowCount() > 0){
                $bottom_measurement = $helper->fetch();
              }
            ?>

            <div class="bottoms <?= !isset($bottom_measurement) ? "hidden" : "" ?> mt-6">
              <p class="text-[9px] font-semibold text-black/60 mb-2">Bottoms measurements</p>
              <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                <div>
                  <label for="bottom_waist" class="block text-[11px] font-medium mb-1">Waist</label>
                  <input type="text" name="bottom_waist" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" value="<?= isset($bottom_measurement) ? $bottom_measurement->bottom_waist : "" ?>">
                </div>
                <div>
                  <label for="hips" class="block text-[11px] font-medium mb-1">Hips</label>
                  <input type="text" name="hips" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" value="<?= isset($bottom_measurement) ? $bottom_measurement->hips : "" ?>">
                </div>
                <div>
                  <label for="thigh" class="block text-[11px] font-medium mb-1">Thigh</label>
                  <input type="text" name="thigh" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" value="<?= isset($bottom_measurement) ? $bottom_measurement->thigh : "" ?>">
                </div>
                <div>
                  <label for="ankle" class="block text-[11px] font-medium mb-1">Ankle</label>
                  <input type="text" name="ankle" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" value="<?= isset($bottom_measurement) ? $bottom_measurement->ankle : "" ?>">
                </div>
                <div>
                  <label for="short_length" class="block text-[11px] font-medium mb-1">Length</label>
                  <input type="text" name="short_length" class="w-full h-10 bg-grey text-[10px] font-medium text-black placeholder:text-black/60 px-4" value="<?= isset($bottom_measurement) ? $bottom_measurement->bottom_length : "" ?>">
                </div>
              </div>
            </div>
            <button type="submit" id="update-order-btn" class="w-full h-10 bg-primary text-white text-[10px] font-medium rounded-sm mt-6">Update Order</button>
          </form>
        </div>

      <?php } ?>
    </div>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
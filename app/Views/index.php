<?php

require_once __DIR__.'/../../config/init.php';
$title = 'Homepage';

use App\Utils\Utilities;

if(Utilities::isAdmin()) Utilities::redirectAuthorize('home');
if(Utilities::isCustomer()) Utilities::redirectAuthorize('orders');

require('./app/Views/partials/_header.php');
require('./app/Views/partials/_loader.php');
require('./app/Views/partials/_toast.php');

?>

  <main>
    
    <?php require('./app/Views/partials/_nav.php') ?>

    <section id="home" class="homepage-section min-h-screen flex flex-col-reverse lg:flex-row items-center gap-4 py-28 lg:py-0 bg-light-gray overflow-hidden bg-[url('../../public/images/bg-image.svg')] bg-cover padding-x">
      <div class="flex-1 flex flex-col justify-center items-center lg:items-start">
        <h1 class="text-4xl md:text-5xl font-semibold mb-4 leading-normal md:leading-[4rem] text-center lg:text-left">Sewn with Love,<br> Your Inclusive Style <span class=" bg-primary text-white px-4 leading-none">Journey</span></h1>
        <p class="text-sm font-roboto text-black mb-8 text-center lg:text-left">Where every stitch is a celebration of your unique identity, weaving confidence and diversity into the fabric of fashion.</p>
        <a href="<?php echo SYSTEM_URL ?>register" class="w-max bg-primary text-white text-xs font-medium py-4 px-8 rounded-sm">Order now</a>
      </div>
      <div class="relative flex-[1.3]">
        <img src="<?php echo SYSTEM_URL ?>public/images/hero-image.svg" alt="hero image" class="w-[120%] object-contain">
      </div>
    </section>
    <section id="services" class="homepage-section py-28 bg-light-gray overflow-hidden bg-cover padding-x">
      <h1 class="text-4xl font-semibold text-center">Our Services</h1>
      <p class="text-sm font-roboto text-black text-center mb-12">Elevating your wardrobe experience through tailored services designed just for you.</p>
      <div class="w-[min(55rem,100%)] grid sm:grid-cols-2 lg:grid-cols-4 gap-3 mx-auto">
        <div class="text-center p-4">
          <img src="<?php echo SYSTEM_URL ?>public/icons/tick-circle-bold.svg" alt="check" class="w-12 h-12 mx-auto mb-2">
          <h2 class="font-semibold mb-2">Customized for You</h2>
          <p class="text-xs font-roboto text-black">Where every stitch is a celebration of your unique identity, weaving confidence and diversity into the fabric of fashion.</p>
        </div>
        <div class="text-center p-4">
          <img src="<?php echo SYSTEM_URL ?>public/icons/cup-bold.svg" alt="check" class="w-12 h-12 mx-auto mb-2">
          <h2 class="font-semibold mb-2">Inclusivity First</h2>
          <p class="text-xs font-roboto text-black">Expertise in crafting adaptive, gender-neutral attire, redefining fashion with inclusivity and versatility at its core.</p>
        </div>
        <div class="text-center p-4">
          <img src="<?php echo SYSTEM_URL ?>public/icons/medal-star-bold.svg" alt="check" class="w-12 h-12 mx-auto mb-2">
          <h2 class="font-semibold mb-2">Quality Craftsmanship</h2>
          <p class="text-xs font-roboto text-black">Dedicated to employing superior methods and materials, ensuring our creations exude excellence in every detail.</p>
        </div>
        <div class="text-center p-4">
          <img src="<?php echo SYSTEM_URL ?>public/icons/clock-bold.svg" alt="time" class="w-12 h-12 mx-auto mb-2">
          <h2 class="font-semibold mb-2">Timely Delivery</h2>
          <p class="text-xs font-roboto text-black">Streamlined processes assure timely delivery, ensuring your custom garments are in your hands as promised.</p>
        </div>
      </div>
    </section>
    <section id="gallery" class="homepage-section py-28 bg-light-gray overflow-hidden bg-cover padding-x">
      <h1 class="text-4xl font-semibold text-center">Tailoring Gallery</h1>
      <p class="text-sm font-roboto text-black text-center mb-12">Explore craftsmanship in every stitch – where style meets personalized elegance</p>
      <div class="w-[min(55rem,100%)] grid sm:grid-cols-2 lg:grid-cols-4 gap-3 mx-auto">
        <div class="text-center p-4">
          <img src="<?php echo SYSTEM_URL ?>public/images/gallery-1.webp" alt="gallery image" class="w-full">
        </div>
        <div class="text-center p-4">
          <img src="<?php echo SYSTEM_URL ?>public/images/gallery-2.webp" alt="gallery image" class="w-full">
        </div>
        <div class="text-center p-4">
          <img src="<?php echo SYSTEM_URL ?>public/images/gallery-3.webp" alt="gallery image" class="w-full">
        </div>
        <div class="text-center p-4">
          <img src="<?php echo SYSTEM_URL ?>public/images/gallery-4.webp" alt="gallery image" class="w-full">
        </div>
        <div class="text-center p-4">
          <img src="<?php echo SYSTEM_URL ?>public/images/gallery-5.webp" alt="gallery image" class="w-full">
        </div>
        <div class="text-center p-4">
          <img src="<?php echo SYSTEM_URL ?>public/images/gallery-6.webp" alt="gallery image" class="w-full">
        </div>
        <div class="text-center p-4">
          <img src="<?php echo SYSTEM_URL ?>public/images/gallery-7.webp" alt="gallery image" class="w-full">
        </div>
        <div class="text-center p-4">
          <img src="<?php echo SYSTEM_URL ?>public/images/gallery-8.webp" alt="gallery image" class="w-full">
        </div>
      </div>
    </section>
    <section id="aboutus" class="homepage-section py-28 bg-light-gray overflow-hidden bg-cover padding-x">
      <h1 class="text-4xl font-semibold text-center">About Us</h1>
      <p class="text-sm font-roboto text-black text-center mb-12">Getting acquainted with our endeavor: A glimpse into the heart of our business.</p>
      <div class="w-[min(55rem,100%)] flex flex-col lg:flex-row items-center gap-3 mx-auto">
        <div class="flex-1 text-center p-4">
          <img src="<?php echo SYSTEM_URL ?>public/images/about-image.svg" alt="about" class="w-full">
        </div>
        <div class="flex-1 text-center lg:text-left p-4">
          <h1 class="text-3xl font-semibold">Paliza Tailoring</h1>
          <p class="text-sm font-roboto text-black mb-4">Craft or Repair? No Problem</p>
          <p class="text-xs font-roboto text-black mb-8">For years, we have nurtured a tradition of exquisite craftsmanship, where each thread holds a story of dedication and artistry. Our skilled artisans not only create new garments but also breathe new life into your treasured pieces.</p>
          <div>
            <div class="flex justify-center lg:justify-start items-center gap-2 mb-3">
              <img src="<?php echo SYSTEM_URL ?>public/icons/call-bold.svg" alt="call" class="w-4 h-4">
              <p class="text-sm font-roboto font-medium text-black">09322550100</p>
            </div>
            <div class="flex justify-center lg:justify-start items-center gap-2 mb-3">
              <img src="<?php echo SYSTEM_URL ?>public/icons/sms-bold.svg" alt="email" class="w-4 h-4">
              <p class="text-sm font-roboto font-medium text-black">palizatailoring223@gmail.com</p>
            </div>
            <div class="flex justify-center lg:justify-start items-center gap-2 mb-3">
              <img src="<?php echo SYSTEM_URL ?>public/icons/location-bold.svg" alt="location" class="w-4 h-4">
              <p class="text-sm font-roboto font-medium text-black">Brgy. Sugcad, Polangui, Albay</p>
            </div>
              <p class="font-roboto font-semibold text-black">We are open at</p>
              <p class="text-xs font-roboto font-medium text-black">Monday - Saturday 9:00 AM - 7:00 PM</p>
              <p class="text-xs font-roboto font-medium text-black">Sunday 9:00 AM - 12:00 PM</p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section id="contactus" class="homepage-section py-28 bg-light-gray overflow-hidden bg-cover padding-x">
      <h1 class="text-4xl font-semibold text-center">Get In Touch With Us</h1>
      <p class="text-sm font-roboto text-black text-center mb-12">Reach out to us, connecting for consultations, queries, and collaborations</p>
      <form class="w-[min(40rem,100%)] mx-auto" autocomplete="off" id="get-in-touch-form">
        <div class="grid md:grid-cols-3 gap-3 mb-3">
          <div>
            <label for="fullname" class="block text-xs font-medium mb-1">Fullname</label>
            <input type="text" name="fullname" class="w-full h-10 bg-white text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter your fullname">
          </div>
          <div>
            <label for="email" class="block text-xs font-medium mb-1">Email</label>
            <input type="text" name="email" class="w-full h-10 bg-white text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter your email">
          </div>
          <div>
            <label for="contact_number" class="block text-xs font-medium mb-1">Contact Number</label>
            <input type="text" name="contact_number" class="w-full h-10 bg-white text-[10px] font-medium text-black placeholder:text-black/60 px-4" placeholder="Enter your contact number" maxLength="11">
          </div>
          <div class="md:col-span-3">
            <label for="contact_number" class="block text-xs font-medium mb-1">Message</label>
            <textarea name="message" cols="30" rows="10" class="resize-none w-full h-28 bg-white text-[10px] font-medium text-black placeholder:text-black/60 p-4 overflow-y-hidden" placeholder="Enter your contact number"></textarea>
          </div>
        </div>
        <button type="submit" id="get-in-touch-btn" class="w-full h-10 text-xs font-medium text-white bg-primary rounded-sm disabled:cursor-wait">Send Message</button>
      </form>
    </section>
  </main>

<?php require('./app/Views/partials/_footer.php') ?>
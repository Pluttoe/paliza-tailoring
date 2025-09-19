<header class="header">
  <nav class="flex items-center justify-between gap-4">
    <div class="flex items-center gap-2">
      <img src="<?php echo SYSTEM_URL ?>public/images/logo.svg" alt="logo" class="w-10 h-10">
      <p class="text-xl font-bold text-black">Paliza</p>
    </div>
    <ul class="nav__menu">
      <li>
        <a href="#home" data-target="home" class="nav__link active">Home</a>
      </li>
      <li>
        <a href="#services" data-target="services" class="nav__link">Services</a>
      </li>
      <li>
        <a href="#gallery"  data-target="gallery" class="nav__link">Gallery</a>
      </li>
      <li>
        <a href="#aboutus"  data-target="aboutus" class="nav__link">About Us</a>
      </li>
      <li>
        <a href="#contactus" data-target="contactus" class="nav__link">Contact Us</a>
      </li>
      <a href="<?php echo SYSTEM_URL ?>login" class="block md:hidden text-xs font-medium bg-primary text-white py-3 px-4 rounded-sm">Log In</a>
      <button class="close-nav block md:hidden bg-white border-2 border-gray-300/40 py-1 px-3 rounded-full"><i class="ri-close-line"></i></button>
    </ul>
    <ul>
      <a href="<?php echo SYSTEM_URL ?>login" class="hidden md:block text-xs font-medium bg-primary text-white py-3 px-6 rounded-sm">Log In</a>
      <button type="button" class="show-nav block md:hidden bg-white py-1 px-2 rounded-full border-2 border-gray-300/40"><i class="ri-menu-5-line"></i></button>
    </ul>
  </nav>
</header>
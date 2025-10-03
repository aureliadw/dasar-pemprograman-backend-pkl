<?php 
    $current_url = url()->current();
?>

<nav class="bg-[#fdfaf7] border-b border-gray-200 sticky top-0 z-50" 
     x-data="{ mobileOpen: false, cartOpen: false }">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between h-16 items-center">

      <!-- Logo -->
      <div class="flex-shrink-0 flex items-center">
        <a href="<?php echo e(url('/')); ?>" class="flex items-center space-x-2">
          <img src="<?php echo e(get_theme_file_uri('resources/images/Frame 1597885396.svg')); ?>" 
               alt="RasaNusa Logo" class="h-8 w-auto">
        </a>
      </div>

      <!-- Desktop menu -->
      <div class="hidden md:flex space-x-6 items-center">
        <a href="<?php echo e(url('/')); ?>" 
           class="px-4 py-2 text-sm font-medium rounded-full 
                  <?php echo e(request()->is('/') ? 'bg-red-600 text-white font-semibold' : 'text-gray-600 hover:text-gray-900'); ?>">
           Beranda
        </a>
        <a href="<?php echo e(get_permalink(get_page_by_path('menu'))); ?>"
            class="px-4 py-2 text-sm font-medium rounded-full 
                  <?php echo e(request()->is('menu') ? 'bg-red-600 text-white font-semibold' : 'text-gray-600 hover:text-gray-900'); ?>">
            Menu
        </a>
        <a href="<?php echo e(url('/tentang')); ?>" 
           class="px-4 py-2 text-sm font-medium rounded-full 
                  <?php echo e(request()->is('tentang*') ? 'bg-red-600 text-white font-semibold' : 'text-gray-600 hover:text-gray-900'); ?>">
           Tentang Kami
        </a>
        <a href="<?php echo e(get_permalink(get_page_by_path('promo'))); ?>"
            class="px-4 py-2 text-sm font-medium rounded-full 
                  <?php echo e(request()->is('promo') ? 'bg-red-600 text-white font-semibold' : 'text-gray-600 hover:text-gray-900'); ?>">
            Promo
        </a>
        <a href="<?php echo e(url('/kontak')); ?>" 
           class="px-4 py-2 text-sm font-medium rounded-full 
                  <?php echo e(request()->is('kontak*') ? 'bg-red-600 text-white font-semibold' : 'text-gray-600 hover:text-gray-900'); ?>">
           Kontak / Reservasi
        </a>
      </div>

      <!-- Icons & Hamburger -->
      <div class="flex items-center space-x-6">
        <!-- Icons (hidden on mobile) -->
        <div class="hidden md:flex items-center space-x-6">
          <!-- Search -->
          <img src="<?php echo e(Vite::asset('resources/images/icon2.svg')); ?>" alt="Search" class="w-5 h-5 cursor-pointer" />

          <!-- Cart (pakai Alpine toggle) -->
          <button @click="cartOpen = !cartOpen" class="relative">
            <img src="<?php echo e(Vite::asset('resources/images/icon.svg')); ?>" alt="Cart" class="w-5 h-5" />
            <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs px-1 rounded-full">2</span>
          </button>

          <!-- User -->
          <img src="<?php echo e(Vite::asset('resources/images/icon3.svg')); ?>" alt="User" class="w-5 h-5 cursor-pointer" />
        </div>
        
        <!-- Hamburger for mobile -->
        <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-md text-gray-700 hover:bg-gray-100 focus:outline-none">
          <svg x-show="!mobileOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          <svg x-show="mobileOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>    
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile menu -->
  <div x-show="mobileOpen" x-transition class="md:hidden bg-[#fdfaf7] px-4 pt-2 pb-3 space-y-2">
    <a href="<?php echo e(url('/')); ?>" 
       class="block px-4 py-2 rounded-md 
              <?php echo e(request()->is('/') ? 'bg-red-600 text-white font-semibold' : 'text-gray-600 hover:bg-gray-100'); ?>">
       Beranda
    </a>
    <a href="<?php echo e(url('/menu')); ?>" 
       class="block px-4 py-2 rounded-md 
              <?php echo e(request()->is('menu*') ? 'bg-red-600 text-white font-semibold' : 'text-gray-600 hover:bg-gray-100'); ?>">
       Menu
    </a>
    <a href="<?php echo e(url('/tentang')); ?>" 
       class="block px-4 py-2 rounded-md 
              <?php echo e(request()->is('tentang*') ? 'bg-red-600 text-white font-semibold' : 'text-gray-600 hover:bg-gray-100'); ?>">
       Tentang Kami
    </a>
    <a href="<?php echo e(url('/promo')); ?>" 
       class="block px-4 py-2 rounded-md 
              <?php echo e(request()->is('promo*') ? 'bg-red-600 text-white font-semibold' : 'text-gray-600 hover:bg-gray-100'); ?>">
       Promo
    </a>
    <a href="<?php echo e(url('/kontak')); ?>" 
       class="block px-4 py-2 rounded-md 
              <?php echo e(request()->is('kontak*') ? 'bg-red-600 text-white font-semibold' : 'text-gray-600 hover:bg-gray-100'); ?>">
       Kontak / Reservasi
    </a>
  </div>

  <!-- Cart Component -->
  <?php if (isset($component)) { $__componentOriginale2809593992ee92a6d673365baa3e2c7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale2809593992ee92a6d673365baa3e2c7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cart','data' => ['xShow' => 'cartOpen','@click.away' => 'cartOpen = false']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cart'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-show' => 'cartOpen','@click.away' => 'cartOpen = false']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale2809593992ee92a6d673365baa3e2c7)): ?>
<?php $attributes = $__attributesOriginale2809593992ee92a6d673365baa3e2c7; ?>
<?php unset($__attributesOriginale2809593992ee92a6d673365baa3e2c7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale2809593992ee92a6d673365baa3e2c7)): ?>
<?php $component = $__componentOriginale2809593992ee92a6d673365baa3e2c7; ?>
<?php unset($__componentOriginale2809593992ee92a6d673365baa3e2c7); ?>
<?php endif; ?>
</nav><?php /**PATH D:\laragon\www\project-pkl\wp-content\themes\riset-wordpress-sage\resources\views/sections/header.blade.php ENDPATH**/ ?>
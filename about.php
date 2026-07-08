<?php
define('EYCA_APP', true);
$pageTitle       = 'About Us | EYCA – Elephants Youth Cricket Academy';
$pageDescription = "Learn about EYCA's story, mission, and coaching philosophy — Bangalore's premier youth cricket academy at Begur Koppa.";
$active          = 'about';
require __DIR__ . '/includes/head.php';
?>

<!-- PAGE HEADER -->
<section class="page-hero-bg pt-40 pb-16 relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
    <nav class="crumb text-sm mb-4"><a href="index.php">Home</a> <span class="text-white/30 mx-1">/</span> <span class="text-white/85">About</span></nav>
    <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">Our Story</p>
    <h1 class="font-display font-bold text-white" style="font-size:clamp(2.4rem,5vw,4rem);line-height:1.1;">ABOUT EYCA</h1>
    <p class="mt-4 font-body text-gray-300 max-w-xl">Bangalore's premier cricket academy, built on a mission to make world-class coaching accessible to every aspiring young cricketer.</p>
  </div>
</section>

<section id="about" class="py-24 slash-up" style="background:#0D1B0F;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid lg:grid-cols-2 gap-16 items-center">

      <!-- Image side -->
      <div class="reveal relative">
        <div class="relative rounded-2xl overflow-hidden" style="height:480px;">
          <img src="assets/images/logo.png" alt="EYCA coaching" class="w-full h-full object-cover"/>
          <div class="absolute inset-0" style="background:linear-gradient(135deg,rgba(13,27,15,0.4),transparent)"></div>
        </div>
        <!-- Floating card -->
        <div class="glass-dark absolute -bottom-6 -right-2 md:right-6 p-5 rounded-xl shadow-2xl">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl brand-gradient flex items-center justify-center flex-shrink-0 text-xl">🏆</div>
            <div>
              <p class="font-display font-bold text-2xl text-white">Building Champions</p>
              <p class="font-body text-gray-400 text-xs">For Tomorrow · Est. 2016</p>
            </div>
          </div>
        </div>
        <div class="absolute -top-4 -left-4 w-20 h-20 rounded-2xl gold-gradient opacity-15"></div>
      </div>

      <!-- Text -->
      <div class="reveal">
        <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">Our Story</p>
        <h2 class="font-display font-bold text-white mb-6" style="font-size:clamp(2rem,4vw,3rem);line-height:1.1;">
          ELEPHANTS YOUTH<br/>CRICKET ACADEMY
        </h2>
        <div class="h-1 w-14 rounded mb-6 gold-gradient"></div>
        <p class="font-body text-gray-300 text-base leading-relaxed mb-5">
          Located in the heart of Bangalore's Begur Koppa Main Road, EYCA was founded with a single mission — to create a world-class cricket development environment accessible to every aspiring young cricketer in Karnataka.
        </p>
        <p class="font-body text-gray-400 text-base leading-relaxed mb-10">
          Our philosophy fuses technical precision with mental resilience. From your very first session to representing your state, EYCA provides the structured pathway, certified coaches, and match exposure to make it happen.
        </p>

        <!-- Value grid -->
        <div class="grid grid-cols-3 gap-4">
          <div class="glass-gold rounded-xl p-4 text-center">
            <p class="font-display font-bold text-2xl mb-1" style="color:#F9A825;">U10–U19</p>
            <p class="font-body text-gray-400 text-xs">Age Programs</p>
          </div>
          <div class="glass-gold rounded-xl p-4 text-center">
            <p class="font-display font-bold text-2xl mb-1" style="color:#F9A825;">6+</p>
            <p class="font-body text-gray-400 text-xs">Facilities</p>
          </div>
          <div class="glass-gold rounded-xl p-4 text-center">
            <p class="font-display font-bold text-2xl mb-1" style="color:#F9A825;">BCCI</p>
            <p class="font-body text-gray-400 text-xs">Affiliated</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- ══════════════════════════════════════
     STATS BAR
══════════════════════════════════════ -->
<section class="stat-bar py-8">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-0 md:divide-x divide-gray-800">
      <div class="flex flex-col items-center text-center px-6 reveal">
        <span class="font-display text-4xl font-bold counter" style="color:#F9A825;" data-target="500" data-suffix="+">0</span>
        <span class="text-gray-400 font-body text-sm mt-1">Students Trained</span>
      </div>
      <div class="flex flex-col items-center text-center px-6 reveal">
        <span class="font-display text-4xl font-bold counter" style="color:#F9A825;" data-target="12" data-suffix="">0</span>
        <span class="text-gray-400 font-body text-sm mt-1">Expert Coaches</span>
      </div>
      <div class="flex flex-col items-center text-center px-6 reveal">
        <span class="font-display text-4xl font-bold counter" style="color:#F9A825;" data-target="8" data-suffix="">0</span>
        <span class="text-gray-400 font-body text-sm mt-1">Years of Excellence</span>
      </div>
      <div class="flex flex-col items-center text-center px-6 reveal">
        <span class="font-display text-4xl font-bold counter" style="color:#F9A825;" data-target="45" data-suffix="+">0</span>
        <span class="text-gray-400 font-body text-sm mt-1">State Selections</span>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-20 text-center" style="background:linear-gradient(135deg,#1B5E20,#0D1B0F);">
  <div class="max-w-3xl mx-auto px-4">
    <h2 class="font-display font-bold text-white mb-4" style="font-size:clamp(1.8rem,3.5vw,2.5rem);">Meet the Coaches Behind EYCA</h2>
    <a href="coaches.php" class="inline-flex items-center gap-2 gold-gradient text-green-900 font-display font-bold px-8 py-4 rounded-xl hover:opacity-90 transition shadow-xl">Meet Our Coaches →</a>
  </div>
</section>

<?php require __DIR__ . '/includes/foot.php'; ?>

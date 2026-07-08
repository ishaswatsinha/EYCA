<?php
define('EYCA_APP', true);
$pageTitle       = 'Our Coaches | EYCA – Elephants Youth Cricket Academy';
$pageDescription = "Meet the certified coaches behind EYCA — Bangalore's premier youth cricket academy at Begur Koppa.";
$active          = 'coaches';
require __DIR__ . '/includes/head.php';
?>

<!-- PAGE HEADER -->
<section class="page-hero-bg pt-40 pb-16 relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
    <nav class="crumb text-sm mb-4"><a href="index.php">Home</a> <span class="text-white/30 mx-1">/</span> <span class="text-white/85">Coaches</span></nav>
    <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">The Experts</p>
    <h1 class="font-display font-bold text-white" style="font-size:clamp(2.4rem,5vw,4rem);line-height:1.1;">OUR TEAM</h1>
    <p class="mt-4 font-body text-gray-300 max-w-xl">The mentors behind every student's growth — certified, experienced, and genuinely invested in your child's journey.</p>
  </div>
</section>

<section class="py-16" style="background:#0A1628;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="coach-card reveal delay-1 rounded-2xl overflow-hidden relative cursor-pointer group" style="height:360px;background:#1E3A5F;">
        <img src="assets/images/founder.jpeg" alt="Head Coach" class="w-full h-full object-cover transition duration-500 group-hover:scale-105"/>
        <div class="coach-overlay absolute inset-0 flex flex-col justify-end p-5"></div>
        <div class="absolute bottom-0 left-0 right-0 p-4" style="background:linear-gradient(to top,rgba(13,27,15,0.97),transparent);">
          <p class="font-display font-bold text-white text-lg">Founder</p>
          <p class="font-body text-xs font-semibold" style="color:#F9A825;">Ramesh Reddy · Founder EYCA</p>
        </div>
      </div>
      <div class="coach-card reveal delay-2 rounded-2xl overflow-hidden relative cursor-pointer group" style="height:360px;background:#1E3A5F;">
        <img src="assets/images/co-founder.jpeg" alt="Batting Coach" class="w-full h-full object-cover transition duration-500 group-hover:scale-105"/>
        <div class="coach-overlay absolute inset-0 flex flex-col justify-end p-5"></div>
        <div class="absolute bottom-0 left-0 right-0 p-4" style="background:linear-gradient(to top,rgba(13,27,15,0.97),transparent);">
          <p class="font-display font-bold text-white text-lg">Co Founder </p>
          <p class="font-body text-xs font-semibold" style="color:#F9A825;"> Sumith Kumar M · Co Founder EYCA </p>
        </div>
      </div>
      <div class="coach-card reveal delay-3 rounded-2xl overflow-hidden relative cursor-pointer group" style="height:360px;background:#1E3A5F;">
        <img src="assets/images/headcoach.jpeg" alt="Bowling Coach" class="w-full h-full object-cover transition duration-500 group-hover:scale-105"/>
        <div class="coach-overlay absolute inset-0 flex flex-col justify-end p-5"></div>
        <div class="absolute bottom-0 left-0 right-0 p-4" style="background:linear-gradient(to top,rgba(13,27,15,0.97),transparent);">
          <p class="font-display font-bold text-white text-lg">Head Coach</p>
          <p class="font-body text-xs font-semibold" style="color:#F9A825;">Vinay Subbu · Head Coach EYCA</p>
        </div>
      </div>
      <div class="coach-card reveal delay-4 rounded-2xl overflow-hidden relative cursor-pointer group" style="height:360px;background:#1E3A5F;">
        <img src="assets/images/coach.jpeg" alt="Fitness Coach" class="w-full h-full object-cover transition duration-500 group-hover:scale-105"/>
        <div class="coach-overlay absolute inset-0 flex flex-col justify-end p-5"></div>
        <div class="absolute bottom-0 left-0 right-0 p-4" style="background:linear-gradient(to top,rgba(13,27,15,0.97),transparent);">
          <p class="font-display font-bold text-white text-lg">Coach</p>
          <p class="font-body text-xs font-semibold" style="color:#F9A825;">Vikram · Coach EYCA</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-20 text-center" style="background:linear-gradient(135deg,#0D1B0F,#1B5E20);">
  <div class="max-w-3xl mx-auto px-4">
    <h2 class="font-display font-bold text-white mb-4" style="font-size:clamp(1.8rem,3.5vw,2.5rem);">Ready to Train With Our Coaches?</h2>
    <a href="index.php#admissions" class="inline-flex items-center gap-2 gold-gradient text-green-900 font-display font-bold px-8 py-4 rounded-xl hover:opacity-90 transition shadow-xl">Book Free Trial →</a>
  </div>
</section>

<?php require __DIR__ . '/includes/foot.php'; ?>

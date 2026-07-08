<?php
define('EYCA_APP', true);
$pageTitle       = 'Facilities | EYCA – Elephants Youth Cricket Academy';
$pageDescription = "Explore EYCA's world-class infrastructure — practice nets, bowling machines, video analysis lab, fitness zone, and full-size match ground.";
$active          = 'facilities';
require __DIR__ . '/includes/head.php';
?>

<!-- PAGE HEADER -->
<section class="page-hero-bg pt-40 pb-16 relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
    <nav class="crumb text-sm mb-4"><a href="index.php">Home</a> <span class="text-white/30 mx-1">/</span> <span class="text-white/85">Facilities</span></nav>
    <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">Infrastructure</p>
    <h1 class="font-display font-bold text-white" style="font-size:clamp(2.4rem,5vw,4rem);line-height:1.1;">WORLD-CLASS FACILITIES</h1>
    <p class="mt-4 font-body text-gray-300 max-w-xl">Professional-grade training infrastructure that matches what our players will face at state and national level.</p>
  </div>
</section>

<section class="py-16" style="background:#0D1B0F;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <div class="reveal">
        <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">Infrastructure</p>
        <h2 class="font-display font-bold text-white mb-4" style="font-size:clamp(2rem,4vw,3rem);line-height:1.1;">WORLD-CLASS<br/>FACILITIES</h2>
        <div class="h-1 w-14 rounded mb-6 gold-gradient"></div>
        <div class="space-y-4">
          <div class="facility-card rounded-xl p-5 flex items-center gap-5">
            <div class="w-12 h-12 rounded-lg brand-gradient flex items-center justify-center flex-shrink-0 text-xl">🏏</div>
            <div><h4 class="font-display font-semibold text-white text-base">6 Professional Practice Nets</h4><p class="font-body text-gray-400 text-sm">Matting + turf nets with regulated pitch lengths</p></div>
          </div>
          <div class="facility-card rounded-xl p-5 flex items-center gap-5">
            <div class="w-12 h-12 rounded-lg brand-gradient flex items-center justify-center flex-shrink-0 text-xl">🤖</div>
            <div><h4 class="font-display font-semibold text-white text-base">Bowling Machine Suite</h4><p class="font-body text-gray-400 text-sm">3 Merlyn machines — pace & spin with programmable presets</p></div>
          </div>
          <div class="facility-card rounded-xl p-5 flex items-center gap-5">
            <div class="w-12 h-12 rounded-lg brand-gradient flex items-center justify-center flex-shrink-0 text-xl">📹</div>
            <div><h4 class="font-display font-semibold text-white text-base">HD Video Analysis Lab</h4><p class="font-body text-gray-400 text-sm">240fps slow-motion capture with DartFish analysis software</p></div>
          </div>
          <div class="facility-card rounded-xl p-5 flex items-center gap-5">
            <div class="w-12 h-12 rounded-lg brand-gradient flex items-center justify-center flex-shrink-0 text-xl">💪</div>
            <div><h4 class="font-display font-semibold text-white text-base">Fitness & Conditioning Zone</h4><p class="font-body text-gray-400 text-sm">SAI-grade gym with agility tracks and VO2 testing</p></div>
          </div>
          <div class="facility-card rounded-xl p-5 flex items-center gap-5">
            <div class="w-12 h-12 rounded-lg brand-gradient flex items-center justify-center flex-shrink-0 text-xl">🏟️</div>
            <div><h4 class="font-display font-semibold text-white text-base">Full-Size Match Ground</h4><p class="font-body text-gray-400 text-sm">Turf wicket ground for weekly 40-over practice matches</p></div>
          </div>
        </div>
      </div>
      <div class="reveal">
        <div class="grid grid-cols-2 gap-3">
          <div class="rounded-xl overflow-hidden" style="height:210px;"><img src="https://images.unsplash.com/photo-1540747913346-19e32dc3e97e?w=500&q=80" alt="Nets" class="w-full h-full object-cover hover:scale-105 transition duration-500"/></div>
          <div class="rounded-xl overflow-hidden" style="height:210px;"><img src="https://images.unsplash.com/photo-1587329310686-91414b8e3cb7?w=500&q=80" alt="Batting" class="w-full h-full object-cover hover:scale-105 transition duration-500"/></div>
          <div class="rounded-xl overflow-hidden col-span-2" style="height:210px;"><img src="https://images.unsplash.com/photo-1531415074968-036ba1b575da?w=800&q=80" alt="Ground" class="w-full h-full object-cover hover:scale-105 transition duration-500"/></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Operating Hours -->
<section class="py-16 text-center" style="background:#081210;">
  <div class="max-w-3xl mx-auto px-4">
    <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">Operating Hours</p>
    <h2 class="font-display font-bold text-white mb-8" style="font-size:clamp(1.8rem,3.5vw,2.5rem);">When You Can Train</h2>
    <div class="grid sm:grid-cols-2 gap-5 max-w-lg mx-auto">
      <div class="facility-card rounded-xl p-6">
        <p class="font-display font-semibold text-white">Mon – Sat</p>
        <p class="font-body text-gray-400 text-sm mt-1">6:00 AM – 8:30 PM</p>
      </div>
      <div class="facility-card rounded-xl p-6">
        <p class="font-display font-semibold text-white">Sunday</p>
        <p class="font-body text-gray-400 text-sm mt-1">7:00 AM – 12:00 PM</p>
      </div>
    </div>
    <a href="index.php#admissions" class="inline-flex items-center gap-2 mt-10 brand-gradient text-white font-display font-bold px-8 py-4 rounded-xl hover:opacity-90 transition shadow-xl">Book a Free Trial →</a>
  </div>
</section>

<?php require __DIR__ . '/includes/foot.php'; ?>

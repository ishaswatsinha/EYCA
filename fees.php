<?php
define('EYCA_APP', true);
$pageTitle       = 'Fee Structure | EYCA – Elephants Youth Cricket Academy';
$pageDescription = "EYCA fee structure — transparent annual and monthly cricket coaching plans in Bangalore. Special offer for first 25 admissions.";
$active          = 'fees';
require __DIR__ . '/includes/head.php';
?>

<!-- PAGE HEADER -->
<section class="page-hero-bg pt-40 pb-16 relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
    <nav class="crumb text-sm mb-4"><a href="index.php">Home</a> <span class="text-white/30 mx-1">/</span> <span class="text-white/85">Fee Structure</span></nav>
    <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">Train. Grow. Perform.</p>
    <h1 class="font-display font-bold text-white" style="font-size:clamp(2.4rem,5vw,4rem);line-height:1.1;">FEE STRUCTURE</h1>
    <p class="mt-4 font-body text-gray-300 max-w-xl">Transparent, affordable, world-class coaching — no hidden costs.</p>
  </div>
</section>

<section class="py-16" style="background:#081210;">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- ★ FLASH OFFER BANNER ★ -->
    <div class="offer-banner rounded-3xl p-6 md:p-8 mb-10 reveal">
      <div class="relative z-10 flex flex-col lg:flex-row items-center gap-6 lg:gap-10">

        <!-- Flash badge -->
        <div class="flex-shrink-0">
          <div class="flash-badge rounded-2xl px-5 py-4 text-center min-w-[130px]">
            <p class="font-display font-bold text-white text-xs tracking-widest mb-1">⚡ FLASH!</p>
            <p class="font-display font-bold text-white text-2xl leading-none">FREE</p>
            <p class="font-body text-red-100 text-xs font-semibold mt-1">SUMMER CAMP</p>
          </div>
        </div>

        <!-- Divider -->
        <div class="hidden lg:block h-20 w-px bg-yellow-500/30"></div>

        <!-- Offer text -->
        <div class="flex-1 text-center lg:text-left">
          <p class="font-display font-bold tracking-widest text-sm mb-2" style="color:#FDD835;">🏆 EXCLUSIVE OFFER FOR THE FIRST 25 ANNUAL ADMISSIONS</p>
          <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 sm:gap-6">

            <!-- Option 1: 20% discount -->
            <div class="glass-gold rounded-2xl px-7 py-4 text-center">
              <p class="font-display font-bold leading-none mb-1" style="font-size:2.8rem;"><span class="shimmer-gold">20%</span></p>
              <p class="font-display font-bold text-white text-sm tracking-wide">DISCOUNT</p>
              <p class="font-body text-gray-400 text-xs mt-1">on annual fees</p>
            </div>

            <!-- OR divider -->
            <div class="w-10 h-10 rounded-full gold-gradient flex items-center justify-center flex-shrink-0 shadow-lg">
              <span class="font-display font-bold text-green-900 text-sm">OR</span>
            </div>

            <!-- Option 2: Free gear -->
            <div class="glass-gold rounded-2xl px-7 py-4 text-center">
              <p class="font-display font-bold leading-none mb-1" style="font-size:2.8rem;"><span class="shimmer-gold">FREE</span></p>
              <p class="font-display font-bold text-white text-sm tracking-wide">CRICKET GEAR</p>
              <p class="font-body text-gray-400 text-xs mt-1">🏏 bat, pads, gloves & kit</p>
            </div>

          </div>
        </div>

        <!-- Seats left indicator -->
        <div class="flex-shrink-0 text-center">
          <div class="glass rounded-2xl p-5">
            <p class="font-display font-bold text-4xl" style="color:#F9A825;">25</p>
            <p class="font-body text-gray-400 text-xs mt-1">Seats<br/>Available</p>
            <div class="mt-3 w-full bg-gray-700 rounded-full h-2">
              <div class="h-2 rounded-full gold-gradient" style="width:60%;"></div>
            </div>
            <p class="font-body text-gray-500 text-xs mt-1">15 already claimed</p>
          </div>
        </div>

      </div>
    </div>

    <!-- Fee tables side by side -->
    <div class="grid md:grid-cols-2 gap-6 mb-10">

      <!-- Training Program Fees -->
      <div class="fee-card rounded-2xl overflow-hidden reveal delay-1">
        <div class="green-gradient px-6 py-4 flex items-center gap-3">
          <span class="text-2xl">📅</span>
          <h3 class="font-display font-bold text-white text-xl tracking-wide">ANNUAL FEES</h3>
        </div>
        <div class="p-5 space-y-3">

          <div class="fee-row rounded-xl px-5 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
              <div class="glass-gold rounded-lg px-2 py-1 text-center min-w-[52px]">
                <p class="font-display font-bold text-lg leading-none" style="color:#F9A825;">2</p>
                <p class="font-body text-xs text-gray-400 leading-none">DAYS</p>
              </div>
              <div>
                <p class="font-display font-semibold text-white text-base">TWO DAYS</p>
                <p class="font-body text-gray-500 text-xs">per week</p>
              </div>
            </div>
            <p class="font-display font-bold text-2xl" style="color:#FDD835;">₹25,000</p>
          </div>

          <div class="fee-row rounded-xl px-5 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
              <div class="glass-gold rounded-lg px-2 py-1 text-center min-w-[52px]">
                <p class="font-display font-bold text-lg leading-none" style="color:#F9A825;">4</p>
                <p class="font-body text-xs text-gray-400 leading-none">DAYS</p>
              </div>
              <div>
                <p class="font-display font-semibold text-white text-base">FOUR DAYS</p>
                <p class="font-body text-gray-500 text-xs">per week</p>
              </div>
            </div>
            <p class="font-display font-bold text-2xl" style="color:#FDD835;">₹35,000</p>
          </div>

          <div class="fee-row rounded-xl px-5 py-4 flex items-center justify-between" style="border-color:rgba(249,168,37,0.3);background:rgba(249,168,37,0.06);">
            <div class="flex items-center gap-4">
              <div class="gold-gradient rounded-lg px-2 py-1 text-center min-w-[52px]">
                <p class="font-display font-bold text-lg leading-none text-green-900">7</p>
                <p class="font-body text-xs text-green-900 leading-none font-semibold">DAYS</p>
              </div>
              <div>
                <p class="font-display font-semibold text-white text-base">EVERYDAY</p>
                <p class="font-body text-xs" style="color:#F9A825;">Most Popular ⭐</p>
              </div>
            </div>
            <p class="font-display font-bold text-2xl" style="color:#FDD835;">₹40,000</p>
          </div>

          <p class="font-body text-gray-500 text-xs px-2 pt-1">* Annual training program fees. Includes all structured coaching sessions.</p>
        </div>
      </div>

      <!-- Monthly Fees -->
      <div class="fee-card rounded-2xl overflow-hidden reveal delay-2">
        <div class="px-6 py-4 flex items-center gap-3" style="background:linear-gradient(135deg,#5a3e00,#3a2500);">
          <span class="text-2xl">🗓️</span>
          <h3 class="font-display font-bold text-white text-xl tracking-wide">MONTHLY FEES</h3>
        </div>
        <div class="p-5 space-y-3">

          <div class="fee-row rounded-xl px-5 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
              <div class="glass-gold rounded-lg px-2 py-1 text-center min-w-[52px]">
                <p class="font-display font-bold text-lg leading-none" style="color:#F9A825;">2</p>
                <p class="font-body text-xs text-gray-400 leading-none">DAYS</p>
              </div>
              <div>
                <p class="font-display font-semibold text-white text-base">2 DAYS</p>
                <p class="font-body text-gray-500 text-xs">per week</p>
              </div>
            </div>
            <p class="font-display font-bold text-2xl" style="color:#FDD835;">₹3,000</p>
          </div>

          <div class="fee-row rounded-xl px-5 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
              <div class="glass-gold rounded-lg px-2 py-1 text-center min-w-[52px]">
                <p class="font-display font-bold text-lg leading-none" style="color:#F9A825;">4</p>
                <p class="font-body text-xs text-gray-400 leading-none">DAYS</p>
              </div>
              <div>
                <p class="font-display font-semibold text-white text-base">4 DAYS</p>
                <p class="font-body text-gray-500 text-xs">per week</p>
              </div>
            </div>
            <p class="font-display font-bold text-2xl" style="color:#FDD835;">₹4,000</p>
          </div>

          <div class="fee-row rounded-xl px-5 py-4 flex items-center justify-between" style="border-color:rgba(249,168,37,0.3);background:rgba(249,168,37,0.06);">
            <div class="flex items-center gap-4">
              <div class="gold-gradient rounded-lg px-2 py-1 text-center min-w-[52px]">
                <p class="font-display font-bold text-lg leading-none text-green-900">7</p>
                <p class="font-body text-xs text-green-900 leading-none font-semibold">DAYS</p>
              </div>
              <div>
                <p class="font-display font-semibold text-white text-base">EVERYDAY</p>
                <p class="font-body text-xs" style="color:#F9A825;">Best Value ⭐</p>
              </div>
            </div>
            <p class="font-display font-bold text-2xl" style="color:#FDD835;">₹5,000</p>
          </div>

          <p class="font-body text-gray-500 text-xs px-2 pt-1">* Monthly fee plan. Flexible option for trial or part-time training.</p>
        </div>
      </div>

    </div>

    <!-- What You Get -->
    <div class="glass-green rounded-2xl p-6 md:p-8 reveal">
      <h3 class="font-display font-bold text-white text-center text-xl tracking-widest mb-7">— WHAT YOU GET —</h3>
      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">

        <div class="text-center group">
          <div class="w-14 h-14 mx-auto mb-3 brand-gradient rounded-xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">🏏</div>
          <p class="font-display font-semibold text-white text-sm tracking-wide">PROFESSIONAL COACHING</p>
        </div>

        <div class="text-center group">
          <div class="w-14 h-14 mx-auto mb-3 brand-gradient rounded-xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">⚡</div>
          <p class="font-display font-semibold text-white text-sm tracking-wide">SKILL DEVELOPMENT</p>
        </div>

        <div class="text-center group">
          <div class="w-14 h-14 mx-auto mb-3 brand-gradient rounded-xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">🎯</div>
          <p class="font-display font-semibold text-white text-sm tracking-wide">MATCH EXPOSURE</p>
        </div>

        <div class="text-center group">
          <div class="w-14 h-14 mx-auto mb-3 brand-gradient rounded-xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">💪</div>
          <p class="font-display font-semibold text-white text-sm tracking-wide">FITNESS & CONDITIONING</p>
        </div>

        <div class="text-center group col-span-2 sm:col-span-1">
          <div class="w-14 h-14 mx-auto mb-3 brand-gradient rounded-xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">📈</div>
          <p class="font-display font-semibold text-white text-sm tracking-wide">OVERALL GROWTH</p>
        </div>

      </div>
    </div>

    <!-- CTA under fees -->
    <div class="text-center mt-8 reveal">
      <a href="#admissions" class="inline-flex items-center gap-3 brand-gradient text-white font-display font-bold px-10 py-4 rounded-xl text-base tracking-wide hover:opacity-90 transition shadow-2xl">
        🏆 Claim Your Spot — First 25 Get Special Benefits
      </a>
    </div>

  </div>
</section>

<?php require __DIR__ . '/includes/foot.php'; ?>

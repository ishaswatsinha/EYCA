<?php
define('EYCA_APP', true);
$pageTitle       = 'EYCA – Elephants Youth Cricket Academy | Elite Cricket Coaching Bangalore';
$pageDescription = "EYCA – Elephants Youth Cricket Academy, Bangalore. Elite cricket coaching, professional trainers, structured programs U10–U19. Train. Grow. Perform.";
$active          = 'home';
require __DIR__ . '/includes/head.php';
?>
<!-- ══════════════════════════════════════
     HERO
══════════════════════════════════════ -->
<section class="hero-bg hero-dot slash-down relative overflow-hidden" id="home">
  <!-- Decorative vertical gold line -->
  <div class="absolute top-0 bottom-0 w-px opacity-20" style="right:18%;background:linear-gradient(to bottom,transparent,#F9A825,transparent);"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col justify-center min-h-screen pt-24 pb-44">
    <div class="max-w-3xl">

      <!-- Eyebrow -->
      <div class="anim-up d1 flex items-center gap-3 mb-5">
        <span class="h-px w-10" style="background:#F9A825;"></span>
        <span class="font-body text-sm font-semibold tracking-widest uppercase" style="color:#F9A825;">Bangalore's Premier Cricket Academy</span>
      </div>

      <!-- Tagline badge -->
      <div class="anim-up d2 inline-flex items-center gap-2 glass-gold rounded-full px-5 py-2 mb-6">
        <span class="w-2 h-2 rounded-full" style="background:#F9A825;"></span>
        <span class="font-display font-bold tracking-[0.2em] text-sm" style="color:#FDD835;">TRAIN. GROW. PERFORM.</span>
      </div>

      <!-- Headline -->
      <h1 class="anim-up d2 font-display font-bold leading-none mb-6" style="font-size:clamp(2.8rem,7vw,5.5rem);line-height:1.05;">
        BUILD YOUR<br/>
        <span style="-webkit-text-stroke:2px #F9A825;color:transparent;">CRICKETING</span><br/>
        <span style="color:#F9A825;">LEGACY</span> HERE.
      </h1>

      <!-- Sub -->
      <p class="anim-up d3 text-gray-300 font-body text-lg max-w-xl mb-10 leading-relaxed">
        From your first grip to the professional pitch — EYCA's certified coaches, world-class facilities, and structured age-group programs give every young cricketer in Bangalore the edge to thrive.
      </p>

      <!-- CTAs -->
      <div class="anim-up d4 flex flex-wrap gap-4 mb-16">
        <a href="#admissions" class="brand-gradient font-display font-bold text-white px-8 py-4 rounded-xl text-base tracking-wide hover:opacity-90 transition shadow-2xl flex items-center gap-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
          Enroll Now — 2025 Batches Open
        </a>
        <a href="#fees" class="glass font-display font-semibold text-white px-8 py-4 rounded-xl text-base tracking-wide hover:bg-white/10 transition flex items-center gap-2">
          <span style="color:#F9A825;">₹</span> View Fee Structure
        </a>
      </div>

      <!-- Trust bar -->
      <div class="anim-up d5 flex flex-wrap items-center gap-6">
        <div class="flex items-center gap-2">
          <svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
          <span class="text-gray-400 text-sm font-body">4.9 / 5 Parent Rating</span>
        </div>
        <div class="h-4 w-px bg-gray-600"></div>
        <div class="flex items-center gap-2">
          <svg class="w-4 h-4" style="color:#F9A825;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <span class="text-gray-400 text-sm font-body">BCCI Affiliated</span>
        </div>
        <div class="h-4 w-px bg-gray-600"></div>
        <div class="flex items-center gap-2">
          <svg class="w-4 h-4" style="color:#F9A825;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          <span class="text-gray-400 text-sm font-body">Begur Koppa, Bangalore</span>
        </div>
      </div>

    </div>
  </div>

  <!-- Scroll indicator -->
  <div class="absolute bottom-36 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-gray-500">
    <span class="text-xs font-body tracking-widest uppercase">Scroll</span>
    <div class="w-px h-10 bg-gradient-to-b from-gray-500 to-transparent"></div>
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

<!-- ══════════════════════════════════════
     ABOUT
══════════════════════════════════════ -->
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
     FEE STRUCTURE  ← NEW SECTION
══════════════════════════════════════ -->
<section id="fees" class="py-24" style="background:#081210;">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Header -->
    <div class="text-center mb-6 reveal">
      <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">Train. Grow. Perform.</p>
      <h2 class="font-display font-bold text-white mb-2" style="font-size:clamp(2rem,4vw,3.2rem);">FEE STRUCTURE</h2>
      <p class="font-body text-gray-400 text-base">Transparent, affordable, world-class coaching</p>
    </div>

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

<!-- ══════════════════════════════════════
     WHY EYCA
══════════════════════════════════════ -->
<section class="py-24" style="background:#0A1628;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="text-center mb-14 reveal">
      <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">Why Choose Us</p>
      <h2 class="font-display font-bold text-white" style="font-size:clamp(2rem,4vw,3rem);">THE EYCA DIFFERENCE</h2>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

      <div class="facility-card rounded-2xl p-7 reveal delay-1">
        <div class="w-14 h-14 rounded-xl mb-5 flex items-center justify-center brand-gradient">
          <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <h3 class="font-display font-semibold text-white text-xl mb-3">Structured Curriculum</h3>
        <p class="font-body text-gray-400 text-sm leading-relaxed">Age-specific programs engineered in line with BCCI guidelines — every session builds systematically on the last.</p>
      </div>

      <div class="facility-card rounded-2xl p-7 reveal delay-2">
        <div class="w-14 h-14 rounded-xl mb-5 flex items-center justify-center glass-gold">
          <svg class="w-7 h-7" style="color:#F9A825;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.87v6.26a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
        </div>
        <h3 class="font-display font-semibold text-white text-xl mb-3">HD Video Analysis</h3>
        <p class="font-body text-gray-400 text-sm leading-relaxed">Slow-motion HD review after every session. Students see exactly what to fix — just like the professionals.</p>
      </div>

      <div class="facility-card rounded-2xl p-7 reveal delay-3">
        <div class="w-14 h-14 rounded-xl mb-5 flex items-center justify-center brand-gradient">
          <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        </div>
        <h3 class="font-display font-semibold text-white text-xl mb-3">Tournament Exposure</h3>
        <p class="font-body text-gray-400 text-sm leading-relaxed">Regular district, state, and national tournaments ensure students face real competitive match pressure.</p>
      </div>

      <div class="facility-card rounded-2xl p-7 reveal delay-1">
        <div class="w-14 h-14 rounded-xl mb-5 flex items-center justify-center glass-gold">
          <svg class="w-7 h-7" style="color:#F9A825;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
        </div>
        <h3 class="font-display font-semibold text-white text-xl mb-3">Fitness & Conditioning</h3>
        <p class="font-body text-gray-400 text-sm leading-relaxed">Sport-specific strength, agility, and endurance training led by certified S&C coaches — tailored per age group.</p>
      </div>

      <div class="facility-card rounded-2xl p-7 reveal delay-2">
        <div class="w-14 h-14 rounded-xl mb-5 flex items-center justify-center brand-gradient">
          <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <h3 class="font-display font-semibold text-white text-xl mb-3">Low Batch Sizes</h3>
        <p class="font-body text-gray-400 text-sm leading-relaxed">Max 15:1 student-to-coach ratio ensures personalised attention and regular 1-on-1 feedback for every student.</p>
      </div>

      <div class="facility-card rounded-2xl p-7 reveal delay-3">
        <div class="w-14 h-14 rounded-xl mb-5 flex items-center justify-center glass-gold">
          <svg class="w-7 h-7" style="color:#F9A825;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
        </div>
        <h3 class="font-display font-semibold text-white text-xl mb-3">Talent Identification</h3>
        <p class="font-body text-gray-400 text-sm leading-relaxed">Quarterly assessments and scouting pathways connecting top performers to state board trials and national camps.</p>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════════
     PROGRAMS
══════════════════════════════════════ -->
<section id="programs" class="py-24" style="background:#0D1B0F;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="text-center mb-14 reveal">
      <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">Training Pathways</p>
      <h2 class="font-display font-bold text-white mb-4" style="font-size:clamp(2rem,4vw,3rem);">PROGRAMS &amp; BATCHES</h2>
      <p class="font-body text-gray-400 max-w-xl mx-auto text-base">Every stage of a cricketer's development — from foundational at U10 to elite professional preparation.</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

      <div class="prog-card rounded-2xl overflow-hidden reveal delay-1">
        <div class="green-gradient px-6 py-4"><span class="font-display font-bold text-white text-2xl">Under 10</span></div>
        <div class="p-6">
          <p class="font-body text-gray-300 text-sm leading-relaxed mb-5">Foundation stage — correct grip, stance, footwork. Fun-first approach with soft-to-hard ball transition.</p>
          <ul class="space-y-2 mb-6">
            <li class="flex items-center gap-2 text-sm font-body text-gray-400"><span class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background:#F9A825;"></span>3 sessions/week</li>
            <li class="flex items-center gap-2 text-sm font-body text-gray-400"><span class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background:#F9A825;"></span>Parent progress reports monthly</li>
          </ul>
          <div class="flex items-center justify-between pt-4 border-t border-gray-800">
            <div><p class="text-xs text-gray-500">Monthly from</p><p class="font-display font-bold text-xl" style="color:#F9A825;">₹3,000</p></div>
            <a href="#admissions" class="font-display text-sm font-semibold border px-4 py-2 rounded-lg transition" style="color:#F9A825;border-color:rgba(249,168,37,0.35);" onmouseover="this.style.background='#F9A825';this.style.color='#0D1B0F'" onmouseout="this.style.background='';this.style.color='#F9A825'">Enroll</a>
          </div>
        </div>
      </div>

      <div class="prog-card rounded-2xl overflow-hidden reveal delay-2">
        <div class="green-gradient px-6 py-4"><span class="font-display font-bold text-white text-2xl">Under 12</span></div>
        <div class="p-6">
          <p class="font-body text-gray-300 text-sm leading-relaxed mb-5">Refining batting strokes, medium-pace bowling, and fielding positions. First competitive matches begin.</p>
          <ul class="space-y-2 mb-6">
            <li class="flex items-center gap-2 text-sm font-body text-gray-400"><span class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background:#F9A825;"></span>4 sessions/week</li>
            <li class="flex items-center gap-2 text-sm font-body text-gray-400"><span class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background:#F9A825;"></span>Inter-academy tournaments</li>
          </ul>
          <div class="flex items-center justify-between pt-4 border-t border-gray-800">
            <div><p class="text-xs text-gray-500">Monthly from</p><p class="font-display font-bold text-xl" style="color:#F9A825;">₹3,000</p></div>
            <a href="#admissions" class="font-display text-sm font-semibold border px-4 py-2 rounded-lg transition" style="color:#F9A825;border-color:rgba(249,168,37,0.35);" onmouseover="this.style.background='#F9A825';this.style.color='#0D1B0F'" onmouseout="this.style.background='';this.style.color='#F9A825'">Enroll</a>
          </div>
        </div>
      </div>

      <div class="prog-card rounded-2xl overflow-hidden reveal delay-3" style="border-color:rgba(249,168,37,0.4);">
        <div class="px-6 py-4 flex items-center justify-between" style="background:linear-gradient(135deg,#F9A825,#FDD835);">
          <span class="font-display font-bold text-green-900 text-2xl">Under 14</span>
          <span class="bg-green-900 text-yellow-300 text-xs font-body font-semibold px-3 py-1 rounded-full">Popular</span>
        </div>
        <div class="p-6">
          <p class="font-body text-gray-300 text-sm leading-relaxed mb-5">Critical development window. Specialisation begins — pace, spin, batting roles. District-level pathways.</p>
          <ul class="space-y-2 mb-6">
            <li class="flex items-center gap-2 text-sm font-body text-gray-400"><span class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background:#F9A825;"></span>5 sessions/week</li>
            <li class="flex items-center gap-2 text-sm font-body text-gray-400"><span class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background:#F9A825;"></span>Full HD video analysis weekly</li>
            <li class="flex items-center gap-2 text-sm font-body text-gray-400"><span class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background:#F9A825;"></span>S&C conditioning included</li>
          </ul>
          <div class="flex items-center justify-between pt-4 border-t border-gray-800">
            <div><p class="text-xs text-gray-500">Monthly from</p><p class="font-display font-bold text-xl" style="color:#F9A825;">₹4,000</p></div>
            <a href="#admissions" class="gold-gradient font-display text-sm font-bold text-green-900 px-4 py-2 rounded-lg hover:opacity-90 transition">Enroll</a>
          </div>
        </div>
      </div>

      <div class="prog-card rounded-2xl overflow-hidden reveal delay-1">
        <div class="green-gradient px-6 py-4"><span class="font-display font-bold text-white text-2xl">Under 16</span></div>
        <div class="p-6">
          <p class="font-body text-gray-300 text-sm leading-relaxed mb-5">State-standard preparation. Advanced skills, mental toughness, leadership and state selection grooming.</p>
          <ul class="space-y-2 mb-6">
            <li class="flex items-center gap-2 text-sm font-body text-gray-400"><span class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background:#F9A825;"></span>6 sessions/week</li>
            <li class="flex items-center gap-2 text-sm font-body text-gray-400"><span class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background:#F9A825;"></span>Sports psychology sessions</li>
          </ul>
          <div class="flex items-center justify-between pt-4 border-t border-gray-800">
            <div><p class="text-xs text-gray-500">Monthly from</p><p class="font-display font-bold text-xl" style="color:#F9A825;">₹4,000</p></div>
            <a href="#admissions" class="font-display text-sm font-semibold border px-4 py-2 rounded-lg transition" style="color:#F9A825;border-color:rgba(249,168,37,0.35);" onmouseover="this.style.background='#F9A825';this.style.color='#0D1B0F'" onmouseout="this.style.background='';this.style.color='#F9A825'">Enroll</a>
          </div>
        </div>
      </div>

      <div class="prog-card rounded-2xl overflow-hidden reveal delay-2">
        <div class="green-gradient px-6 py-4"><span class="font-display font-bold text-white text-2xl">Under 19</span></div>
        <div class="p-6">
          <p class="font-body text-gray-300 text-sm leading-relaxed mb-5">High-performance training for aspiring district and state cricketers. Full match simulation and scouting network.</p>
          <ul class="space-y-2 mb-6">
            <li class="flex items-center gap-2 text-sm font-body text-gray-400"><span class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background:#F9A825;"></span>6 sessions + match practice</li>
            <li class="flex items-center gap-2 text-sm font-body text-gray-400"><span class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background:#F9A825;"></span>Nutrition & diet planning</li>
          </ul>
          <div class="flex items-center justify-between pt-4 border-t border-gray-800">
            <div><p class="text-xs text-gray-500">Monthly from</p><p class="font-display font-bold text-xl" style="color:#F9A825;">₹5,000</p></div>
            <a href="#admissions" class="font-display text-sm font-semibold border px-4 py-2 rounded-lg transition" style="color:#F9A825;border-color:rgba(249,168,37,0.35);" onmouseover="this.style.background='#F9A825';this.style.color='#0D1B0F'" onmouseout="this.style.background='';this.style.color='#F9A825'">Enroll</a>
          </div>
        </div>
      </div>

      <div class="prog-card rounded-2xl overflow-hidden reveal delay-3" style="background:linear-gradient(145deg,#1a1000,#0A1628);border-color:rgba(249,168,37,0.25);">
        <div class="px-6 py-4" style="background:linear-gradient(135deg,#1a1000,rgba(249,168,37,0.15));">
          <span class="font-display font-bold text-2xl" style="color:#F9A825;">Elite Program</span>
          <p class="text-xs text-gray-400 font-body mt-0.5">Advanced · By Assessment Only</p>
        </div>
        <div class="p-6">
          <p class="font-body text-gray-300 text-sm leading-relaxed mb-5">For players targeting Ranji, IPL, or national representation. Completely personalised. Daily training + protocols.</p>
          <ul class="space-y-2 mb-6">
            <li class="flex items-center gap-2 text-sm font-body text-gray-400"><span class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background:#F9A825;"></span>1:1 head coach sessions</li>
            <li class="flex items-center gap-2 text-sm font-body text-gray-400"><span class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background:#F9A825;"></span>Agent & media guidance</li>
          </ul>
          <div class="flex items-center justify-between pt-4 border-t border-gray-800">
            <div><p class="text-xs text-gray-500">Custom pricing</p><p class="font-display font-bold text-xl" style="color:#F9A825;">Apply Now</p></div>
            <a href="#contact" class="font-display text-sm font-semibold border px-4 py-2 rounded-lg transition" style="color:#F9A825;border-color:rgba(249,168,37,0.35);" onmouseover="this.style.background='#F9A825';this.style.color='#0D1B0F'" onmouseout="this.style.background='';this.style.color='#F9A825'">Contact</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════════
     COACHES
══════════════════════════════════════ -->
<section id="coaches" class="py-24" style="background:#0A1628;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-14 reveal">
      <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">The Experts</p>
      <h2 class="font-display font-bold text-white" style="font-size:clamp(2rem,4vw,3rem);">OUR TEAM</h2>
    </div>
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

<!-- ══════════════════════════════════════
     FACILITIES
══════════════════════════════════════ -->
<section id="facilities" class="py-24" style="background:#0D1B0F;">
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

<!-- ══════════════════════════════════════
     GALLERY
══════════════════════════════════════ -->
<section id="gallery" class="py-24" style="background:#081210;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between mb-12 reveal flex-wrap gap-4">
      <div>
        <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">Gallery</p>
        <h2 class="font-display font-bold text-white" style="font-size:clamp(2rem,4vw,3rem);">ACADEMY IN ACTION</h2>
      </div>
      <a href="#" class="font-body text-sm font-semibold border px-5 py-2.5 rounded-lg transition" style="color:#F9A825;border-color:rgba(249,168,37,0.3);" onmouseover="this.style.background='#F9A825';this.style.color='#0D1B0F'" onmouseout="this.style.background='';this.style.color='#F9A825'">View All Photos →</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 reveal">
      <div class="col-span-2 row-span-2 rounded-2xl overflow-hidden cursor-pointer group" style="height:300px;">
        <img src="https://images.unsplash.com/photo-1624880357913-a8539238245b?w=700&q=80" alt="Academy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"/>
      </div>
      <div class="rounded-xl overflow-hidden cursor-pointer group" style="height:144px;"><img src="https://images.unsplash.com/photo-1540747913346-19e32dc3e97e?w=400&q=80" alt="Gallery" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"/></div>
      <div class="rounded-xl overflow-hidden cursor-pointer group" style="height:144px;"><img src="https://images.unsplash.com/photo-1531415074968-036ba1b575da?w=400&q=80" alt="Gallery" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"/></div>
      <div class="rounded-xl overflow-hidden cursor-pointer group" style="height:144px;"><img src="https://images.unsplash.com/photo-1587329310686-91414b8e3cb7?w=400&q=80" alt="Gallery" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"/></div>
      <div class="rounded-xl overflow-hidden cursor-pointer group" style="height:144px;"><img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&q=80" alt="Gallery" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"/></div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════
     TESTIMONIALS
══════════════════════════════════════ -->
<section class="py-24" style="background:#0A1628;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-14 reveal">
      <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">Parent & Player Reviews</p>
      <h2 class="font-display font-bold text-white" style="font-size:clamp(2rem,4vw,3rem);">WHAT THEY SAY</h2>
    </div>
    <div class="grid md:grid-cols-3 gap-6">

      <div class="testimonial-card rounded-2xl p-7 reveal delay-1">
        <div class="flex gap-0.5 mb-4">
          <svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
        </div>
        <p class="font-body text-gray-300 text-sm leading-relaxed mb-6 italic">"My son joined EYCA at U12 and within 8 months was selected for district trials. The coaches genuinely care about each student's growth. Absolutely worth every rupee."</p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full brand-gradient flex items-center justify-center font-display font-bold text-white">R</div>
          <div><p class="font-body font-semibold text-white text-sm">Ramesh Kumar</p><p class="font-body text-gray-500 text-xs">Parent · Bangalore</p></div>
        </div>
      </div>

      <div class="testimonial-card rounded-2xl p-7 reveal delay-2">
        <div class="flex gap-0.5 mb-4">
          <svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
        </div>
        <p class="font-body text-gray-300 text-sm leading-relaxed mb-6 italic">"The video analysis sessions were a game-changer for my bowling. Coach identified a flaw in my action no one had caught in 3 years. Now playing state-level cricket!"</p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full brand-gradient flex items-center justify-center font-display font-bold text-white">S</div>
          <div><p class="font-body font-semibold text-white text-sm">Suresh Nair</p><p class="font-body text-gray-500 text-xs">Player · Fast Bowler · U19</p></div>
        </div>
      </div>

      <div class="testimonial-card rounded-2xl p-7 reveal delay-3">
        <div class="flex gap-0.5 mb-4">
          <svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="w-4 h-4" style="color:#F9A825;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
        </div>
        <p class="font-body text-gray-300 text-sm leading-relaxed mb-6 italic">"Best cricket academy in Bangalore! The location at Begur Koppa is convenient and the facilities are top-notch. My daughter has improved dramatically in 6 months."</p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full brand-gradient flex items-center justify-center font-display font-bold text-white">P</div>
          <div><p class="font-body font-semibold text-white text-sm">Priya Reddy</p><p class="font-body text-gray-500 text-xs">Parent · Bangalore South</p></div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════════
     ENROLLMENT FORM
══════════════════════════════════════ -->
<section id="admissions" class="py-24" style="background:linear-gradient(135deg,#0D1B0F 0%,#0A1628 50%,#0D1B0F 100%);">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12 reveal">
      <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">Admissions 2025</p>
      <h2 class="font-display font-bold text-white mb-4" style="font-size:clamp(2rem,4vw,3rem);">START YOUR JOURNEY TODAY</h2>
      <p class="font-body text-gray-400 text-base max-w-xl mx-auto">Limited seats per batch. Our team will contact you within 24 hours of application.</p>
    </div>
    <div class="glass rounded-3xl p-8 md:p-12 reveal">
      <div class="grid md:grid-cols-2 gap-6">

        <div>
          <label class="block font-body text-sm text-gray-400 mb-2">Student Name *</label>
          <input type="text" placeholder="Full Name" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 text-white font-body text-sm placeholder-gray-600 focus:outline-none transition" style="transition:border-color .25s;" onfocus="this.style.borderColor='rgba(249,168,37,0.6)'" onblur="this.style.borderColor='rgba(255,255,255,0.1)'"/>
        </div>
        <div>
          <label class="block font-body text-sm text-gray-400 mb-2">Age *</label>
          <input type="number" placeholder="Age (5–22)" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 text-white font-body text-sm placeholder-gray-600 focus:outline-none transition" onfocus="this.style.borderColor='rgba(249,168,37,0.6)'" onblur="this.style.borderColor='rgba(255,255,255,0.1)'"/>
        </div>
        <div>
          <label class="block font-body text-sm text-gray-400 mb-2">Parent / Guardian Name *</label>
          <input type="text" placeholder="Parent Name" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 text-white font-body text-sm placeholder-gray-600 focus:outline-none transition" onfocus="this.style.borderColor='rgba(249,168,37,0.6)'" onblur="this.style.borderColor='rgba(255,255,255,0.1)'"/>
        </div>
        <div>
          <label class="block font-body text-sm text-gray-400 mb-2">Mobile Number *</label>
          <input type="tel" placeholder="+91 XXXXX XXXXX" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 text-white font-body text-sm placeholder-gray-600 focus:outline-none transition" onfocus="this.style.borderColor='rgba(249,168,37,0.6)'" onblur="this.style.borderColor='rgba(255,255,255,0.1)'"/>
        </div>
        <div>
          <label class="block font-body text-sm text-gray-400 mb-2">Email Address</label>
          <input type="email" placeholder="email@example.com" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 text-white font-body text-sm placeholder-gray-600 focus:outline-none transition" onfocus="this.style.borderColor='rgba(249,168,37,0.6)'" onblur="this.style.borderColor='rgba(255,255,255,0.1)'"/>
        </div>
        <div>
          <label class="block font-body text-sm text-gray-400 mb-2">Preferred Program *</label>
          <select class="w-full border border-white/10 rounded-xl px-4 py-3.5 text-white font-body text-sm focus:outline-none transition" style="background:#1E3A5F;" onfocus="this.style.borderColor='rgba(249,168,37,0.6)'" onblur="this.style.borderColor='rgba(255,255,255,0.1)'">
            <option value="" style="background:#0A1628;">Select Program</option>
            <option style="background:#0A1628;">Under 10</option>
            <option style="background:#0A1628;">Under 12</option>
            <option style="background:#0A1628;">Under 14</option>
            <option style="background:#0A1628;">Under 16</option>
            <option style="background:#0A1628;">Under 19</option>
            <option style="background:#0A1628;">Advanced Elite Program</option>
          </select>
        </div>
        <div class="md:col-span-2">
          <label class="block font-body text-sm text-gray-400 mb-2">Previous Cricket Experience</label>
          <textarea rows="3" placeholder="E.g. School cricket 2 years, no formal training, played district U-14…" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 text-white font-body text-sm placeholder-gray-600 focus:outline-none transition resize-none" onfocus="this.style.borderColor='rgba(249,168,37,0.6)'" onblur="this.style.borderColor='rgba(255,255,255,0.1)'"></textarea>
        </div>
        <div class="md:col-span-2">
          <button type="submit" class="w-full brand-gradient font-display font-bold text-white py-4 rounded-xl text-base tracking-wide hover:opacity-90 transition shadow-xl flex items-center justify-center gap-3">
            🏆 Submit Enrollment Application
          </button>
          <p class="text-center font-body text-gray-500 text-xs mt-4">No payment required to apply. Our team will reach out within 24 hours.</p>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════
     CONTACT
══════════════════════════════════════ -->
<section id="contact" class="py-24" style="background:#081210;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid lg:grid-cols-2 gap-16 items-start">

      <div class="reveal">
        <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">Get in Touch</p>
        <h2 class="font-display font-bold text-white mb-3" style="font-size:clamp(2rem,4vw,3rem);">VISIT THE<br/>ACADEMY</h2>
        <div class="h-1 w-14 rounded mb-8 gold-gradient"></div>

        <div class="space-y-5">

          <div class="facility-card rounded-xl p-5 flex items-start gap-4">
            <div class="w-12 h-12 rounded-lg brand-gradient flex items-center justify-center flex-shrink-0 text-xl">📍</div>
            <div>
              <p class="font-body text-gray-400 text-xs mb-1 uppercase tracking-wide">Location</p>
              <p class="font-body text-white text-sm font-medium leading-relaxed">Elephants Youth Cricket Academy (EYCA)<br/>Ramesh Reddy Layout, Mylasandra Village,<br/>Begur Koppa Main Road, Bangalore, Karnataka – 560068</p>
            </div>
          </div>

          <div class="facility-card rounded-xl p-5 flex items-start gap-4">
            <div class="w-12 h-12 rounded-lg brand-gradient flex items-center justify-center flex-shrink-0 text-xl">📞</div>
            <div>
              <p class="font-body text-gray-400 text-xs mb-1 uppercase tracking-wide">Contact</p>
              <a href="tel:+919986375759" class="block font-body text-white text-sm font-medium hover:text-yellow-400 transition">+91 9986375759</a>
              <a href="tel:+917353308833" class="block font-body text-white text-sm font-medium hover:text-yellow-400 transition">+91 73533 08833</a>
            </div>
          </div>

          <div class="facility-card rounded-xl p-5 flex items-start gap-4">
            <div class="w-12 h-12 rounded-lg brand-gradient flex items-center justify-center flex-shrink-0 text-xl">🌐</div>
            <div>
              <p class="font-body text-gray-400 text-xs mb-1 uppercase tracking-wide">Website</p>
              <a href="https://www.eyca.co.in" target="_blank" class="font-body text-sm font-medium hover:text-yellow-400 transition" style="color:#F9A825;">www.eyca.co.in</a>
            </div>
          </div>

          <div class="facility-card rounded-xl p-5 flex items-start gap-4">
            <div class="w-12 h-12 rounded-lg brand-gradient flex items-center justify-center flex-shrink-0 text-xl">⏰</div>
            <div>
              <p class="font-body text-gray-400 text-xs mb-1 uppercase tracking-wide">Academy Hours</p>
              <p class="font-body text-white text-sm font-medium">Mon – Sat: 6:00 AM – 8:30 PM</p>
              <p class="font-body text-white text-sm font-medium">Sunday: 7:00 AM – 12:00 PM</p>
            </div>
          </div>

        </div>

        <!-- WhatsApp CTA -->
        <a href="https://wa.me/919986375759" target="_blank" class="mt-8 flex items-center gap-3 bg-green-600 hover:bg-green-500 transition text-white font-display font-bold px-7 py-4 rounded-xl text-base tracking-wide w-full justify-center shadow-lg">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.127.558 4.126 1.532 5.858L.057 23.57a.75.75 0 00.918.908l5.919-1.55A11.942 11.942 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75a9.733 9.733 0 01-4.964-1.355l-.356-.21-3.691.967.985-3.594-.231-.369A9.753 9.753 0 012.25 12c0-5.376 4.374-9.75 9.75-9.75s9.75 4.374 9.75 9.75-4.374 9.75-9.75 9.75z"/></svg>
          Chat on WhatsApp
        </a>
      </div>

      <!-- Map embed placeholder -->
      <div class="reveal">
        <div class="glass-green rounded-2xl overflow-hidden" style="height:480px;">
          <div class="w-full h-full flex flex-col items-center justify-center gap-5 p-8 text-center">
            <div class="text-5xl">🗺️</div>
            <p class="font-display font-bold text-white text-2xl">Find Us</p>
            <p class="font-body text-gray-400 text-sm leading-relaxed max-w-xs">Ramesh Reddy Layout, Mylasandra Village,<br/>Begur Koppa Main Road, Bangalore, Karnataka – 560068</p>
            <a href="https://maps.app.goo.gl/iicn5cPksD8kC3mX9" target="_blank" class="brand-gradient text-white font-display font-semibold px-7 py-3 rounded-xl text-sm hover:opacity-90 transition shadow-lg">
              Open in Google Maps →
            </a>
            <div class="mt-4 glass rounded-xl px-6 py-4">
              <p class="font-body text-gray-400 text-xs">Near Begur Koppa Junction · 2km from Bommanahalli</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/foot.php'; ?>

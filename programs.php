<?php
define('EYCA_APP', true);
$pageTitle       = 'Programs & Batches | EYCA – Elephants Youth Cricket Academy';
$pageDescription = "EYCA training programs from Under 10 to Under 19 plus our Elite Performance track — structured pathways for every stage of a cricketer's development.";
$active          = 'programs';
require __DIR__ . '/includes/head.php';
?>

<!-- PAGE HEADER -->
<section class="page-hero-bg pt-40 pb-16 relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
    <nav class="crumb text-sm mb-4"><a href="index.php">Home</a> <span class="text-white/30 mx-1">/</span> <span class="text-white/85">Programs</span></nav>
    <p class="font-body text-sm font-semibold tracking-widest uppercase mb-3" style="color:#F9A825;">Training Pathways</p>
    <h1 class="font-display font-bold text-white" style="font-size:clamp(2.4rem,5vw,4rem);line-height:1.1;">PROGRAMS &amp; BATCHES</h1>
    <p class="mt-4 font-body text-gray-300 max-w-xl">Every stage of a cricketer's development — from foundational at U10 to elite professional preparation.</p>
  </div>
</section>

<section class="py-16" style="background:#0D1B0F;">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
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
<?php require __DIR__ . '/includes/foot.php'; ?>

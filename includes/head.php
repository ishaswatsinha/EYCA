<?php
if (!defined('EYCA_APP')) { exit('Direct access not permitted.'); }
$pageTitle       = $pageTitle ?? 'EYCA – Elephants Youth Cricket Academy';
$pageDescription = $pageDescription ?? "EYCA – Elephants Youth Cricket Academy, Bangalore. Elite cricket coaching, professional trainers, structured programs U10–U19. Train. Grow. Perform.";
$active          = $active ?? 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>" />
  <meta name="keywords" content="cricket academy bangalore, EYCA, elephants youth cricket academy, cricket coaching, youth cricket, begur koppa" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            navy:   { DEFAULT:'#0A1628', mid:'#1E3A5F', light:'#2A5298' },
            brand:  { green:'#1B5E20', greenlight:'#2E7D32', gold:'#F9A825', goldlight:'#FDD835', dark:'#0D1B0F' },
            orange: { DEFAULT:'#FF6B1A', light:'#FF8C4A', dark:'#E55A0A' },
          },
          fontFamily: {
            display: ['Oswald','sans-serif'],
            body:    ['Inter','sans-serif'],
          },
        }
      }
    }
  </script>

  <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>

<!-- ══════════════════════════════════════
     NAV
══════════════════════════════════════ -->
<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300" style="background:rgba(10,22,40,0.2);backdrop-filter:blur(8px);">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-20">

      <!-- Logo -->
      <a href="index.php" class="flex items-center gap-3 group">
        <div class="w-12 h-12 rounded-xl flex items-center justify-center font-display font-bold text-xl text-white brand-gradient shadow-lg"><img src="assets/images/logo.png" alt="EYCA Logo" class="w-full h-full object-cover"/></div>
        <div>
          <span class="font-display text-xl font-bold tracking-widest" style="color:#F9A825;">EYCA</span>
          <p class="text-xs text-gray-400 -mt-0.5 font-body leading-none">Elephants Youth Cricket Academy</p>
        </div>
      </a>

      <!-- Desktop Links -->
      <div class="hidden lg:flex items-center gap-7">
        <a href="about.php"      class="text-gray-300 hover:text-yellow-400 transition font-body text-sm font-medium tracking-wide <?= $active==='about'      ? 'nav-active' : '' ?>">About</a>
        <a href="fees.php"       class="text-gray-300 hover:text-yellow-400 transition font-body text-sm font-medium tracking-wide <?= $active==='fees'       ? 'nav-active' : '' ?>">Fee Structure</a>
        <a href="programs.php"   class="text-gray-300 hover:text-yellow-400 transition font-body text-sm font-medium tracking-wide <?= $active==='programs'   ? 'nav-active' : '' ?>">Programs</a>
        <a href="coaches.php"    class="text-gray-300 hover:text-yellow-400 transition font-body text-sm font-medium tracking-wide <?= $active==='coaches'    ? 'nav-active' : '' ?>">Coaches</a>
        <a href="facilities.php" class="text-gray-300 hover:text-yellow-400 transition font-body text-sm font-medium tracking-wide <?= $active==='facilities' ? 'nav-active' : '' ?>">Facilities</a>
        <a href="contact.php"    class="text-gray-300 hover:text-yellow-400 transition font-body text-sm font-medium tracking-wide <?= $active==='contact'    ? 'nav-active' : '' ?>">Contact</a>
        <a href="index.php#admissions" class="brand-gradient text-white font-display font-semibold text-sm px-6 py-2.5 rounded-lg tracking-wide hover:opacity-90 transition shadow-lg">Join EYCA</a>
      </div>

      <!-- Hamburger -->
      <button id="hamburger" class="lg:hidden text-white p-2" aria-label="Open menu">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
    </div>

    <!-- Mobile Nav -->
    <div id="mobile-nav" class="lg:hidden overflow-hidden max-h-0 opacity-0" style="transition:max-height .4s ease,opacity .4s ease;">
      <div class="glass-dark rounded-xl mx-1 mb-4 p-5 flex flex-col gap-4">
        <a href="index.php"      class="text-gray-200 font-body font-medium hover:text-yellow-400 transition" onclick="closeMobileNav()">Home</a>
        <a href="about.php"      class="text-gray-200 font-body font-medium hover:text-yellow-400 transition" onclick="closeMobileNav()">About</a>
        <a href="fees.php"       class="text-gray-200 font-body font-medium hover:text-yellow-400 transition" onclick="closeMobileNav()">Fee Structure</a>
        <a href="programs.php"   class="text-gray-200 font-body font-medium hover:text-yellow-400 transition" onclick="closeMobileNav()">Programs</a>
        <a href="coaches.php"    class="text-gray-200 font-body font-medium hover:text-yellow-400 transition" onclick="closeMobileNav()">Coaches</a>
        <a href="facilities.php" class="text-gray-200 font-body font-medium hover:text-yellow-400 transition" onclick="closeMobileNav()">Facilities</a>
        <a href="contact.php"    class="text-gray-200 font-body font-medium hover:text-yellow-400 transition" onclick="closeMobileNav()">Contact</a>
        <a href="index.php#admissions" class="brand-gradient text-white text-center font-display font-semibold text-sm px-6 py-3 rounded-lg tracking-wide" onclick="closeMobileNav()">Join EYCA</a>
      </div>
    </div>
  </div>
</nav>

<!DOCTYPE html>
<html class="dark" lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>Personal Portfolio</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;display=swap"
    rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#3B82F6",
            "background-light": "#f6f7f8",
            "background-dark": "#101922",
          },
          fontFamily: {
            "display": ["Inter", "sans-serif"]
          },
          borderRadius: {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
          keyframes: {
            fadeInUp: { '0%': { opacity: '0', transform: 'translateY(30px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
            fadeInLeft: { '0%': { opacity: '0', transform: 'translateX(-20px)' }, '100%': { opacity: '1', transform: 'translateX(0)' } },
            fadeInRight: { '0%': { opacity: '0', transform: 'translateX(20px)' }, '100%': { opacity: '1', transform: 'translateX(0)' } },
            scaleIn: { '0%': { opacity: '0', transform: 'scale(0.9)' }, '100%': { opacity: '1', transform: 'scale(1)' } },
            pan: { '0%': { backgroundPosition: '0% 0%' }, '100%': { backgroundPosition: '100% 100%' } },
            float: { '0%, 100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-10px)' } },
            pulseGlow: { '0%, 100%': { boxShadow: '0 0 5px rgba(59, 130, 246, 0.5)' }, '50%': { boxShadow: '0 0 20px rgba(59, 130, 246, 0.8)' } },
            floatParticles: { '0%': { transform: 'translateY(0px)' }, '100%': { transform: 'translateY(-100px)' } },
            rotate: { '0%': { transform: 'rotate(0deg)' }, '100%': { transform: 'rotate(360deg)' } }
          },
          animation: {
            'fade-in-up': 'fadeInUp 0.6s ease-out forwards',
            'fade-in-left': 'fadeInLeft 0.6s ease-out forwards',
            'fade-in-right': 'fadeInRight 0.6s ease-out forwards',
            'scale-in': 'scaleIn 0.5s ease-out forwards',
            'float': 'float 6s ease-in-out infinite',
            'pulse-glow': 'pulseGlow 3s ease-in-out infinite',
            pan: 'pan 60s linear infinite',
            'float-particles': 'floatParticles 20s linear infinite',
            'rotate': 'rotate 3s linear infinite'
          }
        },
      },
    }
  </script>
  <style>
    .material-symbols-outlined { font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24; }
    html { scroll-behavior: smooth; }
    
    /* Background dengan efek parallax */
    body {
      background-attachment: fixed;
      background-image: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA4MCA4MCI+PHJlY3Qgd2lkdGg9IjgwIiBoZWlnaHQ9IjgwIiBmaWxsPSIjMTAxOTIyIj48L3JlY3Q+PHJlY3QgeD0iMCIgeT0iMCIgd2lkdGg9IjEiIGhlaWdodD0iMSIgZmlsbD0iIzNCODJGNjEwIj48L3JlY3Q+PC9zdmc+');
      background-repeat: repeat;
      background-size: 80px 80px;
      animation: pan 60s linear infinite;
      position: relative;
    }
    
    /* Overlay gradient untuk background */
    body::before { 
      content: ''; 
      position: fixed; 
      top: 0; 
      left: 0; 
      right: 0; 
      bottom: 0; 
      background: radial-gradient(ellipse at center, rgba(59, 130, 246, 0.1) 0%, rgba(16, 25, 34, 0.9) 70%);
      z-index: -1; 
    }
    
    /* Efek partikel halus */
    body::after {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-image: 
        radial-gradient(white, rgba(255,255,255,.2) 2px, transparent 4px),
        radial-gradient(white, rgba(255,255,255,.15) 1px, transparent 3px),
        radial-gradient(white, rgba(255,255,255,.1) 2px, transparent 4px);
      background-size: 550px 550px, 350px 350px, 250px 250px;
      background-position: 0 0, 40px 60px, 130px 270px;
      z-index: -1;
      opacity: 0.2;
      animation: floatParticles 20s linear infinite;
    }
    
    .animate-on-scroll { 
      opacity: 0; 
      transform: translateY(30px);
      transition: opacity 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94), 
                  transform 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94); 
    }
    
    .animate-on-scroll.is-visible { 
      opacity: 1; 
      transform: translateY(0); 
    }
    
    .header-scroll { transform: translateY(-100%); }
    .header-visible { transform: translateY(0); }
    
    /* Header dengan efek blur yang lebih smooth */
    header {
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      background-color: rgba(16, 25, 34, 0.7) !important;
      border-bottom: 1px solid rgba(59, 130, 246, 0.2);
      transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94), 
                  background-color 0.3s ease;
    }
    
    /* Efek hover pada nav link */
    .nav-link {
      position: relative;
      padding: 8px 16px;
      border-radius: 6px;
      transition: all 0.3s ease;
    }
    
    .nav-link::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      width: 0;
      height: 2px;
      background: #3B82F6;
      transition: all 0.3s ease;
      transform: translateX(-50%);
    }
    
    .nav-link:hover {
      background: rgba(59, 130, 246, 0.1);
    }
    
    .nav-link:hover::after {
      width: 80%;
    }
    
    /* Foto profil dengan efek glow */
    .rounded-full {
      position: relative;
      box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7);
      animation: pulseGlow 2s infinite;
    }
    
    .rounded-full::before {
      content: '';
      position: absolute;
      top: -4px;
      left: -4px;
      right: -4px;
      bottom: -4px;
      border-radius: 50%;
      background: linear-gradient(45deg, #3B82F6, #8B5CF6, #3B82F6);
      z-index: -1;
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    
    .rounded-full:hover::before {
      opacity: 1;
      animation: rotate 3s linear infinite;
    }
    
    /* Efek pada contact links */
    .contact-link {
      position: relative;
      overflow: hidden;
      transition: all 0.3s ease;
      padding: 10px 16px;
      border-radius: 8px;
    }
    
    .contact-link::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.2), transparent);
      transition: left 0.5s;
    }
    
    .contact-link:hover::before {
      left: 100%;
    }
    
    .contact-link:hover {
      background: rgba(59, 130, 246, 0.1);
      transform: translateX(5px);
    }
    
    /* Skill tags dengan efek yang lebih menarik */
    .animate-pulse-glow {
      position: relative;
      overflow: hidden;
    }
    
    .animate-pulse-glow::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
      transition: left 0.5s;
    }
    
    .animate-pulse-glow:hover::before {
      left: 100%;
    }
    
    /* Card experience dengan efek border gradient */
    .bg-white\\/5 {
      position: relative;
      overflow: hidden;
    }
    
    .bg-white\\/5::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      border-radius: 0.5rem;
      padding: 1px;
      background: linear-gradient(45deg, #3B82F6, transparent, #3B82F6);
      -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
      mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
      -webkit-mask-composite: xor;
      mask-composite: exclude;
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    
    .bg-white\\/5:hover::before {
      opacity: 1;
    }
    
    /* Portfolio cards dengan efek overlay */
    .group:hover .group-hover\\:scale-105 {
      transform: scale(1.05);
    }
    
    /* Efek pada portfolio image */
    .h-40 {
      position: relative;
      overflow: hidden;
    }
    
    .h-40::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(to bottom, transparent 0%, rgba(59, 130, 246, 0.3) 100%);
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    
    .group:hover .h-40::after {
      opacity: 1;
    }
    
    /* Footer dengan efek gradient border */
    footer {
      position: relative;
    }
    
    footer::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 1px;
      background: linear-gradient(90deg, transparent, #3B82F6, transparent);
    }
    
    /* Scrollbar custom */
    ::-webkit-scrollbar {
      width: 8px;
    }
    
    ::-webkit-scrollbar-track {
      background: rgba(16, 25, 34, 0.8);
    }
    
    ::-webkit-scrollbar-thumb {
      background: #3B82F6;
      border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
      background: #2563EB;
    }

    /* Contact Section Styles - Diperbaiki */
.contact-section {
  padding: 80px 20px;
  position: relative;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.contact-section::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 1px;
  background: linear-gradient(90deg, transparent, #3B82F6, transparent);
}

.contact-section h2 {
  text-align: center;
  font-size: 2.25rem;
  font-weight: bold;
  margin-bottom: 3rem;
  position: relative;
  display: inline-block;
}

.contact-section h2::after {
  content: '';
  position: absolute;
  bottom: -10px;
  left: 50%;
  transform: translateX(-50%);
  width: 80px;
  height: 2px;
  background: #3B82F6;
}

.contact-container {
  display: flex;
  justify-content: center;
  gap: 24px;
  margin-top: 15px;
  flex-wrap: wrap;
  max-width: 900px;
  width: 100%;
}

.contact-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
  padding: 24px 20px;
  background: rgba(255, 255, 255, 0.05);
  color: white;
  border-radius: 16px;
  text-decoration: none;
  transition: all 0.3s ease;
  border: 1px solid rgba(255, 255, 255, 0.1);
  position: relative;
  overflow: hidden;
  min-width: 200px;
  flex: 1;
  max-width: 250px;
  text-align: center;
}

.contact-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.2), transparent);
  transition: left 0.5s;
}

.contact-card:hover::before {
  left: 100%;
}

.contact-icon {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(59, 130, 246, 0.1);
  border-radius: 50%;
  padding: 8px;
  transition: all 0.3s ease;
}

.contact-card img {
  width: 20px;
  height: 20px;
  filter: brightness(0) invert(1);
  transition: transform 0.3s ease;
}

.contact-card:hover {
  background: rgba(59, 130, 246, 0.1);
  transform: translateY(-5px);
  border-color: rgba(59, 130, 246, 0.3);
  box-shadow: 0 10px 25px rgba(59, 130, 246, 0.2);
}

.contact-card:hover .contact-icon {
  background: rgba(59, 130, 246, 0.2);
  transform: scale(1.1);
}

.contact-card:hover img {
  transform: scale(1.1);
}

.contact-card span {
  font-weight: 500;
  transition: color 0.3s ease;
  font-size: 0.95rem;
}

.contact-card:hover span {
  color: #3B82F6;
}

/* Logo kecil di footer */
.footer-logo {
  width: 24px;
  height: 24px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-right: 8px;
  vertical-align: middle;
}

.footer-logo svg {
  width: 100%;
  height: 100%;
  fill: #3B82F6;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .contact-container {
    flex-direction: column;
    align-items: center;
    gap: 16px;
  }
  
  .contact-card {
    width: 100%;
    max-width: 300px;
    flex-direction: row;
    justify-content: flex-start;
    text-align: left;
    padding: 20px;
  }
  
  .contact-card span {
    flex: 1;
  }
}

@media (max-width: 480px) {
  .contact-section {
    padding: 60px 15px;
  }
  
  .contact-section h2 {
    font-size: 1.875rem;
    margin-bottom: 2rem;
  }
  
  .contact-card {
    padding: 16px;
  }
  
  .contact-icon {
    width: 36px;
    height: 36px;
  }
  
  .contact-card img {
    width: 18px;
    height: 18px;
  }
}


    

  </style>
</head>

<body class="bg-transparent font-display text-white overflow-x-hidden">
  <div class="relative flex h-auto min-h-screen w-full flex-col group/design-root">
    <div class="layout-container flex h-full grow flex-col">

      
      <header class="fixed top-0 left-0 right-0 z-30 flex items-center justify-between whitespace-nowrap border-b border-solid border-white/10 bg-background-dark/80 backdrop-blur-sm px-4 md:px-8 py-3 transition-all duration-500 header-visible">
        <a class="flex items-center gap-3 text-white animate-fade-in-left" href="#home">
          <div class="size-9 text-primary flex items-center justify-center">
            <svg fill="currentColor" viewBox="0 0 48 48"><path d="M24 45.8096C19.6865 45.8096 15.4698 44.5305 11.8832 42.134C8.29667 39.7376 5.50128 36.3314 3.85056 32.3462C2.19985 28.361 1.76794 23.9758 2.60947 19.7452C3.451 15.5145 5.52816 11.6284 8.57829 8.5783C11.6284 5.52817 15.5145 3.45101 19.7452 2.60948C23.9758 1.76795 28.361 2.19986 32.3462 3.85057C36.3314 5.50129 39.7376 8.29668 42.134 11.8833C44.5305 15.4698 45.8096 19.6865 45.8096 24L24 24L24 45.8096Z"></path></svg>
          </div>
          <h2 class="text-white text-lg font-bold leading-tight tracking-[-0.015em]"><?php echo e($profile->nama ?? 'Nama Anda'); ?></h2>
        </a>
        <nav class="hidden lg:flex items-center gap-2">
          <a href="#home" class="nav-link text-white hover:text-primary transition-colors duration-300">Home</a>
          <a href="#keahlian" class="nav-link text-white hover:text-primary transition-colors duration-300">Keahlian</a>
          <a href="#pengalaman" class="nav-link text-white hover:text-primary transition-colors duration-300">Pengalaman</a>
          <a href="#pendidikan" class="nav-link text-white hover:text-primary transition-colors duration-300">Pendidikan</a>
          <a href="#portfolio" class="nav-link text-white hover:text-primary transition-colors duration-300">Portfolio</a>
          <a href="#hubungi-saya" class="nav-link text-white hover:text-primary transition-colors duration-300">Hubungi Saya</a>
        </nav>
      </header>

      <main class="flex-1 pt-16">
        
        <section class="min-h-screen flex flex-col items-center justify-center p-4 pt-0" id="home">
          <div class="relative w-full max-w-6xl mx-auto flex flex-col md:flex-row items-center gap-8 md:gap-16">
            <div class="w-48 h-48 md:w-60 md:h-60 flex-shrink-0 bg-center bg-no-repeat bg-cover rounded-full border-4 border-primary/30 transition-all duration-500 animate-float">
              <img src="<?php echo e(asset('uploads/profile/' . $profile->foto)); ?>" alt="Foto Profil" class="w-full h-full object-cover rounded-full">
            </div>
            <div class="text-center md:text-left animate-fade-in-right">
              <h1 class="text-4xl md:text-6xl font-black leading-tight tracking-tighter"><?php echo e($profile->nama ?? 'Nama Anda'); ?></h1>
              <h2 class="text-primary text-xl md:text-2xl font-bold mt-1"><?php echo e($profile->posisi ?? 'Web Developer'); ?></h2>
              <p class="text-[#9CA3AF] text-base md:text-lg max-w-2xl mt-4"><?php echo e($profile->deskripsi ?? 'Deskripsi singkat tentang diri Anda.'); ?></p>
              <div class="flex flex-col gap-4 mt-6">
                <a class="contact-link flex items-center gap-3 text-[#9CA3AF] hover:text-white transition-colors duration-300" href="#">
                  <span class="material-symbols-outlined text-primary">email</span>
                  <?php echo e($profile->email ?? 'email@example.com'); ?>

                </a>
                <a class="contact-link flex items-center gap-3 text-[#9CA3AF] hover:text-white transition-colors duration-300" href="#">
                  <span class="material-symbols-outlined text-primary">call</span>
                  <?php echo e($profile->telepon ?? '+62 812-3456-7890'); ?>

                </a>
                <a class="contact-link flex items-center gap-3 text-[#9CA3AF] hover:text-white transition-colors duration-300" href="#">
                  <span class="material-symbols-outlined text-primary">location_on</span>
                  <?php echo e($profile->alamat ?? 'Jakarta, Indonesia'); ?>

                </a>
              </div>
            </div>
          </div>
        </section>

        
<section id="keahlian" class="py-16 md:py-24 px-4">
    <h2 class="text-3xl font-bold text-center mb-8 animate-on-scroll">Keahlian</h2>
    <div class="flex flex-wrap gap-3 justify-center">
        <?php $__empty_1 = true; $__currentLoopData = $skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <span class="animate-on-scroll rounded-full bg-primary/10 text-primary px-4 py-2 text-sm font-medium hover:bg-primary/20 hover:scale-110 transition-all duration-300 cursor-default animate-pulse-glow"
                  style="transition-delay: <?php echo e($loop->index*50); ?>ms;">
                <?php echo e($skill->nama_keahlian); ?> (<?php echo e($skill->level); ?>%)
            </span>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <span class="text-gray-400">Belum ada keahlian.</span>
        <?php endif; ?>
    </div>
</section>

        
        <section id="pengalaman" class="py-16 md:py-24 px-4">
          <h2 class="text-3xl font-bold text-center mb-8 animate-on-scroll">Pengalaman</h2>
          <div class="flex flex-col gap-6 max-w-3xl mx-auto">
            <?php $__empty_1 = true; $__currentLoopData = $experiences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <div class="animate-on-scroll flex gap-4 p-4 rounded-lg bg-white/5 border border-white/10 hover:border-primary/50 hover:bg-white/10 transition-all duration-500 hover:scale-[1.02]"
                   style="transition-delay: <?php echo e($loop->index*100); ?>ms;">
                <div class="flex-shrink-0 size-12 rounded-lg bg-white/10 flex items-center justify-center">
                  <span class="material-symbols-outlined text-primary text-3xl">corporate_fare</span>
                </div>
                <div class="flex flex-col gap-1">
                  <p class="text-[#9CA3AF] text-sm"><?php echo e($exp->tahun_mulai); ?> - <?php echo e($exp->tahun_selesai ?? 'Sekarang'); ?></p>
                  <h3 class="text-white font-bold"><?php echo e($exp->posisi); ?> di <?php echo e($exp->perusahaan); ?></h3>
                  <p class="text-[#E5E7EB] text-sm mt-2"><?php echo e($exp->deskripsi); ?></p>
                </div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <p class="text-center text-gray-400">Belum ada pengalaman.</p>
            <?php endif; ?>
          </div>
        </section>

       
<section id="pendidikan" class="py-16 md:py-24 px-4">
    <h2 class="text-3xl font-bold text-center mb-8 animate-on-scroll">Pendidikan</h2>
    <div class="flex flex-col gap-4 max-w-3xl mx-auto">
        <?php $__empty_1 = true; $__currentLoopData = $educations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $edu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="animate-on-scroll flex flex-col gap-1 p-4 rounded-lg bg-white/5 border border-white/10 hover:border-primary/50 hover:bg-white/10 transition-all duration-500 hover:scale-[1.02]">
                <h3 class="text-white font-bold"><?php echo e($edu->sekolah); ?></h3>
                <p class="text-[#9CA3AF] text-sm">
                    <?php echo e($edu->jurusan ? $edu->jurusan . ' | ' : ''); ?><?php echo e($edu->tahun_mulai); ?> - <?php echo e($edu->tahun_selesai ?? 'Sekarang'); ?>

                </p>
                <?php if($edu->deskripsi): ?>
                    <p class="text-[#E5E7EB] text-sm mt-2"><?php echo e($edu->deskripsi); ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-center text-gray-400">Belum ada data pendidikan.</p>
        <?php endif; ?>
    </div>
</section>

        
        <section id="portfolio" class="py-16 md:py-24 px-4">
          <h2 class="text-3xl font-bold text-center mb-8 animate-on-scroll">Portfolio</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
            <?php $__empty_1 = true; $__currentLoopData = $portfolios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <div class="animate-on-scroll rounded-xl border border-white/10 bg-white/5 overflow-hidden group transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/20">
                <div class="h-40 bg-cover bg-center transition-all duration-500 group-hover:scale-105">
                  <img src="<?php echo e(asset('uploads/portfolio/' . $pf->gambar)); ?>" alt="<?php echo e($pf->judul); ?>" class="w-full h-full object-cover">
                </div>
                <div class="p-4 flex flex-col gap-2">
                  <h3 class="text-white font-bold"><?php echo e($pf->judul); ?></h3>
                  <p class="text-[#9CA3AF] text-sm line-clamp-2"><?php echo e($pf->deskripsi); ?></p>
                  <?php if($pf->link_project): ?>
                    <a class="text-primary text-sm font-medium mt-2 inline-flex items-center gap-1 group-hover:underline transition-all duration-300" href="<?php echo e($pf->link_project); ?>" target="_blank">
                      Lihat Proyek <span class="material-symbols-outlined text-base transition-transform group-hover:translate-x-1">arrow_forward</span>
                    </a>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <p class="text-center text-gray-400">Belum ada portfolio.</p>
            <?php endif; ?>
          </div>
        </section>

        <!-- Contact Section -->
        <section id="hubungi-saya" class="contact-section">
          <h2 class="animate-on-scroll">Hubungi Saya</h2>
          
          <div class="contact-container">
            <!-- Instagram -->
            <a href="https://instagram.com/sinzeh_" target="_blank" class="contact-card animate-on-scroll">
              <div class="contact-icon">
                <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="Instagram">
              </div>
              <span>Instagram</span>
            </a>
            
            <!-- Email -->
            <a href="mailto:rifkipriatna4@gmail.com" class="contact-card animate-on-scroll">
              <div class="contact-icon">
                <img src="https://cdn-icons-png.flaticon.com/512/732/732200.png" alt="Email">
              </div>
              <span>Email</span>
            </a>
            
            <!-- WhatsApp -->
            <a href="https://wa.me/6281234567890" target="_blank" class="contact-card animate-on-scroll">
              <div class="contact-icon">
                <img src="https://cdn-icons-png.flaticon.com/512/220/220236.png" alt="WhatsApp">
              </div>
              <span>WhatsApp</span>
            </a>
          </div>
        </section>

      </main>

      <footer class="text-center py-10 border-t border-white/10">
  <p class="text-[#9CA3AF] text-sm">
    <span class="footer-logo">
      <svg fill="currentColor" viewBox="0 0 48 48">
        <path d="M24 45.8096C19.6865 45.8096 15.4698 44.5305 11.8832 42.134C8.29667 39.7376 5.50128 36.3314 3.85056 32.3462C2.19985 28.361 1.76794 23.9758 2.60947 19.7452C3.451 15.5145 5.52816 11.6284 8.57829 8.5783C11.6284 5.52817 15.5145 3.45101 19.7452 2.60948C23.9758 1.76795 28.361 2.19986 32.3462 3.85057C36.3314 5.50129 39.7376 8.29668 42.134 11.8833C44.5305 15.4698 45.8096 19.6865 45.8096 24L24 24L24 45.8096Z"></path>
      </svg>
    </span>
    © 2024 J Rifky Priatna. Didesain dengan penuh semangat dan sambil ngopiii.
  </p>
</footer>

    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      // Intersection Observer dengan efek yang lebih smooth
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const items = entry.target.querySelectorAll('.animate-on-scroll');
            items.forEach((item, index) => {
              setTimeout(() => { 
                item.classList.add('is-visible'); 
              }, index * 100);
            });
            observer.unobserve(entry.target);
          }
        });
      }, { 
        threshold: 0.1, 
        rootMargin: '0px 0px -10% 0px' 
      });

      const sections = document.querySelectorAll('#keahlian, #pengalaman, #pendidikan, #portfolio, #hubungi-saya');
      sections.forEach(section => { 
        observer.observe(section); 
      });

      // Header scroll effect yang lebih smooth
      const header = document.querySelector('header');
      let lastScrollY = window.scrollY;
      let ticking = false;
      
      function updateHeader() {
        if (window.scrollY > lastScrollY && window.scrollY > 100) {
          header.classList.add('header-scroll');
        } else {
          header.classList.remove('header-scroll');
        }
        lastScrollY = window.scrollY;
        ticking = false;
      }
      
      window.addEventListener('scroll', () => {
        if (!ticking) {
          requestAnimationFrame(updateHeader);
          ticking = true;
        }
      });
      
      // Efek parallax pada background
      window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallax = document.querySelector('body');
        const rate = scrolled * -0.5;
        
        parallax.style.backgroundPosition = `0px ${rate}px`;
      });
      
      // Efek hover pada semua card
      const cards = document.querySelectorAll('.bg-white\\/5, .group');
      cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
          this.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', function() {
          this.style.transform = 'translateY(0)';
        });
      });
    });
  </script>
</body>
</html><?php /**PATH C:\laragon\www\cv\resources\views/cv.blade.php ENDPATH**/ ?>
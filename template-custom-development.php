<?php
/**
 * Template Name: Custom Web Development
 * Slug: custom-development
 */
?>
<!DOCTYPE html>
<html class="dark scroll-smooth" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Custom Web Development | ELEVIX DIGITAL</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/TextPlugin.min.js"></script>
    <script src="https://unpkg.com/split-type"></script>
    
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "deep-obsidian": "#0A0A0A",
              "kinetic-red": "#E8282B",
              "stark-white": "#FDFDFD",
              "surface-gray": "#141414",
              "on-secondary-container": "#A3A3A3"
            },
            fontFamily: {
              "display": ["'Plus Jakarta Sans'", "sans-serif"],
              "mono": ["'Space Mono'", "monospace"],
            }
          },
        },
      }
    </script>

    <style>
        body {
            background-color: #0A0A0A;
            color: #FDFDFD;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Nav Glassmorphism */
        .glass-nav {
            background: rgba(10, 10, 10, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        /* Hero Animations */
        @keyframes scan {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(100%); }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-20px) scale(1.05); }
        }

        @keyframes float-delay {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(20px) scale(1.05); }
        }

        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            animation: marquee 20s linear infinite;
        }
        .animate-marquee-slow {
            animation: marquee 30s linear infinite;
        }

        /* Glitch Effect */
        @keyframes glitch1 {
            0%, 100% { clip-path: inset(0 0 95% 0); transform: translate(-2px, 0); }
            20% { clip-path: inset(10% 0 80% 0); transform: translate(2px, 0); }
            40% { clip-path: inset(40% 0 50% 0); transform: translate(-1px, 0); }
            60% { clip-path: inset(70% 0 20% 0); transform: translate(1px, 0); }
            80% { clip-path: inset(90% 0 5% 0); transform: translate(-2px, 0); }
        }
        @keyframes glitch2 {
            0%, 100% { clip-path: inset(50% 0 30% 0); transform: translate(2px, 0); color: #E8282B; }
            25% { clip-path: inset(20% 0 60% 0); transform: translate(-2px, 0); }
            50% { clip-path: inset(80% 0 5% 0); transform: translate(1px, 0); color: #fff; }
            75% { clip-path: inset(5% 0 85% 0); transform: translate(-1px, 0); }
        }
        .glitch-text { position: relative; }
        .glitch-text::before, .glitch-text::after {
            content: attr(data-text);
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            opacity: 0;
            pointer-events: none;
        }
        .glitch-text.glitching::before {
            animation: glitch1 0.25s steps(1) infinite;
            opacity: 0.5; color: #E8282B;
        }
        .glitch-text.glitching::after {
            animation: glitch2 0.25s steps(1) 0.04s infinite;
            opacity: 0.4;
        }

        /* Mega Menu */
        @keyframes megaFadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        #services-trigger-btn { background: none; border: none; cursor: pointer; display: flex; align-items: center; gap: 4px; color: #A3A3A3; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 500; transition: color 0.2s; padding: 0; }
        #services-trigger-btn:hover, #services-trigger-btn.active { color: #FDFDFD; }
        .mega-chevron-icon { display: inline-block; transition: transform 0.3s ease; }
        #services-trigger-btn.active .mega-chevron-icon { transform: rotate(180deg); }
        .mega-col { padding: 28px 24px 32px; border-right: 1px solid rgba(255,255,255,0.06); transition: all 0.4s ease; position: relative; overflow: hidden; }
        .mega-col:nth-child(3n) { border-right: none; }
        .mega-col:nth-child(-n+3) { border-bottom: 1px solid rgba(255,255,255,0.07); }
        .mega-col:hover { background: rgba(6,6,6,0.95); transform: translateY(-4px); box-shadow: 0 0 40px rgba(232,40,43,0.15); }
        .mega-col-num { font-family: 'Space Mono', monospace; font-size: 9px; color: rgba(232,40,43,0.65); font-weight: 700; letter-spacing: 0.15em; margin-bottom: 12px; }
        .mega-col-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; font-weight: 800; color: #FDFDFD; text-transform: uppercase; letter-spacing: 0.1em; margin: 0 0 16px 0; padding-bottom: 14px; border-bottom: 1px solid rgba(255,255,255,0.08); transition: color 0.25s; }
        .mega-col:hover .mega-col-title { color: #E8282B; }
        .mega-col-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; }
        .mega-col-item { display: flex; align-items: center; gap: 12px; font-family: 'Space Mono', monospace; font-size: 11px; color: rgba(255,255,255,0.7); text-transform: uppercase; letter-spacing: 0.08em; cursor: pointer; transition: color 0.2s; line-height: 1.4; }
        .mega-col-item:hover { color: rgba(255,255,255,0.9); }
        .mega-col-item:hover .mega-dash { background: #E8282B; }
        .mega-dash { width: 16px; height: 1px; background: rgba(255,255,255,0.2); flex-shrink: 0; display: inline-block; transition: background 0.2s; }

        /* Process Section Active Step Animations */
        .process-step-card {
            border-left: 3px solid transparent;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
        }
        .process-step-card.active-step {
            border-left-color: #E8282B !important;
            background: rgba(232, 40, 43, 0.05) !important;
            transform: translateX(12px) scale(1.02);
            box-shadow: 0 10px 40px rgba(232, 40, 43, 0.15);
        }
        .process-step-card .step-num {
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .process-step-card.active-step .step-num {
            color: #E8282B !important;
            text-shadow: 0 0 25px rgba(232,40,43,0.8);
            transform: scale(1.1);
        }
    </style>
</head>
<body class="font-display bg-deep-obsidian">

    <!-- TopNavBar -->
    <nav class="fixed top-6 left-1/2 -translate-x-1/2 w-[95%] max-w-7xl z-50 glass-nav border border-white/10 rounded-[20px] transition-all shadow-[0_10_30px_rgba(0,0,0,0.5)]">
        <div class="px-8 h-20 flex justify-between items-center w-full">
            
            <a href="/" class="flex items-center gap-4 group cursor-pointer capability-5d-card">
                <div class="relative w-12 h-12 flex items-center justify-center group-hover:scale-110 transition-transform duration-700" style="perspective: 800px;">
                    <div class="absolute inset-0 rounded-full border border-kinetic-red/30 border-t-kinetic-red animate-[spin_4s_linear_infinite] group-hover:shadow-[0_0_20px_rgba(232,40,43,0.5)] transition-all"></div>
                    <div class="absolute inset-[3px] rounded-full border border-white/10 border-b-white animate-[spin_3s_linear_infinite_reverse]"></div>
                    <div class="absolute inset-[6px] rounded-full border border-kinetic-red/10 border-l-kinetic-red animate-[spin_5s_linear_infinite]"></div>
                    
                    <div class="relative w-6 h-6 animate-[spin_8s_linear_infinite]" style="transform-style: preserve-3d;">
                        <div class="absolute inset-0 bg-gradient-to-br from-kinetic-red to-[#500000] opacity-80 rounded shadow-[0_0_20px_rgba(232,40,43,0.8)]" style="transform: rotate(45deg) translateZ(-5px);"></div>
                        <div class="absolute inset-[1px] bg-[#0A0A0A] rounded border border-kinetic-red/50" style="transform: rotate(45deg) translateZ(5px);"></div>
                    </div>
                    
                    <span class="absolute z-20 font-display font-black text-white text-[22px] tracking-tighter" style="text-shadow: 0 0 15px rgba(232,40,43,1), 0 0 30px rgba(255,255,255,0.5);">E</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-display font-black text-[20px] leading-none tracking-tight uppercase text-transparent bg-clip-text bg-gradient-to-b from-white to-white/60 drop-shadow-[0_0_10px_rgba(255,255,255,0.2)]">Elevix</span>
                    <span class="font-mono text-[8px] text-kinetic-red tracking-[0.4em] uppercase font-bold mt-0.5" style="text-shadow: 0 0 8px rgba(232,40,43,0.8);">Digital</span>
                </div>
            </a>

            <div class="hidden lg:flex items-center gap-10">
                <a href="/our-story/" class="text-on-secondary-container text-[14px] font-medium hover:text-white transition-colors">Our Story</a>
                <button id="services-trigger-btn" onclick="window.location.href='/services/'" style="cursor: pointer;">Services <svg class="mega-chevron-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg></button>
                <a href="/case-studies/" class="text-on-secondary-container text-[14px] font-medium hover:text-white transition-colors">Case Studies</a>
                <a href="/blogs/" class="text-on-secondary-container text-[14px] font-medium hover:text-white transition-colors">Blogs</a>
                <a href="/careers/" class="text-on-secondary-container text-[14px] font-medium hover:text-white transition-colors">Careers</a>
                <a href="/contact/" class="text-on-secondary-container text-[14px] font-medium hover:text-white transition-colors">Contact Us</a>
            </div>

            <button onclick="window.location.href='/contact/'" class="bg-kinetic-red text-white px-8 py-3 rounded-full text-[14px] font-bold hover:bg-[#ff3333] transition-all shadow-[0_0_15px_rgba(232,40,43,0.3)] hover:shadow-[0_0_25px_rgba(232,40,43,0.5)]">
                Let's Talk
            </button>
        </div>

        <div id="services-mega-panel" style="display:none; position:fixed; top:104px; left:0; right:0; z-index:9999;">
            <div style="background:rgba(8,8,8,0.98); backdrop-filter:blur(24px); -webkit-backdrop-filter:blur(24px); border-top:1px solid rgba(255,255,255,0.07); border-bottom:1px solid rgba(255,255,255,0.07); box-shadow:0 20px 60px rgba(0,0,0,0.85);">
                <div style="padding:12px 48px; border-bottom:1px solid rgba(255,255,255,0.06); display:flex; align-items:center; gap:12px;">
                    <span style="width:6px;height:6px;border-radius:50%;background:#E8282B;display:inline-block;box-shadow:0 0 8px rgba(232,40,43,0.7);"></span>
                    <span style="font-family:'Space Mono',monospace;font-size:9px;color:#E8282B;text-transform:uppercase;letter-spacing:0.28em;font-weight:700;">SERVICES / 6 PILLARS / 36 CAPABILITIES</span>
                    <a href="/services/" style="margin-left:auto;font-family:'Space Mono',monospace;font-size:9px;color:rgba(255,255,255,0.35);text-transform:uppercase;letter-spacing:0.15em;text-decoration:none;transition:color 0.2s;" onmouseover="this.style.color='#E8282B'" onmouseout="this.style.color='rgba(255,255,255,0.35)'">VIEW ALL &#8599;</a>
                </div>
                <div style="display:grid; grid-template-columns:repeat(3,1fr);">
                    <div class="mega-col cursor-pointer" onclick="window.location.href='/web-development/'"><div class="mega-col-num">01 / 06</div><h3 class="mega-col-title">WEB DEVELOPMENT</h3><ul class="mega-col-list"><li class="mega-col-item"><span class="mega-dash"></span> NEXT.JS DEVELOPMENT</li><li class="mega-col-item"><span class="mega-dash"></span> WORDPRESS WEBSITES</li><li class="mega-col-item"><span class="mega-dash"></span> E-COMMERCE WEBSITES</li><li class="mega-col-item"><span class="mega-dash"></span> LANDING PAGES</li><li class="mega-col-item"><span class="mega-dash"></span> MAINTENANCE &amp; SUPPORT</li></ul></div>
                    <div class="mega-col cursor-pointer" onclick="window.location.href='/app-development/'"><div class="mega-col-num">02 / 06</div><h3 class="mega-col-title">APP DEVELOPMENT</h3><ul class="mega-col-list"><li class="mega-col-item"><span class="mega-dash"></span> NATIVE IOS &amp; ANDROID</li><li class="mega-col-item"><span class="mega-dash"></span> REACT NATIVE APPS</li><li class="mega-col-item"><span class="mega-dash"></span> FLUTTER DEVELOPMENT</li><li class="mega-col-item"><span class="mega-dash"></span> UI/UX APP DESIGN</li><li class="mega-col-item"><span class="mega-dash"></span> SCALABLE ARCHITECTURE</li></ul></div>
                    <div class="mega-col cursor-pointer" onclick="window.location.href='/ai-automation/'"><div class="mega-col-num">03 / 06</div><h3 class="mega-col-title">AI AUTOMATION</h3><ul class="mega-col-list"><li class="mega-col-item"><span class="mega-dash"></span> AI VOICE AGENTS</li><li class="mega-col-item"><span class="mega-dash"></span> WHATSAPP AUTOMATION</li><li class="mega-col-item"><span class="mega-dash"></span> AI WEBSITE CHATBOTS</li><li class="mega-col-item"><span class="mega-dash"></span> CRM &amp; LEAD AUTOMATION</li><li class="mega-col-item"><span class="mega-dash"></span> CUSTOM N8N WORKFLOWS</li></ul></div>
                    <div class="mega-col cursor-pointer" onclick="window.location.href='/design-creative/'"><div class="mega-col-num">04 / 06</div><h3 class="mega-col-title">DESIGN &amp; CREATIVES</h3><ul class="mega-col-list"><li class="mega-col-item"><span class="mega-dash"></span> BRANDING &amp; IDENTITY</li><li class="mega-col-item"><span class="mega-dash"></span> GRAPHIC DESIGN</li><li class="mega-col-item"><span class="mega-dash"></span> MOTION GRAPHICS</li><li class="mega-col-item"><span class="mega-dash"></span> AI VIDEO PRODUCTION</li><li class="mega-col-item"><span class="mega-dash"></span> PRINT &amp; PACKAGING</li></ul></div>
                    <div class="mega-col cursor-pointer" onclick="window.location.href='/seo-services/'"><div class="mega-col-num">05 / 06</div><h3 class="mega-col-title">SEO SERVICES</h3><ul class="mega-col-list"><li class="mega-col-item"><span class="mega-dash"></span> SEO STRATEGY &amp; ROADMAP</li><li class="mega-col-item"><span class="mega-dash"></span> SEO AUDIT &amp; GROWTH PLAN</li><li class="mega-col-item"><span class="mega-dash"></span> LOCAL SEO</li><li class="mega-col-item"><span class="mega-dash"></span> TECHNICAL SEO</li><li class="mega-col-item"><span class="mega-dash"></span> AI SEARCH OPTIMIZATION</li></ul></div>
                    <div class="mega-col cursor-pointer" onclick="window.location.href='/digital-marketing/'"><div class="mega-col-num">06 / 06</div><h3 class="mega-col-title">DIGITAL MARKETING</h3><ul class="mega-col-list"><li class="mega-col-item"><span class="mega-dash"></span> PERFORMANCE MARKETING</li><li class="mega-col-item"><span class="mega-dash"></span> SOCIAL MEDIA MANAGEMENT</li><li class="mega-col-item"><span class="mega-dash"></span> EMAIL MARKETING</li><li class="mega-col-item"><span class="mega-dash"></span> CONVERSION RATE OPTIMIZATION</li><li class="mega-col-item"><span class="mega-dash"></span> MARKETING FUNNELS</li></ul></div>
                </div>
            </div>
        </div>
        <script>(function(){var t=document.getElementById('services-trigger-btn'),p=document.getElementById('services-mega-panel');if(!t||!p)return;var h;function s(){clearTimeout(h);p.style.display='block';p.style.animation='none';p.offsetHeight;p.style.animation='megaFadeIn 0.2s ease forwards';t.classList.add('active');}function d(){h=setTimeout(function(){p.style.display='none';t.classList.remove('active');},180);}t.addEventListener('mouseenter',s);t.addEventListener('mouseleave',d);p.addEventListener('mouseenter',s);p.addEventListener('mouseleave',d);})();</script>
    </nav>

    <!-- HERO SECTION -->
    <main class="relative min-h-[95vh] pt-40 pb-24 px-6 flex flex-col justify-start overflow-hidden">
        <!-- 1. Extracted Animated Background (from services.html) -->
        <div class="absolute inset-0 z-0 pointer-events-none">
            <div class="absolute top-[10%] left-[20%] w-[600px] h-[600px] bg-kinetic-red rounded-full mix-blend-screen filter blur-[150px] opacity-20 animate-[pulse_4s_ease-in-out_infinite]"></div>
            <div class="absolute bottom-[0%] right-[10%] w-[500px] h-[500px] bg-[#500000] rounded-full mix-blend-screen filter blur-[120px] opacity-30 animate-[spin_10s_linear_infinite]"></div>
            <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.02)_1px,transparent_1px)]" style="background-size: 50px 50px;"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/5 to-transparent h-[200%] animate-[scan_6s_linear_infinite]"></div>
        </div>

        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row justify-between items-center gap-16 relative z-10 w-full mt-12 pb-24">
            <!-- Left Side: Typography -->
            <div class="w-full lg:w-[50%] flex flex-col gap-6 justify-start z-20">
                
                <!-- Breadcrumbs -->
                <div class="flex items-center gap-4 text-white/50 text-[13px] font-mono tracking-widest mb-8 relative z-[100] mt-12">
                    <a href="/" class="hover:text-white transition-colors cursor-pointer">Home</a>
                    <span class="text-white/30">/</span>
                    <a href="/services/" class="hover:text-white transition-colors cursor-pointer">Services</a>
                    <span class="text-white/30">/</span>
                    <a href="/web-development/" class="hover:text-white transition-colors cursor-pointer">Web Development</a>
                    <span class="text-white/30">/</span>
                    <span class="text-white drop-shadow-[0_0_10px_rgba(255,255,255,0.8)]">Custom Development</span>
                </div>

                <div class="flex items-center gap-3 w-fit px-5 py-2.5 bg-[#111]/80 backdrop-blur-md border border-white/20 rounded-[100px] mb-6 relative z-50">
                    <span class="w-2 h-2 rounded-full bg-kinetic-red animate-pulse shadow-[0_0_10px_rgba(232,40,43,1)]"></span>
                    <span class="font-display text-[10px] text-white font-bold uppercase tracking-[0.2em]">ENTERPRISE CUSTOM SOFTWARE • LAHORE</span>
                </div>

                <!-- Headline -->
                <h1 class="font-display font-black text-white text-[50px] md:text-[60px] lg:text-[70px] leading-[1.05] tracking-tight mt-2 max-w-xl">
                    Engineered for <br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-kinetic-red to-[#ff5c5c] drop-shadow-[0_0_20px_rgba(232,40,43,0.3)]">infinite scale.</span>
                </h1>

                <p class="text-white/60 font-display text-[16px] leading-[1.8] mt-4 max-w-xl">
                    We don't just write code; we architect systems. Elevix Digital delivers bespoke software solutions, highly complex web applications, and scalable microservices that solve enterprise bottlenecks and drive autonomous growth.
                </p>

                <div class="flex items-center gap-8 mt-8">
                    <button class="bg-[#E8282B] text-white px-8 py-4 rounded-[100px] text-[15px] font-bold hover:bg-[#ff3333] transition-all shadow-[0_0_20px_rgba(232,40,43,0.4)] hover:shadow-[0_0_30px_rgba(232,40,43,0.6)] flex items-center gap-2 group">
                        Start Your Project
                        <svg class="transform group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
                    </button>
                </div>
            </div>

            <!-- Right Side: 2 Animated Photos + 1 Chart -->
            <div class="w-full lg:w-[50%] relative flex justify-center items-center min-h-[500px] perspective-[2000px] z-10">
                
                <!-- Glow -->
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-kinetic-red/30 w-[400px] h-[400px] blur-[120px] rounded-full animate-pulse z-0"></div>

                <!-- Photo 1: Top Left -->
                <div class="absolute top-[10%] left-[5%] w-[60%] z-20 animate-[float_5s_ease-in-out_infinite] hover:z-50">
                    <div class="bg-[#0A0A0A]/90 backdrop-blur-md border border-white/10 rounded-2xl p-2 shadow-[0_30px_60px_rgba(0,0,0,0.8)] transform rotate-[-5deg] hover:rotate-0 transition-transform duration-500">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/web_dev_4d_concept.jpg" alt="Web Dev Concept" class="w-full rounded-xl opacity-90" />
                        <div class="absolute -bottom-4 right-4 bg-kinetic-red text-white text-[9px] font-mono font-bold px-3 py-1 rounded-full uppercase tracking-widest shadow-[0_0_15px_rgba(232,40,43,0.5)]">UI/UX Render</div>
                    </div>
                </div>

                <!-- Photo 2: Bottom Right -->
                <div class="absolute bottom-[5%] right-[5%] w-[55%] z-30 animate-[float-delay_6s_ease-in-out_infinite] hover:z-50">
                    <div class="bg-[#0A0A0A]/90 backdrop-blur-md border border-white/10 rounded-2xl p-2 shadow-[0_30px_60px_rgba(0,0,0,0.8)] transform rotate-[5deg] hover:rotate-0 transition-transform duration-500">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/app_dev_diagram.jpg" alt="App Dev Flow" class="w-full rounded-xl opacity-90" />
                        <div class="absolute -top-4 left-4 bg-white text-black text-[9px] font-mono font-bold px-3 py-1 rounded-full uppercase tracking-widest shadow-[0_0_15px_rgba(255,255,255,0.5)]">System Architecture</div>
                    </div>
                </div>

                <!-- Chart / Diagram: Center Overlay -->
                <div class="absolute top-[30%] left-[25%] w-[50%] z-40 animate-[float_4s_ease-in-out_infinite] hover:z-50">
                    <div class="bg-[#050505]/95 backdrop-blur-xl border border-kinetic-red/30 rounded-2xl p-3 shadow-[0_40px_80px_rgba(0,0,0,0.9)] transform rotate-[-2deg] hover:scale-105 transition-transform duration-500">
                        <div class="flex justify-between items-center mb-2 px-1">
                            <span class="text-[8px] text-white/50 font-mono tracking-widest">LATENCY (ms)</span>
                            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/web_architecture_chart.png" alt="Architecture Chart" class="w-full rounded-lg mix-blend-screen opacity-80" />
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- NEOGEN STYLE: PERFORMANCE FIRST -->
    <section class="max-w-7xl mx-auto px-6 py-24 border-b border-white/5 relative z-20 mt-12">
        <div class="flex flex-col md:flex-row gap-16 justify-between items-start">
            <div class="w-full md:w-[45%] flex flex-col gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-8 h-[1px] bg-kinetic-red"></div>
                    <span class="font-mono text-kinetic-red text-[10px] tracking-widest font-bold uppercase">// CORE PHILOSOPHY</span>
                </div>
                <h2 class="font-display font-bold text-white text-[40px] leading-tight tracking-tight">
                    Custom-engineered. <br/><span class="text-white/40">Never templated.</span>
                </h2>
                <p class="text-white/60 font-display text-[15px] leading-relaxed mt-4">
                    We do not do "template installs." Our approach is rooted in rigorous software engineering. We build high-performance, conversion-optimized platforms using modern stacks like Next.js and Headless WordPress. Every line of code serves a purpose: speed, security, and measurable growth.
                </p>
                <div class="mt-8 flex flex-col gap-4">
                    <div class="flex items-center gap-4 p-4 border border-white/10 rounded-xl bg-[#0a0a0a]">
                        <span class="text-kinetic-red font-mono font-bold text-[14px]">01 /</span>
                        <span class="text-white font-display text-[14px] font-bold">100% Code Ownership</span>
                    </div>
                    <div class="flex items-center gap-4 p-4 border border-white/10 rounded-xl bg-[#0a0a0a]">
                        <span class="text-kinetic-red font-mono font-bold text-[14px]">02 /</span>
                        <span class="text-white font-display text-[14px] font-bold">Strict SLA Guarantees</span>
                    </div>
                </div>
            </div>
            
            <div class="w-full md:w-[50%] grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="metric-card p-8 border border-white/10 rounded-2xl bg-[#080808] hover:bg-[#0f0f0f] hover:border-kinetic-red/50 hover:shadow-[0_0_25px_rgba(232,40,43,0.2)] transition-all duration-500 flex flex-col group cursor-pointer relative overflow-hidden capability-5d-card">
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-mono text-[10px] text-white/40 uppercase tracking-[0.2em] font-bold">LCP SPEED</span>
                        <div class="w-8 h-[1px] bg-white/10 relative overflow-hidden">
                            <div class="absolute left-0 top-0 h-full w-0 bg-kinetic-red group-hover:w-full transition-all duration-500"></div>
                        </div>
                    </div>
                    <span class="font-display text-[36px] font-extrabold text-white tracking-tighter mb-2 group-hover:text-kinetic-red transition-colors duration-300">&lt; 2.5s</span>
                    <p class="text-[12px] text-white/50 leading-relaxed font-display">Lightning-fast contentful paint for maximum retention.</p>
                </div>
                <div class="metric-card p-8 border border-white/10 rounded-2xl bg-[#080808] hover:bg-[#0f0f0f] hover:border-kinetic-red/50 hover:shadow-[0_0_25px_rgba(232,40,43,0.2)] transition-all duration-500 flex flex-col group cursor-pointer relative overflow-hidden capability-5d-card">
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-mono text-[10px] text-white/40 uppercase tracking-[0.2em] font-bold">INP LATENCY</span>
                        <div class="w-8 h-[1px] bg-white/10 relative overflow-hidden">
                            <div class="absolute left-0 top-0 h-full w-0 bg-kinetic-red group-hover:w-full transition-all duration-500"></div>
                        </div>
                    </div>
                    <span class="font-display text-[36px] font-extrabold text-white tracking-tighter mb-2 group-hover:text-kinetic-red transition-colors duration-300">&lt; 200ms</span>
                    <p class="text-[12px] text-white/50 leading-relaxed font-display">Instant interaction times that Google loves.</p>
                </div>
                <div class="metric-card p-8 border border-white/10 rounded-2xl bg-[#080808] hover:bg-[#0f0f0f] hover:border-kinetic-red/50 hover:shadow-[0_0_25px_rgba(232,40,43,0.2)] transition-all duration-500 flex flex-col group cursor-pointer relative overflow-hidden capability-5d-card">
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-mono text-[10px] text-white/40 uppercase tracking-[0.2em] font-bold">LAYOUT SHIFT</span>
                        <div class="w-8 h-[1px] bg-white/10 relative overflow-hidden">
                            <div class="absolute left-0 top-0 h-full w-0 bg-kinetic-red group-hover:w-full transition-all duration-500"></div>
                        </div>
                    </div>
                    <span class="font-display text-[36px] font-extrabold text-white tracking-tighter mb-2 group-hover:text-kinetic-red transition-colors duration-300">&lt; 0.1</span>
                    <p class="text-[12px] text-white/50 leading-relaxed font-display">Zero jank. Stable UI rendering for a premium feel.</p>
                </div>
                <div class="metric-card p-8 border border-white/10 rounded-2xl bg-[#080808] hover:bg-[#0f0f0f] hover:border-kinetic-red/50 hover:shadow-[0_0_25px_rgba(232,40,43,0.2)] transition-all duration-500 flex flex-col group cursor-pointer relative overflow-hidden capability-5d-card">
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-mono text-[10px] text-white/40 uppercase tracking-[0.2em] font-bold">SECURITY</span>
                        <div class="w-8 h-[1px] bg-white/10 relative overflow-hidden">
                            <div class="absolute left-0 top-0 h-full w-0 bg-kinetic-red group-hover:w-full transition-all duration-500"></div>
                        </div>
                    </div>
                    <span class="font-display text-[36px] font-extrabold text-white tracking-tighter mb-2 group-hover:text-kinetic-red transition-colors duration-300">SOC2</span>
                    <p class="text-[12px] text-white/50 leading-relaxed font-display">Hardened backends protecting your customer data.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- NEOGEN STYLE: STACK-FIRST DEVELOPMENT -->
    <section class="max-w-7xl mx-auto px-6 py-24 border-b border-white/5 relative z-20">
        <div class="text-center mb-16 flex flex-col items-center">
            <span class="font-mono text-kinetic-red text-[10px] tracking-widest font-bold uppercase mb-4">// TECH STACK</span>
            <h2 class="font-display font-bold text-white text-[32px] md:text-[40px] leading-tight">Stack-First Decision Making.</h2>
            <p class="text-white/50 font-display text-[15px] mt-4 max-w-2xl">We do not force your problem into a specific tool. We analyze the objective—whether it's conversion, organic search, or complex data handling—and deploy the precise stack required.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Next.js -->
            <div class="bg-gradient-to-b from-[#111] to-[#050505] border border-white/10 p-10 rounded-2xl group hover:border-kinetic-red/50 transition-colors">
                <h3 class="text-white font-display text-[24px] font-bold mb-4">Next.js + React</h3>
                <p class="text-white/40 text-[14px] leading-relaxed mb-8">For enterprise-grade speed, dynamic routing, and headless frontends. The standard for modern, scalable web applications.</p>
                <div class="flex gap-2">
                    <span class="text-[10px] text-white/60 font-mono bg-white/5 px-3 py-1 rounded">Vercel</span>
                    <span class="text-[10px] text-white/60 font-mono bg-white/5 px-3 py-1 rounded">SSR/SSG</span>
                </div>
            </div>
            <!-- WordPress -->
            <div class="bg-gradient-to-b from-[#111] to-[#050505] border border-white/10 p-10 rounded-2xl group hover:border-kinetic-red/50 transition-colors">
                <h3 class="text-white font-display text-[24px] font-bold mb-4">Advanced WordPress</h3>
                <p class="text-white/40 text-[14px] leading-relaxed mb-8">Custom themes via Bricks or headless architecture via GraphQL. Optimized for technical SEO and content teams.</p>
                <div class="flex gap-2">
                    <span class="text-[10px] text-white/60 font-mono bg-white/5 px-3 py-1 rounded">WP REST API</span>
                    <span class="text-[10px] text-white/60 font-mono bg-white/5 px-3 py-1 rounded">ACF Pro</span>
                </div>
            </div>
            <!-- E-Commerce -->
            <div class="bg-gradient-to-b from-[#111] to-[#050505] border border-white/10 p-10 rounded-2xl group hover:border-kinetic-red/50 transition-colors">
                <h3 class="text-white font-display text-[24px] font-bold mb-4">Shopify Plus</h3>
                <p class="text-white/40 text-[14px] leading-relaxed mb-8">High-converting e-commerce experiences with custom liquid development, API integrations, and checkout optimization.</p>
                <div class="flex gap-2">
                    <span class="text-[10px] text-white/60 font-mono bg-white/5 px-3 py-1 rounded">Headless Commerce</span>
                    <span class="text-[10px] text-white/60 font-mono bg-white/5 px-3 py-1 rounded">CRO</span>
                </div>
            </div>
        </div>
    </section>

    <!-- PROCESS SECTION (ANIMATED TIMELINE) -->
    <section class="max-w-5xl mx-auto px-6 py-32 border-t border-white/5 relative z-20">
        <div class="flex flex-col gap-4 mb-16">
            <div class="flex items-center gap-4">
                <div class="w-8 h-[1px] bg-kinetic-red"></div>
                <span class="font-mono text-kinetic-red text-[10px] tracking-widest font-bold uppercase">// OUR WORKFLOW</span>
            </div>
            <h2 class="font-display font-bold text-white text-[40px] md:text-[52px] leading-tight tracking-tight mt-2 max-w-2xl">
                No middle-men. No freelancers. Just an in-house engineering team.
            </h2>
            <p class="text-white/50 font-display text-[15px] leading-relaxed max-w-2xl mt-4">
                Every custom build follows our battle-tested 4-phase engineering pipeline. Each phase has a deliverable, a sign-off, and strict SLA guarantees.
            </p>
        </div>

        <!-- Animated Timeline Container -->
        <div class="relative pl-0 md:pl-12 process-container">
            <!-- Left Vertical Tracks (Desktop only) -->
            <div class="hidden md:block absolute left-0 top-4 bottom-4 w-[1px] bg-white/5"></div>
            <div class="hidden md:block absolute left-0 top-4 w-[2px] h-0 bg-kinetic-red process-red-line shadow-[0_0_15px_rgba(232,40,43,0.8)] z-10"></div>
            
            <div class="flex flex-col gap-6">
                <!-- Step 01 -->
                <div class="process-step-card bg-[#0f0f0f] border border-white/5 rounded-2xl p-8 md:p-10 flex flex-col md:flex-row gap-8 md:gap-16 items-start transition-colors duration-500">
                    <div class="step-num font-display font-black text-[64px] leading-none text-[#1a1a1a] select-none">01</div>
                    <div class="flex-1 flex flex-col gap-4">
                        <div class="flex justify-between items-start gap-4">
                            <h3 class="font-display font-bold text-white text-[24px]">Technical Audit & Content Modeling</h3>
                            <div class="shrink-0 rounded-full border border-white/10 px-3 py-1 flex items-center gap-2">
                                <div class="w-1.5 h-1.5 rounded-full bg-kinetic-red"></div>
                                <span class="font-mono text-white/50 text-[9px] tracking-widest uppercase font-bold">1 WEEK</span>
                            </div>
                        </div>
                        <p class="text-white/40 font-display text-[14px] leading-relaxed">
                            Before writing code, we map your content architecture, audit existing technical debt, and define the conversion funnels. The blueprint is everything.
                        </p>
                    </div>
                </div>

                <!-- Step 02 -->
                <div class="process-step-card bg-[#0f0f0f] border border-white/5 rounded-2xl p-8 md:p-10 flex flex-col md:flex-row gap-8 md:gap-16 items-start transition-colors duration-500">
                    <div class="step-num font-display font-black text-[64px] leading-none text-[#1a1a1a] select-none">02</div>
                    <div class="flex-1 flex flex-col gap-4">
                        <div class="flex justify-between items-start gap-4">
                            <h3 class="font-display font-bold text-white text-[24px]">UI/UX & CRO Design</h3>
                            <div class="shrink-0 rounded-full border border-white/10 px-3 py-1 flex items-center gap-2">
                                <div class="w-1.5 h-1.5 rounded-full bg-kinetic-red"></div>
                                <span class="font-mono text-white/50 text-[9px] tracking-widest uppercase font-bold">2 WEEKS</span>
                            </div>
                        </div>
                        <p class="text-white/40 font-display text-[14px] leading-relaxed">
                            High-fidelity Figma prototypes built around conversion rate optimization (CRO) principles. Every button, heading, and spacing has a strategic purpose.
                        </p>
                    </div>
                </div>

                <!-- Step 03 -->
                <div class="process-step-card bg-[#0f0f0f] border border-white/5 rounded-2xl p-8 md:p-10 flex flex-col md:flex-row gap-8 md:gap-16 items-start transition-colors duration-500">
                    <div class="step-num font-display font-black text-[64px] leading-none text-[#1a1a1a] select-none">03</div>
                    <div class="flex-1 flex flex-col gap-4">
                        <div class="flex justify-between items-start gap-4">
                            <h3 class="font-display font-bold text-white text-[24px]">Custom Engineering</h3>
                            <div class="shrink-0 rounded-full border border-white/10 px-3 py-1 flex items-center gap-2">
                                <div class="w-1.5 h-1.5 rounded-full bg-kinetic-red"></div>
                                <span class="font-mono text-white/50 text-[9px] tracking-widest uppercase font-bold">3-4 WEEKS</span>
                            </div>
                        </div>
                        <p class="text-white/40 font-display text-[14px] leading-relaxed">
                            Our in-house developers execute the build using clean, modular code. We integrate APIs, setup headless CMS structures, and harden security protocols.
                        </p>
                    </div>
                </div>

                <!-- Step 04 -->
                <div class="process-step-card bg-[#0f0f0f] border border-white/5 rounded-2xl p-8 md:p-10 flex flex-col md:flex-row gap-8 md:gap-16 items-start transition-colors duration-500">
                    <div class="step-num font-display font-black text-[64px] leading-none text-[#1a1a1a] select-none">04</div>
                    <div class="flex-1 flex flex-col gap-4">
                        <div class="flex justify-between items-start gap-4">
                            <h3 class="font-display font-bold text-white text-[24px]">QA, Launch & SLA Maintenance</h3>
                            <div class="shrink-0 rounded-full border border-white/10 px-3 py-1 flex items-center gap-2">
                                <div class="w-1.5 h-1.5 rounded-full bg-kinetic-red"></div>
                                <span class="font-mono text-white/50 text-[9px] tracking-widest uppercase font-bold">1 WEEK</span>
                            </div>
                        </div>
                        <p class="text-white/40 font-display text-[14px] leading-relaxed">
                            Extensive cross-device QA testing against Web Vitals benchmarks. Post-launch, our retainer SLAs ensure 99.9% uptime and continuous optimization.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- GSAP ScrollTrigger for Process Section -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (window.gsap && window.ScrollTrigger) {
                    gsap.registerPlugin(ScrollTrigger);
                    
                    // Animate the red tracking line down
                    gsap.to('.process-red-line', {
                        scrollTrigger: {
                            trigger: '.process-container',
                            start: 'top center',
                            end: 'bottom center',
                            scrub: true
                        },
                        height: '100%',
                        ease: 'none'
                    });

                    // Entrance animation for process step cards
                    gsap.from('.process-step-card', {
                        scrollTrigger: {
                            trigger: '.process-container',
                            start: 'top 75%',
                            once: true
                        },
                        opacity: 0,
                        y: 40,
                        duration: 0.8,
                        stagger: 0.15,
                        ease: 'power3.out'
                    });

                    // Toggle active state for each card on scroll
                    document.querySelectorAll('.process-step-card').forEach((card) => {
                        ScrollTrigger.create({
                            trigger: card,
                            start: 'top 65%',
                            end: 'bottom 40%',
                            toggleClass: 'active-step'
                        });
                    });
                }
            });
        </script>
    </section>

    <!-- SECTION 6: WHY ELEVIX DIGITAL (ANIMATED 4 CARDS) -->
    <section class="max-w-7xl mx-auto px-6 py-24 border-t border-white/5 relative z-20">
        <div class="flex flex-col gap-4 mb-16">
            <div class="flex items-center gap-4">
                <div class="w-8 h-[1px] bg-kinetic-red"></div>
                <span class="font-mono text-kinetic-red text-[10px] tracking-widest font-bold uppercase">// WHY ELEVIX DIGITAL</span>
            </div>
            <h2 class="font-display font-bold text-white text-[40px] md:text-[52px] leading-tight tracking-tight mt-2 max-w-3xl">
                Why enterprise teams choose custom development over off-the-shelf software
            </h2>
            <p class="text-white/50 font-display text-[15px] leading-relaxed max-w-2xl mt-4">
                We engineer bespoke systems that scale seamlessly without technical debt, performance degradation, or vendor lock-in. Four pillars of our custom approach.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Card 1 -->
            <div class="why-card md:col-span-2 bg-[#0f0f0f] border border-white/5 rounded-xl p-8 hover:bg-[#141414] transition-colors flex flex-col relative overflow-hidden group cursor-pointer capability-5d-card">
                <div class="flex items-center gap-4 mb-8">
                    <span class="font-mono text-kinetic-red text-[10px] tracking-widest font-bold">01</span>
                    <div class="flex-1 h-[1px] bg-white/10 relative overflow-hidden">
                        <div class="absolute left-0 top-0 h-full w-0 bg-kinetic-red group-hover:w-full transition-all duration-700 ease-out"></div>
                    </div>
                </div>
                <h3 class="font-display font-bold text-white text-[24px] mb-4">Engineering-Grade Architecture</h3>
                <p class="text-white/40 font-display text-[14px] leading-relaxed lg:max-w-xl">
                    Type-safe codebases, versioned microservices, automated test coverage, and continuous deployment. Code engineered to internal enterprise standards.
                </p>
            </div>

            <!-- Card 2 -->
            <div class="why-card md:col-span-1 bg-[#0f0f0f] border border-white/5 rounded-xl p-8 hover:bg-[#141414] transition-colors flex flex-col relative overflow-hidden group cursor-pointer capability-5d-card">
                <div class="flex items-center gap-4 mb-8">
                    <span class="font-mono text-kinetic-red text-[10px] tracking-widest font-bold">02</span>
                    <div class="flex-1 h-[1px] bg-white/10 relative overflow-hidden">
                        <div class="absolute left-0 top-0 h-full w-0 bg-kinetic-red group-hover:w-full transition-all duration-700 ease-out"></div>
                    </div>
                </div>
                <h3 class="font-display font-bold text-white text-[24px] mb-4">Zero Technical Debt</h3>
                <p class="text-white/40 font-display text-[14px] leading-relaxed">
                    No plugin dependencies or template bloat. Modular code architecture designed for easy updates and 5+ year operational lifespans.
                </p>
            </div>

            <!-- Card 3 -->
            <div class="why-card md:col-span-1 bg-[#0f0f0f] border border-white/5 rounded-xl p-8 hover:bg-[#141414] transition-colors flex flex-col relative overflow-hidden group cursor-pointer capability-5d-card">
                <div class="flex items-center gap-4 mb-8">
                    <span class="font-mono text-kinetic-red text-[10px] tracking-widest font-bold">03</span>
                    <div class="flex-1 h-[1px] bg-white/10 relative overflow-hidden">
                        <div class="absolute left-0 top-0 h-full w-0 bg-kinetic-red group-hover:w-full transition-all duration-700 ease-out"></div>
                    </div>
                </div>
                <h3 class="font-display font-bold text-white text-[24px] mb-4">API-First Scalability</h3>
                <p class="text-white/40 font-display text-[14px] leading-relaxed">
                    Decoupled front-ends and back-ends via REST & GraphQL APIs, enabling seamless integration with ERPs, CRMs, and mobile apps.
                </p>
            </div>

            <!-- Card 4 -->
            <div class="why-card md:col-span-2 bg-[#0f0f0f] border border-white/5 rounded-xl p-8 hover:bg-[#141414] transition-colors flex flex-col relative overflow-hidden group cursor-pointer capability-5d-card">
                <div class="flex items-center gap-4 mb-8">
                    <span class="font-mono text-kinetic-red text-[10px] tracking-widest font-bold">04</span>
                    <div class="flex-1 h-[1px] bg-white/10 relative overflow-hidden">
                        <div class="absolute left-0 top-0 h-full w-0 bg-kinetic-red group-hover:w-full transition-all duration-700 ease-out"></div>
                    </div>
                </div>
                <h3 class="font-display font-bold text-white text-[24px] mb-4">Complete IP & Code Ownership</h3>
                <p class="text-white/40 font-display text-[14px] leading-relaxed lg:max-w-xl">
                    You retain 100% full intellectual property ownership. No licensing fees, no recurring platform lock-in, and full access to Git repositories.
                </p>
            </div>

        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.gsap && window.ScrollTrigger) {
                gsap.from('.why-card', {
                    scrollTrigger: {
                        trigger: '.why-card',
                        start: 'top 85%',
                        once: true
                    },
                    opacity: 0,
                    y: 40,
                    duration: 0.8,
                    stagger: 0.15,
                    ease: 'power3.out'
                });
                
                gsap.from('.metric-card', {
                    scrollTrigger: {
                        trigger: '.metric-card',
                        start: 'top 85%',
                        once: true
                    },
                    opacity: 0,
                    y: 35,
                    duration: 0.8,
                    stagger: 0.1,
                    ease: 'power3.out'
                });
            }
        });
    </script>



    <!-- SECTION 7: WHERE TEAMS DEPLOY THIS (USE CASES GRID) -->
    <section class="max-w-7xl mx-auto px-6 py-24 border-t border-white/5 relative z-20">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-16">
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-8 h-[1px] bg-kinetic-red"></div>
                    <span class="font-mono text-kinetic-red text-[10px] tracking-widest font-bold uppercase">// USE CASES</span>
                </div>
                <h2 class="font-display font-black text-white text-[40px] md:text-[56px] leading-tight tracking-tighter">
                    Where teams deploy this
                </h2>
            </div>
            <p class="text-white/50 font-display text-[15px] max-w-md leading-relaxed">
                From high-growth SaaS platforms to enterprise portals, our custom web architecture scales with your ambitions.
            </p>
        </div>

        <!-- High-tech Visual Banner -->
        <div class="w-full mb-16 relative rounded-2xl overflow-hidden border border-white/10 group bg-[#0a0a0a]">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/seo_analytics_dashboard_1787080381803.jpg" alt="System Architecture Dashboard" class="w-full h-[320px] object-cover opacity-60 group-hover:opacity-80 transition-opacity duration-700" />
            <div class="absolute inset-0 bg-gradient-to-t from-[#0a0a0a] via-transparent to-transparent"></div>
            <div class="absolute bottom-6 left-8 flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full bg-kinetic-red animate-pulse"></span>
                <span class="font-mono text-white text-[12px] font-bold tracking-widest uppercase">PRODUCTION DASHBOARD // HIGH-ACCURACY TELEMETRY</span>
            </div>
        </div>

        <!-- 6-Card Grid (3x2) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Card 01 -->
            <div class="deploy-card bg-[#0f0f0f] border border-white/5 rounded-2xl p-8 hover:bg-[#141414] hover:border-kinetic-red/40 transition-all duration-500 flex flex-col relative overflow-hidden group cursor-pointer capability-5d-card">
                <div class="flex justify-between items-center mb-8">
                    <span class="w-2 h-2 rounded-full bg-kinetic-red"></span>
                    <span class="font-mono text-white/30 text-[10px] tracking-widest font-bold">01 / 06</span>
                </div>
                <h3 class="font-display font-bold text-white text-[22px] mb-4 group-hover:text-kinetic-red transition-colors">SaaS marketing sites</h3>
                <p class="text-white/40 font-display text-[14px] leading-relaxed">
                    Fast, SEO-led marketing sites for SaaS brands — pricing pages, docs, changelog, and programmatic SEO pages engineered for organic growth.
                </p>
            </div>

            <!-- Card 02 -->
            <div class="deploy-card bg-[#0f0f0f] border border-white/5 rounded-2xl p-8 hover:bg-[#141414] hover:border-kinetic-red/40 transition-all duration-500 flex flex-col relative overflow-hidden group cursor-pointer capability-5d-card">
                <div class="flex justify-between items-center mb-8">
                    <span class="w-2 h-2 rounded-full bg-kinetic-red"></span>
                    <span class="font-mono text-white/30 text-[10px] tracking-widest font-bold">02 / 06</span>
                </div>
                <h3 class="font-display font-bold text-white text-[22px] mb-4 group-hover:text-kinetic-red transition-colors">D2C commerce</h3>
                <p class="text-white/40 font-display text-[14px] leading-relaxed">
                    Headless Shopify or custom commerce on Next.js with sub-second PDPs, server-rendered catalog pages, and checkout wired to your stack.
                </p>
            </div>

            <!-- Card 03 -->
            <div class="deploy-card bg-[#0f0f0f] border border-white/5 rounded-2xl p-8 hover:bg-[#141414] hover:border-kinetic-red/40 transition-all duration-500 flex flex-col relative overflow-hidden group cursor-pointer capability-5d-card">
                <div class="flex justify-between items-center mb-8">
                    <span class="w-2 h-2 rounded-full bg-kinetic-red"></span>
                    <span class="font-mono text-white/30 text-[10px] tracking-widest font-bold">03 / 06</span>
                </div>
                <h3 class="font-display font-bold text-white text-[22px] mb-4 group-hover:text-kinetic-red transition-colors">B2B corporate + product</h3>
                <p class="text-white/40 font-display text-[14px] leading-relaxed">
                    Corporate + product sites for mid-market and enterprise B2B — multi-region, multi-language, lead-routing, and CRM-wired from day one.
                </p>
            </div>

            <!-- Card 04 -->
            <div class="deploy-card bg-[#0f0f0f] border border-white/5 rounded-2xl p-8 hover:bg-[#141414] hover:border-kinetic-red/40 transition-all duration-500 flex flex-col relative overflow-hidden group cursor-pointer capability-5d-card">
                <div class="flex justify-between items-center mb-8">
                    <span class="w-2 h-2 rounded-full bg-kinetic-red"></span>
                    <span class="font-mono text-white/30 text-[10px] tracking-widest font-bold">04 / 06</span>
                </div>
                <h3 class="font-display font-bold text-white text-[22px] mb-4 group-hover:text-kinetic-red transition-colors">Media + publishing</h3>
                <p class="text-white/40 font-display text-[14px] leading-relaxed">
                    Editorial sites on Sanity or Payload with authoring workflows, scheduled publishing, and RSS / newsletter pipelines for high-volume content teams.
                </p>
            </div>

            <!-- Card 05 -->
            <div class="deploy-card bg-[#0f0f0f] border border-white/5 rounded-2xl p-8 hover:bg-[#141414] hover:border-kinetic-red/40 transition-all duration-500 flex flex-col relative overflow-hidden group cursor-pointer capability-5d-card">
                <div class="flex justify-between items-center mb-8">
                    <span class="w-2 h-2 rounded-full bg-kinetic-red"></span>
                    <span class="font-mono text-white/30 text-[10px] tracking-widest font-bold">05 / 06</span>
                </div>
                <h3 class="font-display font-bold text-white text-[22px] mb-4 group-hover:text-kinetic-red transition-colors">Education + admissions</h3>
                <p class="text-white/40 font-display text-[14px] leading-relaxed">
                    Universities, schools, and edtech brands — programme pages, admissions funnels, counsellor dashboards, and multilingual content delivery.
                </p>
            </div>

            <!-- Card 06 -->
            <div class="deploy-card bg-[#0f0f0f] border border-white/5 rounded-2xl p-8 hover:bg-[#141414] hover:border-kinetic-red/40 transition-all duration-500 flex flex-col relative overflow-hidden group cursor-pointer capability-5d-card">
                <div class="flex justify-between items-center mb-8">
                    <span class="w-2 h-2 rounded-full bg-kinetic-red"></span>
                    <span class="font-mono text-white/30 text-[10px] tracking-widest font-bold">06 / 06</span>
                </div>
                <h3 class="font-display font-bold text-white text-[22px] mb-4 group-hover:text-kinetic-red transition-colors">Internal tools + portals</h3>
                <p class="text-white/40 font-display text-[14px] leading-relaxed">
                    Client portals, dashboards, and admin tools on Next.js + Payload with role-based access, audit logs, and API integrations to your existing systems.
                </p>
            </div>

        </div>
    </section>


    
    <!-- SECTION 8: TOOLS & INTEGRATION MARQUEE BANNER (SIGNATURE BLACK STYLE) -->
    <div class="w-full bg-[#0a0a0a] py-6 overflow-hidden flex relative z-30 border-y border-white/10 my-12">
        <div class="whitespace-nowrap flex items-center gap-16 animate-marquee">
            <div class="flex items-center gap-16 text-white/90 font-display font-bold text-[18px] uppercase tracking-widest">
                <span>Google Gemini AI</span> <span class="text-kinetic-red">•</span>
                <span>Node.js</span> <span class="text-kinetic-red">•</span>
                <span>Next.js 15</span> <span class="text-kinetic-red">•</span>
                <span>React 19</span> <span class="text-kinetic-red">•</span>
                <span>TypeScript</span> <span class="text-kinetic-red">•</span>
                <span>Python / FastAPI</span> <span class="text-kinetic-red">•</span>
                <span>Docker & Kubernetes</span> <span class="text-kinetic-red">•</span>
                <span>Tailwind CSS</span> <span class="text-kinetic-red">•</span>
                <span>PostgreSQL</span> <span class="text-kinetic-red">•</span>
                <span>Sanity CMS</span> <span class="text-kinetic-red">•</span>
            </div>
            <!-- Duplicate for seamless scroll -->
            <div class="flex items-center gap-16 text-white/90 font-display font-bold text-[18px] uppercase tracking-widest ml-16">
                <span>Google Gemini AI</span> <span class="text-kinetic-red">•</span>
                <span>Node.js</span> <span class="text-kinetic-red">•</span>
                <span>Next.js 15</span> <span class="text-kinetic-red">•</span>
                <span>React 19</span> <span class="text-kinetic-red">•</span>
                <span>TypeScript</span> <span class="text-kinetic-red">•</span>
                <span>Python / FastAPI</span> <span class="text-kinetic-red">•</span>
                <span>Docker & Kubernetes</span> <span class="text-kinetic-red">•</span>
                <span>Tailwind CSS</span> <span class="text-kinetic-red">•</span>
                <span>PostgreSQL</span> <span class="text-kinetic-red">•</span>
                <span>Sanity CMS</span> <span class="text-kinetic-red">•</span>
            </div>
        </div>
    </div>

    <!-- SECTION 9: CLIENT TESTIMONIALS & REVIEWS (GOOGLE REVIEW STYLE WITH GOLDEN STARS) -->
    <section class="max-w-7xl mx-auto px-6 py-24 border-t border-white/5 relative z-20">
        <div class="flex items-center gap-4 mb-12">
            <div class="w-8 h-[1px] bg-kinetic-red"></div>
            <span class="font-mono text-kinetic-red text-[10px] tracking-widest font-bold uppercase">// GOOGLE REVIEWS & VERIFIED FEEDBACK</span>
        </div>
        <h2 class="font-display font-bold text-white text-[32px] md:text-[48px] leading-tight mb-16 max-w-2xl">What engineering leaders say on Google Reviews</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Review 1 -->
            <div class="bg-[#111] border border-white/5 p-8 rounded-3xl gs-review-card hover:border-kinetic-red/40 hover:shadow-[0_0_30px_rgba(232,40,43,0.15)] transition-all flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-white text-black flex items-center justify-center font-display font-bold text-xl">U</div>
                            <div>
                                <h4 class="font-display font-bold text-white text-lg">Usman Tariq</h4>
                                <p class="font-mono text-[10px] text-white/50 uppercase">Founder, Lahore Tech</p>
                            </div>
                        </div>
                        <div class="text-white opacity-90">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                        </div>
                    </div>
                    <!-- Golden Stars -->
                    <div class="flex gap-1 text-[#FFD700] mb-4 text-sm">★★★★★</div>
                    <p class="font-display text-[15px] text-white/80 leading-relaxed mb-8">
                        "Elevix built our new custom web application and we couldn't be happier. This wasn't a template; it was proper custom software engineering built around how our business operates. Sub-second load speeds and instant conversions."
                    </p>
                </div>
                <div class="inline-flex border border-white/10 rounded-full px-4 py-1.5 bg-white/5 font-mono text-[10px] text-white/60 uppercase tracking-widest gap-2 items-center w-fit">
                    <span class="w-1.5 h-1.5 rounded-full bg-kinetic-red"></span> Next.js • Custom Dev
                </div>
            </div>

            <!-- Review 2 -->
            <div class="bg-[#111] border border-white/5 p-8 rounded-3xl gs-review-card hover:border-kinetic-red/40 hover:shadow-[0_0_30px_rgba(232,40,43,0.15)] transition-all flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-white text-black flex items-center justify-center font-display font-bold text-xl">S</div>
                            <div>
                                <h4 class="font-display font-bold text-white text-lg">Sarah Ali</h4>
                                <p class="font-mono text-[10px] text-white/50 uppercase">Head of Ops, KHI Tech</p>
                            </div>
                        </div>
                        <div class="text-white opacity-90">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                        </div>
                    </div>
                    <!-- Golden Stars -->
                    <div class="flex gap-1 text-[#FFD700] mb-4 text-sm">★★★★★</div>
                    <p class="font-display text-[15px] text-white/80 leading-relaxed mb-8">
                        "We got Elevix Digital on board for our full web architecture and they've easily been the best engineering team we have worked with. They set up our complete headless stack and our conversion rate jumped significantly."
                    </p>
                </div>
                <div class="inline-flex border border-white/10 rounded-full px-4 py-1.5 bg-white/5 font-mono text-[10px] text-white/60 uppercase tracking-widest gap-2 items-center w-fit">
                    <span class="w-1.5 h-1.5 rounded-full bg-kinetic-red"></span> Headless • Scaling
                </div>
            </div>

            <!-- Review 3 -->
            <div class="bg-[#111] border border-white/5 p-8 rounded-3xl gs-review-card hover:border-kinetic-red/40 hover:shadow-[0_0_30px_rgba(232,40,43,0.15)] transition-all flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-kinetic-red text-white flex items-center justify-center font-display font-bold text-xl">M</div>
                            <div>
                                <h4 class="font-display font-bold text-white text-lg">M. Bilal</h4>
                                <p class="font-mono text-[10px] text-white/50 uppercase">Founder, Home Store</p>
                            </div>
                        </div>
                        <div class="text-white opacity-90">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                        </div>
                    </div>
                    <!-- Golden Stars -->
                    <div class="flex gap-1 text-[#FFD700] mb-4 text-sm">★★★★★</div>
                    <p class="font-display text-[15px] text-white/80 leading-relaxed mb-8">
                        "Honestly, working with Elevix has been a really smooth experience. They understand exactly what a business needs when it comes to custom web portals and automation. Everything feels organized and fast."
                    </p>
                </div>
                <div class="inline-flex border border-white/10 rounded-full px-4 py-1.5 bg-white/5 font-mono text-[10px] text-white/60 uppercase tracking-widest gap-2 items-center w-fit">
                    <span class="w-1.5 h-1.5 rounded-full bg-kinetic-red"></span> Portals • Automation
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 10: FREQUENTLY ASKED QUESTIONS (FAQ) -->
    <section class="max-w-5xl mx-auto px-6 py-24 border-t border-white/5 relative z-20">
        <div class="flex flex-col gap-4 mb-16 text-center items-center">
            <div class="flex items-center gap-4">
                <div class="w-8 h-[1px] bg-kinetic-red"></div>
                <span class="font-mono text-kinetic-red text-[10px] tracking-widest font-bold uppercase">// FAQ</span>
                <div class="w-8 h-[1px] bg-kinetic-red"></div>
            </div>
            <h2 class="font-display font-bold text-white text-[36px] md:text-[50px] leading-tight tracking-tight">
                Frequently Asked Questions
            </h2>
            <p class="text-white/50 font-display text-[15px] max-w-xl">
                Everything you need to know about our custom web development process, timelines, code ownership, and technical SLAs.
            </p>
        </div>

        <div class="flex flex-col gap-4">
            <!-- FAQ Item 1 -->
            <div class="faq-item bg-[#0c0c0c] border border-white/10 rounded-2xl p-6 md:p-8 cursor-pointer transition-all hover:border-kinetic-red/40 group">
                <div class="flex justify-between items-center gap-4" onclick="toggleFaq(this)">
                    <h3 class="font-display font-bold text-white text-[18px] md:text-[20px] group-hover:text-kinetic-red transition-colors">What is the typical timeline for a custom web development project?</h3>
                    <span class="faq-icon text-kinetic-red font-mono text-[24px] font-bold transition-transform duration-300">+</span>
                </div>
                <div class="faq-answer hidden mt-4 pt-4 border-t border-white/10 text-white/50 text-[14px] leading-relaxed font-display">
                    Most custom Next.js builds run 6 to 9 weeks from discovery to final deployment, while specialized WordPress or Shopify builds take 4 to 6 weeks. Every project includes strict milestone sign-offs to guarantee zero delay.
                </div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="faq-item bg-[#0c0c0c] border border-white/10 rounded-2xl p-6 md:p-8 cursor-pointer transition-all hover:border-kinetic-red/40 group">
                <div class="flex justify-between items-center gap-4" onclick="toggleFaq(this)">
                    <h3 class="font-display font-bold text-white text-[18px] md:text-[20px] group-hover:text-kinetic-red transition-colors">Do I get 100% full ownership of the source code?</h3>
                    <span class="faq-icon text-kinetic-red font-mono text-[24px] font-bold transition-transform duration-300">+</span>
                </div>
                <div class="faq-answer hidden mt-4 pt-4 border-t border-white/10 text-white/50 text-[14px] leading-relaxed font-display">
                    Yes, absolutely. Upon final invoice settlement, you receive 100% full intellectual property ownership, full access to Git repositories, hosting environments, and complete design assets. Zero recurring licensing fees.
                </div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="faq-item bg-[#0c0c0c] border border-white/10 rounded-2xl p-6 md:p-8 cursor-pointer transition-all hover:border-kinetic-red/40 group">
                <div class="flex justify-between items-center gap-4" onclick="toggleFaq(this)">
                    <h3 class="font-display font-bold text-white text-[18px] md:text-[20px] group-hover:text-kinetic-red transition-colors">Why choose custom engineering over pre-built website templates?</h3>
                    <span class="faq-icon text-kinetic-red font-mono text-[24px] font-bold transition-transform duration-300">+</span>
                </div>
                <div class="faq-answer hidden mt-4 pt-4 border-t border-white/10 text-white/50 text-[14px] leading-relaxed font-display">
                    Custom development eliminates third-party plugin debt, guarantees sub-2.5s LCP page speeds out of the box, scales smoothly without performance degradation, and protects your platform with SOC2-level security architecture.
                </div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="faq-item bg-[#0c0c0c] border border-white/10 rounded-2xl p-6 md:p-8 cursor-pointer transition-all hover:border-kinetic-red/40 group">
                <div class="flex justify-between items-center gap-4" onclick="toggleFaq(this)">
                    <h3 class="font-display font-bold text-white text-[18px] md:text-[20px] group-hover:text-kinetic-red transition-colors">How do you handle post-launch maintenance and security updates?</h3>
                    <span class="faq-icon text-kinetic-red font-mono text-[24px] font-bold transition-transform duration-300">+</span>
                </div>
                <div class="faq-answer hidden mt-4 pt-4 border-t border-white/10 text-white/50 text-[14px] leading-relaxed font-display">
                    We provide retainer-based monthly SLAs that include 99.9% uptime monitoring, continuous security patches, framework updates, conversion rate optimization experiments, and dedicated developer support.
                </div>
            </div>

            <!-- FAQ Item 5 -->
            <div class="faq-item bg-[#0c0c0c] border border-white/10 rounded-2xl p-6 md:p-8 cursor-pointer transition-all hover:border-kinetic-red/40 group">
                <div class="flex justify-between items-center gap-4" onclick="toggleFaq(this)">
                    <h3 class="font-display font-bold text-white text-[18px] md:text-[20px] group-hover:text-kinetic-red transition-colors">Can custom web applications integrate with our existing CRM/ERP systems?</h3>
                    <span class="faq-icon text-kinetic-red font-mono text-[24px] font-bold transition-transform duration-300">+</span>
                </div>
                <div class="faq-answer hidden mt-4 pt-4 border-t border-white/10 text-white/50 text-[14px] leading-relaxed font-display">
                    Yes. We specialize in API-first development and can seamlessly integrate custom endpoints with Salesforce, HubSpot, SAP, Stripe, Google Gemini AI, and legacy databases without data loss.
                </div>
            </div>

            <!-- FAQ Item 6 -->
            <div class="faq-item bg-[#0c0c0c] border border-white/10 rounded-2xl p-6 md:p-8 cursor-pointer transition-all hover:border-kinetic-red/40 group">
                <div class="flex justify-between items-center gap-4" onclick="toggleFaq(this)">
                    <h3 class="font-display font-bold text-white text-[18px] md:text-[20px] group-hover:text-kinetic-red transition-colors">What is your performance budget guarantee?</h3>
                    <span class="faq-icon text-kinetic-red font-mono text-[24px] font-bold transition-transform duration-300">+</span>
                </div>
                <div class="faq-answer hidden mt-4 pt-4 border-t border-white/10 text-white/50 text-[14px] leading-relaxed font-display">
                    We guarantee an average Lighthouse performance score of 90+, LCP under 2.5 seconds, INP under 200ms, and CLS under 0.1 on all mobile and desktop devices.
                </div>
            </div>

            <!-- FAQ Item 7 -->
            <div class="faq-item bg-[#0c0c0c] border border-white/10 rounded-2xl p-6 md:p-8 cursor-pointer transition-all hover:border-kinetic-red/40 group">
                <div class="flex justify-between items-center gap-4" onclick="toggleFaq(this)">
                    <h3 class="font-display font-bold text-white text-[18px] md:text-[20px] group-hover:text-kinetic-red transition-colors">How do we get started on a custom web development project?</h3>
                    <span class="faq-icon text-kinetic-red font-mono text-[24px] font-bold transition-transform duration-300">+</span>
                </div>
                <div class="faq-answer hidden mt-4 pt-4 border-t border-white/10 text-white/50 text-[14px] leading-relaxed font-display">
                    Simply click "Let's Talk" or fill out our contact form to schedule an initial discovery session with our engineering lead. We will review your goals, map a sitemap & technical spec, and deliver a fixed-price proposal.
                </div>
            </div>
        </div>
    </section>

    <script>
        function toggleFaq(header) {
            const answer = header.nextElementSibling;
            const icon = header.querySelector('.faq-icon');
            if (answer.classList.contains('hidden')) {
                answer.classList.remove('hidden');
                icon.textContent = '−';
                icon.style.transform = 'rotate(180deg)';
            } else {
                answer.classList.add('hidden');
                icon.textContent = '+';
                icon.style.transform = 'rotate(0deg)';
            }
        }
    </script>

<!-- Bottom CTA / Booking Section (exact match with Screenshot 3) -->
    <section class="py-32 px-6 bg-[#050505] relative overflow-hidden border-t border-white/5 min-h-[80vh] flex flex-col justify-center">
        <!-- Background elements -->
        <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.02)_1px,transparent_1px)]" style="background-size: 50px 50px; opacity: 0.3;"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[800px] h-[500px] bg-kinetic-red rounded-full filter blur-[200px] opacity-15 pointer-events-none"></div>
        
        <!-- Top corners info -->
        <div class="absolute top-10 w-full left-0 px-10 flex justify-between items-center text-[10px] font-mono tracking-[0.2em] uppercase font-bold text-on-secondary-container z-20">
            <div class="flex items-center gap-3">
                <span class="w-1.5 h-1.5 bg-kinetic-red rounded-sm"></span>
                <span>ACCEPTING CLIENTS • 2026</span>
            </div>
            <div>
                LAHORE, PAKISTAN
            </div>
        </div>

        <div class="max-w-[1400px] w-full mx-auto relative z-10 flex flex-col mt-20">
            <h2 id="banner-glitch" class="font-display font-black text-[60px] md:text-[100px] lg:text-[160px] text-white leading-[0.85] uppercase tracking-tighter text-left w-full glitch-text" data-text="READY TO AUTOMATE THE IMPOSSIBLE?">
                READY TO<br/>
                AUTOMATE<br/>
                <span class="text-kinetic-red drop-shadow-[0_0_30px_rgba(232,40,43,0.6)]">THE IMPOSSIBLE?</span>
            </h2>
        </div>
    </section>

    

    <!-- New Massive Grid Footer -->
    <footer id="footer" class="bg-[#050505] relative z-10 border-t border-white/10">
        <!-- Top Info Row -->
        <div class="grid grid-cols-1 md:grid-cols-3 border-b border-white/10">
            <!-- HQ -->
            <div class="p-8 md:p-12 border-b md:border-b-0 md:border-r border-white/10 flex flex-col items-start justify-center">
                <div class="flex items-center gap-3 mb-4">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#E8282B" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    <span class="font-mono text-[10px] text-white/50 tracking-[0.2em] uppercase font-bold">HQ</span>
                </div>
                <p class="font-display text-white text-[16px] leading-relaxed font-medium">
                    Lahore, Pakistan
                </p>
            </div>
            
            <!-- CALL -->
            <div class="p-8 md:p-12 border-b md:border-b-0 md:border-r border-white/10 flex flex-col items-start justify-center">
                <div class="flex items-center gap-3 mb-4">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#E8282B" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                    <span class="font-mono text-[10px] text-white/50 tracking-[0.2em] uppercase font-bold">CALL</span>
                </div>
                <p class="font-display text-white text-[16px] leading-relaxed font-bold">
                    +92 300 000
                </p>
            </div>

            <!-- EMAIL -->
            <div class="p-8 md:p-12 flex flex-col items-start justify-center">
                <div class="flex items-center gap-3 mb-4">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#E8282B" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                    <span class="font-mono text-[10px] text-white/50 tracking-[0.2em] uppercase font-bold">EMAIL</span>
                </div>
                <p class="font-display text-white text-[16px] leading-relaxed font-medium">
                    info@elevix.com
                </p>
            </div>
        </div>

        <!-- Services Header -->
        <div class="px-8 md:px-12 py-6 border-b border-white/10 flex justify-between items-center bg-[#080808]">
            <span class="font-mono text-[10px] text-white/40 tracking-[0.3em] uppercase font-bold">SERVICES / 6 PILLARS / 36 CAPABILITIES</span>
            <a href="#" class="font-mono text-[10px] text-white hover:text-kinetic-red transition-colors tracking-[0.2em] uppercase font-bold flex items-center gap-2">VIEW ALL ↗</a>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 border-b border-white/10">
            <!-- 01 -->
            <div class="p-8 md:p-12 border-b md:border-b-0 md:border-r border-white/10 group hover:border-kinetic-red/50 hover:bg-[#080808] hover:shadow-[0_0_40px_rgba(232,40,43,0.15)] transition-all duration-700 relative h-full flex flex-col overflow-hidden hover:-translate-y-2 cursor-pointer" onclick="window.location.href='/web-development/'">
                <div class="absolute inset-0 bg-gradient-to-br from-kinetic-red/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-kinetic-red/20 blur-[50px] opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-10 font-mono text-[10px] text-white/30 tracking-[0.2em] font-bold relative z-10">
                    <span>01 / 06</span>
                    <span class="group-hover:text-kinetic-red group-hover:translate-x-1 group-hover:-translate-y-1 transform transition-all duration-300">↗</span>
                </div>
                <h3 class="font-display text-[22px] font-bold text-white mb-10 uppercase tracking-wide relative z-10 group-hover:text-kinetic-red transition-colors duration-500 group-hover:drop-shadow-[0_0_10px_rgba(232,40,43,0.8)]">WEB DEVELOPMENT</h3>
                <ul class="space-y-5 font-mono text-[11px] text-white/50 tracking-[0.1em] uppercase mt-auto relative z-10">
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> NEXT.JS DEVELOPMENT</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> WORDPRESS WEBSITES</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> E-COMMERCE WEBSITES</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> LANDING PAGES</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> MAINTENANCE & SUPPORT</li>
                </ul>
            </div>
            
            <!-- 02 -->
            <div class="p-8 md:p-12 border-b md:border-b-0 md:border-r border-white/10 group hover:border-kinetic-red/50 hover:bg-[#080808] hover:shadow-[0_0_40px_rgba(232,40,43,0.15)] transition-all duration-700 relative h-full flex flex-col overflow-hidden hover:-translate-y-2 cursor-pointer" onclick="window.location.href='/app-development/'">
                <div class="absolute inset-0 bg-gradient-to-br from-kinetic-red/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-kinetic-red/20 blur-[50px] opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-10 font-mono text-[10px] text-white/30 tracking-[0.2em] font-bold relative z-10">
                    <span>02 / 06</span>
                    <span class="group-hover:text-kinetic-red group-hover:translate-x-1 group-hover:-translate-y-1 transform transition-all duration-300">↗</span>
                </div>
                <h3 class="font-display text-[22px] font-bold text-white mb-10 uppercase tracking-wide relative z-10 group-hover:text-kinetic-red transition-colors duration-500 group-hover:drop-shadow-[0_0_10px_rgba(232,40,43,0.8)]">APP DEVELOPMENT</h3>
                <ul class="space-y-5 font-mono text-[11px] text-white/50 tracking-[0.1em] uppercase mt-auto relative z-10">
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> NATIVE IOS & ANDROID</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> REACT NATIVE APPS</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> FLUTTER DEVELOPMENT</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> UI/UX APP DESIGN</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> SCALABLE ARCHITECTURE</li>
                </ul>
            </div>

            <!-- 03 -->
            <div class="p-8 md:p-12 border-b md:border-b-0 border-white/10 md:border-transparent group hover:border-kinetic-red/50 hover:bg-[#080808] hover:shadow-[0_0_40px_rgba(232,40,43,0.15)] transition-all duration-700 relative h-full flex flex-col overflow-hidden hover:-translate-y-2 cursor-pointer" onclick="window.location.href='/ai-automation/'">
                <div class="absolute inset-0 bg-gradient-to-br from-kinetic-red/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-kinetic-red/20 blur-[50px] opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-10 font-mono text-[10px] text-white/30 tracking-[0.2em] font-bold relative z-10">
                    <span>03 / 06</span>
                    <span class="group-hover:text-kinetic-red group-hover:translate-x-1 group-hover:-translate-y-1 transform transition-all duration-300">↗</span>
                </div>
                <h3 class="font-display text-[22px] font-bold text-white mb-10 uppercase tracking-wide relative z-10 group-hover:text-kinetic-red transition-colors duration-500 group-hover:drop-shadow-[0_0_10px_rgba(232,40,43,0.8)]">AI AUTOMATION</h3>
                <ul class="space-y-5 font-mono text-[11px] text-white/50 tracking-[0.1em] uppercase mt-auto relative z-10">
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> AI VOICE AGENTS</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> WHATSAPP AUTOMATION</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> AI WEBSITE CHATBOTS</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> CRM & LEAD AUTOMATION</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> CUSTOM N8N WORKFLOWS</li>
                </ul>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 border-b border-white/10">
            <!-- 04 -->
            <div class="p-8 md:p-12 border-b md:border-b-0 md:border-r border-white/10 group hover:border-kinetic-red/50 hover:bg-[#080808] hover:shadow-[0_0_40px_rgba(232,40,43,0.15)] transition-all duration-700 relative h-full flex flex-col overflow-hidden hover:-translate-y-2 cursor-pointer" onclick="window.location.href='/design-creative/'">
                <div class="absolute inset-0 bg-gradient-to-br from-kinetic-red/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-kinetic-red/20 blur-[50px] opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-10 font-mono text-[10px] text-white/30 tracking-[0.2em] font-bold relative z-10">
                    <span>04 / 06</span>
                    <span class="group-hover:text-kinetic-red group-hover:translate-x-1 group-hover:-translate-y-1 transform transition-all duration-300">↗</span>
                </div>
                <h3 class="font-display text-[22px] font-bold text-white mb-10 uppercase tracking-wide relative z-10 group-hover:text-kinetic-red transition-colors duration-500 group-hover:drop-shadow-[0_0_10px_rgba(232,40,43,0.8)]">DESIGN & CREATIVES</h3>
                <ul class="space-y-5 font-mono text-[11px] text-white/50 tracking-[0.1em] uppercase mt-auto relative z-10">
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> BRANDING & IDENTITY</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> GRAPHIC DESIGN</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> MOTION GRAPHICS</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> AI VIDEO PRODUCTION</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> PRINT & PACKAGING</li>
                </ul>
            </div>
            
            <!-- 05 -->
            <div class="p-8 md:p-12 border-b md:border-b-0 md:border-r border-white/10 group hover:border-kinetic-red/50 hover:bg-[#080808] hover:shadow-[0_0_40px_rgba(232,40,43,0.15)] transition-all duration-700 relative h-full flex flex-col overflow-hidden hover:-translate-y-2 cursor-pointer" onclick="window.location.href='/seo-services/'">
                <div class="absolute inset-0 bg-gradient-to-br from-kinetic-red/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-kinetic-red/20 blur-[50px] opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-10 font-mono text-[10px] text-white/30 tracking-[0.2em] font-bold relative z-10">
                    <span>05 / 06</span>
                    <span class="group-hover:text-kinetic-red group-hover:translate-x-1 group-hover:-translate-y-1 transform transition-all duration-300">↗</span>
                </div>
                <h3 class="font-display text-[22px] font-bold text-white mb-10 uppercase tracking-wide relative z-10 group-hover:text-kinetic-red transition-colors duration-500 group-hover:drop-shadow-[0_0_10px_rgba(232,40,43,0.8)]">SEO SERVICES</h3>
                <ul class="space-y-5 font-mono text-[11px] text-white/50 tracking-[0.1em] uppercase mt-auto relative z-10">
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> SEO STRATEGY & ROADMAP</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> SEO AUDIT & GROWTH PLAN</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> LOCAL SEO</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> TECHNICAL SEO</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> AI SEARCH OPTIMIZATION</li>
                </ul>
            </div>

            <!-- 06 -->
            <div class="p-8 md:p-12 border-b md:border-b-0 border-white/10 md:border-transparent group hover:border-kinetic-red/50 hover:bg-[#080808] hover:shadow-[0_0_40px_rgba(232,40,43,0.15)] transition-all duration-700 relative h-full flex flex-col overflow-hidden hover:-translate-y-2 cursor-pointer" onclick="window.location.href='/digital-marketing/'">
                <div class="absolute inset-0 bg-gradient-to-br from-kinetic-red/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-kinetic-red/20 blur-[50px] opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-10 font-mono text-[10px] text-white/30 tracking-[0.2em] font-bold relative z-10">
                    <span>06 / 06</span>
                    <span class="group-hover:text-kinetic-red group-hover:translate-x-1 group-hover:-translate-y-1 transform transition-all duration-300">↗</span>
                </div>
                <h3 class="font-display text-[22px] font-bold text-white mb-10 uppercase tracking-wide relative z-10 group-hover:text-kinetic-red transition-colors duration-500 group-hover:drop-shadow-[0_0_10px_rgba(232,40,43,0.8)]">DIGITAL MARKETING</h3>
                <ul class="space-y-5 font-mono text-[11px] text-white/50 tracking-[0.1em] uppercase mt-auto relative z-10">
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> PERFORMANCE MARKETING</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> SOCIAL MEDIA MANAGEMENT</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> EMAIL MARKETING</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> CONVERSION RATE OPTIMIZATION</li>
                    <li class="flex items-center gap-4 hover:text-white transition-colors cursor-pointer"><span class="w-4 h-[1px] bg-white/20 group-hover:bg-kinetic-red/50 transition-colors"></span> MARKETING FUNNELS</li>
                </ul>
            </div>
        </div>

        <!-- Bottom Links -->
        <div class="grid grid-cols-1 md:grid-cols-3">
            <!-- COMPANY -->
            <div class="p-8 md:p-12 border-b md:border-b-0 md:border-r border-white/10 flex flex-col">
                <span class="font-mono text-[10px] text-white/40 tracking-[0.2em] font-bold uppercase mb-10 block">COMPANY</span>
                <div class="grid grid-cols-2 gap-y-8 mt-auto">
                    <a href="#" class="font-display text-[14px] font-bold text-white hover:text-kinetic-red transition-colors uppercase">OUR STORY</a>
                    <a href="#" class="font-display text-[14px] font-bold text-white hover:text-kinetic-red transition-colors uppercase">CASE STUDIES</a>
                    <a href="/careers/" class="font-display text-[14px] font-bold text-white hover:text-kinetic-red transition-colors uppercase">CAREERS</a>
                    <a href="#" class="font-display text-[14px] font-bold text-white hover:text-kinetic-red transition-colors uppercase">CONTACT</a>
                    <a href="#" class="font-display text-[14px] font-bold text-white hover:text-kinetic-red transition-colors uppercase">BLOGS</a>
                </div>
            </div>

            <!-- LEGAL -->
            <div class="p-8 md:p-12 border-b md:border-b-0 md:border-r border-white/10 flex flex-col">
                <span class="font-mono text-[10px] text-white/40 tracking-[0.2em] font-bold uppercase mb-10 block">LEGAL</span>
                <div class="flex flex-col gap-y-8 mt-auto">
                    <a href="#" class="font-display text-[14px] font-bold text-white hover:text-kinetic-red transition-colors uppercase">PRIVACY POLICY</a>
                    <a href="#" class="font-display text-[14px] font-bold text-white hover:text-kinetic-red transition-colors uppercase">TERMS OF SERVICE</a>
                </div>
            </div>

            <!-- SOCIAL -->
            <div class="p-8 md:p-12 flex flex-col">
                <span class="font-mono text-[10px] text-white/40 tracking-[0.2em] font-bold uppercase mb-10 block">SOCIAL</span>
                <div class="flex flex-wrap gap-4 mt-auto">
                    <a href="#" class="w-10 h-10 flex items-center justify-center border border-white/10 rounded hover:border-kinetic-red hover:bg-kinetic-red hover:text-white transition-all text-white/60 font-bold uppercase text-[12px]">f</a>
                    <a href="#" class="w-10 h-10 flex items-center justify-center border border-white/10 rounded hover:border-kinetic-red hover:bg-kinetic-red hover:text-white transition-all text-white/60 font-bold uppercase text-[12px]">in</a>
                    <a href="#" class="w-10 h-10 flex items-center justify-center border border-white/10 rounded hover:border-kinetic-red hover:bg-kinetic-red hover:text-white transition-all text-white/60 font-bold uppercase text-[12px]">yt</a>
                    <a href="#" class="w-10 h-10 flex items-center justify-center border border-white/10 rounded hover:border-kinetic-red hover:bg-kinetic-red hover:text-white transition-all text-white/60 font-bold uppercase text-[12px]">x</a>
                    <a href="#" class="w-10 h-10 flex items-center justify-center border border-white/10 rounded hover:border-kinetic-red hover:bg-kinetic-red hover:text-white transition-all text-white/60 font-bold uppercase text-[12px]">be</a>
                </div>
            </div>
        </div>

        <!-- 6D Scanline Massive Footer Logotype -->
        <div class="w-full relative overflow-hidden bg-black flex flex-col items-center justify-center pt-24 pb-12">
            <!-- 6D Grid & Scanline Background -->
            <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.04)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.04)_1px,transparent_1px)]" style="background-size: 50px 50px;"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-kinetic-red/10 to-transparent h-[100%] animate-[scan_4s_linear_infinite] pointer-events-none"></div>
            
            <!-- Massive Text -->
            <h1 class="relative z-10 w-full text-center px-4 font-display font-black leading-[0.8] tracking-tighter text-transparent opacity-90 transition-all duration-700 hover:opacity-100 hover:scale-105" style="-webkit-text-stroke: 2px rgba(255,255,255,0.9); font-size: clamp(4rem, 15vw, 15vw); background: linear-gradient(180deg, #ffffff 0%, #333333 100%); -webkit-background-clip: text;">
                ELEVIX<br/>DIGITAL
            </h1>
        </div>
    </footer>

    <!-- Custom Scripts -->
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/services.js"></script>
    <!-- Floating Chat Button -->
    <div class="fixed bottom-6 right-6 w-14 h-14 bg-kinetic-red rounded-full flex items-center justify-center cursor-pointer z-[100] shadow-[0_0_20px_rgba(232,40,43,0.4)] hover:scale-110 transition-transform">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
        </svg>
    </div>
</body>
</html>

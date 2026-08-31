gsap.registerPlugin(ScrollTrigger, TextPlugin);

// 1. Magnetic buttons and pill links
document.querySelectorAll('button, a[class*="rounded-full"]').forEach(btn => {
    btn.addEventListener('mousemove', e => {
        const rect = btn.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width / 2;
        const y = e.clientY - rect.top - rect.height / 2;
        gsap.to(btn, { x: x * 0.2, y: y * 0.2, duration: 0.3, ease: 'power2.out' });
    });
    btn.addEventListener('mouseleave', () => {
        gsap.to(btn, { x: 0, y: 0, duration: 0.5, ease: 'elastic.out(1, 0.5)' });
    });
});

// 2. MASTER 5D CARD INTERACTIVE TILT & LIGHTING ENGINE
// Targets all capability cards, service cards, deploy cards, and feature cards across all pages
document.addEventListener('DOMContentLoaded', () => {
    const targetCards = document.querySelectorAll('.gs-service-card, .deploy-card, .capability-5d-card, .why-card, .process-step-card, [class*="group cursor-pointer"]');
    
    targetCards.forEach(card => {
        // Ensure card has 3D perspective transition styles
        card.style.transition = 'transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.4s ease, border-color 0.4s ease';
        card.style.transformStyle = 'preserve-3d';
        
        card.addEventListener('mousemove', e => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            // Calculate 3D tilt angles (max 8 degrees for clean 5D feel)
            const rotateX = ((y - centerY) / centerY) * -8;
            const rotateY = ((x - centerX) / centerX) * 8;
            
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(10px) scale3d(1.02, 1.02, 1.02)`;
            card.style.boxShadow = `0 20px 40px -10px rgba(232, 40, 43, 0.22), 0 0 25px rgba(232, 40, 43, 0.12)`;
            card.style.borderColor = 'rgba(232, 40, 43, 0.45)';
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateZ(0px) scale3d(1, 1, 1)';
            card.style.boxShadow = '';
            card.style.borderColor = '';
        });
    });

    // 3. GSAP ScrollTrigger 5D Entrance Animations
    if (window.gsap && window.ScrollTrigger) {
        gsap.utils.toArray('.gs-service-card, .deploy-card, .capability-5d-card, .why-card').forEach((card, index) => {
            gsap.from(card, {
                scrollTrigger: {
                    trigger: card,
                    start: 'top 88%',
                    toggleActions: 'play none none reverse'
                },
                opacity: 0,
                y: 40,
                rotateX: 10,
                duration: 0.8,
                delay: (index % 3) * 0.1,
                ease: 'power3.out'
            });
        });
    }
});

// 4. Scroll trigger class for navbar
ScrollTrigger.create({
    start: 'top -80',
    end: 99999,
    toggleClass: { className: 'scrolled', targets: 'nav' }
});

// 5. Pre-footer glitch banner effect
const bannerEl = document.getElementById('banner-glitch');
if (bannerEl) {
    bannerEl.style.opacity = '1';
    ScrollTrigger.create({
        trigger: bannerEl,
        start: 'top 85%',
        once: true,
        onEnter: () => {
            bannerEl.classList.add('glitching');
            setTimeout(() => bannerEl.classList.remove('glitching'), 1200);
        }
    });
}

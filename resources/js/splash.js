import { gsap } from 'gsap';

document.addEventListener('DOMContentLoaded', () => {
    const splash = document.getElementById('splash-overlay');
    const logo = document.getElementById('splash-logo');

    if (!splash || !logo) return;

    // Check if session has splash shown
    if (sessionStorage.getItem('eventra_splash_shown')) {
        splash.style.display = 'none';
        return;
    }

    const tl = gsap.timeline({
        onComplete: () => {
            splash.style.display = 'none';
            sessionStorage.setItem('eventra_splash_shown', 'true');
        }
    });

    tl.to(logo, {
        duration: 1,
        scale: 1.2,
        opacity: 1,
        ease: 'back.out(1.7)',
    })
    .to(logo, {
        duration: 0.8,
        y: -20,
        opacity: 0,
        ease: 'power4.inOut',
    }, '+=0.5')
    .to(splash, {
        duration: 0.8,
        opacity: 0,
        ease: 'power2.inOut',
    }, '-=0.4');
});

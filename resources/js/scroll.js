import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initScrollAnimations() {
    ScrollTrigger.getAll().forEach((st) => st.kill());

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) return;

    const cinematicRing = document.getElementById('cinematic-neon-ring');
    const cinematicSection = document.getElementById('cinematic-scroll-section');

    if (cinematicRing && cinematicSection) {
        gsap.to(cinematicRing, {
            rotation: 180,
            scale: 1.18,
            ease: 'none',
            scrollTrigger: {
                trigger: cinematicSection,
                start: 'top bottom',
                end: 'bottom top',
                scrub: true,
            },
        });
    }

    gsap.utils.toArray('.gsap-slide-left').forEach((el) => {
        gsap.from(el, {
            x: -55,
            opacity: 0,
            duration: 0.75,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 84%',
                once: true,
            },
        });
    });

    gsap.utils.toArray('.gsap-slide-right').forEach((el) => {
        gsap.from(el, {
            x: 55,
            opacity: 0,
            duration: 0.75,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 84%',
                once: true,
            },
        });
    });
}

export function destroyScrollAnimations() {
    ScrollTrigger.getAll().forEach((st) => st.kill());
}

import * as Turbo from '@hotwired/turbo';
import Alpine from 'alpinejs';
import { initAudioController } from './audio-player';
import { initThreeHero, destroyThreeHero } from './three-hero';
import { initScrollAnimations, destroyScrollAnimations } from './scroll';

window.Turbo = Turbo;
window.Alpine = Alpine;

// Global Theme Manager (Dark / Light)
function applyTheme(theme) {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const isDark = theme === 'dark' || (theme !== 'light' && prefersDark);
    document.documentElement.classList.toggle('dark', isDark);
}

window.toggleAlterEgoTheme = function () {
    const currentlyDark = document.documentElement.classList.contains('dark');
    const next = currentlyDark ? 'light' : 'dark';
    localStorage.setItem('alterego_theme', next);
    applyTheme(next);
};

// Initialize Alpine once
Alpine.start();

document.addEventListener('turbo:before-cache', () => {
    destroyThreeHero();
    destroyScrollAnimations();
});

document.addEventListener('turbo:load', () => {
    const savedTheme = localStorage.getItem('alterego_theme') || 'system';
    applyTheme(savedTheme);
    initAudioController();
    initThreeHero();
    initScrollAnimations();
});

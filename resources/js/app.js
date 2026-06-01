import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

import anime from "animejs";

window.addEventListener("load", () => {
    anime({
        targets: ".dashboard-card",
        translateY: [20, 0],
        opacity: [0, 1],
        delay: anime.stagger(80),
        duration: 600,
        easing: "easeOutQuad",
    });
});

import { createIcons, icons } from 'lucide';

createIcons({ icons });

const counters = document.querySelectorAll('.counter');

counters.forEach(counter => {

    const target = Number(counter.dataset.target);

    let current = 0;

    const increment = target / 80;

    const updateCounter = () => {

        current += increment;

        if (current < target) {

            counter.innerText =
                new Intl.NumberFormat('id-ID').format(Math.floor(current));

            requestAnimationFrame(updateCounter);

        } else {

            counter.innerText =
                new Intl.NumberFormat('id-ID').format(target);

        }

    };

    updateCounter();

});

anime({
    targets: '.food-card',
    translateY: [40, 0],
    opacity: [0, 1],
    delay: anime.stagger(120),
    duration: 1000,
    easing: 'easeOutExpo'
});
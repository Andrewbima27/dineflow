import "./bootstrap";

import Alpine from "alpinejs";
import Lenis from "lenis";
import { autoAnimate } from "@formkit/auto-animate";

window.Alpine = Alpine;

Alpine.start();

const lenis = new Lenis({
    duration: 1,
    smoothWheel: true,
    syncTouch: true,
    smoothTouch: false,
    gestureOrientation: "vertical",
    touchMultiplier: 1.2,
    wheelMultiplier: 0.9,
    lerp: 0.09,
});

function raf(time) {
    lenis.raf(time);
    requestAnimationFrame(raf);
}

requestAnimationFrame(raf);

import anime from "animejs";

const reduceMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
).matches;

window.initReveal = () => {
    if (reduceMotion) return;

    const elements = document.querySelectorAll(
        ".pre-reveal, .pre-reveal-left, .pre-reveal-right, .pre-scale",
    );

    if (!elements.length) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                const el = entry.target;

                if (el.classList.contains("pre-reveal")) {
                    anime({
                        targets: el,
                        opacity: [0, 1],
                        translateY: [24, 0],
                        easing: "easeOutQuart",
                        duration: 900,
                    });
                }

                if (el.classList.contains("pre-reveal-left")) {
                    anime({
                        targets: el,
                        opacity: [0, 1],
                        translateX: [-30, 0],
                        easing: "easeOutQuart",
                        duration: 700,
                    });
                }

                if (el.classList.contains("pre-reveal-right")) {
                    anime({
                        targets: el,
                        opacity: [0, 1],
                        translateX: [30, 0],
                        easing: "easeOutQuart",
                        duration: 700,
                    });
                }

                if (el.classList.contains("pre-scale")) {
                    anime({
                        targets: el,
                        opacity: [0, 1],
                        scale: [0.94, 1],
                        easing: "easeOutQuart",
                        duration: 700,
                    });
                }

                observer.unobserve(el);
            });
        },
        {
            threshold: 0.15,
        },
    );

    elements.forEach((el) => observer.observe(el));
};

window.initHero = () => {
    if (reduceMotion) return;
    const hero = document.querySelector("#home");

    if (!hero) return;

    const timeline = anime.timeline({
        easing: "easeOutExpo",
    });

    timeline

        .add({
            targets: ".hero-badge",

            opacity: [0, 1],

            translateY: [20, 0],

            duration: 500,
        })

        .add(
            {
                targets: ".hero-title",

                opacity: [0, 1],

                translateY: [30, 0],

                duration: 700,
            },
            "-=250",
        )

        .add(
            {
                targets: ".hero-desc",

                opacity: [0, 1],

                translateY: [20, 0],

                duration: 600,
            },
            "-=350",
        )

        .add(
            {
                targets: ".hero-buttons",

                opacity: [0, 1],

                translateY: [20, 0],

                duration: 600,
            },
            "-=350",
        )

        .add(
            {
                targets: ".hero-image",

                opacity: [0, 1],

                rotate: [1, 0],

                scale: [0.94, 1],

                duration: 900,
            },
            "-=500",
        );
};

import { createIcons, icons } from "lucide";

window.renderIcons = () => {
    createIcons({
        icons,
    });
};

window.initCounters = () => {
    const counters = document.querySelectorAll(".counter");

    if (!counters.length) return;

    counters.forEach((counter) => {
        const target = Number(counter.dataset.target);

        let current = 0;

        const increment = target / 80;

        const updateCounter = () => {
            current += increment;

            if (current < target) {
                counter.innerText = new Intl.NumberFormat("id-ID").format(
                    Math.floor(current),
                );

                requestAnimationFrame(updateCounter);
            } else {
                counter.innerText = new Intl.NumberFormat("id-ID").format(
                    target,
                );
            }
        };

        updateCounter();
    });
};

window.initProductGrid = () => {
    if (reduceMotion) return;

    const grid = document.querySelector(".products-grid");

    if (!grid) return;

    if (grid.dataset.animated) return;

    grid.dataset.animated = true;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                anime({
                    targets: grid.querySelectorAll(".food-card"),

                    opacity: [0, 1],

                    translateY: [24, 0],

                    easing: "easeOutQuart",

                    duration: 700,

                    delay: anime.stagger(90),
                });

                observer.disconnect();
            });
        },
        {
            threshold: 0.15,
        },
    );

    observer.observe(grid);
};

window.refreshUI = () => {
    window.renderIcons();
    window.initReveal();
    window.initProductGrid();
};

import Swal from "sweetalert2";

window.Swal = Swal;

import Swiper from "swiper/bundle";

import "swiper/css/bundle";

window.Swiper = Swiper;

document.addEventListener("DOMContentLoaded", () => {
    window.renderIcons();

    window.initCounters();

    requestAnimationFrame(() => {
        window.initHero();
        window.initReveal();
        window.initProductGrid();

        window.initSwiper?.();
    });

    window.initCartAjax?.();

    window.initWishlistAjax?.();

    const autoAnimateContainers = document.querySelectorAll(".auto-animate");

    if (autoAnimateContainers.length) {
        autoAnimateContainers.forEach((el) => {
            autoAnimate(el);
        });
    }

    document.querySelectorAll(".confirm-action").forEach((form) => {
        form.addEventListener("submit", function (e) {
            e.preventDefault();

            Swal.fire({
                title: "Continue this action?",
                text: "Please confirm before proceeding.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#2563eb",
                cancelButtonColor: "#ef4444",
                confirmButtonText: "Yes, continue",
                cancelButtonText: "Cancel",
                borderRadius: 24,
                background: "#fff",
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    document.querySelectorAll(".nav-scroll").forEach((link) => {
        link.addEventListener("click", (e) => {
            e.preventDefault();

            const target = document.querySelector(link.getAttribute("href"));

            if (!target) return;

            lenis.scrollTo(target);
        });
    });
});

function updateCartBadge(count) {
    const badge = document.getElementById("cart-count");

    if (badge) {
        badge.innerText = count;
    }
}

window.initCartAjax = () => {
    const csrf = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute("content");

    if (!csrf) return;

    async function sendRequest(form) {
        const formData = new FormData(form);

        const response = await fetch(form.action, {
            method: "POST",

            body: formData,

            headers: {
                "X-CSRF-TOKEN": csrf,
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
            },
        });

        return await response.json();
    }

    document.querySelectorAll(".increase-form").forEach((form) => {
        form.addEventListener("submit", async (e) => {
            e.preventDefault();

            const id = form.dataset.id;

            const btn = form.querySelector("button");

            btn.disabled = true;

            const data = await sendRequest(form);

            document.getElementById(`qty-${id}`).innerHTML = data.quantity;

            document.getElementById(`subtotal-${id}`).innerHTML =
                `Subtotal: Rp ${Number(data.subtotal).toLocaleString("id-ID")}`;

            document.getElementById("cart-total").innerHTML =
                `Rp ${Number(data.total).toLocaleString("id-ID")}`;

            updateCartBadge(data.cartCount);

            Swal.mixin({
                toast: true,

                position: "top-end",

                showConfirmButton: false,

                timer: 1200,
            }).fire({
                icon: "success",

                title: "Cart updated",
            });

            btn.disabled = false;
        });
    });

    document.querySelectorAll(".decrease-form").forEach((form) => {
        form.addEventListener("submit", async (e) => {
            e.preventDefault();

            const id = form.dataset.id;

            const btn = form.querySelector("button");

            btn.disabled = true;

            const data = await sendRequest(form);

            if (data.deleted) {
                const item = document.getElementById(`cart-item-${id}`);

                item.style.pointerEvents = "none";

                item.style.opacity = ".4";

                setTimeout(() => {
                    item.remove();
                }, 200);
            } else {
                document.getElementById(`qty-${id}`).innerHTML = data.quantity;

                document.getElementById(`subtotal-${id}`).innerHTML =
                    `Subtotal: Rp ${Number(data.subtotal).toLocaleString("id-ID")}`;
            }

            document.getElementById("cart-total").innerHTML =
                `Rp ${Number(data.total).toLocaleString("id-ID")}`;

            updateCartBadge(data.cartCount);

            Swal.mixin({
                toast: true,

                position: "top-end",

                showConfirmButton: false,

                timer: 1200,
            }).fire({
                icon: "success",

                title: "Cart updated",
            });

            btn.disabled = false;

            if (data.cart_empty) {
                setTimeout(() => {
                    location.reload();
                }, 350);
            }
        });
    });

    document.querySelectorAll(".remove-form").forEach((form) => {
        form.addEventListener("submit", async (e) => {
            e.preventDefault();

            const id = form.dataset.id;

            const result = await Swal.fire({
                title: "Remove this item?",

                text: "This action cannot be undone.",

                icon: "warning",

                showCancelButton: true,

                confirmButtonColor: "#2563eb",

                cancelButtonColor: "#ef4444",

                confirmButtonText: "Remove",
            });

            if (!result.isConfirmed) return;

            const btn = form.querySelector("button");

            btn.disabled = true;

            const data = await sendRequest(form);

            document.getElementById(`cart-item-${id}`)?.remove();

            document.getElementById("cart-total").innerHTML =
                `Rp ${Number(data.total).toLocaleString("id-ID")}`;

            updateCartBadge(data.cartCount);

            Swal.mixin({
                toast: true,

                position: "top-end",

                showConfirmButton: false,

                timer: 1200,
            }).fire({
                icon: "success",

                title: "Cart updated",
            });

            btn.disabled = false;

            if (data.cart_empty) {
                setTimeout(() => {
                    location.reload();
                }, 350);
            }
        });
    });
};

window.initWishlistAjax = () => {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    document.querySelectorAll(".wishlist-remove-form").forEach((form) => {
        form.onsubmit = async (e) => {
            e.preventDefault();

            const result = await Swal.fire({
                title: "Remove this item?",

                icon: "warning",

                showCancelButton: true,

                confirmButtonText: "Remove",
            });

            if (!result.isConfirmed) return;

            const response = await fetch(form.action, {
                method: "POST",

                headers: {
                    "X-CSRF-TOKEN": csrf,
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "application/json",
                },

                body: new FormData(form),
            });

            const json = await response.json();

            if (json.success) {
                document
                    .getElementById("wishlist-" + form.dataset.id)
                    ?.remove();

                if (!document.querySelector("#wishlist-grid > div")) {
                    location.reload();
                }

                Swal.fire({
                    toast: true,

                    position: "top-end",

                    icon: "success",

                    title: "Removed",

                    showConfirmButton: false,

                    timer: 1200,
                });
            }
        };
    });

    document.querySelectorAll(".wishlist-cart-form").forEach((form) => {
        form.onsubmit = async (e) => {
            e.preventDefault();

            const response = await fetch(form.action, {
                method: "POST",

                headers: {
                    "X-CSRF-TOKEN": csrf,
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "application/json",
                },

                body: new FormData(form),
            });

            const json = await response.json();

            const badge = document.querySelector("#cart-count");

            if (badge) {
                badge.innerText = json.cartCount;
            }

            if (json.success) {
                Swal.fire({
                    toast: true,

                    position: "top-end",

                    icon: "success",

                    title: "Added to cart",

                    timer: 1200,

                    showConfirmButton: false,
                });
            }
        };
    });
};

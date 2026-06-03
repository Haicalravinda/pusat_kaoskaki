import './bootstrap';
import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

gsap.registerPlugin(ScrollTrigger);

// Function to handle page loading and initialization
function initApp() {
    // Kill ALL existing GSAP tweens and ScrollTrigger instances to prevent
    // stale inline styles from corrupting elements on SPA re-navigation.
    gsap.killTweensOf("*");
    ScrollTrigger.getAll().forEach(st => st.kill());

    // Force-clear any leftover inline styles from previous GSAP animations
    // on hero elements. This is the root fix for the "collapsed text" bug
    // that occurs when navigating away from Home and back.
    document.querySelectorAll('.reveal-text, .stagger-text, .reveal-up').forEach(el => {
        gsap.set(el, { clearProps: "all" });
    });

    const preloader = document.getElementById('preloader');
    const preloaderBar = document.querySelector('.preloader-bar');

    // Only show preloader animation if it's still visible (first visit or refresh)
    // The inline script in layout already hides it instantly for page-to-page navigation
    if (preloader && preloader.style.display !== 'none') {
        sessionStorage.setItem('preloader_shown', 'true');
        const tl = gsap.timeline();
        tl.to(preloaderBar, { width: "100%", duration: 0.8, ease: "power2.inOut" })
          .to(preloader, { 
              yPercent: -100, 
              duration: 0.8, 
              ease: "expo.inOut", 
              delay: 0.2,
              onComplete: () => {
                  preloader.style.display = 'none';
                  initMainAnimations();
              }
          });
    } else {
        initMainAnimations();
    }
}

// Livewire SPA Navigation Hook — runs on every page change
document.addEventListener('livewire:navigated', initApp);

// Standard DOMContentLoaded Hook — runs on initial full page load
document.addEventListener('DOMContentLoaded', () => {
    if (typeof window.Livewire === 'undefined') {
        initApp();
    }
});

function initMainAnimations() {
        // Hero Text Reveals — use fromTo() with clearProps to guarantee
        // correct start/end states regardless of previous animation residue.
        gsap.fromTo(".reveal-text", 
            { opacity: 0, y: 15 },
            { opacity: 1, y: 0, duration: 0.8, ease: "power3.out", clearProps: "all" }
        );
        gsap.fromTo(".stagger-text", 
            { opacity: 0, y: 60 },
            { opacity: 1, y: 0, duration: 1.2, ease: "power4.out", delay: 0.1, clearProps: "all" }
        );

        // Scroll Triggered Animations
        document.querySelectorAll('.reveal-up').forEach((el) => {
            gsap.fromTo(el, 
                { opacity: 0, y: 40 },
                {
                    scrollTrigger: {
                        trigger: el,
                        start: "top 90%",
                        toggleActions: "play none none none"
                    },
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    ease: "power3.out",
                    clearProps: "all"
                }
            );
        });

        // Product Cards Stagger Animation
        const productCards = document.querySelectorAll('.card-product');
        if (productCards.length) {
            gsap.fromTo(productCards, 
                { opacity: 0, y: 50 },
                {
                    scrollTrigger: {
                        trigger: productCards[0].parentElement,
                        start: "top 85%",
                    },
                    opacity: 1,
                    y: 0,
                    stagger: 0.12,
                    duration: 0.7,
                    ease: "power3.out",
                    clearProps: "all"
                }
            );
        }

        // Testimonial Cards Stagger
        const testimonialCards = document.querySelectorAll('.card-premium');
        if (testimonialCards.length) {
            gsap.fromTo(testimonialCards, 
                { opacity: 0, y: 40 },
                {
                    scrollTrigger: {
                        trigger: testimonialCards[0].parentElement,
                        start: "top 85%",
                    },
                    opacity: 1,
                    y: 0,
                    stagger: 0.15,
                    duration: 0.7,
                    ease: "power3.out",
                    clearProps: "all"
                }
            );
        }

        // Gallery Hover Parallax on Desktop
        if (window.innerWidth > 1024) {
            document.querySelectorAll('#gallery .group').forEach(card => {
                card.addEventListener('mouseenter', () => {
                    gsap.to(card.querySelector('img'), { 
                        scale: 1.05, 
                        duration: 0.8, 
                        ease: "power2.out" 
                    });
                });
                card.addEventListener('mouseleave', () => {
                    gsap.to(card.querySelector('img'), { 
                        scale: 1, 
                        duration: 0.8, 
                        ease: "power2.out" 
                    });
                });
            });
        }

        // Counter Animation for Stats
        document.querySelectorAll('[data-count]').forEach(el => {
            const target = parseInt(el.dataset.count);
            gsap.from(el, {
                scrollTrigger: { trigger: el, start: "top 85%" },
                textContent: 0,
                duration: 1.5,
                ease: "power2.out",
                snap: { textContent: 1 },
            });
        });

        // Smooth Scroll for Anchor Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    const offset = 80;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - offset;
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
    }

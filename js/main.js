// (() => {

//     // GSAP
//     gsap.from("#main-hero h2", {
//     y: 100,
//     opacity: 0,
//     duration: 1.2
// });

//     gsap.from("#main-nav li", {
//     opacity: 0,
//     y: -20,
//     stagger: 0.15
// });

//     gsap.utils.toArray(".project-card").forEach(card => {
//     gsap.from(card, {
//         scrollTrigger: card,
//         opacity: 0,
//         y: 100,
//         duration: 1
//     });
// });

//     gsap.from("#main-footer", {
//     scrollTrigger: "#main-footer",
//     opacity: 0,
//     y: 100
// });

//     window.addEventListener("mousemove", e => {

//     gsap.to(".cursor", {
//         x: e.clientX,
//         y: e.clientY,
//         duration: 0.15
//     });

// });


// })();
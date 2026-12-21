// Skip animations if the user has turned them off on their computer
const show_animations = !window.matchMedia("(prefers-reduced-motion: reduce)").matches;

// Got help from Claude
// Slide elements in from the right
function slide_in(selector) {
  if (!show_animations) return;

  gsap.from(selector, {
    x: 60,
    opacity: 0,
    duration: 0.2,
    ease: "power2.out",
    stagger: { amount: 0.3 },
  });
}

function animate_products() {
  // Don't animate while the user is typing in the search field
  if (document.activeElement.id === "search") return;

  slide_in("#product-list > *");
}

// Got help from Claude
// Pop the cart number when a product is added
function animate_cart_count() {
  if (!show_animations) return;

  gsap.from(".header-cart-count > span", {
    scale: 1.8,
    duration: 0.5,
    ease: "back.out(3)",
  });
}

// Animate when the catalogue is loaded
if (document.querySelector("#product-list")) {
  animate_products();
}

// Fade in the page content
if (show_animations && document.querySelector(".fade-up")) {
  gsap.from(".fade-up", {
    y: 20,
    opacity: 0,
    duration: 0.3,
    ease: "power2.out",
    clearProps: "transform",
  });
}

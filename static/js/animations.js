// Skip animations if the user has turned them off on their computer
const show_animations = !window.matchMedia("(prefers-reduced-motion: reduce)").matches;

// Got help from Claude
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

// Got help from Claude
// Slide in the new step and fade the colors in the progress bar
function animate_step(selector) {
  if (!show_animations) return;

  slide_in(selector + " ul + *");

  const step = document.querySelector(selector + " ul .font-medium").parentElement;
  const last_step = step.previousElementSibling.previousElementSibling; // skips the line between the steps

  // 0 is the number, 1 is the text
  for (const i of [0, 1]) {
    const active = get_colors(step.children[i]);
    const inactive = get_colors(last_step.children[i]);

    gsap.fromTo(step.children[i], inactive, { ...active, duration: 0.4, clearProps: "all" });
    gsap.fromTo(last_step.children[i], active, { ...inactive, duration: 0.4, clearProps: "all" });
  }
}

function get_colors(element) {
  const style = getComputedStyle(element);
  return { color: style.color, backgroundColor: style.backgroundColor };
}

function animate_products() {
  // Don't animate while the user is typing in the search field
  if (document.activeElement.id === "search") return;

  slide_in("#product-list > *");
}

function animate_cart_count() {
  if (!show_animations) return;

  gsap.from(".header-cart-count > span", {
    scale: 1.8,
    duration: 0.5,
    ease: "back.out(3)",
  });
}

// Got help from Claude
function slide_toggle(element, open) {
  if (!show_animations) {
    element.classList.toggle("hidden", !open);
    return;
  }

  if (open) {
    element.classList.remove("hidden");
    gsap.fromTo(element, { height: 0, opacity: 0 }, { height: "auto", opacity: 1, duration: 0.3, ease: "power2.out", overwrite: true });
  } else {
    gsap.to(element, {
      height: 0,
      opacity: 0,
      duration: 0.2,
      overwrite: true,
      onComplete: () => {
        element.classList.add("hidden");
        gsap.set(element, { clearProps: "all" });
      },
    });
  }
}

if (document.querySelector("#product-list")) {
  animate_products();
}

if (show_animations && document.querySelector(".fade-up")) {
  gsap.from(".fade-up", {
    y: 20,
    opacity: 0,
    duration: 0.3,
    ease: "power2.out",
    clearProps: "transform",
  });
}

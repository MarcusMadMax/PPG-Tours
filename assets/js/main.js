AOS.init();

// You can also pass an optional settings object
// below listed default settings
AOS.init({
  // Global settings:
  // disable: window.innerWidth < 1024, // accepts following values: 'phone', 'tablet', 'mobile', boolean, expression or function
  startEvent: "DOMContentLoaded", // name of the event dispatched on the document, that AOS should initialize on
  initClassName: "aos-init", // class applied after initialization
  animatedClassName: "aos-animate", // class applied on animation
  useClassNames: false, // if true, will add content of `data-aos` as classes on scroll
  disableMutationObserver: false, // disables automatic mutations' detections (advanced)
  debounceDelay: 50, // the delay on debounce used while resizing window (advanced)
  throttleDelay: 99, // the delay on throttle used while scrolling the page (advanced)

  // Settings that can be overridden on per-element basis, by `data-aos-*` attributes:
  offset: 520, // offset (in px) from the original trigger point
  delay: 50, // values from 0 to 3000, with step 50ms
  duration: 400, // values from 0 to 3000, with step 50ms
  easing: "ease", // default easing for AOS animations
  once: false, // whether animation should happen only once - while scrolling down
  mirror: false, // whether elements should animate out while scrolling past them
  anchorPlacement: "top-bottom", // defines which position of the element regarding to window should trigger the animation
});

const navBarLogo = document.querySelector(".logo a img");
const navBar = document.querySelector("nav");
const taxControlButtons = document.querySelector(
  ".taxonomy-control-container-buttons"
);

///////////////  Menu bar / Header Resizes on scroll  \\\\\\\\\\\\\\\\
// const header = document.querySelector("nav");

// window.addEventListener("scroll", () => {
//   const scrollPos = window.scrollY;
//   if (scrollPos > 10) {
//     header.classList.add("scrolled");
//   } else {
//     header.classList.remove("scrolled");
//   }
// });

///////////////  Menu bar / Highlight current menu item  \\\\\\\\\\\\\\\\
document.querySelectorAll(".nav-link").forEach((link) => {
  // console.log(link.href, window.location.href);
  if (link.href === window.location.href) {
    link.setAttribute("aria-current", "page");
  }
});

$(document).ready(function () {
  $(".carousel").carousel({
    interval: 5000,
  });
});

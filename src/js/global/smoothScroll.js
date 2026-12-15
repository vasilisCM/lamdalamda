import Lenis from "lenis";
import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

gsap.registerPlugin(ScrollTrigger);

// Smooth Scroll (Lenis)
const lenis = new Lenis({
  duration: 1.2,
  easing: (t) => (t === 1 ? 1 : 1 - Math.pow(1 - t, 5)), // https://easings.net
  orientation: "vertical",
  smoothWheel: true,
  touchMultiplier: 2,
});

// One clock for everything: Lenis runs on GSAP's ticker and tells ScrollTrigger
// about every scroll step, so the scroll animations never lag behind the page.
lenis.on("scroll", ScrollTrigger.update);
gsap.ticker.add((time) => lenis.raf(time * 1000));
gsap.ticker.lagSmoothing(0);

// Shared with the page bundles (they must not create a second Lenis)
window.lenis = lenis;

export default lenis;

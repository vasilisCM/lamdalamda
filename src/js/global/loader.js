import lenis from "./smoothScroll.js";
import gsap from "gsap";
import imagesLoaded from "imagesloaded";

const loader = (bodySelector, loaderSelector) => {
  const body = document.querySelector(bodySelector);
  const loaderElement = document.querySelector(loaderSelector);

  const imgLoad = imagesLoaded(body);

  lenis.isStopped = true;

  const pageRevealTl = gsap.timeline({
    paused: true,
    onComplete: () => {
      lenis.isStopped = false;
      document.dispatchEvent(new CustomEvent("loaderDone"));
    },
  });

  pageRevealTl
    .to(loaderElement, {
      opacity: 0,
      duration: 0.5,
    })
    .set(loaderElement, {
      display: "none",
    });

  let isRevealed = false;

  function revealPage() {
    if (isRevealed) return;
    isRevealed = true;
    pageRevealTl.play();
  }

  // Fires whether images succeed or fail
  imgLoad.on("always", revealPage);

  // Safety fallback
  setTimeout(revealPage, 4000);
};

export default loader;

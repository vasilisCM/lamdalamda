import lenis from "./smoothScroll";
import gsap from "gsap";

function loaderPercentage(speedFactor = 50) {
  const counter = document.querySelector(".loader__percentage");

  // Custom Preloader Class
  class CustomPreloader extends EventTarget {
    constructor(mediaArray) {
      super();
      this.mediaArray = mediaArray;
      this.totalImages = mediaArray.length;
      this.progress = 0;
      this.loadedCount = 0;
      this.imagesLoaded = {};

      // Call the method as soon as the instance is initialized
      this.startLoading();
      lenis.isStopped = true;
    }

    // Broadcast an "done" event each time all images are loaded
    success() {
      this.dispatchEvent(new Event("done"));
      // Broadcast an event to trigger other functions (if needed)
      document.dispatchEvent(new Event("loaderDone"));
    }

    // Handle the loading of each image
    loadImages(image) {
      this.loadedCount++;
      this.imagesLoaded[image] = true;

      let targetProgress = this.loadedCount / this.totalImages;
      let currentProgress = this.progress;

      // Set speed from 1 (slowest) to 100 (fastest)
      let internalSpeed = speedFactor / 10000; // Convert to a suitable decimal

      const animateProgress = () => {
        currentProgress += internalSpeed; // Apply converted speed
        this.progress = Math.min(currentProgress, targetProgress); // Prevent overshooting

        // Dispatch the progress event
        this.dispatchEvent(
          new CustomEvent("progress", { detail: this.progress })
        );

        // Continue animation until reaching the target
        if (this.progress < targetProgress) {
          requestAnimationFrame(animateProgress);
        } else if (this.progress === 1) {
          this.success(); // Call success when fully loaded
        }
      };

      // Start animation
      animateProgress();
    }

    // Initialize function
    startLoading() {
      this.mediaArray.forEach((media) => {
        if (media.tagName === "IMG") {
          // Handle images
          const img = new Image(); // new Image() simulates loading the image and track its onload event before it is displayed.
          img.src = media.src;
          img.onload = () => this.loadImages(media.src);
          img.onerror = () => this.loadImages(media.src);
        } else if (media.tagName === "VIDEO") {
          // Handle videos
          media.onloadeddata = () => this.loadImages(media.src); // <video> has built-in event listeners like onloadeddata.
          media.onerror = () => this.loadImages(media.src);
        }
      });
    }
  }

  // Get all images and videos from the document
  const media = [
    ...Array.from(document.querySelectorAll("img")), // Store <img> elements
    ...Array.from(document.querySelectorAll("video")), // Store <video> elements
  ];

  // Initialize Preloader
  const preloader = new CustomPreloader(media);

  preloader.addEventListener("progress", (event) => {
    gsap.to(counter, {
      textContent: `${Math.floor(event.detail * 100)}%`,
      snap: { textContent: 1 },
    });
  });

  preloader.addEventListener("done", () => {
    gsap.to(".loader", {
      autoAlpha: 0,
      delay: 0.5,
      duration: 0.5,
      onComplete: () => {
        lenis.isStopped = false;
      },
    });
  });
}

export default loaderPercentage;

// Company page map (components/network-map.php)
// - Touch screens: a tap opens a point, a tap elsewhere (or on it again) closes it; one open at a time.
//   (Mouse: the hover state is pure CSS.)
// - When the map comes into view: the glow behind "Εργοστάσιο Αυλίδα" pulses until the first hover / tap on a point.

const networkMap = () => {
  const map = document.querySelector(".js-network-map");
  if (!map) return;

  const pins = [...map.querySelectorAll(".network-pin")];
  const canHover = window.matchMedia("(hover: hover)").matches;

  // Line path: up/down from the pin, then along the bottom of the name, as long as the name is wide
  const drawLines = () => {
    pins.forEach((pin) => {
      const svg = pin.querySelector(".network-pin__line");
      const text = pin.querySelector(".network-pin__label-text");
      if (!svg || !text) return;

      const w = Math.max(Math.ceil(text.offsetWidth), 1);
      const v = Math.max(pin.offsetWidth * 0.4127, 4); // vertical part: 11.5px for a 28px pin
      const up = pin.className.includes("--up-");
      const right = pin.className.includes("-right");
      const x = right ? 0.5 : w - 0.5; // the vertical part sits on the pin centre
      const y0 = up ? v : 0; // start at the pin
      const y1 = up ? 0.5 : v - 0.5; // corner
      const x1 = right ? w : 0; // end of the horizontal part

      svg.setAttribute("width", w);
      svg.setAttribute("height", v);
      svg.setAttribute("viewBox", `0 0 ${w} ${v}`);
      svg.querySelector("path").setAttribute("d", `M${x} ${y0}L${x} ${y1}L${x1} ${y1}`);
    });
  };

  drawLines();
  if ("ResizeObserver" in window) new ResizeObserver(drawLines).observe(map);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(drawLines);

  if (!canHover) {
    const closeAll = (except) => pins.forEach((pin) => pin !== except && pin.classList.remove("is-active"));

    pins.forEach((pin) => {
      pin.addEventListener("click", (event) => {
        event.stopPropagation();
        closeAll(pin);
        pin.classList.toggle("is-active");
      });
    });

    document.addEventListener("click", () => closeAll(null));
  }

  // Hint: the glow behind "Εργοστάσιο Αυλίδα" pulses from the moment the map comes into view
  // until the first hover / tap / focus on any point
  const hint = map.querySelector(".js-network-hint");
  if (!hint) return;

  let interacted = false;
  let observer = null;

  const stopHint = () => {
    interacted = true;
    hint.classList.remove("is-hint");
    if (observer) observer.disconnect();
    pins.forEach((pin) => {
      pin.removeEventListener("pointerenter", stopHint);
      pin.removeEventListener("focus", stopHint);
      pin.removeEventListener("click", stopHint);
    });
  };

  pins.forEach((pin) => {
    pin.addEventListener("pointerenter", stopHint);
    pin.addEventListener("focus", stopHint);
    pin.addEventListener("click", stopHint);
  });

  if (!("IntersectionObserver" in window)) return;
  observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting || interacted) return;
        observer.disconnect();
        hint.classList.add("is-hint");
      });
    },
    { threshold: 0.6 }
  );
  observer.observe(map);
};

export default networkMap;

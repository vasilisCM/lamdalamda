// Company page map (components/network-map.php)
// - Touch screens: a tap opens a point, a tap elsewhere (or on it again) closes it; one open at a time.
//   (Mouse: the hover state is pure CSS.)
// - When the map comes into view: one pulse behind "Εργοστάσιο Αυλίδα", once per page visit.

const networkMap = () => {
  const map = document.querySelector(".js-network-map");
  if (!map) return;

  const pins = [...map.querySelectorAll(".network-pin")];
  const canHover = window.matchMedia("(hover: hover)").matches;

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

  const hint = map.querySelector(".js-network-hint");
  if (!hint || !("IntersectionObserver" in window)) return;

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        observer.disconnect();
        hint.classList.add("is-hint");
        hint.addEventListener("animationend", () => hint.classList.remove("is-hint"), { once: true });
      });
    },
    { threshold: 0.6 }
  );
  observer.observe(map);
};

export default networkMap;

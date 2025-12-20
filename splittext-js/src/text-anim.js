document.addEventListener("DOMContentLoaded", () => {
  const title = document.querySelector(".animated-title");
  const deta = document.querySelector("hgroup");
  if (!title) return;

  const text = title.textContent.trim();
  title.textContent = "";

  [...text].forEach(letter => {
    const span = document.createElement("span");
    span.textContent = letter === " " ? "\u00A0" : letter;
    title.appendChild(span);
  });

  anime({
    targets: ".animated-title span",
    
    opacity: [0, 1],
    translateY: [30, 0],
    duration: 450,
    easing: "easeOutCubic",
    delay: anime.stagger(100)
  });

  anime({
    targets: ".hgroup",
    opacity: [0, 1],
    translateY: [30, 0],
    duration: 2000,
    easing: "easeOutCubic",
    delay: 1500
  });

});

const typedEl = document.querySelector("#text");
const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

if (typedEl && !reducedMotion) {
    const text = typedEl.dataset.text || typedEl.textContent;
    const interval = 40;
    let index = 0;

    typedEl.setAttribute("aria-label", text);
    typedEl.textContent = "";

    const timer = setInterval(() => {
        typedEl.textContent += text.charAt(index);
        index += 1;
        if (index >= text.length) clearInterval(timer);
    }, interval);
}

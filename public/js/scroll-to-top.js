const progressButton = document.getElementById("progress");

if (progressButton) {
    let ticking = false;

    const update = () => {
        const root = document.documentElement;
        const pos = root.scrollTop;
        const max = root.scrollHeight - root.clientHeight;
        const percent = max > 0 ? Math.round((pos * 100) / max) : 0;

        progressButton.style.display = pos > 100 ? "grid" : "none";
        progressButton.style.background = `conic-gradient(#CA8A04 ${percent}%, #d7d7d7 ${percent}%)`;
        ticking = false;
    };

    window.addEventListener("scroll", () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(update);
    }, { passive: true });

    progressButton.addEventListener("click", () => {
        window.scrollTo({ top: 0, behavior: "smooth" });
    });

    update();
}

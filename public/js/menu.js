const toggle = document.getElementById("menu-toggle");
const menu = document.getElementById("menu-mobile");

if (toggle && menu) {
    const setOpen = (open) => {
        menu.classList.toggle("hidden", !open);
        menu.classList.toggle("flex", open);
        toggle.setAttribute("aria-expanded", String(open));
        toggle.setAttribute("aria-label", open ? "Fechar menu" : "Abrir menu");
    };

    toggle.addEventListener("click", () => setOpen(toggle.getAttribute("aria-expanded") !== "true"));
    menu.querySelectorAll("a").forEach((link) => link.addEventListener("click", () => setOpen(false)));
    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") setOpen(false);
    });
}

const navLinks = document.querySelectorAll("[data-nav]");

if (navLinks.length && "IntersectionObserver" in window) {
    const byId = new Map();
    navLinks.forEach((link) => byId.set(link.dataset.nav, link));

    const spy = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            navLinks.forEach((link) => link.removeAttribute("aria-current"));
            const active = byId.get(entry.target.id);
            if (active) active.setAttribute("aria-current", "true");
        });
    }, { rootMargin: "-45% 0px -50% 0px" });

    byId.forEach((_, id) => {
        const section = document.getElementById(id);
        if (section) spy.observe(section);
    });
}

const animated = document.querySelectorAll(".animate");

if (!("IntersectionObserver" in window)) {
    animated.forEach((el) => el.classList.add("show"));
} else {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add("show");
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.12 });

    animated.forEach((el) => observer.observe(el));
}

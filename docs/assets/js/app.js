(function () {
  const STORAGE_KEY = "eventra-theme";
  const root = document.documentElement;
  const toggleBtns = Array.from(document.querySelectorAll("[data-theme-toggle], #theme-toggle"));

  function applyTheme(mode) {
    const isDark = mode === "dark";
    root.classList.toggle("dark", isDark);
    toggleBtns.forEach((btn) => {
      btn.textContent = isDark ? "LIGHT" : "DARK";
      btn.setAttribute("aria-pressed", String(isDark));
    });
  }

  let saved = null;
  try {
    saved = localStorage.getItem(STORAGE_KEY);
  } catch (e) {}
  const initial = saved || (window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light");
  applyTheme(initial);

  toggleBtns.forEach((btn) => {
    btn.addEventListener("click", function () {
      const next = root.classList.contains("dark") ? "light" : "dark";
      try {
        localStorage.setItem(STORAGE_KEY, next);
      } catch (e) {}
      applyTheme(next);
    });
  });

  // Active section scrollspy
  const links = Array.from(document.querySelectorAll(".sidebar-nav a"));
  const sections = links
    .map((a) => document.querySelector(a.getAttribute("href")))
    .filter(Boolean);

  if (sections.length > 0 && "IntersectionObserver" in window) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            links.forEach((l) => {
              l.classList.remove("active");
              l.removeAttribute("aria-current");
            });
            const match = links.find((l) => l.getAttribute("href") === "#" + entry.target.id);
            if (match) {
              match.classList.add("active");
              match.setAttribute("aria-current", "location");
            }
          }
        });
      },
      { rootMargin: "-20% 0px -70% 0px" }
    );
    sections.forEach((s) => observer.observe(s));
  }
})();

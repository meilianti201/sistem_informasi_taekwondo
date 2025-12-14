(() => {
    const root = document.documentElement;
    const body = document.body;

    const SIDEBAR_KEY = "sit.sidebar.collapsed";
    const isCollapsed = () => localStorage.getItem(SIDEBAR_KEY) === "1";
    const setCollapsed = (val) =>
        localStorage.setItem(SIDEBAR_KEY, val ? "1" : "0");

    let sidebarTooltips = [];

    function applySidebarState() {
        if (isCollapsed()) {
            body.classList.add(
                "sidebar-collapsed",
                "layout",
                "has-collapsed-sidebar"
            );
        } else {
            body.classList.remove("sidebar-collapsed");
            body.classList.add("layout");
            body.classList.remove("has-collapsed-sidebar");
        }
        updateToggleButtonUI();
        refreshTooltips();
    }

    function initSidebarToggle() {
        const btn = document.getElementById("sidebarCollapseBtn");
        if (!btn) return;
        btn.addEventListener("click", () => {
            const next = !isCollapsed();
            setCollapsed(next);
            applySidebarState();
        });
    }

    function destroyTooltips() {
        if (!window.bootstrap) return;
        sidebarTooltips.forEach((t) => t.dispose());
        sidebarTooltips = [];
    }

    function initTooltips() {
        if (!window.bootstrap) return;
        const selector = "#sidebarOffcanvas .nav-link";
        document.querySelectorAll(selector).forEach((el) => {
            const titleEl = el.querySelector("span.label");
            const title = titleEl
                ? titleEl.textContent.trim()
                : el.getAttribute("title") || "";
            if (title) {
                el.setAttribute("title", title);
                const tip = new bootstrap.Tooltip(el, {
                    placement: "right",
                    trigger: "hover focus",
                    container: "body",
                });
                sidebarTooltips.push(tip);
            }
        });
    }

    function refreshTooltips() {
        const isDesktop = window.matchMedia("(min-width: 992px)").matches;
        destroyTooltips();
        if (isDesktop && isCollapsed()) {
            initTooltips();
        }
    }

    function highlightActive() {
        const currentPath = window.location.pathname;
        const currentSearch = window.location.search;
        document
            .querySelectorAll("#sidebarOffcanvas .nav-link")
            .forEach((a) => {
                try {
                    const url = new URL(a.href);
                    let match = url.pathname === currentPath;
                    const linkTitle = url.searchParams.get("title");
                    if (linkTitle !== null) {
                        const currentParams = new URLSearchParams(
                            currentSearch
                        );
                        match =
                            match && currentParams.get("title") === linkTitle;
                    }
                    if (match) {
                        a.classList.add("active");
                        a.setAttribute("aria-current", "page");
                    } else {
                        a.classList.remove("active");
                        a.removeAttribute("aria-current");
                    }
                } catch (_) {}
            });
    }

    function updateToggleButtonUI() {
        const btn = document.getElementById("sidebarCollapseBtn");
        if (!btn) return;
        const icon = btn.querySelector("i");
        const collapsed = isCollapsed();
        btn.setAttribute("aria-pressed", collapsed ? "true" : "false");
        btn.setAttribute("title", collapsed ? "Buka Menu" : "Tutup Menu");
        if (icon) {
            icon.classList.remove(
                "bi-layout-sidebar-inset",
                "bi-layout-sidebar"
            );
            icon.classList.add(
                collapsed ? "bi-layout-sidebar" : "bi-layout-sidebar-inset"
            );
        }
    }

    function initOffcanvasAutoHideOnLink() {
        const container = document.getElementById("sidebarOffcanvas");
        if (!container) return;
        container.querySelectorAll("a.nav-link").forEach((a) => {
            a.addEventListener("click", () => {
                if (!window.bootstrap) return;
                const off = bootstrap.Offcanvas.getInstance(container);
                if (off) off.hide();
            });
        });
    }

    document.addEventListener("DOMContentLoaded", () => {
        applySidebarState();
        initSidebarToggle();
        refreshTooltips();
        highlightActive();
        initOffcanvasAutoHideOnLink();
        window.addEventListener("resize", () => {
            refreshTooltips();
        });
    });
})();

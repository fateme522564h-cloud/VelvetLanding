
document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.getElementById("sidebar");
    const menuToggle = document.getElementById("menuToggle");
    const overlay = document.getElementById("sidebarOverlay");
    const pageTitle = document.getElementById("pageTitle");

    const pages = document.querySelectorAll(".dashboard-page");
    const pageLinks = document.querySelectorAll("[data-page-link]");
    const sidebarLinks = document.querySelectorAll(".sidebar-nav [data-page-link]");

    function closeSidebar() {
        if (!sidebar || !overlay || !menuToggle) return;

        sidebar.classList.remove("is-open");
        overlay.classList.remove("is-open");
        menuToggle.setAttribute("aria-expanded", "false");
        document.body.style.overflow = "";
    }

    function openSidebar() {
        if (!sidebar || !overlay || !menuToggle) return;

        sidebar.classList.add("is-open");
        overlay.classList.add("is-open");
        menuToggle.setAttribute("aria-expanded", "true");
        document.body.style.overflow = "hidden";
    }

    function showPage(pageName, updateUrl = true) {

        const selectedPage = document.querySelector(
            '.dashboard-page[data-page="' + pageName + '"]'
        );

        if (!selectedPage) return;

        pages.forEach(function (page) {
            page.classList.remove("is-active");
        });

        selectedPage.classList.add("is-active");

        sidebarLinks.forEach(function (link) {
            link.classList.toggle(
                "is-active",
                link.dataset.pageLink === pageName
            );
        });

        const activeLink = document.querySelector(
            '.sidebar-nav [data-page-link="' + pageName + '"]'
        );

        if (pageTitle) {
            pageTitle.textContent = activeLink
                ? activeLink.textContent.trim()
                : pageName === "overview"
                    ? "داشبورد"
                    : "مدیریت وب‌سایت";
        }

        if (updateUrl) {
            const url = new URL(window.location.href);
            url.searchParams.set("page", pageName);

            window.history.pushState(
                { page: pageName },
                "",
                url.pathname + url.search
            );
        }

        closeSidebar();
        window.scrollTo({ top: 0, behavior: "smooth" });
    }

    pageLinks.forEach(function (link) {

        link.addEventListener("click", function (event) {

            const pageName = link.dataset.pageLink;

            if (!pageName) return;

            event.preventDefault();
            showPage(pageName);
        });

    });

    window.addEventListener("popstate", function () {

        const params = new URLSearchParams(window.location.search);
        const pageName = params.get("page") || "overview";

        showPage(pageName, false);

    });

    if (menuToggle && sidebar && overlay) {

        menuToggle.addEventListener("click", function () {

            if (sidebar.classList.contains("is-open")) {
                closeSidebar();
            } else {
                openSidebar();
            }

        });

        overlay.addEventListener("click", closeSidebar);

        document.addEventListener("keydown", function (event) {

            if (event.key === "Escape") {
                closeSidebar();
            }

        });

        window.addEventListener("resize", function () {

            if (window.innerWidth > 900) {
                closeSidebar();
            }

        });

    }

});

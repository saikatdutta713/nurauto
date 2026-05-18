document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("appSidebar");
    const mainWrapper = document.getElementById("mainWrapper");
    const sidebarToggle = document.getElementById("sidebarToggle");
    const sidebarOverlay = document.getElementById("sidebarOverlay");
    const body = document.body;
    const isMobile = () => window.innerWidth < 992;

    // Check if elements exist
    if (!sidebar || !mainWrapper || !sidebarToggle || !sidebarOverlay) {
        console.error("Required elements not found");
        return;
    }

    // Initialize sidebar state
    function initializeSidebar() {
        // Disable transitions temporarily
        sidebar.style.transition = "none";

        if (isMobile()) {
            // Mobile: hidden by default
            sidebar.classList.remove("active", "hidden");
            mainWrapper.classList.remove("no-squeeze");
            sidebarOverlay.classList.remove("active");
        } else {
        // Desktop: check saved state
            // Default for desktop - sidebar visible
            sidebar.classList.remove("hidden");
            mainWrapper.classList.remove("no-squeeze");
        }

        // Re-enable transitions
        setTimeout(() => {
            sidebar.style.transition = "all 0.3s ease";
        }, 50);
    }

    // Toggle sidebar function
    function toggleSidebar() {
        if (isMobile()) {
            // Mobile behavior - use 'active' class
            sidebar.classList.toggle("active");
            sidebarOverlay.classList.toggle("active");
            body.style.overflow = sidebar.classList.contains("active")
                ? "hidden"
                : "";
        } else {
            // Desktop behavior - use 'hidden' class
            sidebar.classList.toggle("hidden");
            mainWrapper.classList.toggle("no-squeeze");

            // Save state
            const isHidden = sidebar.classList.contains("hidden");
            localStorage.setItem("sidebarState", isHidden ? "closed" : "open");
        }
    }

    // Initialize on load
    initializeSidebar();

    // Apply toggle event
    sidebarToggle.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation();
        toggleSidebar();
    });

    // Close sidebar when clicking outside on mobile
    sidebarOverlay.addEventListener("click", function () {
        if (isMobile() && sidebar.classList.contains("active")) {
            toggleSidebar();
        }
    });

    // Handle sidebar link clicks
    const navLinks = document.querySelectorAll(".sidebar .nav-links a");
    // navLinks.forEach(link => {
    //     link.addEventListener('click', function() {
    //         // Only close the sidebar on mobile
    //         if (isMobile() && sidebar.classList.contains('active')) {
    //             toggleSidebar();
    //         }
    //     });
    // });

    // Handle resize events
    let resizeTimeout;
    window.addEventListener("resize", function () {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            initializeSidebar();
        }, 100);
    });

    // Initialize Select2 for all elements with class 'select2'
    $(".select2").each(function() {
        $(this).select2({
            height: "40px",
            placeholder: $(this).data('placeholder') || "-- Select Option --",
            allowClear: true,
        });
    });
});
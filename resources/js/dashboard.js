lucide.createIcons();

// Current year
document.getElementById("year").textContent = new Date().getFullYear();

// Current date
document.getElementById("currentDate").textContent =
    new Date().toLocaleDateString("en-US", {
        year: "numeric",
        month: "long",
        day: "numeric",
    });

// Mobile sidebar
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("overlay");
const menuBtn = document.getElementById("menuBtn");

function openSidebar() {
    sidebar.classList.remove("-translate-x-full");
    overlay.classList.remove("hidden");
}

function closeSidebar() {
    sidebar.classList.add("-translate-x-full");
    overlay.classList.add("hidden");
}

menuBtn.addEventListener("click", openSidebar);
overlay.addEventListener("click", closeSidebar);

// Active sidebar link
document.querySelectorAll(".sidebar-link").forEach((link) => {
    if (link.href === window.location.href) {
        document.querySelectorAll(".sidebar-link").forEach((item) => {
            item.classList.remove("active");
        });
        link.classList.add("active");
    }
});

const dropdownBtn = document.getElementById("userDropdownBtn");
const dropdownMenu = document.getElementById("userDropdownMenu");
const dropdownIcon = document.getElementById("dropdownIcon");

dropdownBtn.addEventListener("click", function (e) {
    e.stopPropagation();

    dropdownMenu.classList.toggle("hidden");
    dropdownIcon.classList.toggle("rotate-180");
});

// Close when clicking outside
document.addEventListener("click", function (e) {
    if (!document.getElementById("userDropdown").contains(e.target)) {
        dropdownMenu.classList.add("hidden");
        dropdownIcon.classList.remove("rotate-180");
    }
});

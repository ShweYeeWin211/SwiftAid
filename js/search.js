/* =========================================================
   SwiftAid - Live Search, Category Filter & Mobile Nav
   ========================================================= */

document.addEventListener("DOMContentLoaded", function () {
    const mobileMenuBtn = document.getElementById("mobileMenuBtn");
    const navLinks = document.getElementById("navLinks");
    const searchInput = document.getElementById("homeSearchInput");
    const filterButtons = document.querySelectorAll(".pill-btn");
    const serviceCards = document.querySelectorAll("#homeServiceGrid .service-card");
    const serviceGrid = document.getElementById("homeServiceGrid");

    if (mobileMenuBtn && navLinks) {
        mobileMenuBtn.addEventListener("click", function () {
            navLinks.classList.toggle("open");
            const isOpen = navLinks.classList.contains("open");
            mobileMenuBtn.setAttribute("aria-expanded", isOpen ? "true" : "false");
        });
    }

    let emptyStateEl = document.getElementById("noServiceFoundMsg");
    if (!emptyStateEl && serviceGrid) {
        emptyStateEl = document.createElement("div");
        emptyStateEl.id = "noServiceFoundMsg";
        emptyStateEl.style.display = "none";
        emptyStateEl.style.gridColumn = "1 / -1";
        emptyStateEl.style.padding = "24px";
        emptyStateEl.style.textAlign = "center";
        emptyStateEl.style.background = "#F8FAFC";
        emptyStateEl.style.borderRadius = "12px";
        emptyStateEl.style.border = "1px dashed #CBD5E1";
        emptyStateEl.style.color = "#475569";
        emptyStateEl.style.fontWeight = "600";
        emptyStateEl.innerHTML = 'ရှာဖွေမှုနှင့် ကိုက်ညီသော ဝန်ဆောင်မှု မတွေ့ရှိပါ။ <br><small style="font-weight:400;">အခြား အမျိုးအစား သို့မဟုတ် စကားလုံးဖြင့် ထပ်မံရှာဖွေကြည့်ပါ။</small>';
        serviceGrid.appendChild(emptyStateEl);
    }

    let activeCategory = "all";

    function applyFilters() {
        if (!serviceCards.length) return;

        const query = searchInput ? searchInput.value.trim().toLowerCase() : "";
        let visibleCount = 0;

        serviceCards.forEach(function (card) {
            const cardCategory = (card.getAttribute("data-category") || "").toLowerCase();
            const cardText = (card.getAttribute("data-name") || card.textContent || "").toLowerCase();

            let matchesCategory = false;
            if (activeCategory === "all") {
                matchesCategory = true;
            } else if (activeCategory === "emergency") {
                matchesCategory = ["emergency", "fire", "police"].includes(cardCategory);
            } else {
                matchesCategory = cardCategory === activeCategory;
            }

            const matchesQuery = query === "" || cardText.includes(query);

            if (matchesCategory && matchesQuery) {
                card.style.display = "flex";
                visibleCount++;
            } else {
                card.style.display = "none";
            }
        });

        if (emptyStateEl) {
            emptyStateEl.style.display = visibleCount === 0 ? "block" : "none";
        }
    }

    filterButtons.forEach(function (btn) {
        btn.addEventListener("click", function () {
            filterButtons.forEach(function (b) {
                b.classList.remove("active");
            });
            btn.classList.add("active");
            activeCategory = btn.getAttribute("data-filter") || "all";
            applyFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener("input", function () {
            applyFilters();
        });
    }
});
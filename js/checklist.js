/* =========================================================
   SwiftAid - Quick Triage Checklist Manager
   ========================================================= */

document.addEventListener("DOMContentLoaded", function () {
    const STORAGE_KEY = "swiftaid_triage_checklist_v1";

    const checklistContainer = document.getElementById("triageChecklist");
    const progressBar = document.getElementById("triageProgressBar");
    const progressText = document.getElementById("triageProgressText");
    const saveBtn = document.getElementById("saveChecklistBtn");
    const resetBtn = document.getElementById("resetChecklistBtn");
    const feedbackEl = document.getElementById("saveFeedback");

    if (!checklistContainer) return;

    const items = Array.from(checklistContainer.querySelectorAll(".triage-item"));

    const initialStates = items.map(function (item) {
        const checkbox = item.querySelector('input[type="checkbox"]');
        return checkbox ? checkbox.checked : false;
    });

    function showFeedback(message, isError = false) {
        if (!feedbackEl) return;
        feedbackEl.textContent = message;
        feedbackEl.style.color = isError ? "#B71C1C" : "#2E7D32";
        clearTimeout(feedbackEl._timer);
        feedbackEl._timer = setTimeout(function () {
            feedbackEl.textContent = "";
        }, 3000);
    }

    function updateProgress() {
        const total = items.length;
        if (total === 0) return;

        let checkedCount = 0;
        items.forEach(function (item) {
            const checkbox = item.querySelector('input[type="checkbox"]');
            const isChecked = checkbox ? checkbox.checked : false;
            item.classList.toggle("checked", isChecked);
            if (isChecked) checkedCount++;
        });

        const percent = Math.round((checkedCount / total) * 100);
        if (progressBar) {
            progressBar.style.width = percent + "%";
        }
        if (progressText) {
            progressText.textContent = percent + "%";
        }
    }

    function saveToStorage() {
        try {
            const stateMap = {};
            items.forEach(function (item) {
                const id = item.getAttribute("data-id");
                const checkbox = item.querySelector('input[type="checkbox"]');
                if (id && checkbox) {
                    stateMap[id] = checkbox.checked;
                }
            });
            localStorage.setItem(STORAGE_KEY, JSON.stringify(stateMap));
            showFeedback("✓ စစ်ဆေးချက် မှတ်တမ်းကို သိမ်းဆည်းပြီးပါပြီ။");
        } catch (err) {
            showFeedback("သိမ်းဆည်းရန် အခက်အခဲ ရှိနေပါသည်။", true);
        }
    }

    function loadFromStorage() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) {
                updateProgress();
                return;
            }
            const parsed = JSON.parse(raw);
            if (!parsed || typeof parsed !== "object") {
                updateProgress();
                return;
            }

            items.forEach(function (item) {
                const id = item.getAttribute("data-id");
                const checkbox = item.querySelector('input[type="checkbox"]');
                if (id && checkbox && Object.prototype.hasOwnProperty.call(parsed, id)) {
                    checkbox.checked = Boolean(parsed[id]);
                }
            });
        } catch (err) {
            // ignore parse errors
        }
        updateProgress();
    }

    function resetChecklist() {
        items.forEach(function (item, idx) {
            const checkbox = item.querySelector('input[type="checkbox"]');
            if (checkbox) {
                checkbox.checked = Boolean(initialStates[idx]);
            }
        });
        try {
            localStorage.removeItem(STORAGE_KEY);
        } catch (err) {
            // ignore storage errors
        }
        updateProgress();
        showFeedback("↻ မူလ စစ်ဆေးချက် အခြေအနေသို့ ပြန်ညှိပြီးပါပြီ။");
    }

    items.forEach(function (item) {
        const checkbox = item.querySelector('input[type="checkbox"]');
        if (checkbox) {
            checkbox.addEventListener("change", updateProgress);
        }
    });

    if (saveBtn) {
        saveBtn.addEventListener("click", saveToStorage);
    }

    if (resetBtn) {
        resetBtn.addEventListener("click", resetChecklist);
    }

    loadFromStorage();
});
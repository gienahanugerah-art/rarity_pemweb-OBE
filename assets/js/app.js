(function () {
  const dashPanels = Array.from(document.querySelectorAll("[data-dashboard-panel]"));
  const dashTabs = Array.from(document.querySelectorAll(".dash-tab"));
  const tabTriggers = Array.from(document.querySelectorAll("[data-tab]"));

  const undertoneSelect = document.getElementById("undertone-select");
  const finishSelect = document.getElementById("finish-select");
  const summaryText = document.getElementById("blueprint-summary-text");
  const applyBlueprintBtn = document.getElementById("apply-blueprint-btn");

  const lookTiles = Array.from(document.querySelectorAll(".look-tile"));
  const activeLookNameEl = document.getElementById("active-look-name");
  const activeLookPlacementEl = document.getElementById("active-look-placement");

  const filterChips = Array.from(document.querySelectorAll(".filter-chip"));
  const muaCards = Array.from(document.querySelectorAll(".mua-card"));
  const detailPanel = document.getElementById("category-detail-panel");
  const detailBadge = document.getElementById("category-detail-badge");
  const detailTitle = document.getElementById("category-detail-title");
  const detailDesc = document.getElementById("category-detail-desc");
  const detailCardsGrid = document.getElementById("category-cards-detail");
  const resetFilterBtn = document.getElementById("reset-filter-btn");

  const bookingForm = document.getElementById("booking-form");
  const bookingStatus = document.getElementById("booking-status");
  const muaSelect = document.getElementById("pilihan_mua");
  const catatanTextarea = document.getElementById("catatan");

  function setActiveDashboardTab(tabName, options = {}) {
    if (!tabName || !dashPanels.length) return;
    const valid = dashPanels.some((p) => p.dataset.dashboardPanel === tabName);
    const targetTab = valid ? tabName : "beranda";

    dashPanels.forEach((panel) => {
      panel.classList.toggle("is-active", panel.dataset.dashboardPanel === targetTab);
    });

    dashTabs.forEach((btn) => {
      btn.classList.toggle("active", btn.dataset.tab === targetTab);
    });

    document.querySelectorAll(".nav-links a[data-tab]").forEach((link) => {
      link.classList.toggle("is-active-tab", link.dataset.tab === targetTab);
    });

    if (options.scrollToTop !== false) {
      window.scrollTo({ top: 0, behavior: "smooth" });
    }
  }

  tabTriggers.forEach((el) => {
    el.addEventListener("click", (event) => {
      const targetTab = el.dataset.tab;
      if (!targetTab) return;
      if (el.tagName === "A") {
        event.preventDefault();
      }
      setActiveDashboardTab(targetTab);
    });
  });

  const recommendations = {
    Warm: {
      "Satin Glow": { look: "Clean Girl", note: "Brows disisir natural, blush tinggi di pipi, glossy lips." },
      "Dewy Fresh": { look: "Douyin", note: "Soft shimmer kelopak, aegyo-sal lembut, lip gradient." },
      "Soft Matte": { look: "Thai", note: "Alis rapi terdefinisi, matte skin, bulu mata lentik." },
    },
    Neutral: {
      "Satin Glow": { look: "Soft Glam", note: "Eyeshadow warm taupe, bulu mata bertahap, satin cheek." },
      "Dewy Fresh": { look: "Korean", note: "Satin complexion, straight brow, peach/rose tint." },
      "Soft Matte": { look: "Editorial", note: "High-fashion placement, tekstur unik, statement detail." },
    },
    Cool: {
      "Satin Glow": { look: "Y2K", note: "Frosted highlight, eyeliner tipis, lip gloss berkilau." },
      "Dewy Fresh": { look: "Douyin", note: "Soft shimmer kelopak, aegyo-sal lembut, lip gradient." },
      "Soft Matte": { look: "Latina", note: "Sculpted bronzer, winged liner tegas, lip liner berdimensi." },
    },
  };

  const categoryDetails = {
    bridal: {
      badge: "WISUDA & AKAD",
      title: "Detail Paket Wisuda, Lamaran & Akad",
      desc: "Fokus ketahanan riasan seharian, complexion halus di foto, dan penyesuaian busana/hijab.",
      items: [
        {
          mua: "Makeup By Radin",
          igUrl: "https://www.instagram.com/makeupby.radin/",
          igLabel: "@makeupby.radin",
          detail: "Soft Glam & Korean • Cocok untuk Wisuda, Lamaran & Akad di Tarakan.",
        },
        {
          mua: "Sarlina Makeup",
          igUrl: "https://www.instagram.com/sarlina_makeup/",
          igLabel: "@sarlina_makeup",
          detail: "Clean Girl & Soft Glam • Hasil rapi, natural-glow, nyaman dipakai lama.",
        },
        {
          mua: "Makeup By Safira",
          igUrl: "https://www.instagram.com/makeup_bysafiraa/",
          igLabel: "@makeup_bysafiraa",
          detail: "Detail mata & alis terukur • Pas untuk sesi foto wisuda & acara keluarga.",
        },
      ],
    },
    glam: {
      badge: "GLAM & PARTY",
      title: "Detail Gaya Glam, Pesta & Photoshoot",
      desc: "Menonjolkan dimensi wajah, bulu mata bertahap, dan kilau yang tetap terkontrol di bawah lampu.",
      items: [
        {
          mua: "Sarlina Makeup",
          igUrl: "https://www.instagram.com/sarlina_makeup/",
          igLabel: "@sarlina_makeup",
          detail: "Clean Girl & Latina • Dimensi pipi & bibir tegas untuk pesta atau photoshoot.",
        },
        {
          mua: "Makeup By Radin",
          igUrl: "https://www.instagram.com/makeupby.radin/",
          igLabel: "@makeupby.radin",
          detail: "Soft Glam • Balance antara kilau sehat dan definisi fitur wajah.",
        },
        {
          mua: "Makeup By Safira",
          igUrl: "https://www.instagram.com/makeup_bysafiraa/",
          igLabel: "@makeup_bysafiraa",
          detail: "Douyin & Y2K • Sentuhan shimmer & highlight segar untuk acara malam/party.",
        },
      ],
    },
    editorial: {
      badge: "EDITORIAL & PHOTOSHOOT",
      title: "Detail Konsep Editorial & Pemotretan",
      desc: "Eksperimen tekstur, placement kreatif, dan look karakter sesuai konsep pemotretan.",
      items: [
        {
          mua: "Makeup By Safira",
          igUrl: "https://www.instagram.com/makeup_bysafiraa/",
          igLabel: "@makeup_bysafiraa",
          detail: "Editorial, Douyin & Y2K • Cocok untuk konsep kreatif dan studio shoot.",
        },
        {
          mua: "Sarlina Makeup",
          igUrl: "https://www.instagram.com/sarlina_makeup/",
          igLabel: "@sarlina_makeup",
          detail: "Latina & Clean Girl • Sculpting tegas untuk look fashion & editorial.",
        },
        {
          mua: "Makeup By Radin",
          igUrl: "https://www.instagram.com/makeupby.radin/",
          igLabel: "@makeupby.radin",
          detail: "Korean & Soft Glam • Clean complexion untuk look beauty & katalog.",
        },
      ],
    },
  };

  function renderCategoryDetail(filterValue) {
    if (!detailPanel || !detailCardsGrid) return;

    if (filterValue === "all" || !categoryDetails[filterValue]) {
      detailPanel.classList.add("is-hidden");
      detailCardsGrid.textContent = "";
      return;
    }

    const info = categoryDetails[filterValue];
    if (detailBadge) detailBadge.textContent = info.badge;
    if (detailTitle) detailTitle.textContent = info.title;
    if (detailDesc) detailDesc.textContent = info.desc;

    detailCardsGrid.textContent = info.items
      .map(
        (item) => `
          <div class="detail-mini-card">
            <strong>${item.mua}</strong>
            <span>${item.detail}</span>
            <a href="${item.igUrl}" target="_blank" rel="noopener noreferrer">
              Buka IG ${item.igLabel} &nearr;
            </a>
          </div>
        `
      )
      .join("");

    detailPanel.classList.remove("is-hidden");
  }

  function applyFilter(filterValue) {
    filterChips.forEach((chip) => {
      chip.classList.toggle("active", (chip.dataset.filter || "all") === filterValue);
    });

    muaCards.forEach((card) => {
      if (filterValue === "all") {
        card.classList.remove("is-hidden");
      } else {
        const categories = (card.dataset.category || "").split(/\s+/);
        card.classList.toggle("is-hidden", !categories.includes(filterValue));
      }
    });

    renderCategoryDetail(filterValue);
  }

  filterChips.forEach((chip) => {
    chip.addEventListener("click", () => {
      applyFilter(chip.dataset.filter || "all");
    });
  });

  if (resetFilterBtn) {
    resetFilterBtn.addEventListener("click", () => applyFilter("all"));
  }

  function selectLookByName(lookName) {
    const matched = lookTiles.find((tile) => tile.dataset.look === lookName);
    if (!matched) return;

    lookTiles.forEach((tile) => tile.classList.toggle("active", tile === matched));
    const placement = matched.dataset.placement || "";
    if (activeLookNameEl) activeLookNameEl.textContent = lookName;
    if (activeLookPlacementEl) {
      activeLookPlacementEl.textContent = placement.endsWith(".") ? placement : placement + ".";
    }
  }

  function updateBlueprintRecommendation() {
    if (!undertoneSelect || !finishSelect || !summaryText) return;
    const undertone = undertoneSelect.value;
    const finish = finishSelect.value;
    const rec =
      (recommendations[undertone] && recommendations[undertone][finish]) ||
      recommendations.Warm["Satin Glow"];

    summaryText.textContent =
      `<strong>${undertone} + ${finish}</strong> &rarr; Look pilihan: ` +
      `<strong>${rec.look}</strong> (${rec.note})`;
    selectLookByName(rec.look);
  }

  if (undertoneSelect && finishSelect) {
    undertoneSelect.addEventListener("change", updateBlueprintRecommendation);
    finishSelect.addEventListener("change", updateBlueprintRecommendation);
  }

  lookTiles.forEach((tile) => {
    tile.addEventListener("click", () => {
      const lookName = tile.dataset.look;
      const placement = tile.dataset.placement || "";
      lookTiles.forEach((t) => t.classList.toggle("active", t === tile));
      if (activeLookNameEl) activeLookNameEl.textContent = lookName;
      if (activeLookPlacementEl) {
        activeLookPlacementEl.textContent = placement.endsWith(".") ? placement : placement + ".";
      }
    });
  });

  if (applyBlueprintBtn && catatanTextarea) {
    applyBlueprintBtn.addEventListener("click", () => {
      const undertone = undertoneSelect ? undertoneSelect.value : "Warm";
      const finish = finishSelect ? finishSelect.value : "Satin Glow";
      const look = activeLookNameEl ? activeLookNameEl.textContent : "Clean Girl";
      const line = `Blueprint: Undertone ${undertone}, Finish ${finish}, Look ${look}.`;

      if (!catatanTextarea.value.includes(line)) {
        catatanTextarea.value = catatanTextarea.value.trim()
          ? `${catatanTextarea.value.trim()}\n${line}`
          : line;
      }
      setActiveDashboardTab("booking");
      catatanTextarea.focus();
    });
  }

  document.querySelectorAll("[data-select-mua]").forEach((link) => {
    link.addEventListener("click", () => {
      const muaName = link.dataset.selectMua;
      if (muaSelect && muaName) {
        muaSelect.value = muaName;
      }
    });
  });

  function clearFieldError(field) {
    field.removeAttribute("aria-invalid");
    const next = field.nextElementSibling;
    if (next && next.classList.contains("error")) {
      next.remove();
    }
  }

  function showFieldError(field, message) {
    clearFieldError(field);
    field.setAttribute("aria-invalid", "true");
    const err = document.createElement("span");
    err.className = "error";
    err.textContent = message;
    field.insertAdjacentElement("afterend", err);
  }

  if (bookingForm) {
    bookingForm.querySelectorAll("input, select, textarea").forEach((field) => {
      field.addEventListener("input", () => clearFieldError(field));
      field.addEventListener("change", () => clearFieldError(field));
    });

    bookingForm.addEventListener("submit", async (event) => {
      event.preventDefault();
      if (bookingStatus) bookingStatus.textContent = "";

      const namaInput = document.getElementById("nama");
      const emailInput = document.getElementById("email");
      const telInput = document.getElementById("telepon");
      const tipeInput = document.getElementById("tipe_makeup");
      const tglInput = document.getElementById("tanggal_acara");

      let isValid = true;

      if (!namaInput || !namaInput.value.trim()) {
        if (namaInput) showFieldError(namaInput, "Nama lengkap wajib diisi.");
        isValid = false;
      }

      if (!emailInput || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim())) {
        if (emailInput) showFieldError(emailInput, "Masukkan alamat email yang valid.");
        isValid = false;
      }

      if (!telInput || telInput.value.replace(/\D/g, "").length < 9) {
        if (telInput) showFieldError(telInput, "Nomor telepon/WA minimal 9 digit.");
        isValid = false;
      }

      if (!muaSelect || !muaSelect.value) {
        if (muaSelect) showFieldError(muaSelect, "Silakan pilih MUA.");
        isValid = false;
      }

      if (!tipeInput || !tipeInput.value) {
        if (tipeInput) showFieldError(tipeInput, "Silakan pilih tipe makeup.");
        isValid = false;
      }

      if (!tglInput || !tglInput.value) {
        if (tglInput) showFieldError(tglInput, "Tanggal acara wajib dipilih.");
        isValid = false;
      }

      if (!isValid) {
        if (bookingStatus) bookingStatus.textContent = "Periksa kembali isian yang masih kurang.";
        return;
      }

      const formData = new FormData(bookingForm);
      try {
        const res = await fetch("api/booking.php", {
          method: "POST",
          body: formData,
        });
        const data = await res.json().catch(() => ({}));
        if (res.ok && (data.ok === undefined || data.ok)) {
          bookingForm.reset();
          if (bookingStatus) {
            bookingStatus.textContent =
              data.message || "Booking berhasil dikirim! Jadwalmu sudah tercatat.";
          }
        } else if (bookingStatus) {
          bookingStatus.textContent = data.message || "Gagal mengirim booking.";
        }
      } catch (e) {
        if (bookingStatus) {
          bookingStatus.textContent = "Terjadi kendala koneksi saat mengirim booking.";
        }
      }
    });
  }

  setActiveDashboardTab("beranda", { scrollToTop: false });
})();
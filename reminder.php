<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reminder H-1 Booking — Go Find Your MUA Tarakan</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap"
    rel="stylesheet"
  />
  <link rel="stylesheet" href="assets/css/style.css" />
  <style>
    .reminder-toolbar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      margin-bottom: var(--space-3);
    }
    .reminder-list {
      display: grid;
      grid-template-columns: 1fr;
      gap: var(--space-2);
    }
    .reminder-card {
      background-color: var(--bg-panel);
      border: 1px solid var(--border);
      border-radius: var(--radius-md);
      padding: var(--space-3);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
    }
    .reminder-meta {
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }
    .reminder-title {
      font-size: 1.05rem;
      font-weight: 800;
    }
    .reminder-sub {
      font-size: 0.88rem;
      color: var(--ink-muted);
    }
    .reminder-badge {
      display: inline-block;
      font-size: 0.72rem;
      font-weight: 800;
      padding: 0.22rem 0.65rem;
      border-radius: 999px;
      background-color: var(--bg-tint);
      color: var(--pink);
      border: 1px solid var(--pink-soft);
      width: fit-content;
    }
    .reminder-badge.done {
      background-color: #e6f6ec;
      color: #166534;
      border-color: #86efac;
    }
    .reminder-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
    }
    .btn-outline {
      padding: 0.55rem 1rem;
      border-radius: 999px;
      border: 1px solid var(--border-strong);
      background-color: var(--bg-surface);
      color: var(--ink);
      font-family: inherit;
      font-size: 0.84rem;
      font-weight: 700;
      cursor: pointer;
    }
    .btn-outline:hover {
      border-color: var(--pink);
      color: var(--pink);
    }
    .empty-state {
      text-align: center;
      padding: var(--space-3);
      background-color: var(--bg-panel);
      border: 1px dashed var(--border-strong);
      border-radius: var(--radius-md);
      color: var(--ink-muted);
    }
  </style>
</head>
<body>
  <header class="site-header">
    <nav class="navbar" aria-label="Navigasi Reminder">
      <div class="brand-lockup">
        <a href="index.html" class="brand">GO FIND YOUR MUA</a>
        <span class="brand-sub">REMINDER H-1 &bull; TARAKAN</span>
      </div>
      <div class="nav-actions">
        <a href="index.html" class="nav-cta">Kembali ke Beranda</a>
      </div>
    </nav>
  </header>

  <main>
    <section class="section">
      <div class="section-heading center">
        <span class="eyebrow">Customer Care &amp; Jadwal</span>
        <h2>Reminder H-1 Jadwal Makeup</h2>
        <p class="section-sub">
          Pantau pelanggan yang jadwal acaranya besok (H-1) dan kirim pengingat WhatsApp dengan sekali klik.
        </p>
      </div>

      <div class="reminder-toolbar">
        <div class="filter-bar" style="margin-bottom:0;">
          <button type="button" id="tab-h1" class="filter-chip active">H-1 Saja (Besok)</button>
          <button type="button" id="tab-all" class="filter-chip">Semua Jadwal Mendatang</button>
        </div>
        <button type="button" id="refresh-btn" class="btn-outline">Muat Ulang Data</button>
      </div>

      <div id="reminder-list" class="reminder-list" aria-live="polite">
        <div class="empty-state">Memuat jadwal...</div>
      </div>
    </section>
  </main>

  <script>
    (function () {
      const listEl = document.getElementById("reminder-list");
      const tabH1 = document.getElementById("tab-h1");
      const tabAll = document.getElementById("tab-all");
      const refreshBtn = document.getElementById("refresh-btn");
      let showAll = false;

      function normalizeWaPhone(rawPhone) {
        let digits = String(rawPhone || "").replace(/\D/g, "");
        if (digits.startsWith("0")) {
          digits = "62" + digits.slice(1);
        }
        return digits;
      }

      function buildReminderText(item) {
        const lines = [
          `Halo Kak ${item.nama}, ini reminder H-1 dari Go Find Your MUA Tarakan.`,
          `Jadwal riasanmu besok (${item.tanggal_acara}) bersama *${item.pilihan_mua}* untuk *${item.tipe_makeup}*.`,
        ];
        if (item.catatan) {
          lines.push(`Catatan: ${item.catatan}`);
        }
        lines.push("Mohon pastikan kesiapan lokasi & jam mulai ya Kak. Terima kasih!");
        return lines.join("\n");
      }

      async function markSent(id) {
        const res = await fetch("api/reminders.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ id }),
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          loadReminders();
        }
      }

      function renderRows(rows) {
        if (!Array.isArray(rows) || rows.length === 0) {
          listEl.innerHTML = showAll
            ? '<div class="empty-state">Belum ada jadwal booking mendatang.</div>'
            : '<div class="empty-state">Tidak ada jadwal booking untuk H-1 (besok).</div>';
          return;
        }

        listEl.innerHTML = rows
          .map((item) => {
            const waNumber = normalizeWaPhone(item.telepon);
            const waUrl = `https://wa.me/${waNumber}?text=${encodeURIComponent(buildReminderText(item))}`;
            const hariLabel = Number(item.hari_menuju) === 1
              ? "H-1 (Besok)"
              : `H-${item.hari_menuju} (${item.tanggal_acara})`;
            const isSent = Number(item.reminder_sent) === 1;

            return `
              <article class="reminder-card">
                <div class="reminder-meta">
                  <span class="reminder-badge ${isSent ? "done" : ""}">
                    ${hariLabel} &bull; ${isSent ? "Reminder Terkirim" : "Belum Dikirim"}
                  </span>
                  <span class="reminder-title">${item.nama} &mdash; ${item.pilihan_mua}</span>
                  <span class="reminder-sub">
                    ${item.tipe_makeup} &bull; Tanggal: <strong>${item.tanggal_acara}</strong> &bull; WA: ${item.telepon}
                  </span>
                  ${item.catatan ? `<span class="reminder-sub">Catatan: ${item.catatan}</span>` : ""}
                </div>
                <div class="reminder-actions">
                  <a
                    href="${waUrl}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-pink btn-sm"
                  >
                    Kirim WA Reminder &nearr;
                  </a>
                  ${
                    !isSent
                      ? `<button type="button" class="btn-outline" data-mark-id="${item.id}">Tandai Terkirim</button>`
                      : ""
                  }
                </div>
              </article>
            `;
          })
          .join("");

        listEl.querySelectorAll("[data-mark-id]").forEach((btn) => {
          btn.addEventListener("click", () => markSent(btn.dataset.markId));
        });
      }

      async function loadReminders() {
        listEl.innerHTML = '<div class="empty-state">Memuat jadwal...</div>';
        try {
          const url = showAll ? "api/reminders.php?all=1" : "api/reminders.php";
          const res = await fetch(url);
          const data = await res.json();
          if (!res.ok || !data.ok) {
            listEl.innerHTML = `<div class="empty-state">${data.message || "Gagal memuat data."}</div>`;
            return;
          }
          renderRows(data.data);
        } catch (err) {
          listEl.innerHTML = '<div class="empty-state">Gagal terhubung ke server.</div>';
        }
      }

      tabH1.addEventListener("click", () => {
        showAll = false;
        tabH1.classList.add("active");
        tabAll.classList.remove("active");
        loadReminders();
      });

      tabAll.addEventListener("click", () => {
        showAll = true;
        tabAll.classList.add("active");
        tabH1.classList.remove("active");
        loadReminders();
      });

      refreshBtn.addEventListener("click", loadReminders);
      loadReminders();
    })();
  </script>
</body>
</html>
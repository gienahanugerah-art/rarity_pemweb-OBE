<?php
declare(strict_types=1);

require_once __DIR__ . '/src/auth.php';
startSecureSession();

$dbError = '';
$pdo = null;

try {
    require_once __DIR__ . '/config/database.php';
    $pdo = db();
} catch (Throwable $e) {
    error_log('[Admin] ' . $e->getMessage());
    $dbError = 'Koneksi database gagal.';
}

$loginError = '';

function isAdminAuthenticated(): bool
{
    $userId = filter_var(
        $_SESSION['user_id'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    return $userId !== false
        && ($_SESSION['role'] ?? '') === 'admin';
}

if (
    ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
    && isset($_POST['admin_action'])
) {
    $action = (string) $_POST['admin_action'];

    if ($action === 'logout') {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();
        header('Location: admin.php');
        exit;
    }

    if ($action === 'login') {
        $emailInput = strtolower(trim((string) ($_POST['email'] ?? '')));
        $passwordInput = (string) ($_POST['password'] ?? '');

        if ($emailInput === '' || $passwordInput === '') {
            $loginError = 'Email dan password wajib diisi.';
        } elseif (!$pdo instanceof PDO) {
            $loginError = 'Koneksi database gagal.';
        } else {
            $stmt = $pdo->prepare(
                'SELECT id, nama, email, password_hash, role
                 FROM users
                 WHERE email = :email
                 LIMIT 1'
            );

            $stmt->execute(['email' => $emailInput]);
            $user = $stmt->fetch();

            if (
                !$user
                || !password_verify($passwordInput, $user['password_hash'])
                || $user['role'] !== 'admin'
            ) {
                $loginError = 'Email atau password admin tidak sesuai.';
            } else {
                session_regenerate_id(true);

                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['role'] = (string) $user['role'];
                $_SESSION['nama'] = (string) $user['nama'];

                header('Location: admin.php');
                exit;
            }
        }
    }
}

$isLoggedIn = isAdminAuthenticated();

$allBookings = [];

if ($isLoggedIn && empty($dbError)) {
    try {
        $sqlAll = "SELECT id, nama, email, telepon, pilihan_mua, tipe_makeup, tanggal_acara, bukti_dp, catatan, reminder_sent, reminder_sent_at, created_at
                   FROM bookings
                   ORDER BY tanggal_acara ASC, id DESC";
        $allBookings = $pdo->query($sqlAll)->fetchAll();
    } catch (Throwable $e) {
        $dbError = 'Gagal memuat data booking: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Panel &amp; Reminder H-1 — Go Find Your MUA</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,700;1,700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap"
    rel="stylesheet"
  />
  <link rel="stylesheet" href="assets/css/style.css" />
  <style>
    .admin-login-box {
      max-width: 28rem;
      margin-inline: auto;
    }
    .password-field-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }
    .password-field-wrap input {
      padding-right: 2.75rem;
    }
    .password-toggle-btn {
      position: absolute;
      right: 0.45rem;
      top: 50%;
      transform: translateY(-50%);
      width: 2.1rem;
      height: 2.1rem;
      border: none;
      border-radius: 999px;
      background: transparent;
      color: var(--ink-muted);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }
    .password-toggle-btn:hover {
      color: var(--pink);
      background-color: var(--bg-surface);
    }
    .admin-topbar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      margin-bottom: var(--space-3);
      padding: 0.85rem 1.1rem;
      background-color: var(--bg-panel);
      border: 1px solid var(--border);
      border-radius: var(--radius-md);
    }
    .admin-tabs {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
      margin-bottom: var(--space-3);
    }
    .admin-section-panel {
      display: none;
    }
    .admin-section-panel.is-active {
      display: block;
    }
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
      box-shadow: var(--shadow-card);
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
    .table-wrap {
      overflow-x: auto;
      border-radius: var(--radius-md);
      border: 1px solid var(--border);
      background-color: var(--bg-panel);
    }
    table.booking-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.88rem;
    }
    table.booking-table th,
    table.booking-table td {
      padding: 0.75rem 0.9rem;
      text-align: left;
      border-bottom: 1px solid var(--border);
      vertical-align: top;
    }
    table.booking-table th {
      background-color: var(--bg-surface);
      font-weight: 800;
      white-space: nowrap;
    }
  </style>
</head>
<body>
  <header class="site-header">
    <nav class="navbar" aria-label="Navigasi Admin">
      <div class="brand-lockup">
        <a href="admin.php" class="brand">GO FIND YOUR MUA</a>
        <span class="brand-sub">ADMIN DASHBOARD &amp; REMINDER H-1 &bull; TARAKAN</span>
      </div>
      <div class="nav-actions">
        <a href="index.html" class="nav-cta">Lihat Halaman Utama</a>
      </div>
    </nav>
  </header>

  <main>
    <?php if (!$isLoggedIn): ?>
      <section class="section admin-login-box">
        <div class="section-heading center">
          <span class="eyebrow">Akses Terbatas</span>
          <h2>Login Admin</h2>
          <p class="section-sub">Masuk menggunakan akun admin untuk mengelola booking &amp; reminder H-1.</p>
        </div>

        <?php if ($loginError !== ''): ?>
          <p class="error" role="alert" style="margin-bottom: 1rem;"><?= htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="post" action="admin.php">
          <input type="hidden" name="admin_action" value="login" />

          <div class="form-group form-full">
            <label for="email">Email Admin</label>
            <input
              type="email"
              id="email"
              name="email"
              required
              autocomplete="username"
              placeholder="Masukkan email admin"
            />
          </div>

          <div class="form-group form-full">
            <label for="password">Password</label>
            <div class="password-field-wrap">
              <input
                type="password"
                id="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
              />
              <button
                type="button"
                id="toggle-password-btn"
                class="password-toggle-btn"
                aria-label="Tampilkan password"
                aria-pressed="false"
              >
                <svg id="eye-icon-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                  <circle cx="12" cy="12" r="3"></circle>
                </svg>
                <svg id="eye-icon-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none;">
                  <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.77 21.77 0 0 1 5.06-6.94"></path>
                  <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a21.85 21.85 0 0 1-2.16 3.19"></path>
                  <line x1="1" y1="1" x2="23" y2="23"></line>
                </svg>
              </button>
            </div>
          </div>

          <div class="form-actions form-full">
            <button type="submit" class="btn-submit" style="width:100%;">Masuk ke Admin</button>
          </div>
        </form>
      </section>

      <script>
        (function () {
          const passwordInput = document.getElementById("password");
          const toggleBtn = document.getElementById("toggle-password-btn");
          const eyeOpen = document.getElementById("eye-icon-open");
          const eyeClosed = document.getElementById("eye-icon-closed");

          if (passwordInput && toggleBtn) {
            toggleBtn.addEventListener("click", () => {
              const isHidden = passwordInput.type === "password";
              passwordInput.type = isHidden ? "text" : "password";
              toggleBtn.setAttribute("aria-pressed", String(isHidden));
              toggleBtn.setAttribute(
                "aria-label",
                isHidden ? "Sembunyikan password" : "Tampilkan password"
              );
              if (eyeOpen) eyeOpen.style.display = isHidden ? "none" : "block";
              if (eyeClosed) eyeClosed.style.display = isHidden ? "block" : "none";
            });
          }
        })();
      </script>
    <?php else: ?>
      <section class="section">
        <div class="admin-topbar">
          <div>
            <span class="eyebrow" style="margin-bottom:0.15rem;">Halo, Admin</span>
            <h2 style="margin:0; font-size:1.35rem;"><?= htmlspecialchars((string)($_SESSION['nama'] ?? 'Admin MUA'), ENT_QUOTES, 'UTF-8') ?></h2>
          </div>
          <form method="post" action="admin.php" style="display:inline;">
            <input type="hidden" name="admin_action" value="logout" />
            <button type="submit" class="btn-outline">Keluar (Logout)</button>
          </form>
        </div>

        <div class="admin-tabs" role="tablist" aria-label="Menu Admin">
          <button type="button" id="admin-tab-reminder" class="filter-chip active">Reminder H-1</button>
          <button type="button" id="admin-tab-bookings" class="filter-chip">Semua Booking (<?= count($allBookings) ?>)</button>
        </div>

        <div id="panel-reminder" class="admin-section-panel is-active">
          <div class="section-heading">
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
        </div>

        <div id="panel-bookings" class="admin-section-panel">
          <div class="section-heading">
            <span class="eyebrow">Data Reservasi</span>
            <h2>Daftar Semua Booking</h2>
            <p class="section-sub">Rekap seluruh booking yang tersimpan di tabel <code>bookings</code>.</p>
          </div>

          <div class="table-wrap">
            <table class="booking-table">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Pelanggan</th>
                  <th>Kontak WA / Email</th>
                  <th>MUA &amp; Tipe</th>
                  <th>Tanggal Acara</th>
                  <th>Status Reminder</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!$allBookings): ?>
                  <tr>
                    <td colspan="6" style="text-align:center; color:var(--ink-muted);">Belum ada data booking.</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($allBookings as $b): ?>
                    <tr>
                      <td>#<?= (int)$b['id'] ?></td>
                      <td>
                        <strong><?= htmlspecialchars((string)$b['nama'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <?php if (!empty($b['catatan'])): ?>
                          <div class="reminder-sub"><?= htmlspecialchars((string)$b['catatan'], ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?= htmlspecialchars((string)$b['telepon'], ENT_QUOTES, 'UTF-8') ?><br />
                        <span class="reminder-sub"><?= htmlspecialchars((string)$b['email'], ENT_QUOTES, 'UTF-8') ?></span>
                      </td>
                      <td>
                        <strong><?= htmlspecialchars((string)$b['pilihan_mua'], ENT_QUOTES, 'UTF-8') ?></strong><br />
                        <span class="reminder-sub"><?= htmlspecialchars((string)$b['tipe_makeup'], ENT_QUOTES, 'UTF-8') ?></span>
                      </td>
                      <td><?= htmlspecialchars((string)$b['tanggal_acara'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td>
                        <?php if ((int)$b['reminder_sent'] === 1): ?>
                          <span class="reminder-badge done">Terkirim</span>
                        <?php else: ?>
                          <span class="reminder-badge">Belum Dikirim</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <script>
        (function () {
          const adminTabReminder = document.getElementById("admin-tab-reminder");
          const adminTabBookings = document.getElementById("admin-tab-bookings");
          const panelReminder = document.getElementById("panel-reminder");
          const panelBookings = document.getElementById("panel-bookings");

          adminTabReminder.addEventListener("click", () => {
            adminTabReminder.classList.add("active");
            adminTabBookings.classList.remove("active");
            panelReminder.classList.add("is-active");
            panelBookings.classList.remove("is-active");
          });

          adminTabBookings.addEventListener("click", () => {
            adminTabBookings.classList.add("active");
            adminTabReminder.classList.remove("active");
            panelBookings.classList.add("is-active");
            panelReminder.classList.remove("is-active");
          });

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
    <?php endif; ?>
  </main>
</body>
</html>
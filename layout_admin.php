<?php
function renderAdminStart(string $pageTitle, string $activeMenu = 'dashboard', string $subtitle = ''): void
{
    $isDashboard = ($activeMenu === 'dashboard');
    $isPengguna  = ($activeMenu === 'pengguna');
    $isProduk    = ($activeMenu === 'produk');
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — SIMASET</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --simaset-sidebar-w: 256px;
            --simaset-bg: #eef2f9;
            --simaset-surface: #ffffff;
            --simaset-border: #e2e8f0;
            --simaset-primary: #3b5bfd;
            --simaset-text: #0f172a;
            --simaset-muted: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--simaset-bg);
            color: var(--simaset-text);
            margin: 0;
        }

        .simaset-sidebar {
            width: var(--simaset-sidebar-w);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            background: var(--simaset-surface);
            border-right: 1px solid var(--simaset-border);
            color: var(--simaset-text);
            display: flex;
            flex-direction: column;
        }

        .simaset-brand {
            padding: 1.25rem 1.35rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .simaset-brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, #3b5bfd, #6366f1);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .simaset-nav-title {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #94a3b8;
            padding: 1.1rem 1.35rem 0.4rem;
        }

        .simaset-nav .nav-link {
            color: #475569;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.68rem 1rem;
            margin: 0.16rem 0.85rem;
            border-radius: 11px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.16s ease;
        }

        .simaset-nav .nav-link:hover {
            background-color: #f1f5f9;
            color: var(--simaset-text);
        }

        .simaset-nav .nav-link.active {
            background-color: var(--simaset-primary);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 8px 18px -8px rgba(59, 91, 253, 0.75);
        }

        .simaset-sidebar-foot {
            margin-top: auto;
            padding: 1rem 1.35rem;
            border-top: 1px solid #f1f5f9;
            font-size: 0.78rem;
            color: var(--simaset-muted);
        }

        .simaset-main {
            margin-left: var(--simaset-sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .simaset-topbar {
            background-color: var(--simaset-surface);
            border-bottom: 1px solid var(--simaset-border);
            padding: 0.9rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .simaset-content {
            padding: 1.5rem;
            flex: 1;
        }

        .simaset-panel {
            background-color: var(--simaset-surface);
            border: 1px solid var(--simaset-border);
            border-radius: 16px;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .simaset-stat {
            background-color: var(--simaset-surface);
            border: 1px solid var(--simaset-border);
            border-radius: 16px;
            padding: 1.35rem;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
            height: 100%;
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }

        .simaset-stat:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.07);
        }

        .simaset-stat-badge {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .simaset-admin-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background-color: #f8fafc;
            border: 1px solid var(--simaset-border);
            padding: 0.35rem 0.78rem;
            border-radius: 999px;
            font-size: 0.84rem;
        }

        .table thead th {
            background-color: #f8fafc;
            color: #334155;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 0.85rem 1rem;
        }

        .table tbody td {
            padding: 0.85rem 1rem;
            font-size: 0.9rem;
            border-color: #f1f5f9;
        }

        .text-ellipsis-cell {
            max-width: 240px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn {
            border-radius: 10px;
            font-weight: 500;
        }

        .form-control {
            border-radius: 10px;
            padding: 0.58rem 0.82rem;
        }

        .simaset-footer {
            background-color: var(--simaset-surface);
            border-top: 1px solid var(--simaset-border);
            padding: 0.9rem 1.5rem;
            font-size: 0.8rem;
            color: var(--simaset-muted);
        }

        @media (max-width: 991.98px) {
            .simaset-sidebar {
                display: none;
            }
            .simaset-main {
                margin-left: 0;
            }
            .simaset-topbar {
                padding: 0.8rem 1rem;
            }
            .simaset-content {
                padding: 1rem;
            }
            .text-ellipsis-cell {
                max-width: 150px;
            }
        }
    </style>
</head>
<body>
    <aside class="simaset-sidebar">
        <div class="simaset-brand">
            <div class="simaset-brand-icon">
                <i class="bi bi-layers-half"></i>
            </div>
            <div>
                <div class="fw-bold lh-1">SIMASET</div>
                <small class="text-muted" style="font-size: 0.73rem;">Dashboard Admin</small>
            </div>
        </div>

        <div class="simaset-nav-title">Menu Utama</div>
        <nav class="nav flex-column simaset-nav">
            <a class="nav-link <?= $isDashboard ? 'active' : '' ?>" href="index.php">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link <?= $isPengguna ? 'active' : '' ?>" href="pengguna.php">
                <i class="bi bi-people"></i>
                <span>Data Pengguna</span>
            </a>
            <a class="nav-link <?= $isProduk ? 'active' : '' ?>" href="produk.php">
                <i class="bi bi-box-seam"></i>
                <span>Data Produk</span>
            </a>
        </nav>
    </aside>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMobile" aria-labelledby="sidebarMobileLabel" style="max-width: 265px;">
        <div class="offcanvas-header border-bottom">
            <div class="d-flex align-items-center gap-2" id="sidebarMobileLabel">
                <div class="simaset-brand-icon" style="width: 34px; height: 34px; font-size: 1rem;">
                    <i class="bi bi-layers-half"></i>
                </div>
                <span class="fw-bold">SIMASET</span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body px-0 pt-2 d-flex flex-column">
            <div class="simaset-nav-title pt-1">Menu Utama</div>
            <nav class="nav flex-column simaset-nav">
                <a class="nav-link <?= $isDashboard ? 'active' : '' ?>" href="index.php">
                    <i class="bi bi-grid-1x2"></i>
                    <span>Dashboard</span>
                </a>
                <a class="nav-link <?= $isPengguna ? 'active' : '' ?>" href="pengguna.php">
                    <i class="bi bi-people"></i>
                    <span>Data Pengguna</span>
                </a>
                <a class="nav-link <?= $isProduk ? 'active' : '' ?>" href="produk.php">
                    <i class="bi bi-box-seam"></i>
                    <span>Data Produk</span>
                </a>
            </nav>
        </div>
    </div>

    <div class="simaset-main">
        <header class="simaset-topbar d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile" aria-label="Menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="h6 fw-bold mb-0"><?= htmlspecialchars($pageTitle) ?></h1>
                    <?php if ($subtitle !== ''): ?>
                        <small class="text-muted d-none d-sm-inline"><?= htmlspecialchars($subtitle) ?></small>
                    <?php endif; ?>
                </div>
            </div>

            <div class="simaset-admin-chip">
                <i class="bi bi-person-check text-primary"></i>
                <span class="fw-semibold">Admin</span>
            </div>
        </header>

        <main class="simaset-content">
    <?php
}

function renderAdminEnd(?array $alert = null): void
{
    ?>
        </main>

        <footer class="simaset-footer d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <span>SIMASET &mdash; Sistem Manajemen Multi-Tabel Sederhana</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        <?php if ($alert): ?>
        Swal.fire({
            icon: <?= json_encode($alert['icon']) ?>,
            title: <?= json_encode($alert['title']) ?>,
            text: <?= json_encode($alert['text']) ?>,
            confirmButtonText: 'OK'
        });
        <?php endif; ?>

        document.querySelectorAll('.btn-hapus').forEach(button => {
            button.addEventListener('click', function () {
                const url = this.getAttribute('data-url');
                const nama = this.getAttribute('data-nama');

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: `Data "${nama}" akan dihapus permanen.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.disabled = true;
                        this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
                        window.location.href = url;
                    }
                });
            });
        });

        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function () {
                if (this.checkValidity()) {
                    const btn = this.querySelector('button[type="submit"]');
                    if (btn) {
                        btn.disabled = true;
                        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...';
                    }
                }
            });
        });
    </script>
</body>
</html>
    <?php
}
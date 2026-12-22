<?php
    $current_page = basename($_SERVER['PHP_SELF']);
    $admin_name = $_SESSION['full_name'] ?? 'Administrator';
    $logo_path = '../assets/img/logoNuqtah.png';
    $nav_groups = [
        'Overview' => [
            ['index.php', 'bi-grid-1x2-fill', 'Dashboard'],
        ],
        'Operations' => [
            ['manage_assets.php', 'bi-archive', 'Inventory'],
            ['view_requests.php', 'bi-clipboard-check', 'Requests'],
            ['manage_users.php', 'bi-people', 'Users'],
        ],
        'Records' => [
            ['report.php', 'bi-bar-chart-line-fill', 'Reports'],
            ['admin_logs.php', 'bi-clock-history', 'Activity logs'],
        ],
    ];
    // Add/Edit asset pages belong to the Inventory section.
    $nav_page = in_array($current_page, ['add_assets.php', 'edit_asset.php'], true) ? 'manage_assets.php' : $current_page;
?>
<?php if (function_exists('demo_render_notice')) { demo_render_notice(); } ?>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="../assets/css/admin.css" rel="stylesheet">
<?php if ($current_page !== 'index.php'): // the dashboard has its own menu button ?>
<header class="adm-topbar d-print-none">
    <button type="button" data-sidebar-toggle aria-label="Open navigation" aria-controls="adminSidebar" aria-expanded="false">
        <i class="bi bi-list" aria-hidden="true"></i>
    </button>
    <a href="index.php"><img src="../assets/img/logoNuqtah_White.png" alt="Nuqtah dashboard"></a>
</header>
<?php endif; ?>
<style>
    :root {
        --sidebar-width: 260px;
        --nuqtah-teal: #00796B;
        --nuqtah-teal-hover: #004D40;
    }

    .sidebar {
        width: var(--sidebar-width);
        height: 100vh;
        height: 100dvh;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1050;
        display: flex;
        flex-direction: column;
        background: #ffffff;
        border-right: 1px solid rgba(0, 77, 64, 0.1);
        font-family: 'Outfit', system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.28s;
    }

    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 1.15rem 1.15rem 1rem;
        text-decoration: none;
    }
    .sidebar-brand img { max-width: 158px; height: auto; display: block; }
    .sidebar-brand-text { font-size: 1.15rem; font-weight: 700; letter-spacing: -0.01em; color: var(--nuqtah-teal); }

    .sidebar-scroll {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        padding: 0 0.6rem 0.75rem;
        overscroll-behavior: contain;
    }
    .sidebar-scroll::-webkit-scrollbar { width: 6px; }
    .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(0, 77, 64, 0.16); border-radius: 999px; }

    .sidebar-label {
        margin: 1.1rem 0 0.4rem;
        padding: 0 0.65rem;
        font-size: 0.64rem;
        font-weight: 600;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: rgba(0, 77, 64, 0.5);
    }

    .sidebar .nav-link {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.6rem 0.7rem;
        margin-bottom: 0.15rem;
        border-radius: 10px;
        color: #435a55 !important;
        font-size: 0.9rem;
        font-weight: 500;
        text-decoration: none !important;
        transition: background-color 0.18s ease, color 0.18s ease;
    }
    .sidebar .nav-link i { font-size: 1rem; opacity: 0.85; }
    .sidebar .nav-link:hover { background-color: #f0f7f6 !important; color: var(--nuqtah-teal) !important; }
    .sidebar .nav-link:hover i { opacity: 1; }
    .sidebar .nav-link.active {
        background-color: var(--nuqtah-teal) !important;
        color: #ffffff !important;
        font-weight: 600;
        box-shadow: 0 6px 14px -8px rgba(0, 121, 107, 0.8);
    }
    .sidebar .nav-link.active i { opacity: 1; }

    .sidebar-foot {
        flex: 0 0 auto;
        padding: 0.75rem 0.6rem 1rem;
        border-top: 1px solid rgba(0, 77, 64, 0.08);
    }
    .sidebar-user {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.15rem 0.65rem 0.6rem;
    }
    .sidebar-user-icon {
        flex: 0 0 auto;
        display: grid;
        place-items: center;
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        background: rgba(0, 121, 107, 0.1);
        color: var(--nuqtah-teal);
        font-size: 0.9rem;
    }
    .sidebar-user strong { display: block; font-size: 0.82rem; font-weight: 600; color: #0B2B26; line-height: 1.25; }
    .sidebar-user span { display: block; font-size: 0.72rem; color: rgba(0, 77, 64, 0.6); }
    .sidebar .nav-link.text-danger { color: #B3261E !important; }
    .sidebar .nav-link.text-danger:hover { background-color: #FCF3F2 !important; color: #B3261E !important; }

    .sidebar-close {
        margin-left: auto;
        display: none;
        place-items: center;
        width: 2rem;
        height: 2rem;
        padding: 0;
        border: 1px solid rgba(0, 77, 64, 0.14);
        border-radius: 9px;
        background: #fff;
        color: #0B2B26;
        font-size: 0.85rem;
        line-height: 1;
    }
    .sidebar-close:hover { background: #f0f7f6; }

    .sidebar-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 1040;
        background: rgba(0, 33, 27, 0.45);
        backdrop-filter: blur(1px);
    }
    .sidebar-overlay.active { display: block; }

    body.adm-nav-open { overflow: hidden; }

    @media (max-width: 991.98px) {
        .sidebar { transform: translateX(-100%); visibility: hidden; box-shadow: none; }
        .sidebar.active { transform: translateX(0); visibility: visible; box-shadow: 18px 0 45px rgba(0, 30, 25, 0.18); }
        .sidebar-close { display: grid; }
    }

    @media (prefers-reduced-motion: reduce) {
        .sidebar { transition: none; }
    }

    @media print {
        .sidebar,
        .sidebar-overlay,
        .sidebar-fallback-toggle { display: none !important; }
    }
</style>

<aside class="sidebar adm-sidebar" id="adminSidebar" aria-label="Admin navigation">
    <div class="sidebar-brand">
        <a href="index.php" class="d-flex align-items-center text-decoration-none">
            <?php if (file_exists($logo_path)): ?>
                <img src="<?php echo $logo_path; ?>" alt="Nuqtah">
            <?php else: ?>
                <span class="sidebar-brand-text">NUQTAH</span>
            <?php endif; ?>
        </a>
        <button type="button" class="sidebar-close" data-sidebar-close aria-label="Close navigation">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </div>

    <div class="sidebar-scroll">
        <?php foreach ($nav_groups as $group_label => $links): ?>
            <p class="sidebar-label"><?php echo htmlspecialchars($group_label); ?></p>
            <ul class="nav nav-pills flex-column">
                <?php foreach ($links as [$href, $icon, $label]): ?>
                    <li class="nav-item">
                        <a href="<?php echo $href; ?>" class="nav-link <?php echo ($nav_page == $href) ? 'active' : ''; ?>"
                           <?php echo ($nav_page == $href) ? 'aria-current="page"' : ''; ?>>
                            <i class="bi <?php echo $icon; ?>" aria-hidden="true"></i><span><?php echo htmlspecialchars($label); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>
    </div>

    <div class="sidebar-foot">
        <div class="sidebar-user">
            <span class="sidebar-user-icon"><i class="bi bi-person-fill" aria-hidden="true"></i></span>
            <div>
                <strong><?php echo htmlspecialchars($admin_name); ?></strong>
                <span>Administrator</span>
            </div>
        </div>
        <ul class="nav nav-pills flex-column">
            <li class="nav-item">
                <a href="../inventory_list.php" class="nav-link">
                    <i class="bi bi-shop" aria-hidden="true"></i><span>User view</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../actions/logout.php" class="nav-link text-danger">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i><span>Sign out</span>
                </a>
            </li>
        </ul>

        <?php if (function_exists('demo_mode_enabled') && demo_mode_enabled()): ?>
            <?php if (empty($_SESSION['demo_reset_csrf'])) { $_SESSION['demo_reset_csrf'] = bin2hex(random_bytes(16)); } ?>
            <style>
                .demo-reset { margin: .75rem .9rem 0; }
                .demo-reset button {
                    display: flex; width: 100%; align-items: center; justify-content: center;
                    gap: .45rem; padding: .55rem .7rem;
                    border: 1px dashed rgba(0, 77, 64, .35); border-radius: 10px;
                    background: rgba(0, 121, 107, .06); color: #004D40;
                    font: 600 .8rem/1 'Outfit', system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
                    cursor: pointer; transition: background .15s ease;
                }
                .demo-reset button:hover { background: rgba(0, 121, 107, .14); }
                .demo-reset-hint { margin: .4rem .9rem 0; font-size: .7rem; line-height: 1.35; color: rgba(0, 77, 64, .62); }
            </style>
            <form method="POST" action="../demo_reset.php" class="demo-reset"
                  onsubmit="return confirm('Reset all demo data back to the seeded state?');">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['demo_reset_csrf'], ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i><span>Reset demo data</span>
                </button>
            </form>
            <p class="demo-reset-hint">Changes are live and shared. Reset restores the 7 accounts, 10 assets and 10 requests.</p>
        <?php endif; ?>
    </div>
</aside>

<div class="sidebar-overlay" id="sidebarOverlay" hidden></div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var sidebar = document.getElementById('adminSidebar');
        var overlay = document.getElementById('sidebarOverlay');
        if (!sidebar || !overlay) return;

        // Tie each field label to its control, and name the dialog close buttons.
        document.querySelectorAll('label.form-label:not([for])').forEach(function (label, index) {
            var field = label.parentElement.querySelector('input:not([type=hidden]), select, textarea');
            if (!field) return;
            if (!field.id) field.id = 'adm-field-' + index;
            label.htmlFor = field.id;
        });
        document.querySelectorAll('.btn-close:not([aria-label])').forEach(function (button) {
            button.setAttribute('aria-label', 'Close');
        });

        var isOpen = false;

        function setOpen(open) {
            isOpen = open;
            sidebar.classList.toggle('active', open);
            overlay.classList.toggle('active', open);
            overlay.hidden = !open;
            document.body.classList.toggle('adm-nav-open', open);
            document.querySelectorAll('[data-sidebar-toggle], #menuToggle').forEach(function (button) {
                button.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }

        var opener = null;

        function toggle() {
            if (!isOpen) opener = document.activeElement;
            setOpen(!isOpen);
            // Keyboard users land inside the menu, and return to the button on close.
            if (isOpen) {
                setTimeout(function () { sidebar.querySelector('[data-sidebar-close]').focus(); }, 320);
            }
        }

        document.querySelectorAll('[data-sidebar-toggle], #menuToggle').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                toggle();
            });
        });

        sidebar.querySelectorAll('[data-sidebar-close]').forEach(function (button) {
            button.addEventListener('click', function () { setOpen(false); });
        });

        overlay.addEventListener('click', function () { setOpen(false); });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && isOpen) {
                setOpen(false);
                if (opener) opener.focus();
            }
        });

        // Close after tapping a link on a small screen.
        sidebar.querySelectorAll('a.nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.matchMedia('(max-width: 991.98px)').matches) setOpen(false);
            });
        });

        // Widening the window while the menu is open must not leave the page locked.
        window.matchMedia('(min-width: 992px)').addEventListener('change', function (event) {
            if (event.matches && isOpen) setOpen(false);
        });
    });
</script>

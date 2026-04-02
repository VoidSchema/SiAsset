<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['status'])) {
    header("Location: /?pg=login");
    exit;
}

$nama = $_SESSION['nama'] ?? 'User';
$role = $_SESSION['role'] ?? 'STAFF';
$username = $_SESSION['username'] ?? '';
?>
 
 <header class="d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-light border d-lg-none" id="mobileToggle">
            <i data-lucide="menu"></i>
        </button>
        <div class="d-none d-md-block">
            <div class="text-muted small fw-bold">Pages / Overview</div>
            <div class="fw-bold text-dark">Dashboard</div>
        </div>
    </div>

    <div class="d-flex align-items-center gap-4">
        <button class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center text-dark border" id="themeToggle" style="width: 40px; height: 40px; transition: all 0.3s;" title="Toggle Dark/Light Mode">
            <i data-lucide="moon" id="themeIcon" style="width: 18px; height: 18px;"></i>
        </button>
        <div class="dropdown">
            <div class="d-flex align-items-center gap-3 cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                <div class="text-end d-none d-sm-block">
                    <p class="mb-0 fw-bold small"><?= htmlspecialchars($nama) ?></p>
                    <p class="mb-0 text-muted" style="font-size: 0.7rem;">
                        <?= htmlspecialchars($role) ?>
                    </p>

                </div>
                <img src="https://ui-avatars.com/api/?name=Alex+Morgan&background=4f46e5&color=fff" width="40" height="40" class="rounded-circle border border-2 border-white shadow-sm">
            </div>

            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-premium mt-2">
                <li class="px-3 py-2 border-bottom mb-2 bg-light rounded-top">
                    <p class="mb-0 fw-bold small"><?= htmlspecialchars($nama) ?></p>
                    <p class="mb-0 text-muted" style="font-size: 0.7rem;">
                        <?= htmlspecialchars($role) ?>
                    </p>

                </li>
                <li><a class="dropdown-item dropdown-item-premium" href="#"><i data-lucide="user" size="16"></i> My Profile</a></li>
                <li><a class="dropdown-item dropdown-item-premium" href="#"><i data-lucide="credit-card" size="16"></i> Billing</a></li>
                <li><a class="dropdown-item dropdown-item-premium" href="#"><i data-lucide="settings" size="16"></i> Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item dropdown-item-premium text-danger" href="?pg=logout"><i data-lucide="log-out" size="16"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</header>
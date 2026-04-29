<?php
$profile = $profile ?? $user ?? [];
$username = $profile['username'] ?? session()->get('username') ?? 'Guest';
$email = $profile['email'] ?? session()->get('email') ?? 'Not available';
$role = $profile['role'] ?? session()->get('role') ?? 'visitor';
$loggedIn = session()->get('logged_in');
$initials = strtoupper(substr((string) $username, 0, 1));
$dashboardUrl = base_url('dashboard');
$marketplaceUrl = base_url('foodtrucks');
?>

<section class="py-4 py-lg-5">
    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="p-4 p-lg-5 text-white" style="background: linear-gradient(135deg, rgba(175, 54, 71, 0.96), rgba(88, 22, 31, 0.92));">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-auto">
                            <div class="rounded-circle bg-white text-danger d-flex align-items-center justify-content-center fw-bold shadow" style="width: 96px; height: 96px; font-size: 2rem;">
                                <?= esc($initials); ?>
                            </div>
                        </div>
                        <div class="col">
                            <p class="text-uppercase small fw-semibold mb-2 text-white-50">Account profile</p>
                            <h1 class="display-6 fw-bold mb-2"><?= esc($username); ?></h1>
                            <p class="lead mb-0">A clean summary of the current account and quick links back into the marketplace demo.</p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4 p-lg-5">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body p-4">
                                    <p class="text-uppercase text-muted small fw-semibold mb-2">Identity</p>
                                    <h2 class="h5 mb-3">Account details</h2>
                                    <p class="mb-3"><strong>Username:</strong><br><?= esc($username); ?></p>
                                    <p class="mb-3"><strong>Email:</strong><br><?= esc($email); ?></p>
                                    <p class="mb-0"><strong>Role:</strong><br><?= esc(str_replace('_', ' ', (string) $role)); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card border-0 bg-light h-100">
                                <div class="card-body p-4 d-flex flex-column">
                                    <p class="text-uppercase text-muted small fw-semibold mb-2">Status</p>
                                    <h2 class="h5 mb-3">Session overview</h2>
                                    <p class="mb-3">Login state: <strong><?= $loggedIn ? 'Signed in' : 'Guest session'; ?></strong></p>
                                    <p class="text-muted mb-4">Use the links below to return to the dashboard or continue browsing the marketplace.</p>
                                    <div class="d-grid gap-2 d-sm-flex mt-auto">
                                        <a href="<?= esc($dashboardUrl); ?>" class="btn btn-danger">Open Dashboard</a>
                                        <a href="<?= esc($marketplaceUrl); ?>" class="btn btn-outline-secondary">Browse Food Trucks</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

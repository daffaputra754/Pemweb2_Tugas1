<?php
// footer.php - 12 grid, Bootstrap Alerts
?>
<!-- Footer: 12 grid dengan Bootstrap Alerts -->
<div class="col-12 p-0 mt-auto">
    <div style="background:#1a1a2e;" class="py-3 px-4">
        <div class="alert alert-dark border-0 mb-2 py-2" style="background:rgba(255,255,255,0.05); color:#adb5bd;">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <i class="bi bi-person-circle me-2 text-info"></i>
                    <strong class="text-white">Personal Homepage</strong> &mdash; Dibuat dengan Bootstrap 5
                </div>
                <div class="col-md-6 text-md-end">
                    <small>
                        <i class="bi bi-github me-1"></i>
                        <i class="bi bi-instagram me-1 text-danger"></i>
                        <i class="bi bi-linkedin me-1 text-primary"></i>
                    </small>
                </div>
            </div>
        </div>
        <div class="alert alert-info border-0 py-1 mb-0 text-center" style="background:rgba(13,202,240,0.1); color:#6ea8fe; font-size:0.82rem;">
            <i class="bi bi-c-circle me-1"></i> <?= date('Y') ?> Personal Homepage &mdash; All Rights Reserved
        </div>
    </div>
</div>

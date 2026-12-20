</div> <!-- End of .main-content -->

<footer class="footer-custom">
    <div class="container text-center">
        <div class="row g-3 align-items-center justify-content-between">
            <div class="col-md-6 text-md-start">
                <div class="fw-bold text-white mb-1">
                    <i class="bi bi-mortarboard-fill text-warning me-1"></i> College Issue Reporting & Tracking System
                </div>
                <div class="small">A centralized campus maintenance & issue tracking portal.</div>
            </div>
            <div class="col-md-6 text-md-end small">
                <div>BCA Final Year Capstone Project &copy; <?= date("Y") ?></div>
                <div class="text-secondary">Built with PHP 8, MySQL & Bootstrap 5</div>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS (Local NPM with CDN Fallback) -->
<?php if (isset($has_local_bootstrap) && $has_local_bootstrap): ?>
    <script src="<?= $base_url ?>node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<?php else: ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<?php endif; ?>

<!-- Custom JS -->
<script src="<?= $base_url ?>js/script.js"></script>
</body>
</html>

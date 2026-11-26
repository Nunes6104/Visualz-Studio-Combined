<div class="dropup fixed-lang">
    <button class="btn btn-dark dropdown-toggle dropdown-toggle-split" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        🌐 <?= htmlspecialchars(trans('language.label')) ?>
    </button>
    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
        <li><a class="dropdown-item" href="/config/change_lang.php?lang=en"><?= htmlspecialchars(trans('language.english')) ?></a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="/config/change_lang.php?lang=pt"><?= htmlspecialchars(trans('language.portuguese')) ?></a></li>
    </ul>
</div>
<?php if (($page_context['type'] ?? '') === 'team'): ?>
<button class="scroll-top-button" type="button" aria-label="<?= htmlspecialchars(trans('nav.top')) ?>" title="<?= htmlspecialchars(trans('nav.top')) ?>">
    <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
</button>
<?php endif; ?>
<footer class="bg-dark text-white text-center py-3 mt-5 mx-auto">
    <section class="page-section">
        <div class="container">
            <div class="text-center">
                <p class="section-subheading text-white bebas-neue fs-1"><?= htmlspecialchars(trans('footer.social')) ?></p>
                <div class="col-lg-4 mx-auto">
                    <a class="btn btn-dark mx-3 shadow" href="<?= htmlspecialchars(site_content()['social_links']['facebook']) ?>" aria-label="Facebook" target="_blank">
                        <i class="fa-brands fa-facebook fa-2xl"></i>
                    </a>
                    <a class="btn btn-dark mx-3 shadow" href="<?= htmlspecialchars(site_content()['social_links']['instagram']) ?>" aria-label="Instagram" target="_blank">
                        <i class="fa-brands fa-instagram fa-2xl"></i>
                    </a>
                    <a class="btn btn-dark mx-3 shadow" href="<?= htmlspecialchars(site_content()['social_links']['tiktok']) ?>" aria-label="TikTok" target="_blank">
                        <i class="fa-brands fa-tiktok fa-2xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <hr>
    <img src="<?= htmlspecialchars(asset_url('assets/img/logoWhite.png')) ?>" alt="Visualz" style="width: 300px; max-width: 90%;" loading="lazy" decoding="async">
    <p>&copy; 2025 - <?= date('Y') ?> <?= htmlspecialchars($site_name) ?>. <?= htmlspecialchars(trans('footer.rights')) ?> <a class="ms-3" href="/privacy-policy.php"><?= htmlspecialchars(trans('footer.privacy')) ?></a></p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous"></script>
<script>
    (function () {
        const root = document.documentElement;

        window.addEventListener('pageshow', function () {
            root.classList.remove('page-exit');
        });

        const scrollTopButton = document.querySelector('.scroll-top-button');

        if (scrollTopButton) {
            scrollTopButton.addEventListener('click', function () {
                window.scrollTo({
                    top: 0,
                    behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'
                });
            });
        }

        document.addEventListener('click', function (event) {
            const target = event.target;

            if (!(target instanceof Element)) {
                return;
            }

            const link = target.closest('a[href]');

            if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || link.target === '_blank' || link.hasAttribute('download')) {
                return;
            }

            const destination = new URL(link.href, window.location.href);
            const isCurrentHash = destination.origin === window.location.origin
                && destination.pathname === window.location.pathname
                && destination.search === window.location.search
                && destination.hash;

            if (destination.origin !== window.location.origin || isCurrentHash) {
                return;
            }

            event.preventDefault();
            root.classList.add('page-exit');

            const exitDelay = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 320;
            window.setTimeout(function () {
                window.location.assign(destination.href);
            }, exitDelay);
        });
    }());
</script>
</body>
</html>

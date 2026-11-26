<?php
/**
 * Local variables.
 *
 * @var array $available_services
 */
?>

<div id="wizard-frame-1" class="wizard-frame" style="visibility: hidden;">
    <div class="frame-container">
        <h2 class="frame-title mt-md-5"><?= lang('service_and_provider') ?></h2>

        <div class="row frame-content">
            <div class="col col-md-8 offset-md-2">
                <div class="mb-3">
                    <!--<label for="select-service">
                        <strong><?= lang('service') ?></strong>
                    </label>-->

                    <div id="service-list" class="row g-3">
                        <?php
                            $manual_order = [
                                'Corte de Cabelo',
                                'Corte de Cabelo e Barba',
                                'Corte de Cabelo e Barba (bigode e pera)',
                                'Corte de Cabelo e Barba (toalha quente)', 
                                'Barba', 
                                'Barba Toalha Quente', 
                                'Limpeza de Pele', 
                                'Corte de Cabelo e Barba (toalha quente + limpeza de pele) PREMIUM'
                            ];

                            usort($available_services, function($a, $b) use ($manual_order) {
                            $posA = array_search($a['name'], $manual_order);
                            $posB = array_search($b['name'], $manual_order);
                            // Services not listed manually go to the end
                                if ($posA === false) $posA = PHP_INT_MAX;
                                if ($posB === false) $posB = PHP_INT_MAX;

                                return $posA <=> $posB;
                            });
                        
                        foreach ($available_services as $service): ?>
                            <div class="col-12 d-flex justify-content-between align-items-center p-3 border rounded shadow-xl service-item" 
                                data-service-id="<?= $service['id'] ?>">
                                
                                <!-- Left side: service name and price -->
                                <div class="service-info">
                                    <h5 class="mb-1"><b><?= lang($service['name']) ?></b></h5>
                                    <?php if (!empty($service['price'])): ?>
                                        <p class="mb-0 text-muted"><?= e($service['price']) ?> €</p>
                                    <?php endif; ?>
                                </div>

                                <!-- Right side: book button -->
                                <button type="button" 
                                        class="btn btn-secondary rounded-pill px-4 border book-service-btn">
                                    <?= lang('book') ?>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Hidden select (to keep compatibility with existing JS) -->
                    <select id="select-service" class="form-select d-none">
                        <option value=""><?= lang('please_select') ?></option>
                        <?php foreach ($available_services as $service): ?>
                            <option value="<?= $service['id'] ?>"><?= e($service['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php slot('after_select_service'); ?>

                <div class="mb-3" >
                    <!--<label for="select-provider">
                        <strong><?= lang('provider') ?></strong>
                    </label>-->

                    <!-- Keep hidden select for compatibility -->
                    <select id="select-provider" class="form-select d-none">
                        <option value=""><?= lang('please_select') ?></option>
                        <?php foreach ($available_providers as $provider): ?>
                            <option value="<?= $provider['id'] ?>"><?= e($provider['first_name'] . ' ' . $provider['last_name']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <div id="provider-list" class="row justify-content-center text-center g-2 mb-4" hidden>
                        <!-- JS Bellow -->
                    </div>
                 
                </div>
                <?php
                    ensure_local_images(
                        'assets/img/team/any-provider.jpg',
                        ...array_map(fn($provider) => 'assets/img/team/' . (int) $provider['id'] . '.jpg', vars('available_providers') ?? []),
                    );
                ?>
                <script>
                window.visualzTeamImageBaseUrl = <?= json_encode(visualz_public_base_url() . '/assets/img/team/') ?>;

                document.addEventListener('DOMContentLoaded', () => {
                    const serviceList = document.getElementById('service-list');
                    const selectService = document.getElementById('select-service');
                    const backBtn = document.getElementById('btn-back-service');
                    const providerList = document.getElementById('provider-list');
                    const providerSelect = document.getElementById('select-provider');

                    function fadeOut(element) {
                        element.style.opacity = '0';
                        element.style.transition = 'opacity 0.4s ease-in-out';
                        setTimeout(() => element.hidden = true, 400);
                    }
                    function fadeIn(element) {
                        element.hidden = false;
                        element.style.opacity = '0';
                        element.style.transition = 'opacity 0.4s ease-in-out';
                        requestAnimationFrame(() => element.style.opacity = '1');
                    }
                    function scrollToTop() {
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }


                    // When providers are loaded into the dropdown
                    const observer = new MutationObserver(() => {
                        providerList.innerHTML = '';

                        // Get all <option> items except the first one
                        let options = Array.from(providerSelect.options).slice(1);

                        let numeric = options.filter(o => !isNaN(o.value));
                        let anyProvider = options.find(o => o.value === "any-provider");

                        numeric.sort((a, b) => Number(a.value) - Number(b.value));
                        numeric.forEach(o => addProvider(o.value, o.text));

                        // Add "any-provider" at the end
                        if (anyProvider) addProvider(anyProvider.value, anyProvider.text);
                        function addProvider(id, name) {
                            const div = document.createElement('div');
                            div.className = 'col-12 col-md-3 flex-column m-4 provider-item';
                            div.dataset.providerId = id;

                            div.innerHTML = `
                                <div class="provider-image-wrapper mb-2">
                                    <img src="${window.visualzTeamImageBaseUrl}${id}.jpg"
                                        alt="${name}"
                                        class="provider-image img-fluid rounded-circle shadow">
                                </div>
                                <h4 class="fw-semibold text-center">${name}</h4>
                            `;

                            providerList.appendChild(div);
                        }
                    });

                    // Watch for changes in the provider select (it’s updated by Easy!Appointments JS)
                    observer.observe(providerSelect, { childList: true });

                    document.querySelectorAll('.book-service-btn').forEach(button => {
                        button.addEventListener('click', function () {
                            const serviceItem = this.closest('.service-item');
                            const serviceId = serviceItem.dataset.serviceId;

                            // Select service in hidden dropdown
                            selectService.value = serviceId;
                            selectService.dispatchEvent(new Event('change'));

                            // Transition: hide services, show providers
                            fadeOut(serviceList);
                            setTimeout(() => fadeIn(providerList), 400);
                            setTimeout(() => fadeIn(backBtn), 400);
                            scrollToTop();
                        });
                    });

                    providerList.addEventListener('click', function (e) {
                        const item = e.target.closest('.provider-item');
                        if (!item) return; // clicked outside a provider item

                        const providerId = item.dataset.providerId;

                        // Select provider in hidden dropdown
                        providerSelect.value = providerId;
                        providerSelect.dispatchEvent(new Event('change'));

                        // Visual highlight
                        providerList.querySelectorAll('.provider-item').forEach(i => i.classList.remove('selected'));
                        item.classList.add('selected');

                        // Click the "next" button of frame 1
                        $("#wizard-frame-1 .button-next[data-step_index='1']").trigger("click");
                    });

                    
                    backBtn.addEventListener('click', () => {
                        // Go back with transition
                        fadeOut(providerList);
                        fadeOut(backBtn);
                        setTimeout(() => fadeIn(serviceList), 400);
                        scrollToTop();
                    });
                });
                </script>

                <style>
                    .provider-item {
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        cursor: pointer;
                        transition: all 0.3s ease-in-out;
                    }
                    .provider-item h4 {
                        font-size: 1rem;
                    }
                    .provider-item:hover {
                        transform: scale(1.05);
                    }
                    .provider-image-wrapper {
                        width: 150px !important;
                        height: 150px !important;
                        overflow: hidden;
                    }
                    .provider-image {
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                    }
                    .provider-item.selected .provider-image {
                        border: 5px solid #1e1e1eff;
                    }

                    
                    .service-item {
                        background-color: #d8dbdfff;
                        opacity: 0.85;
                        transition: all 0.3s ease-in-out;
                    }
                    .service-item:hover {
                        opacity: 1;
                    }
                    .book-service-btn {
                        font-weight: 600;
                        transition: all 0.4s ease-in-out;
                    }
                    .book-service-btn:hover {
                        color: white;
                        background-color: black;
                    }
                </style>

                <?php slot('after_select_provider'); ?>

                <div id="service-description" class="shadow">
                    <!-- JS -->
                </div>

                <?php slot('after_service_description'); ?>

            </div>
        </div>
    </div>

    <div class="command-buttons">
        <span>&nbsp;</span>
        <button id="btn-back-service" class="btn btn-outline-secondary text-light" hidden>
            <i class="fas fa-chevron-left me-2"></i>
            <?= lang('back') ?>
        </button>
        
        <button type="button" id="button-next-1" class="btn button-next btn-dark d-none"
            data-step_index="1" aria-hidden="true" tabindex="-1">
            <?= lang('next') ?>
            <i class="fas fa-chevron-right ms-2"></i>
        </button>
    </div>
</div>

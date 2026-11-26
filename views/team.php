<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/content.php';

$team_slug = $team_slug ?? null;
$member = is_string($team_slug) ? team_member_content($team_slug) : null;

if ($member === null) {
	http_response_code(404);
	exit('Team member not found.');
}

$locale = current_locale();
$services = site_content()['team_services'][$team_slug][$locale];

$page_context = [
	'type' => 'team',
	'canonical_path' => 'team/' . $team_slug . '.php',
	'title' => $site_name . ' | ' . $member['name'],
	'description' => implode(' ', $member['bio'][$locale]),
];

include __DIR__ . '/../includes/header.php';
?>
<div class="page-index">
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="team-hero-shell">
	<div id="backgroundCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000" aria-hidden="true">
		<div class="carousel-inner">
			<div class="carousel-item active">
				<img src="<?= htmlspecialchars(asset_url('assets/img/background1.jpeg')) ?>" alt="" loading="eager" decoding="async">
			</div>
<?php for ($backgroundImage = 2; $backgroundImage <= 6; $backgroundImage++): ?>
			<div class="carousel-item">
				<img src="<?= htmlspecialchars(asset_url('assets/img/background' . $backgroundImage . '.jpeg')) ?>" alt="" loading="lazy" decoding="async">
			</div>
<?php endfor; ?>
		</div>
	</div>

	<div class="container content">
	<div class="row align-items-center content-overlay">
		<div class="col-12 col-md-6">
			<img src="<?= htmlspecialchars(asset_url($member['image'])) ?>" alt="<?= htmlspecialchars($member['name']) ?>" class="team-hero-image" loading="eager" fetchpriority="high" decoding="async">
		</div>
		<div class="col-12 col-md-6 mt-3">
			<h2><?= htmlspecialchars($member['name']) ?></h2>
<?php foreach ($member['bio'][$locale] as $index => $paragraph): ?>
			<p class="rajdhani-light<?= $index === 0 ? ' mt-4' : '' ?>"><?= htmlspecialchars($paragraph) ?></p>
<?php endforeach; ?>
		</div>
	</div>
	</div>
</div>

<section class="container services reveal-top">
	<div id="services">
		<h2 class="text-center"><?= htmlspecialchars(trans('team.services.title')) ?></h2>
		<div class="row g-4">
<?php foreach ($services as $service): ?>
			<div class="col-md-4">
				<div class="card service-card">
					<img src="<?= htmlspecialchars(asset_url($service['image'])) ?>" class="card-img-top" alt="<?= htmlspecialchars($service['alt']) ?>" loading="lazy" decoding="async">
					<div class="card-body">
						<h5 class="card-title"><?= htmlspecialchars($service['title']) ?></h5>
						<ul>
<?php foreach ($service['items'] as $item): ?>
							<li><?= htmlspecialchars($item) ?></li>
<?php endforeach; ?>
						</ul>
					</div>
				</div>
			</div>
<?php endforeach; ?>
		</div>
	</div>
</section>
</div>
</div>
<script>
  function revealElements() {
    const reveals = document.querySelectorAll('.reveal, .reveal-top, .reveal-book, .reveal-left, .reveal-right');

    for (let i = 0; i < reveals.length; i++) {
      const windowHeight = window.innerHeight;
      const elementTop = reveals[i].getBoundingClientRect().top;
      const revealPoint = 150;

      if (elementTop < windowHeight - revealPoint) {
        reveals[i].classList.add('active');
      } else {
        reveals[i].classList.remove('active');
      }
    }
  }

  window.addEventListener('scroll', revealElements);
  window.addEventListener('load', revealElements);
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
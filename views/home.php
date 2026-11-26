<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/content.php';

$page_context = [
	'type' => 'home',
	'canonical_path' => 'index.php',
	'title' => $site_name,
	'description' => trans('meta.description'),
];

$content = site_content();
$locale = current_locale();

$heroRandomImagePool = [
	'studio1.jpeg',
	'studio2.jpeg',
	'studio3.jpeg',
	'studio4.jpeg',
	'studio5.jpeg',
	'studio6.jpeg',
	'studio7.jpeg',
	'studio8.jpeg',
	'studio9.jpeg',
	'studio10.jpeg',
	'studio11.jpeg',
	'studio12.jpeg',
];

shuffle($heroRandomImagePool);

$heroFirstImage = 'main.jpeg';
$heroSecondImage = $heroRandomImagePool[0];
$heroThirdImage = $heroRandomImagePool[1];

include __DIR__ . '/../includes/header.php';
?>
<div class="page-index">
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container mt-3 rajdhani-light">
	<!--<img src="<?= htmlspecialchars(asset_url('assets/img/main.jpeg')) ?>" class="img-fluid shadow-lg mb-4" alt="Visualz Studio interior">-->
	<div class="row align-items-center text-start">
		<div class="col-12 col-md-6">
			<img src="<?= htmlspecialchars(asset_url('assets/img/' . $heroFirstImage)) ?>" class="img-fluid shadow-lg fixed-img" alt="Visualz Studio interior" loading="eager" fetchpriority="high" decoding="async">
		</div>

		<div class="col-12 col-md-6 mt-4">
			<p class="fs-2 ms-2 mb-0 reveal-right"><b><?= htmlspecialchars(trans('home.hero.top')) ?></b></p>
			<img src="<?= htmlspecialchars(asset_url('assets/img/' . $heroSecondImage)) ?>" class="img-fluid shadow-lg fixed-img" alt="Visualz Studio chair" loading="eager" decoding="async">
		</div>
	</div>

	<div class="row align-items-center text-center">
		<div class="col-12 col-md-6 mb-3 mt-4">
			<p class="fs-2 text-start text-md-end ms-2 mb-0 reveal-left"><b><?= htmlspecialchars(trans('home.hero.bottom')) ?></b></p>
			<img src="<?= htmlspecialchars(asset_url('assets/img/' . $heroThirdImage)) ?>" class="img-fluid shadow-lg fixed-img" alt="Visualz Studio work area" loading="eager" decoding="async">
		</div>
		<div class="col-12 col-md-6 reveal-book">
			<h1><?= htmlspecialchars(trans('home.hero.book')) ?></h1>
		</div>
	</div>
</div>

<div class="team-section">
<div class="container" id="team">
	<h2 class="soft-white-shadow"><?= htmlspecialchars(trans('home.team.title')) ?><i class="fa-solid fa-scissors fa-rotate-90 fa-2xs ms-2"></i></h2>
	<div class="row row-cols-1 row-cols-md-3 g-4 reveal">
<?php foreach ($content['home_cards'] as $card): ?>
		<div class="col">
			<div class="card custom-card">
				<img src="<?= htmlspecialchars(asset_url($card['image'])) ?>" class="card-img-top shadow-lg" alt="<?= htmlspecialchars($card['name']) ?>" loading="lazy" decoding="async">
				<div class="card-body">
					<h5 class="card-title"><b><?= htmlspecialchars($card['name']) ?></b></h5>
					<p class="card-text"><?= htmlspecialchars($card['description'][$locale]) ?></p>
					<div class="container text-center">
						<div class="d-flex justify-content-center gap-3">
							<a type="button" class="btn btn-outline-dark" href="<?= htmlspecialchars(team_member_url($card['slug'])) ?>"><b><?= htmlspecialchars(trans('home.card.about')) ?></b></a>
							<a type="button" class="btn btn-outline-secondary" href="<?= htmlspecialchars(appointments_url($card['provider'])) ?>"><b><?= htmlspecialchars(trans('home.card.book')) ?></b></a>
						</div>
					</div>
				</div>
			</div>
		</div>
<?php endforeach; ?>
	</div>
	<br>
</div>
</div>

<div class="container mt-5" id="Social">
	<hr>
	<h2><?= htmlspecialchars(trans('home.contacts.title')) ?></h2>
	<br>
</div>
<div class="row align-items-center px-2 px-md-4 py-2 g-3 g-lg-0">
	<div class="col-12 col-lg reveal-right">
		<div class="container">
			<div class="text-center text-lg-end me-lg-3">
				<b><h3 class="section-subheading text-muted fs-1"><i class="fa-solid fa-calendar-days fs-2 me-2"></i><?= htmlspecialchars(trans('home.hours.title')) ?></h3>
				<div class="mt-2">
					<p class="fs-4 mb-0"><i class="fa-solid fa-clock fs-5 me-2"></i><?= htmlspecialchars(trans('home.hours.weekdays')) ?></p>
					<p class="fs-4 mb-0"><i class="fa-solid fa-clock fs-5 me-2"></i><?= htmlspecialchars(trans('home.hours.saturday')) ?></p>
					<p class="fs-4"><i class="fa-solid fa-clock fs-5 me-2"></i><?= htmlspecialchars(trans('home.hours.sunday')) ?></p>
				</div>
				</b>
				<br>
				<ul class="list-unstyled social-hover">
					<li>
						<b><h3 class="section-subheading text-muted fs-2 mb-0"><i class="fa-solid fa-inbox fs-4 me-2"></i><?= htmlspecialchars(trans('home.email')) ?></h3></b>
						<a class="fs-4" href="mailto:<?= htmlspecialchars($content['contact']['email']) ?>"><?= htmlspecialchars($content['contact']['email']) ?></a>
					</li>

					<li class="mt-2">
						<b><h3 class="section-subheading text-muted fs-2 mb-0"><i class="fa-solid fa-phone fs-4 me-2"></i><?= htmlspecialchars(trans('home.phone')) ?></h3></b>
						<ul class="list-unstyled mb-0">
							<li><a class="fs-4" href="tel:<?= htmlspecialchars($content['contact']['phone']) ?>"><?= htmlspecialchars($content['contact']['phone_label']) ?></a></li>
						</ul>
					</li>

					<li class="mt-2">
						<b><h3 class="section-subheading text-muted fs-2 mb-0"><i class="fa-solid fa-location-pin fs-4 me-2"></i><?= htmlspecialchars(trans('home.address')) ?></h3></b>
						<ul class="list-unstyled mb-0">
							<li>
								<a class="fs-4 mb-0" href="<?= htmlspecialchars($content['contact']['maps_url']) ?>" target="_blank">
									<?= htmlspecialchars($content['contact']['address']) ?>
								</a>
							</li>
							<li>
								<a class="fs-4 mb-0" href="<?= htmlspecialchars($content['contact']['review_url']) ?>" target="_blank">
									<?= htmlspecialchars(trans('home.review')) ?>
								</a>
							</li>
						</ul>
					</li>
				</ul>
			</div>
		</div>
	</div>

	<div class="d-none d-lg-block vr ps-0 pe-0 m-3"></div>
	<div class="d-block d-lg-none"><hr></div>

	<div class="col-12 col-lg text-center text-lg-start ms-lg-3 reveal-left">
		<iframe src="<?= htmlspecialchars($content['contact']['map_embed_url']) ?>" width="650" height="500" style="border:0; max-width: 100%; justify-content: center;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
	</div>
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
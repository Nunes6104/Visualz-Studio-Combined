<?php

function site_content(): array
{
	static $content;

	if ($content !== null) {
		return $content;
	}

	$content = [
		'home_cards' => [
			[
				'slug' => 'diogo',
				'image' => 'assets/img/team/diogo.jpg',
				'name' => 'Diogo Martins',
				'provider' => 2,
				'description' => [
					'en' => 'Precision, care, and personality in every cut.',
					'pt' => 'Precisão, cuidado e personalidade em cada corte.',
				],
			],
			[
				'slug' => 'almeida',
				'image' => 'assets/img/team/china.jpg',
				'name' => 'Miguel Almeida',
				'provider' => 3,
				'description' => [
					'en' => 'Consistency in every cut.',
					'pt' => 'Consistência em cada corte.',
				],
			],
			[
				'slug' => 'tipote',
				'image' => 'assets/img/team/tipote.jpg',
				'name' => 'Claudio Tipote',
				'provider' => 5,
				'description' => [
					'en' => 'Details that make the difference.',
					'pt' => 'Detalhes que fazem a diferença.',
				],
			],
		],
		'team_members' => [
			'diogo' => [
				'name' => 'Diogo Martins',
				'image' => 'assets/img/team/diogo2.jpg?v=2',
				'provider' => 2,
				'bio' => [
					'en' => [
						'Founder of Visualz Studio.',
						"Dedicated to creating personalized looks, every haircut is an opportunity to express personality, and I'm here to help you find the perfect style for you.",
					],
					'pt' => [
						'Criador da Visualz Studio.',
						'Dedicado a criar visuais personalizados, cada corte é uma oportunidade de expressar personalidade e estou aqui para ajudar a encontrar o visual perfeito para ti.',
					],
				],
			],
			'almeida' => [
				'name' => 'Miguel Almeida',
				'image' => 'assets/img/team/china2.jpg',
				'provider' => 3,
				'bio' => [
					'en' => [
						'As a professional barber, I work with precision in every cut, pay close attention to detail, and value listening to the client to achieve the best result.',
					],
					'pt' => [
						'Como barbeiro profissional, trabalho com precisão no corte, atenção ao detalhe e valorizo ouvir o cliente para alcançar o melhor resultado.',
					],
				],
			],
			'tipote' => [
				'name' => 'Claudio Tipote',
				'image' => 'assets/img/team/tipote2.jpg',
				'provider' => 5,
				'bio' => [
					'en' => [
						'Barber focused on detail and on a natural, confident style. Clean cuts, good energy, and always that personal touch in the final result.',
					],
					'pt' => [
						'Barbeiro focado em detalhes e num estilo natural e confiante. Cortes limpos, boa energia e sempre aquele toque pessoal no resultado.',
					],
				],
			],
		],
		'team_services' => [
			'diogo' => [
				'en' => [
					[
						'image' => 'assets/img/services/diogoh.jpeg',
						'alt' => 'Haircut',
						'title' => 'Classic Haircut',
						'items' => [
							'Haircut',
							'Haircut and beard',
							'Haircut and beard (mustache and goatee)',
							'Haircut and beard (hot towel)',
						],
					],
					[
						'image' => 'assets/img/services/diogof.jpeg',
						'alt' => 'Beard',
						'title' => 'Beard Styling',
						'items' => [
							'Beard',
							'Beard with hot towel',
						],
					],
					[
						'image' => 'assets/img/services/diogof.jpeg',
						'alt' => 'Facial',
						'title' => 'Full Pack',
						'items' => [
							'Facial cleansing',
							'Haircut and beard (hot towel + facial cleansing) PREMIUM',
							'Coloring and bleaching (price upon request)',
						],
					],
				],
				'pt' => [
					[
						'image' => 'assets/img/services/diogoh.jpeg',
						'alt' => 'Haircut',
						'title' => 'Corte de cabelo',
						'items' => [
							'Corte de cabelo',
							'Corte de cabelo e barba',
							'Corte de cabelo e barba (bigode e pera)',
							'Corte de cabelo e barba (toalha quente)',
						],
					],
					[
						'image' => 'assets/img/services/diogof.jpeg',
						'alt' => 'Barba',
						'title' => 'Barba',
						'items' => [
							'Barba',
							'Barba toalha quente',
						],
					],
					[
						'image' => 'assets/img/services/diogof.jpeg',
						'alt' => 'Facial',
						'title' => 'Pack Completo',
						'items' => [
							'Limpeza de pele',
							'Corte de cabelo e barba (toalha quente+ limpeza de pele) PREMIUM',
							'Coloração e descoloração (preço sob consulta)',
						],
					],
				],
			],
			'almeida' => [
				'en' => [
					[
						'image' => 'assets/img/services/almeidah.jpeg',
						'alt' => 'Haircut',
						'title' => 'Classic Haircut',
						'items' => [
							'Haircut',
							'Haircut and beard',
							'Haircut and beard (mustache and goatee)',
							'Haircut and beard (hot towel)',
						],
					],
					[
						'image' => 'assets/img/services/almeidab.jpeg',
						'alt' => 'Beard',
						'title' => 'Beard Styling',
						'items' => [
							'Beard',
							'Beard with hot towel',
						],
					],
					[
						'image' => 'assets/img/services/almeidaf.jpeg',
						'alt' => 'Facial',
						'title' => 'Full Pack',
						'items' => [
							'Facial cleansing',
							'Haircut and beard (hot towel + facial cleansing) PREMIUM',
							'Coloring and bleaching (price upon request)',
						],
					],
				],
				'pt' => [
					[
						'image' => 'assets/img/services/almeidah.jpeg',
						'alt' => 'Haircut',
						'title' => 'Corte de cabelo',
						'items' => [
							'Corte de cabelo',
							'Corte de cabelo e barba',
							'Corte de cabelo e barba (bigode e pera)',
							'Corte de cabelo e barba (toalha quente)',
						],
					],
					[
						'image' => 'assets/img/services/almeidab.jpeg',
						'alt' => 'Barba',
						'title' => 'Barba',
						'items' => [
							'Barba',
							'Barba toalha quente',
						],
					],
					[
						'image' => 'assets/img/services/almeidaf.jpeg',
						'alt' => 'Facial',
						'title' => 'Pack Completo',
						'items' => [
							'Limpeza de pele',
							'Corte de cabelo e barba (toalha quente+ limpeza de pele) PREMIUM',
							'Coloração e descoloração (preço sob consulta)',
						],
					],
				],
			],
			'tipote' => [
				'en' => [
					[
						'image' => 'assets/img/services/tipoteh.jpeg',
						'alt' => 'Haircut',
						'title' => 'Classic Haircut',
						'items' => [
							'Haircut',
							'Haircut and beard',
							'Haircut and beard (mustache and goatee)',
							'Haircut and beard (hot towel)',
						],
					],
					[
						'image' => 'assets/img/services/tipoteb.jpeg',
						'alt' => 'Beard',
						'title' => 'Beard Styling',
						'items' => [
							'Beard',
							'Beard with hot towel',
						],
					],
					[
						'image' => 'assets/img/services/tipotef.jpeg',
						'alt' => 'Facial',
						'title' => 'Full Pack',
						'items' => [
							'Facial cleansing',
							'Haircut and beard (hot towel + facial cleansing) PREMIUM',
							'Coloring and bleaching (price upon request)',
						],
					],
				],
				'pt' => [
					[
						'image' => 'assets/img/services/tipoteh.jpeg',
						'alt' => 'Haircut',
						'title' => 'Corte de cabelo',
						'items' => [
							'Corte de cabelo',
							'Corte de cabelo e barba',
							'Corte de cabelo e barba (bigode e pera)',
							'Corte de cabelo e barba (toalha quente)',
						],
					],
					[
						'image' => 'assets/img/services/tipoteb.jpeg',
						'alt' => 'Barba',
						'title' => 'Barba',
						'items' => [
							'Barba',
							'Barba toalha quente',
						],
					],
					[
						'image' => 'assets/img/services/tipotef.jpeg',
						'alt' => 'Facial',
						'title' => 'Pack Completo',
						'items' => [
							'Limpeza de pele',
							'Corte de cabelo e barba (toalha quente+ limpeza de pele) PREMIUM',
							'Coloração e descoloração (preço sob consulta)',
						],
					],
				],
			],
		],
		'contact' => [
			'email' => 'info@visualz-studio.com',
			'phone' => '+351928367186',
			'phone_label' => '+351 928 367 186',
			'address' => 'Estrada da Arruda 27, 2615-046 Alverca do Ribatejo',
			'maps_url' => 'https://maps.app.goo.gl/oE34Z8EAekG7XRg58',
			'review_url' => 'https://g.page/r/CVfIEOlGV7VyEBM/review',
			'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3104.8550276402943!2d-9.0394563!3d38.904430399999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd1929d0e1e83bdd%3A0x72b55746e910c857!2sVisualz%20Studio!5e0!3m2!1spt-PT!2spt!4v1760901093784!5m2!1spt-PT!2spt',
		],
		'social_links' => [
			'facebook' => 'https://www.facebook.com/profile.php?id=61587743496320',
			'instagram' => 'https://www.instagram.com/visualzstudio.barbershop/',
			'tiktok' => 'https://www.tiktok.com/@visualzstudio.barbershop',
			'linktree' => 'https://linktr.ee/visualzstudio',
		],
		'keywords' => 'Visualz, Visualz Studio, visualz, visualz studio, barber, barbershop, barbearia, tattoos, tattoo studio, tatuadores, estudio de tatuadores, Lisbon, Alverca, Brejo',
		'telephone' => '+351 928 367 186',
		'structured_address' => [
			'streetAddress' => 'Estr. Arruda 2, 2615-328',
			'addressLocality' => 'Alverca do Ribatejo',
			'addressCountry' => 'PT',
		],
	];

	return $content;
}

function team_member_content(string $slug): ?array
{
	$content = site_content();

	return $content['team_members'][$slug] ?? null;
}
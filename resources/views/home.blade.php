<x-default-layout>

	@section('title')
	Home
	@endsection

	@section('breadcrumbs')
	{{ Breadcrumbs::render('home') }}
	@endsection

	<style>
		.welcome-card-modern {
			border: 1px solid var(--bs-border-color);
			border-radius: 20px;
			box-shadow: 0 15px 35px -10px rgba(15, 23, 42, 0.05);
		}

		[data-bs-theme="dark"] .welcome-card-modern {
			box-shadow: 0 15px 35px -10px rgba(0, 0, 0, 0.35);
		}

		.hero-banner-wrapper {
			position: relative;
			border-radius: 18px;
			overflow: hidden;
			box-shadow: 0 20px 35px -12px rgba(0, 85, 150, 0.18);
		}

		.hero-banner-img {
			width: 100%;
			height: 380px;
			object-fit: cover;
			object-position: center;
			transition: transform 0.6s ease;
		}

		.hero-banner-wrapper:hover .hero-banner-img {
			transform: scale(1.02);
		}

		.hero-banner-overlay {
			position: absolute;
			inset: 0;
			background: linear-gradient(180deg,
					rgba(15, 41, 74, 0.08) 0%,
					rgba(15, 41, 74, 0.50) 65%,
					rgba(9, 21, 38, 0.90) 100%);
			display: flex;
			align-items: flex-end;
			padding: 2rem;
		}

		.sambutan-box {
			background-color: var(--bs-gray-100);
			border-left: 4px solid #0066b2;
			border-radius: 0 16px 16px 0;
			padding: 2rem 2.25rem;
			transition: background-color 0.25s ease;
		}

		[data-bs-theme="dark"] .sambutan-box {
			background-color: rgba(255, 255, 255, 0.03);
			border-left-color: #38bdf8;
		}

		@media (max-width: 768px) {
			.hero-banner-img {
				height: 240px;
			}

			.hero-banner-overlay {
				padding: 1.25rem;
			}

			.sambutan-box {
				padding: 1.5rem;
			}
		}
	</style>

	<!--begin::About card-->
	<div class="card welcome-card-modern">
		<!--begin::Body-->
		<div class="card-body p-8 p-lg-15">

			<!--begin::Header-->
			<div class="text-center mw-750px mx-auto mb-12">
				<span class="badge badge-light-primary fw-bold px-4 py-2 mb-3 rounded-pill fs-7">
					BPS Kabupaten Aceh Barat
				</span>
				<h1 class="fs-2hx fw-bolder text-gray-900 mb-4">Selamat Datang di SIRASAKA</h1>
				<p class="fs-5 text-gray-600 fw-medium lh-lg mb-3">
					Sistem Informasi Rekam Arsip dan Administrasi BPS Kabupaten Aceh Barat.
					Semoga sistem ini memberikan kemudahan dan manfaat bagi seluruh pengguna.
				</p>
				<div class="d-inline-block bg-light-warning text-warning px-4 py-2 rounded-3 fs-7 fst-italic fw-semibold">
					"Sira dan saka bumbu kehidupan, tapi berlebihan bisa jadi ancaman."
				</div>
			</div>
			<!--end::Header-->

			<!--begin::Hero Banner Image-->
			<div class="hero-banner-wrapper mb-12">
				<img
					class="hero-banner-img"
					src="{{ asset('assets/media/stock/1600x800/img-6.jpeg') }}"
					alt="SIRASAKA BPS Kabupaten Aceh Barat" />
				<div class="hero-banner-overlay">
					<div class="text-white">
						<span class="badge bg-primary text-white fw-semibold mb-2 px-3 py-1">Digitalisasi Administrasi</span>
						<h4 class="text-white fw-bold fs-3 mb-1">Tertib Arsip, Akuntabel, dan Terintegrasi</h4>
						<p class="text-white text-opacity-75 fs-7 mb-0">
							Mendukung tata kelola administrasi dan keuangan yang cepat, aman, serta terdokumentasi dengan baik.
						</p>
					</div>
				</div>
			</div>
			<!--end::Hero Banner Image-->

			<!--begin::Sambutan Section-->
			<div class="sambutan-box fs-5 fw-normal text-gray-700 lh-lg">
				<div class="d-flex align-items-center mb-5">
					<div class="symbol symbol-45px me-4">
						<span class="symbol-label bg-primary text-white fw-bold fs-4">
							<i class="ki-outline ki-message-text-2 fs-2 text-white"></i>
						</span>
					</div>
					<div>
						<h5 class="fw-bolder text-gray-900 mb-0">Kata Sambutan</h5>
						<span class="text-muted fs-7">Pengantar Penggunaan Aplikasi SIRASAKA</span>
					</div>
				</div>

				<p class="mb-6" style="text-align: justify;">
					Puji syukur dipersembahkan ke hadirat Allah Subhanahu wa Ta'ala, atas limpahan rahmat-Nya sehingga Tim BPS Aceh Barat mampu membangun
					aplikasi <strong>SIRASAKA</strong> dengan baik. Selanjutnya saya sampaikan apresiasi setinggi-tingginya untuk Tim yang telah bekerja keras dan bekerja cerdas
					membangun aplikasi ini dengan berbagai upaya, dengan harapan dapat memberikan manfaat untuk BPS Aceh Barat yang lebih baik.
				</p>

				<p class="mb-6" style="text-align: justify;">
					SIRASAKA merupakan jawaban atas berbagai kebutuhan dalam penyelenggaraan administrasi di BPS Kabupaten Aceh Barat. Aplikasi ini dibangun
					sebagai pelengkap dari aplikasi yang sudah ada, yang diharapkan mempermudah pegawai BPS Kabupaten Aceh Barat dalam penatausahaan administrasi keuangan.
					Harapannya, semoga aplikasi ini dapat digunakan dengan optimal dalam menunjang kegiatan dan tertib administrasi di BPS Kabupaten Aceh Barat.
				</p>

				<p class="mb-6">
					Demikian, wassalamu'alaikum warahmatullahi wabarakatuh.
				</p>

				<div class="pt-2 border-top border-gray-300 d-inline-block">
					<span class="fw-bolder text-gray-900 fs-6 fst-italic">~ Kepala BPS Kabupaten Aceh Barat</span>
				</div>
			</div>
			<!--end::Sambutan Section-->

		</div>
		<!--end::Body-->
	</div>
	<!--end::About card-->

</x-default-layout>
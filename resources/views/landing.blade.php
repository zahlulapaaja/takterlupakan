<!DOCTYPE html>
<html lang="id">

<head>
	<title>Selamat Datang - {{ config('app.name', 'SIRASAKA') }}</title>
	<meta charset="utf-8" />
	<meta name="description" content="SIRASAKA - Sistem Informasi Rekam Arsip dan Administrasi BPS Kabupaten Aceh Barat. Kelola dokumen dan arsip secara digital dengan mudah, cepat, dan aman." />
	<meta name="keywords" content="SIRASAKA, aceh barat, bps, bps aceh barat, dokumen, Sistem Arsip Digital, Manajemen Dokumen, Administrasi BPS, Rekam Arsip, Pengelolaan Arsip" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta property="og:locale" content="id_ID" />
	<meta property="og:type" content="website" />
	<meta property="og:title" content="SIRASAKA - Sistem Informasi Rekam Arsip dan Administrasi BPS Kabupaten Aceh Barat" />
	<meta property="og:url" content="https://sirasaka.web.bps.go.id/" />
	<meta property="og:site_name" content="SIRASAKA - BPS Aceh Barat" />
	<link rel="shortcut icon" href="{{ asset('assets/media/logos/favicon.ico') }}" />

	<!-- Fonts -->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />

	<!-- Global Stylesheets Bundle -->
	<link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
	<link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />

	<style>
		:root {
			--sira-hero-bg: linear-gradient(135deg, #0b1f3a 0%, #005596 55%, #0077cc 100%);
			--sira-curve-color: #0066b2;
			--sira-card-bg: #ffffff;
			--sira-card-border: #eef2f6;
			--sira-card-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.06);
		}

		[data-bs-theme="dark"] {
			--sira-hero-bg: linear-gradient(135deg, #071324 0%, #0a2d52 55%, #004c87 100%);
			--sira-curve-color: #0a2d52;
			--sira-card-bg: #1e293b;
			--sira-card-border: #334155;
			--sira-card-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.45);
		}

		body,
		html {
			font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
			scroll-behavior: smooth;
		}

		/* Hero & Dark Section Gradient (Jangan ditimpa inline background-image) */
		.sira-landing-hero {
			background-color: #0b1f3a !important;
			background-image: var(--sira-hero-bg) !important;
			position: relative;
			overflow: hidden;
		}

		/* Ilustrasi vektor halus di lapisan bawah tanpa mengganggu teks */
		.sira-landing-hero-pattern {
			position: absolute;
			inset: 0;
			background-image: url("{{ asset('assets/media/svg/illustrations/landing.svg') }}");
			background-repeat: no-repeat;
			background-size: contain;
			background-position: center bottom;
			opacity: 0.14;
			pointer-events: none;
		}

		.sira-landing-curve {
			color: #0066b2;
		}

		[data-bs-theme="dark"] .sira-landing-curve {
			color: #0a2d52;
		}

		/* Navbar link warna putih saat di atas hero biru */
		.landing-header .menu-title-gray-600 .menu-item .menu-link {
			color: rgba(255, 255, 255, 0.85) !important;
		}

		.landing-header .menu-title-gray-600 .menu-item .menu-link:hover,
		.landing-header .menu-title-gray-600 .menu-item .menu-link.active {
			color: #ffffff !important;
		}

		/* Kembalikan warna teks navbar saat di-scroll (sticky mode) */
		[data-kt-sticky-landing-header="on"] .landing-header .menu-title-gray-600 .menu-item .menu-link {
			color: var(--bs-gray-700) !important;
		}

		[data-kt-sticky-landing-header="on"] .landing-header .menu-title-gray-600 .menu-item .menu-link:hover,
		[data-kt-sticky-landing-header="on"] .landing-header .menu-title-gray-600 .menu-item .menu-link.active {
			color: var(--bs-primary) !important;
		}

		/* Feature Cards */
		.feature-card-modern {
			background-color: var(--sira-card-bg);
			border: 1px solid var(--sira-card-border);
			border-radius: 20px;
			padding: 2.25rem 1.75rem;
			box-shadow: var(--sira-card-shadow);
			transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
			height: 100%;
		}

		.feature-card-modern:hover {
			transform: translateY(-6px);
			border-color: #0077cc;
		}

		/* Stat Box */
		.stat-box-modern {
			background: rgba(255, 255, 255, 0.08);
			backdrop-filter: blur(10px);
			-webkit-backdrop-filter: blur(10px);
			border: 1px solid rgba(255, 255, 255, 0.16);
			border-radius: 22px;
			transition: transform 0.25s ease, background 0.25s ease;
		}

		.stat-box-modern:hover {
			transform: translateY(-5px);
			background: rgba(255, 255, 255, 0.14);
		}

		/* Pegawai Card */
		.pegawai-card-modern {
			background-color: var(--sira-card-bg);
			border: 1px solid var(--sira-card-border);
			border-radius: 20px;
			padding: 2rem 1.5rem;
			margin: 0.75rem;
			box-shadow: 0 12px 28px -10px rgba(15, 23, 42, 0.05);
			transition: transform 0.25s ease;
		}

		.pegawai-card-modern:hover {
			transform: translateY(-4px);
		}

		/* Galeri & Sambutan Card */
		.surface-card-modern {
			background-color: var(--sira-card-bg);
			border: 1px solid var(--sira-card-border);
			border-radius: 24px;
			box-shadow: var(--sira-card-shadow);
		}

		.btn-glow-primary {
			background: linear-gradient(135deg, #0084e6 0%, #00a2ff 100%);
			border: none;
			border-radius: 12px;
			padding: 0.85rem 2rem;
			font-weight: 700;
			box-shadow: 0 10px 25px -6px rgba(0, 162, 255, 0.55);
			transition: transform 0.2s ease;
		}

		.btn-glow-primary:hover {
			transform: translateY(-2px);
		}
	</style>

	<script>
		if (window.top != window.self) {
			window.top.location.replace(window.self.location.href);
		}
	</script>
</head>

<body id="beranda" data-bs-spy="scroll" data-bs-target="#kt_landing_menu" class="bg-body position-relative">
	<!-- Theme mode setup -->
	<script>
		var defaultThemeMode = "light";
		var themeMode = document.documentElement.getAttribute("data-bs-theme-mode") ||
			localStorage.getItem("data-bs-theme") ||
			defaultThemeMode;
		if (themeMode === "system") {
			themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
		}
		document.documentElement.setAttribute("data-bs-theme", themeMode);
	</script>

	<!-- Root -->
	<div class="d-flex flex-column flex-root">

		<!--begin::Header & Hero Section-->
		<div class="mb-0" id="home">
			<div class="sira-landing-hero">
				<!-- Lapisan Ilustrasi Transparan -->
				<div class="sira-landing-hero-pattern"></div>

				<!-- Navbar -->
				<div class="landing-header position-relative z-index-2" data-kt-sticky="true" data-kt-sticky-name="landing-header" data-kt-sticky-offset="{default: '200px', lg: '300px'}">
					<div class="container">
						<div class="d-flex align-items-center justify-content-between">

							<!-- Logo -->
							<div class="d-flex align-items-center flex-equal">
								<button class="btn btn-icon btn-active-color-primary me-3 d-flex d-lg-none" id="kt_landing_menu_toggle">
									<i class="ki-duotone ki-abstract-14 fs-2hx text-white">
										<span class="path1"></span>
										<span class="path2"></span>
									</i>
								</button>
								<a href="{{ route('landing') }}">
									<img alt="Logo SIRASAKA" src="{{ asset('assets/media/logos/default-dark.svg') }}" class="logo-default h-25px h-lg-30px" />
									<img alt="Logo SIRASAKA" src="{{ asset('assets/media/logos/default.svg') }}" class="logo-sticky h-20px h-lg-25px" />
								</a>
							</div>

							<!-- Navigation Links -->
							<div class="d-lg-block" id="kt_header_nav_wrapper">
								<div class="d-lg-block p-5 p-lg-0"
									data-kt-drawer="true"
									data-kt-drawer-name="landing-menu"
									data-kt-drawer-activate="{default: true, lg: false}"
									data-kt-drawer-overlay="true"
									data-kt-drawer-width="220px"
									data-kt-drawer-direction="start"
									data-kt-drawer-toggle="#kt_landing_menu_toggle"
									data-kt-swapper="true"
									data-kt-swapper-mode="prepend"
									data-kt-swapper-parent="{default: '#beranda', lg: '#kt_header_nav_wrapper'}">

									<div class="menu menu-column flex-nowrap menu-rounded menu-lg-row menu-title-gray-600 menu-state-title-primary nav nav-flush fs-5 fw-semibold" id="kt_landing_menu">
										<div class="menu-item">
											<a class="menu-link nav-link active py-3 px-4 px-xxl-6" href="#beranda" data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Beranda</a>
										</div>
										<div class="menu-item">
											<a class="menu-link nav-link py-3 px-4 px-xxl-6" href="#fitur" data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Fitur</a>
										</div>
										<div class="menu-item">
											<a class="menu-link nav-link py-3 px-4 px-xxl-6" href="#statistik" data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Statistik</a>
										</div>
										<div class="menu-item">
											<a class="menu-link nav-link py-3 px-4 px-xxl-6" href="#pegawai" data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Pegawai</a>
										</div>
										<div class="menu-item">
											<a class="menu-link nav-link py-3 px-4 px-xxl-6" href="#galeri" data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Galeri</a>
										</div>
									</div>
								</div>
							</div>

							<!-- Toolbar: Theme Toggle & Sign In -->
							<div class="flex-equal d-flex align-items-center justify-content-end gap-2 ms-1">
								<button type="button" class="btn btn-sm btn-icon btn-light bg-opacity-15 border-0 rounded-circle"
									data-kt-menu-trigger="{default:'click', lg: 'hover'}"
									data-kt-menu-attach="parent"
									data-kt-menu-placement="bottom-end"
									title="Ubah Tema">
									<i class="ki-outline ki-night-day theme-light-show fs-2 text-warning"></i>
									<i class="ki-outline ki-moon theme-dark-show fs-2 text-info"></i>
								</button>
								<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-title-gray-700 menu-icon-gray-500 menu-active-bg menu-state-color fw-semibold py-3 fs-base w-150px" data-kt-menu="true">
									<div class="menu-item px-3 my-0">
										<a href="javascript:void(0)" class="menu-link px-3 py-2 sira-theme-btn" data-theme-val="light">
											<span class="menu-icon"><i class="ki-outline ki-night-day fs-2"></i></span>
											<span class="menu-title">Light</span>
										</a>
									</div>
									<div class="menu-item px-3 my-0">
										<a href="javascript:void(0)" class="menu-link px-3 py-2 sira-theme-btn" data-theme-val="dark">
											<span class="menu-icon"><i class="ki-outline ki-moon fs-2"></i></span>
											<span class="menu-title">Dark</span>
										</a>
									</div>
									<div class="menu-item px-3 my-0">
										<a href="javascript:void(0)" class="menu-link px-3 py-2 sira-theme-btn" data-theme-val="system">
											<span class="menu-icon"><i class="ki-outline ki-screen fs-2"></i></span>
											<span class="menu-title">System</span>
										</a>
									</div>
								</div>

								<a href="{{ route('login') }}" class="btn btn-success fw-bold rounded-3 px-5">Sign In</a>
							</div>

						</div>
					</div>
				</div>

				<!-- Hero Content -->
				<div class="d-flex flex-column flex-center w-100 min-h-400px min-h-lg-550px px-9 position-relative z-index-1">
					<div class="text-center mb-5 mb-lg-10 py-10 py-lg-15 mw-800px">
						<span class="badge bg-white bg-opacity-15 text-white border border-white border-opacity-25 px-4 py-2 rounded-pill fs-7 fw-semibold mb-6">
							BPS Kabupaten Aceh Barat
						</span>
						<h1 class="text-white lh-base fw-bolder fs-2x fs-lg-3qx mb-6">
							Kelola Arsip Mudah, Kerja Lebih Cepat dengan
							<span style="background: linear-gradient(to right, #38bdf8 0%, #fbbf24 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
								<span id="kt_landing_hero_text">SIRASAKA</span>
							</span>
						</h1>
						<p class="text-white text-opacity-85 fs-5 fw-medium mb-10">
							Sistem Informasi Rekam Arsip dan Administrasi digital untuk tata kelola dokumen dan keuangan yang tertib, cepat, serta akuntabel.
						</p>
						<div class="d-flex flex-center gap-4">
							<a href="{{ route('home') }}" class="btn btn-primary btn-glow-primary text-white">
								<i class="ki-outline ki-entrance-right fs-3 me-2 text-white"></i>
								Masuk ke Aplikasi
							</a>
							<a href="#fitur" data-kt-scroll-toggle="true" class="btn btn-outline btn-outline-white text-white fw-semibold rounded-3 px-6 py-3">
								Pelajari Fitur
							</a>
						</div>
					</div>

					<!-- Agency Logo -->
					<div class="d-flex flex-center flex-wrap position-relative px-5 pb-4">
						<div class="d-flex flex-center m-3" data-bs-toggle="tooltip" title="Badan Pusat Statistik Kabupaten Aceh Barat">
							<img src="{{ asset('assets/media/logos/bps.svg') }}" class="mh-35px mh-lg-45px opacity-90" alt="Logo BPS Aceh Barat" />
						</div>
					</div>
				</div>
			</div>

			<!-- Curve Bottom -->
			<div class="landing-curve sira-landing-curve mb-10 mb-lg-20">
				<svg viewBox="15 12 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M0 11C3.93573 11.3356 7.85984 11.6689 11.7725 12H1488.16C1492.1 11.6689 1496.04 11.3356 1500 11V12H1488.16C913.668 60.3476 586.282 60.6117 11.7725 12H0V11Z" fill="currentColor"></path>
				</svg>
			</div>
		</div>
		<!--end::Header & Hero Section-->

		<!--begin::Fitur Section-->
		<div class="mb-10 mb-lg-15 z-index-2">
			<div class="container">
				<div class="text-center mb-15">
					<span class="badge badge-light-primary fw-bold px-3 py-2 rounded-pill mb-3">Layanan Utama</span>
					<h2 class="fs-2hx fw-bolder text-gray-900 mb-4" id="fitur" data-kt-scroll-offset="{default: 100, lg: 150}">Fitur Unggulan</h2>
					<div class="fs-5 text-muted fw-medium">
						Gunakan SIRASAKA untuk mempermudah pengarsipan dan administrasi di BPS Aceh Barat.
						<br /><span class="fst-italic fs-6 text-gray-500">"Gunakan sira & saka untuk menambah rasa dalam masakan"</span>
					</div>
				</div>

				<!-- Feature Cards Row -->
				<div class="row g-7 mb-16">
					<div class="col-md-4">
						<div class="feature-card-modern text-center">
							<img src="{{ asset('assets/media/illustrations/dozzy-1/2.png') }}" class="mh-125px mb-7" alt="Fitur POK" />
							<div class="d-flex flex-center mb-4">
								<span class="badge badge-circle badge-light-primary fw-bold p-4 me-3 fs-4">1</span>
								<h3 class="fs-3 fw-bolder text-gray-900 mb-0">POK</h3>
							</div>
							<p class="fw-medium fs-6 text-muted mb-0">
								Kelola Petunjuk Operasional Kegiatan (POK) secara terstruktur, rapi, dan mudah dipantau.
							</p>
						</div>
					</div>

					<div class="col-md-4">
						<div class="feature-card-modern text-center">
							<img src="{{ asset('assets/media/illustrations/dozzy-1/8.png') }}" class="mh-125px mb-7" alt="Fitur Dokumen" />
							<div class="d-flex flex-center mb-4">
								<span class="badge badge-circle badge-light-primary fw-bold p-4 me-3 fs-4">2</span>
								<h3 class="fs-3 fw-bolder text-gray-900 mb-0">Dokumen</h3>
							</div>
							<p class="fw-medium fs-6 text-muted mb-0">
								Hemat waktu administrasi dengan pembuatan dan pencetakan KAK, SK, serta bukti SPJ secara otomatis.
							</p>
						</div>
					</div>

					<div class="col-md-4">
						<div class="feature-card-modern text-center">
							<img src="{{ asset('assets/media/illustrations/dozzy-1/12.png') }}" class="mh-125px mb-7" alt="Fitur Matriks" />
							<div class="d-flex flex-center mb-4">
								<span class="badge badge-circle badge-light-primary fw-bold p-4 me-3 fs-4">3</span>
								<h3 class="fs-3 fw-bolder text-gray-900 mb-0">Matriks</h3>
							</div>
							<p class="fw-medium fs-6 text-muted mb-0">
								Permudah pengelolaan matriks honor serta pencetakan SPK dan BAST mitra secara terintegrasi.
							</p>
						</div>
					</div>
				</div>

				<!-- Product Preview Slider -->
				<div class="tns tns-default position-relative">
					<div data-tns="true" data-tns-loop="true" data-tns-swipe-angle="false" data-tns-speed="1500" data-tns-autoplay="true" data-tns-autoplay-timeout="8000" data-tns-controls="true" data-tns-nav="false" data-tns-items="1" data-tns-center="false" data-tns-dots="false" data-tns-prev-button="#preview_slider_prev" data-tns-next-button="#preview_slider_next">
						<div class="text-center px-5 pt-4 pb-8 px-lg-10">
							<img src="{{ asset('assets/media/preview/demos/demo1/light-ltr.png') }}" class="card-rounded shadow-lg border border-gray-200 mh-lg-600px mw-100" alt="Preview 1" />
						</div>
						<div class="text-center px-5 pt-4 pb-8 px-lg-10">
							<img src="{{ asset('assets/media/preview/demos/demo2/light-ltr.png') }}" class="card-rounded shadow-lg border border-gray-200 mh-lg-600px mw-100" alt="Preview 2" />
						</div>
						<div class="text-center px-5 pt-4 pb-8 px-lg-10">
							<img src="{{ asset('assets/media/preview/demos/demo4/light-ltr.png') }}" class="card-rounded shadow-lg border border-gray-200 mh-lg-600px mw-100" alt="Preview 3" />
						</div>
						<div class="text-center px-5 pt-4 pb-8 px-lg-10">
							<img src="{{ asset('assets/media/preview/demos/demo5/light-ltr.png') }}" class="card-rounded shadow-lg border border-gray-200 mh-lg-600px mw-100" alt="Preview 4" />
						</div>
					</div>
					<button class="btn btn-icon btn-light shadow-sm rounded-circle" id="preview_slider_prev">
						<i class="ki-duotone ki-left fs-2x"></i>
					</button>
					<button class="btn btn-icon btn-light shadow-sm rounded-circle" id="preview_slider_next">
						<i class="ki-duotone ki-right fs-2x"></i>
					</button>
				</div>
			</div>
		</div>
		<!--end::Fitur Section-->

		<!--begin::Statistics Section-->
		<div class="mt-5">
			<div class="landing-curve sira-landing-curve">
				<svg viewBox="15 -1 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M1 48C4.93573 47.6644 8.85984 47.3311 12.7725 47H1489.16C1493.1 47.3311 1497.04 47.6644 1501 48V47H1489.16C914.668 -1.34764 587.282 -1.61174 12.7725 47H1V48Z" fill="currentColor"></path>
				</svg>
			</div>

			<div class="pb-18 pt-16 sira-landing-hero">
				<div class="container position-relative z-index-1">
					<div class="text-center mt-8 mb-15" id="statistik" data-kt-scroll-offset="{default: 100, lg: 150}">
						<h2 class="fs-2hx text-white fw-bolder mb-4">Cakupan Wilayah Aceh Barat</h2>
						<div class="fs-5 text-white text-opacity-75 fw-medium">
							Takar sira dan saka untuk kenikmatan makanan — Takar data untuk mendapat manfaat kebijakan
						</div>
					</div>

					<!-- Statistics Boxes -->
					<div class="d-flex flex-center mb-15">
						<div class="row g-6 w-100 mw-900px justify-content-center">
							<div class="col-10 col-sm-4">
								<div class="stat-box-modern d-flex flex-column flex-center py-10 px-6 text-center">
									<i class="ki-duotone ki-element-11 fs-2tx text-info mb-4">
										<span class="path1"></span>
										<span class="path2"></span>
										<span class="path3"></span>
										<span class="path4"></span>
									</i>
									<div class="fs-2qx fw-bolder text-white mb-1" data-kt-countup="true" data-kt-countup-value="12">0</div>
									<span class="text-white text-opacity-75 fw-semibold fs-5">Kecamatan</span>
								</div>
							</div>

							<div class="col-10 col-sm-4">
								<div class="stat-box-modern d-flex flex-column flex-center py-10 px-6 text-center">
									<i class="ki-duotone ki-chart-pie-4 fs-2tx text-warning mb-4">
										<span class="path1"></span>
										<span class="path2"></span>
										<span class="path3"></span>
									</i>
									<div class="fs-2qx fw-bolder text-white mb-1" data-kt-countup="true" data-kt-countup-value="321">0</div>
									<span class="text-white text-opacity-75 fw-semibold fs-5">Desa / Gampong</span>
								</div>
							</div>

							<div class="col-10 col-sm-4">
								<div class="stat-box-modern d-flex flex-column flex-center py-10 px-6 text-center">
									<i class="ki-duotone ki-map fs-2tx text-success mb-4">
										<span class="path1"></span>
										<span class="path2"></span>
										<span class="path3"></span>
										<span class="path4"></span>
									</i>
									<div class="fs-2qx fw-bolder text-white mb-1" data-kt-countup="true" data-kt-countup-value="1034">0</div>
									<span class="text-white text-opacity-75 fw-semibold fs-5">Dusun</span>
								</div>
							</div>
						</div>
					</div>

					<!-- Quote -->
					<div class="text-center mw-700px mx-auto">
						<div class="fs-3 fw-semibold text-white text-opacity-90 fst-italic mb-3">
							“Beungoh singoh geutanyoe jep kupi di keude Meulaboh atawa ulon akan syahid”
						</div>
						<div class="fs-5 fw-bold text-warning">~ Teuku Umar</div>
					</div>
				</div>
			</div>

			<div class="landing-curve sira-landing-curve">
				<svg viewBox="15 12 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M0 11C3.93573 11.3356 7.85984 11.6689 11.7725 12H1488.16C1492.1 11.6689 1496.04 11.3356 1500 11V12H1488.16C913.668 60.3476 586.282 60.6117 11.7725 12H0V11Z" fill="currentColor"></path>
				</svg>
			</div>
		</div>
		<!--end::Statistics Section-->

		<!--begin::Pegawai Section-->
		<div class="py-15 py-lg-20">
			<div class="container">
				<div class="text-center mb-12">
					<span class="badge badge-light-primary fw-bold px-3 py-2 rounded-pill mb-3">Tim Kami</span>
					<h2 class="fs-2hx fw-bolder text-gray-900 mb-4" id="pegawai" data-kt-scroll-offset="{default: 100, lg: 150}">Pegawai Kami</h2>
					<div class="fs-5 text-muted fw-medium">Membangun dengan data 📊, Melayani dengan hati ❤️</div>
				</div>

				<div class="tns tns-default" style="direction: ltr">
					<div data-tns="true" data-tns-loop="true" data-tns-swipe-angle="false" data-tns-speed="1500" data-tns-autoplay="true" data-tns-autoplay-timeout="6000" data-tns-controls="true" data-tns-nav="false" data-tns-items="1" data-tns-center="false" data-tns-dots="false" data-tns-prev-button="#pegawai_slider_prev" data-tns-next-button="#pegawai_slider_next" data-tns-responsive="{1200: {items: 3}, 768: {items: 2}}">
						@forelse($pegawai as $p)
						@php
						$avatar = $p->avatar ? asset('uploads/pegawai/' . $p->avatar) : asset('uploads/pegawai/blank.png');
						@endphp
						<div>
							<div class="pegawai-card-modern text-center">
								<div class="octagon mx-auto mb-5 d-flex w-175px h-175px bgi-no-repeat bgi-size-cover bgi-position-center shadow-sm"
									style="background-image:url('{{ $avatar }}')"></div>
								<h4 class="text-gray-900 fw-bolder fs-4 mb-1">{{ $p->nama }}</h4>
								<span class="badge badge-light-primary fw-semibold fs-7 px-3 py-1 mt-1">{{ $p->jabatan }}</span>
							</div>
						</div>
						@empty
						<div>
							<div class="pegawai-card-modern text-center">
								<div class="octagon mx-auto mb-5 d-flex w-175px h-175px bgi-no-repeat bgi-size-cover bgi-position-center"
									style="background-image:url('{{ asset('uploads/pegawai/blank.png') }}')"></div>
								<h4 class="text-gray-900 fw-bold fs-4 mb-0">Tidak ditemukan data pegawai</h4>
							</div>
						</div>
						@endforelse
					</div>

					<button class="btn btn-icon btn-light shadow-sm rounded-circle" id="pegawai_slider_prev">
						<i class="ki-duotone ki-left fs-2x"></i>
					</button>
					<button class="btn btn-icon btn-light shadow-sm rounded-circle" id="pegawai_slider_next">
						<i class="ki-duotone ki-right fs-2x"></i>
					</button>
				</div>
			</div>
		</div>
		<!--end::Pegawai Section-->

		<!--begin::Galeri Section-->
		<div class="py-10 position-relative z-index-2">
			<div class="container">
				<div class="card surface-card-modern">
					<div class="card-body p-8 p-lg-16">
						<div class="text-center mb-8">
							<span class="badge badge-light-primary fw-bold px-3 py-2 rounded-pill mb-3">Dokumentasi</span>
							<h2 class="fs-2hx fw-bolder text-gray-900 mb-3" id="galeri" data-kt-scroll-offset="{default: 100, lg: 250}">Galeri Kegiatan</h2>
						</div>

						<!-- Tabs Navigation -->
						<div class="d-flex flex-center mb-10">
							<ul class="nav nav-pills nav-pills-custom bg-light p-2 rounded-pill fs-6 fw-bold">
								<li class="nav-item">
									<a class="nav-link rounded-pill px-5 py-2 active" href="#" data-bs-toggle="tab" data-bs-target="#galeri_kantor">Kantor</a>
								</li>
								<li class="nav-item">
									<a class="nav-link rounded-pill px-5 py-2" href="#" data-bs-toggle="tab" data-bs-target="#galeri_pegawai">Pegawai</a>
								</li>
								<li class="nav-item">
									<a class="nav-link rounded-pill px-5 py-2" href="#" data-bs-toggle="tab" data-bs-target="#galeri_kegiatan">Kegiatan</a>
								</li>
								<li class="nav-item">
									<a class="nav-link rounded-pill px-5 py-2" href="#" data-bs-toggle="tab" data-bs-target="#galeri_kerjasama">Kerja Sama</a>
								</li>
							</ul>
						</div>

						<!-- Tabs Content -->
						<div class="tab-content">
							<!-- Tab: Kantor -->
							<div class="tab-pane fade show active" id="galeri_kantor">
								<div class="row g-7">
									<div class="col-lg-6">
										<a class="d-block card-rounded overlay h-lg-100" data-fslightbox="lightbox-kantor" href="{{ asset('assets/media/stock/600x600/img-90.png') }}">
											<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-lg-100 min-h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-90.png') }}')"></div>
											<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
										</a>
									</div>
									<div class="col-lg-6">
										<div class="row g-7 mb-7">
											<div class="col-sm-6">
												<a class="d-block card-rounded overlay" data-fslightbox="lightbox-kantor" href="{{ asset('assets/media/stock/600x600/img-91.png') }}">
													<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-225px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-91.png') }}')"></div>
													<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
												</a>
											</div>
											<div class="col-sm-6">
												<a class="d-block card-rounded overlay" data-fslightbox="lightbox-kantor" href="{{ asset('assets/media/stock/600x600/img-92.png') }}">
													<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-225px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-92.png') }}')"></div>
													<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
												</a>
											</div>
										</div>
										<a class="d-block card-rounded overlay" data-fslightbox="lightbox-kantor" href="{{ asset('assets/media/stock/600x400/img-82.png') }}">
											<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-225px" style="background-image:url('{{ asset('assets/media/stock/600x400/img-82.png') }}')"></div>
											<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
										</a>
									</div>
								</div>
							</div>

							<!-- Tab: Pegawai -->
							<div class="tab-pane fade" id="galeri_pegawai">
								<div class="row g-7">
									<div class="col-lg-6">
										<a class="d-block card-rounded overlay h-lg-100" data-fslightbox="lightbox-pegawai" href="{{ asset('assets/media/stock/600x400/img-83.png') }}">
											<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-lg-100 min-h-250px" style="background-image:url('{{ asset('assets/media/stock/600x400/img-83.png') }}')"></div>
											<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
										</a>
									</div>
									<div class="col-lg-6">
										<div class="row g-7 mb-7">
											<div class="col-sm-6">
												<a class="d-block card-rounded overlay" data-fslightbox="lightbox-pegawai" href="{{ asset('assets/media/stock/600x400/img-84.png') }}">
													<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-225px" style="background-image:url('{{ asset('assets/media/stock/600x400/img-84.png') }}')"></div>
													<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
												</a>
											</div>
											<div class="col-sm-6">
												<a class="d-block card-rounded overlay" data-fslightbox="lightbox-pegawai" href="{{ asset('assets/media/stock/600x400/img-85.png') }}">
													<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-225px" style="background-image:url('{{ asset('assets/media/stock/600x400/img-85.png') }}')"></div>
													<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
												</a>
											</div>
										</div>
										<a class="d-block card-rounded overlay" data-fslightbox="lightbox-pegawai" href="{{ asset('assets/media/stock/600x400/img-86.png') }}">
											<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-225px" style="background-image:url('{{ asset('assets/media/stock/600x400/img-86.png') }}')"></div>
											<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
										</a>
									</div>
								</div>
							</div>

							<!-- Tab: Kegiatan -->
							<div class="tab-pane fade" id="galeri_kegiatan">
								<div class="row g-7">
									<div class="col-lg-6">
										<div class="row g-7 mb-7">
											<div class="col-sm-6">
												<a class="d-block card-rounded overlay" data-fslightbox="lightbox-kegiatan" href="{{ asset('assets/media/stock/600x400/img-87.png') }}">
													<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-225px" style="background-image:url('{{ asset('assets/media/stock/600x400/img-87.png') }}')"></div>
													<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
												</a>
											</div>
											<div class="col-sm-6">
												<a class="d-block card-rounded overlay" data-fslightbox="lightbox-kegiatan" href="{{ asset('assets/media/stock/600x400/img-88.png') }}">
													<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-225px" style="background-image:url('{{ asset('assets/media/stock/600x400/img-88.png') }}')"></div>
													<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
												</a>
											</div>
										</div>
										<a class="d-block card-rounded overlay" data-fslightbox="lightbox-kegiatan" href="{{ asset('assets/media/stock/600x400/img-89.png') }}">
											<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-225px" style="background-image:url('{{ asset('assets/media/stock/600x400/img-89.png') }}')"></div>
											<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
										</a>
									</div>
									<div class="col-lg-6">
										<a class="d-block card-rounded overlay h-lg-100" data-fslightbox="lightbox-kegiatan" href="{{ asset('assets/media/stock/600x400/img-90.png') }}">
											<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-lg-100 min-h-250px" style="background-image:url('{{ asset('assets/media/stock/600x400/img-90.png') }}')"></div>
											<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
										</a>
									</div>
								</div>
							</div>

							<!-- Tab: Kerja Sama -->
							<div class="tab-pane fade" id="galeri_kerjasama">
								<div class="row g-7">
									<div class="col-lg-6">
										<a class="d-block card-rounded overlay h-lg-100" data-fslightbox="lightbox-kerjasama" href="{{ asset('assets/media/stock/600x400/img-91.png') }}">
											<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-lg-100 min-h-250px" style="background-image:url('{{ asset('assets/media/stock/600x400/img-91.png') }}')"></div>
											<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
										</a>
									</div>
									<div class="col-lg-6">
										<div class="row g-7 mb-7">
											<div class="col-sm-6">
												<a class="d-block card-rounded overlay" data-fslightbox="lightbox-kerjasama" href="{{ asset('assets/media/stock/600x600/img-94.png') }}">
													<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-225px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-94.png') }}')"></div>
													<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
												</a>
											</div>
											<div class="col-sm-6">
												<a class="d-block card-rounded overlay" data-fslightbox="lightbox-kerjasama" href="{{ asset('assets/media/stock/600x400/img-92.png') }}">
													<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-225px" style="background-image:url('{{ asset('assets/media/stock/600x400/img-92.png') }}')"></div>
													<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
												</a>
											</div>
										</div>
										<a class="d-block card-rounded overlay" data-fslightbox="lightbox-kerjasama" href="{{ asset('assets/media/stock/600x400/img-93.png') }}">
											<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-225px" style="background-image:url('{{ asset('assets/media/stock/600x400/img-93.png') }}')"></div>
											<div class="overlay-layer card-rounded bg-dark bg-opacity-25"><i class="ki-duotone ki-eye fs-3x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
										</a>
									</div>
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>
		<!--end::Galeri Section-->

		<!--begin::Kata Sambutan Section-->
		<div class="py-16 py-lg-20 position-relative z-index-2">
			<div class="container">
				<div class="text-center mb-12">
					<span class="badge badge-light-primary fw-bold px-3 py-2 rounded-pill mb-3">Sambutan</span>
					<h2 class="fs-2hx fw-bolder text-gray-900 mb-3" id="clients" data-kt-scroll-offset="{default: 125, lg: 150}">Kata Sambutan</h2>
				</div>

				<div class="row justify-content-center">
					<div class="col-lg-9">
						<div class="surface-card-modern p-8 p-lg-12 text-center">
							<i class="ki-duotone ki-quote-up fs-3tx text-primary opacity-25 mb-6">
								<span class="path1"></span>
								<span class="path2"></span>
							</i>
							<p class="text-gray-700 fw-medium fs-4 lh-lg mb-8">
								"Sirasaka merupakan jawaban atas berbagai kebutuhan dalam penyelenggaraan administrasi di BPS Kabupaten Aceh Barat. Aplikasi ini dibangun
								sebagai pelengkap dari aplikasi yang sudah ada yang diharapkan mempermudah pegawai BPS Kabupaten Aceh Barat dalam penatausahaan administrasi keuangan."
							</p>
							<div class="d-inline-flex align-items-center text-start bg-light px-5 py-3 rounded-pill">
								<div class="symbol symbol-circle symbol-50px me-4">
									<img src="{{ asset('assets/media/avatars/pak-rudi.png') }}" alt="Rudi Hermanto, SST., M.Si" />
								</div>
								<div>
									<div class="text-gray-900 fw-bolder fs-6">Rudi Hermanto, SST., M.Si</div>
									<div class="text-muted fw-semibold fs-7">Kepala BPS Kabupaten Aceh Barat</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!--end::Kata Sambutan Section-->

		<!--begin::Footer Section-->
		<div class="mb-0">
			<div class="landing-curve sira-landing-curve">
				<svg viewBox="15 -1 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M1 48C4.93573 47.6644 8.85984 47.3311 12.7725 47H1489.16C1493.1 47.3311 1497.04 47.6644 1501 48V47H1489.16C914.668 -1.34764 587.282 -1.61174 12.7725 47H1V48Z" fill="currentColor"></path>
				</svg>
			</div>

			<div class="sira-landing-hero pt-16">
				<div class="container position-relative z-index-1">
					<div class="row py-10 py-lg-15">
						<div class="col-lg-6 pe-lg-16 mb-10 mb-lg-0">
							<div class="stat-box-modern p-8">
								<h3 class="text-white fw-bolder mb-3">Apakah ada yang ingin disampaikan?</h3>
								<span class="fw-normal fs-5 text-white text-opacity-75">
									Kirimkan pertanyaan atau masukan melalui email kami ke
									<a href="mailto:bps1107@bps.go.id" class="text-warning fw-bold text-hover-white">bps1107@bps.go.id</a>
								</span>
							</div>
						</div>

						<div class="col-lg-6 ps-lg-16">
							<div class="d-flex justify-content-lg-end gap-15">
								<div class="d-flex fw-semibold flex-column">
									<h4 class="fw-bold text-white mb-5">Tautan Lainnya</h4>
									<a href="https://acehbaratkab.bps.go.id/id" target="_blank" class="text-white text-opacity-75 text-hover-white fs-5 mb-4">Website BPS</a>
									<a href="https://s.bps.go.id/portal1107" target="_blank" class="text-white text-opacity-75 text-hover-white fs-5 mb-4">Portal 1107</a>
									<a href="https://serasi.web.bps.go.id/" target="_blank" class="text-white text-opacity-75 text-hover-white fs-5 mb-4">Aplikasi Serasi</a>
								</div>

								<div class="d-flex fw-semibold flex-column">
									<h4 class="fw-bold text-white mb-5">Media Sosial</h4>
									<a href="https://www.instagram.com/bps.kab.acehbarat/" target="_blank" class="d-flex align-items-center text-white text-opacity-75 text-hover-white fs-5 mb-4">
										<img src="{{ asset('assets/media/svg/brand-logos/instagram-2-1.svg') }}" class="h-20px me-3" alt="Instagram" />
										<span>Instagram</span>
									</a>
									<a href="https://api.whatsapp.com/send?phone=6285135880576&text=Hai" target="_blank" class="d-flex align-items-center text-white text-opacity-75 text-hover-white fs-5 mb-4">
										<img src="{{ asset('assets/media/svg/brand-logos/whatsapp.svg') }}" class="h-20px me-3" alt="WhatsApp" />
										<span>WhatsApp</span>
									</a>
									<a href="https://www.youtube.com/@bps.kab.acehbarat" target="_blank" class="d-flex align-items-center text-white text-opacity-75 text-hover-white fs-5 mb-4">
										<img src="{{ asset('assets/media/svg/brand-logos/youtube-play.svg') }}" class="h-20px me-3" alt="YouTube" />
										<span>YouTube</span>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="border-top border-white border-opacity-10"></div>

				<div class="container position-relative z-index-1">
					<div class="d-flex flex-column flex-md-row flex-stack py-7">
						<div class="d-flex align-items-center order-2 order-md-1 gap-5">
							<a href="{{ route('landing') }}">
								<img alt="Logo SIRASAKA" src="{{ asset('assets/media/logos/default-dark.svg') }}" class="h-20px" />
							</a>
							<a href="https://acehbaratkab.bps.go.id/" target="_blank">
								<img alt="Logo BPS" src="{{ asset('assets/media/logos/bps.svg') }}" class="h-20px" />
							</a>
							<span class="text-white text-opacity-50 fs-7">© {{ date('Y') }} BPS Kabupaten Aceh Barat</span>
						</div>

						<ul class="menu menu-white fw-semibold fs-6 order-1 mb-5 mb-md-0">
							<li class="menu-item">
								<a href="https://acehbaratkab.bps.go.id/" target="_blank" class="menu-link text-white text-opacity-75 text-hover-white px-3">Website</a>
							</li>
							<li class="menu-item">
								<a href="https://s.bps.go.id/portal1107" target="_blank" class="menu-link text-white text-opacity-75 text-hover-white px-3">Portal</a>
							</li>
							<li class="menu-item">
								<a href="https://www.instagram.com/bps.kab.acehbarat/" target="_blank" class="menu-link text-white text-opacity-75 text-hover-white px-3">Instagram</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
		<!--end::Footer Section-->

		<!-- Scrolltop -->
		<div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
			<i class="ki-duotone ki-arrow-up">
				<span class="path1"></span>
				<span class="path2"></span>
			</i>
		</div>
	</div>
	<!--end::Root-->

	<!-- Javascript -->
	<script>
		var hostUrl = "{{ asset('assets/') }}/";
	</script>
	<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
	<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
	<script src="{{ asset('assets/plugins/custom/fslightbox/fslightbox.bundle.js') }}"></script>
	<script src="{{ asset('assets/plugins/custom/typedjs/typedjs.bundle.js') }}"></script>
	<script src="{{ asset('assets/js/custom/landing.js') }}"></script>
	<script src="{{ asset('assets/js/custom/pages/pricing/general.js') }}"></script>

	<script>
		document.addEventListener('DOMContentLoaded', function() {
			document.querySelectorAll('.sira-theme-btn').forEach(function(btn) {
				btn.addEventListener('click', function(e) {
					e.preventDefault();
					var mode = this.getAttribute('data-theme-val');
					if (typeof KTThemeMode !== 'undefined') {
						KTThemeMode.setMode(mode);
					} else {
						localStorage.setItem('data-bs-theme', mode);
						localStorage.setItem('data-bs-theme-mode', mode);
						var appliedMode = mode === 'system' ?
							(window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light') :
							mode;
						document.documentElement.setAttribute('data-bs-theme', appliedMode);
					}
				});
			});
		});
	</script>
</body>

</html>
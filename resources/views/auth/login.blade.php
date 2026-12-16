<!DOCTYPE html>
<html lang="id">

<head>
	<base href="" />
	<title>Sign In - {{ config('app.name', 'SIRASAKA') }}</title>
	<meta charset="utf-8" />
	<meta name="description" content="SIRASAKA - Sistem Informasi Rekam Arsip dan Administrasi BPS Kabupaten Aceh Barat. Kelola dokumen dan arsip secara digital dengan mudah, cepat, dan aman." />
	<meta name="keywords" content="SIRASAKA, aceh barat, bps, bps aceh barat, dokumen, Sistem Arsip Digital, Manajemen Dokumen, Administrasi BPS, Rekam Arsip, Pengelolaan Arsip" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta property="og:locale" content="id_ID" />
	<link rel="shortcut icon" href="{{ asset('assets/media/logos/favicon.ico') }}" />

	<!-- Fonts -->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />

	<!-- Global Stylesheets Bundle -->
	<link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
	<link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />

	<style>
		:root {
			--sira-surface: #f8fafc;
			--sira-card: #ffffff;
			--sira-border: #f1f5f9;
			--sira-input-bg: #f8fafc;
			--sira-input-border: #e2e8f0;
			--sira-card-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.06);
		}

		[data-bs-theme="dark"] {
			--sira-surface: #0f172a;
			--sira-card: #1e293b;
			--sira-border: #334155;
			--sira-input-bg: #0f172a;
			--sira-input-border: #334155;
			--sira-card-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.45);
		}

		body,
		html {
			font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
			background-color: var(--sira-surface) !important;
			transition: background-color 0.25s ease;
		}

		/* Modern Gradient & Glassmorphism Panel */
		.auth-aside-modern {
			background: linear-gradient(135deg, #0f294a 0%, #005596 50%, #0080c6 100%);
			position: relative;
			overflow: hidden;
		}

		[data-bs-theme="dark"] .auth-aside-modern {
			background: linear-gradient(135deg, #091526 0%, #0c3559 55%, #005596 100%);
		}

		.auth-aside-modern::before {
			content: "";
			position: absolute;
			top: -15%;
			right: -10%;
			width: 450px;
			height: 450px;
			border-radius: 50%;
			background: radial-gradient(circle, rgba(56, 189, 248, 0.25) 0%, rgba(255, 255, 255, 0) 70%);
			pointer-events: none;
		}

		.auth-aside-modern::after {
			content: "";
			position: absolute;
			bottom: -15%;
			left: -10%;
			width: 500px;
			height: 500px;
			border-radius: 50%;
			background: radial-gradient(circle, rgba(245, 158, 11, 0.18) 0%, rgba(255, 255, 255, 0) 70%);
			pointer-events: none;
		}

		.glass-card-info {
			background: rgba(255, 255, 255, 0.08);
			backdrop-filter: blur(12px);
			-webkit-backdrop-filter: blur(12px);
			border: 1px solid rgba(255, 255, 255, 0.15);
			border-radius: 20px;
		}

		.login-card-wrapper {
			background-color: var(--sira-card);
			border-radius: 20px;
			box-shadow: var(--sira-card-shadow);
			border: 1px solid var(--sira-border);
			transition: background-color 0.25s ease, border-color 0.25s ease;
		}

		.form-control-modern {
			background-color: var(--sira-input-bg) !important;
			border: 1.5px solid var(--sira-input-border);
			border-radius: 12px;
			padding: 0.85rem 1.1rem;
			transition: all 0.2s ease;
		}

		.form-control-modern:focus {
			background-color: var(--sira-card) !important;
			border-color: #0077cc;
			box-shadow: 0 0 0 4px rgba(0, 119, 204, 0.15);
		}

		.btn-modern-primary {
			background: linear-gradient(135deg, #005596 0%, #0077cc 100%);
			border: none;
			border-radius: 12px;
			padding: 0.9rem;
			font-weight: 600;
			letter-spacing: 0.3px;
			box-shadow: 0 8px 20px -6px rgba(0, 102, 178, 0.45);
			transition: transform 0.15s ease, box-shadow 0.15s ease;
		}

		.btn-modern-primary:hover {
			transform: translateY(-1px);
			box-shadow: 0 12px 24px -6px rgba(0, 102, 178, 0.55);
		}

		.btn-sso-modern {
			border-radius: 12px;
			padding: 0.8rem 1rem;
			font-weight: 600;
			border: 1.5px solid var(--sira-input-border);
			background-color: var(--sira-card);
			color: var(--bs-body-color);
			transition: all 0.2s ease;
		}

		.btn-sso-modern:hover {
			background-color: var(--sira-input-bg);
			border-color: #0077cc;
			color: #38bdf8;
		}

		.floating-img {
			animation: floatSlow 6s ease-in-out infinite;
		}

		@keyframes floatSlow {

			0%,
			100% {
				transform: translateY(0px);
			}

			50% {
				transform: translateY(-10px);
			}
		}
	</style>

	<script>
		if (window.top != window.self) {
			window.top.location.replace(window.self.location.href);
		}
	</script>
</head>

<body id="kt_body" class="auth-bg">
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
	<div class="d-flex flex-column flex-root min-vh-100">
		<div class="d-flex flex-column flex-lg-row flex-column-fluid">

			<!-- Left Side: Form Section -->
			<div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-6 p-lg-10 order-2 order-lg-1 justify-content-between">

				<!-- Top Bar: Theme Switcher -->
				<div class="w-100 mw-450px d-flex justify-content-end mx-auto mb-4 mb-lg-0">
					<button type="button" class="btn btn-sm btn-icon btn-light btn-active-light-primary rounded-circle"
						data-kt-menu-trigger="{default:'click', lg: 'hover'}"
						data-kt-menu-attach="parent"
						data-kt-menu-placement="bottom-end"
						title="Ubah Tema">
						<i class="ki-outline ki-night-day theme-light-show fs-2"></i>
						<i class="ki-outline ki-moon theme-dark-show fs-2"></i>
					</button>
					<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-title-gray-700 menu-icon-gray-500 menu-active-bg menu-state-color fw-semibold py-3 fs-base w-150px" data-kt-menu="true" data-kt-element="theme-mode-menu">
						<div class="menu-item px-3 my-0">
							<a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="light">
								<span class="menu-icon"><i class="ki-outline ki-night-day fs-2"></i></span>
								<span class="menu-title">Light</span>
							</a>
						</div>
						<div class="menu-item px-3 my-0">
							<a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="dark">
								<span class="menu-icon"><i class="ki-outline ki-moon fs-2"></i></span>
								<span class="menu-title">Dark</span>
							</a>
						</div>
						<div class="menu-item px-3 my-0">
							<a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="system">
								<span class="menu-icon"><i class="ki-outline ki-screen fs-2"></i></span>
								<span class="menu-title">System</span>
							</a>
						</div>
					</div>
				</div>

				<!-- Form Container -->
				<div class="d-flex flex-center flex-column flex-lg-row-fluid my-auto">
					<div class="w-100 mw-450px login-card-wrapper p-8 p-sm-11">

						<form class="form w-100" novalidate="novalidate" id="kt_sign_in_form" data-kt-redirect-url="{{ route('home') }}" action="{{ route('login.proses') }}" method="POST">
							@csrf
							@method('POST')

							<!-- Header -->
							<div class="mb-9">
								<span class="badge badge-light-primary fw-bold px-3 py-2 mb-3 rounded-pill">
									Portal Arsip Digital
								</span>
								<h1 class="text-gray-900 fw-bolder fs-2hx mb-2">Selamat Datang</h1>
								<div class="text-gray-500 fw-medium fs-6">
									Masuk ke <span class="text-gray-800 fw-bold">SIRASAKA</span> — BPS Kabupaten Aceh Barat
								</div>
							</div>

							<!-- Input: Email -->
							<div class="fv-row mb-6">
								<label class="form-label fs-7 fw-bold text-gray-700 mb-2">Alamat Email</label>
								<div class="position-relative">
									<input type="email" placeholder="nama@bps.go.id" name="email" autocomplete="off"
										class="form-control form-control-modern @error('email') is-invalid @enderror"
										value="{{ old('email') }}" required />
								</div>
								@error('email')
								<small class="text-danger mt-1 d-block">{{ $message }}</small>
								@enderror
							</div>

							<!-- Input: Password -->
							<div class="fv-row mb-7" data-kt-password-meter="true">
								<div class="d-flex justify-content-between align-items-center mb-2">
									<label class="form-label fs-7 fw-bold text-gray-700 mb-0">Kata Sandi</label>
								</div>
								<div class="position-relative">
									<input type="password" placeholder="Masukkan kata sandi" name="password" autocomplete="off"
										class="form-control form-control-modern @error('password') is-invalid @enderror" required />
									<span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2" data-kt-password-meter-control="visibility">
										<i class="ki-outline ki-eye-slash fs-2 text-gray-500"></i>
										<i class="ki-outline ki-eye fs-2 text-gray-500 d-none"></i>
									</span>
								</div>
								@error('password')
								<small class="text-danger mt-1 d-block">{{ $message }}</small>
								@enderror
							</div>

							<!-- Submit Button -->
							<div class="d-grid mb-7">
								<button type="submit" id="kt_sign_in_submit" class="btn btn-primary btn-modern-primary">
									<span class="indicator-label">Masuk ke Sistem</span>
									<span class="indicator-progress">Mohon tunggu...
										<span class="spinner-border spinner-border-sm align-middle ms-2"></span>
									</span>
								</button>
							</div>

							<!-- Divider -->
							<div class="separator separator-content my-7">
								<span class="w-175px text-gray-400 fw-semibold fs-7">Atau masuk dengan SSO</span>
							</div>

							<!-- SSO Buttons -->
							<div class="row g-3 mb-8">
								<div class="col-12 col-sm-6">
									<a href="{{ route('login.sso') }}" class="btn btn-sso-modern w-100 d-flex align-items-center justify-content-center gap-2">
										<i class="ki-outline ki-shield-tick fs-3 text-primary"></i>
										<span>SSO Lama</span>
									</a>
								</div>
								<div class="col-12 col-sm-6">
									<a href="{{ route('sso') }}" class="btn btn-sso-modern w-100 d-flex align-items-center justify-content-center gap-2">
										<i class="ki-outline ki-key fs-3 text-success"></i>
										<span>SSO Baru</span>
									</a>
								</div>
							</div>

							<!-- Footer Note -->
							<div class="text-gray-500 text-center fw-medium fs-7">
								Belum memiliki akses akun?
								<span class="text-primary fw-bold">Hubungi Admin BPS Aceh Barat</span>
							</div>
						</form>

					</div>
				</div>

				<!-- Bottom Footer Links -->
				<div class="w-100 mw-450px d-flex flex-stack pt-6 mx-auto">
					<div class="text-gray-400 fs-7 fw-medium">
						© {{ date('Y') }} BPS Aceh Barat
					</div>
					<div class="d-flex fw-semibold text-gray-600 fs-7 gap-5">
						<a href="https://acehbaratkab.bps.go.id/" target="_blank" class="text-hover-primary transition">Website</a>
						<a href="https://s.bps.go.id/portal1107" target="_blank" class="text-hover-primary transition">Portal</a>
						<a href="https://www.instagram.com/bps.kab.acehbarat/" target="_blank" class="text-hover-primary transition">Instagram</a>
					</div>
				</div>
			</div>

			<!-- Right Side: Modern Visual & Branding Panel -->
			<div class="d-flex flex-lg-row-fluid w-lg-50 auth-aside-modern order-1 order-lg-2">
				<div class="d-flex flex-column flex-center py-10 py-lg-15 px-6 px-md-15 w-100 position-relative z-index-1">

					<a href="{{ route('home') }}" class="mb-6 mb-lg-10">
						<img alt="Logo SIRASAKA" src="{{ asset('assets/media/logos/custom-1.png') }}" class="h-55px h-lg-70px" />
					</a>

					<div class="d-none d-lg-flex justify-content-center mb-10 floating-img">
						<img class="mx-auto w-300px w-xl-425px"
							src="https://illustrations.popsy.co/white/digital-nomad.svg"
							onerror="this.src='{{ asset('assets/media/illustrations/sketchy-1/4.png') }}'"
							alt="Ilustrasi Manajemen Arsip Digital" />
					</div>

					<div class="d-none d-lg-block glass-card-info p-8 mw-500px text-center">
						<h2 class="text-white fs-2qx fw-bolder mb-4">
							Cepat, Otomatis, dan Tersimpan
						</h2>
						<p class="text-white text-opacity-75 fs-6 mb-0 lh-lg">
							Sistem Informasi Rekam Arsip dan Administrasi BPS Kabupaten Aceh Barat.
							Kelola dokumen dan arsip secara digital dengan mudah, cepat, dan aman.
						</p>
					</div>

				</div>
			</div>

		</div>
	</div>

	<!-- Javascript -->
	<script>
		var hostUrl = "{{ asset('assets/') }}/";
	</script>
	<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
	<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
	<script>
		document.addEventListener('DOMContentLoaded', function() {
			document.querySelectorAll('[data-kt-element="mode"]').forEach(function(el) {
				el.addEventListener('click', function(e) {
					e.preventDefault();
					var mode = this.getAttribute('data-kt-value');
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
@extends('layout.master')

@section('content')
<style>
	:root {
		--sira-app-bg: #f8fafc;
		--sira-scroll-thumb: #cbd5e1;
		--sira-scroll-hover: #94a3b8;
	}

	[data-bs-theme="dark"] {
		--sira-app-bg: #151521;
		--sira-scroll-thumb: #323248;
		--sira-scroll-hover: #474761;
	}

	body {
		background-color: var(--sira-app-bg);
	}

	.app-wrapper-modern {
		background-color: var(--sira-app-bg);
		min-height: 100vh;
		transition: background-color 0.25s ease, padding-left 0.25s ease;
	}

	.app-content-modern {
		padding-top: 1.5rem;
		padding-bottom: 2.5rem;
	}

	.app-container-modern {
		max-width: 1440px;
		margin: 0 auto;
	}

	/* Custom subtle scrollbar (Light & Dark Adaptive) */
	::-webkit-scrollbar {
		width: 6px;
		height: 6px;
	}

	::-webkit-scrollbar-track {
		background: transparent;
	}

	::-webkit-scrollbar-thumb {
		background: var(--sira-scroll-thumb);
		border-radius: 999px;
	}

	::-webkit-scrollbar-thumb:hover {
		background: var(--sira-scroll-hover);
	}
</style>

<!-- Root -->
<div class="d-flex flex-column flex-root">
	<!-- Page -->
	<div class="page d-flex flex-row flex-column-fluid">

		<!-- Sidebar -->
		@include(config('settings.KT_THEME_LAYOUT_DIR') . '/partials/sidebar-layout/_sidebar')

		<!-- Content Wrapper -->
		<div class="wrapper d-flex flex-column flex-row-fluid app-wrapper-modern" id="kt_wrapper">

			<!-- Header -->
			@include(config('settings.KT_THEME_LAYOUT_DIR') . '/partials/content-layout/_header')

			<!-- Main Content -->
			<main class="content d-flex flex-column flex-column-fluid app-content-modern" id="kt_content">
				<div class="container-fluid px-5 px-lg-9 app-container-modern" id="kt_content_container">
					{{ $slot }}
				</div>
			</main>

			<!-- Footer -->
			@include(config('settings.KT_THEME_LAYOUT_DIR') . '/partials/content-layout/_footer')

		</div>

	</div>
</div>
<script>
	document.addEventListener('DOMContentLoaded', function() {
		document.querySelectorAll('.sira-theme-btn').forEach(function(btn) {
			btn.addEventListener('click', function(e) {
				e.preventDefault();
				var mode = this.getAttribute('data-theme-val');

				// Gunakan API bawaan Metronic jika tersedia
				if (typeof KTThemeMode !== 'undefined') {
					KTThemeMode.setMode(mode);
				} else {
					// Fallback manual jika KTThemeMode tidak termuat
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
<!-- Global Components -->
@include('components._drawers')
@include('components._scrolltop')
@include('components._modals')
@endsection
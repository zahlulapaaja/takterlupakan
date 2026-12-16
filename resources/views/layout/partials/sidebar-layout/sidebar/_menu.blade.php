<style>
	/* Modern Sidebar Menu Styling (Light & Dark Adaptive) */
	#kt_aside_menu_list .menu-item .menu-link {
		border-radius: 10px;
		padding-top: 0.7rem;
		padding-bottom: 0.7rem;
		margin-bottom: 2px;
		transition: all 0.2s ease;
	}

	#kt_aside_menu_list .menu-item .menu-link:hover {
		background-color: rgba(255, 255, 255, 0.75);
	}

	#kt_aside_menu_list .menu-item.here>.menu-link,
	#kt_aside_menu_list .menu-item .menu-link.active {
		background-color: rgba(0, 85, 150, 0.09) !important;
		color: #005596 !important;
	}

	#kt_aside_menu_list .menu-item.here>.menu-link .menu-title,
	#kt_aside_menu_list .menu-item .menu-link.active .menu-title,
	#kt_aside_menu_list .menu-item.here>.menu-link .menu-icon i,
	#kt_aside_menu_list .menu-item .menu-link.active .menu-icon i {
		color: #005596 !important;
	}

	#kt_aside_menu_list .menu-item .menu-link.active .menu-title {
		font-weight: 700 !important;
	}

	#kt_aside_menu_list .menu-item .menu-link.active .bullet-dot {
		background-color: #005596 !important;
		transform: scale(1.25);
	}

	/* Dark Theme Overrides */
	[data-bs-theme="dark"] #kt_aside_menu_list .menu-item .menu-link:hover {
		background-color: rgba(255, 255, 255, 0.04);
	}

	[data-bs-theme="dark"] #kt_aside_menu_list .menu-item.here>.menu-link,
	[data-bs-theme="dark"] #kt_aside_menu_list .menu-item .menu-link.active {
		background-color: rgba(56, 189, 248, 0.14) !important;
		color: #38bdf8 !important;
	}

	[data-bs-theme="dark"] #kt_aside_menu_list .menu-item.here>.menu-link .menu-title,
	[data-bs-theme="dark"] #kt_aside_menu_list .menu-item .menu-link.active .menu-title,
	[data-bs-theme="dark"] #kt_aside_menu_list .menu-item.here>.menu-link .menu-icon i,
	[data-bs-theme="dark"] #kt_aside_menu_list .menu-item .menu-link.active .menu-icon i {
		color: #38bdf8 !important;
	}

	[data-bs-theme="dark"] #kt_aside_menu_list .menu-item .menu-link.active .bullet-dot {
		background-color: #38bdf8 !important;
	}
</style>

<!--begin::Aside menu-->
<div class="aside-menu flex-column-fluid px-4 mb-6" id="kt_aside_menu">
	<div class="w-100 hover-scroll-y pe-1" id="kt_aside_menu_wrapper"
		data-kt-scroll="true"
		data-kt-scroll-activate="{default: false, lg: true}"
		data-kt-scroll-height="auto"
		data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_user, #kt_aside_footer"
		data-kt-scroll-wrappers="#kt_aside, #kt_aside_menu, #kt_aside_menu_wrapper"
		data-kt-scroll-offset="0">

		<!--begin::Menu-->
		<div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="kt_aside_menu_list" data-kt-menu="true">

			<!-- Section Label -->
			<div class="menu-item pt-1 pb-2">
				<div class="menu-content px-3">
					<span class="menu-heading fw-bold text-uppercase fs-8 text-gray-400 ls-1">Menu Utama</span>
				</div>
			</div>

			@if(false)
			<!-- Menu: Nomor Surat (Disembunyikan) -->
			<div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ request()->routeIs('no-surat.*') ? 'here show' : '' }}">
				<span class="menu-link">
					<span class="menu-icon">
						<i class="ki-duotone ki-document fs-2">
							<span class="path1"></span>
							<span class="path2"></span>
						</i>
					</span>
					<span class="menu-title">Nomor Surat</span>
					<span class="menu-arrow"></span>
				</span>
				<div class="menu-sub menu-sub-accordion">
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('no-surat.fp*') ? 'active' : '' }}" href="{{ route('no-surat.fp.index') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">Form Permintaan</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('no-surat.masuk-keluar*') ? 'active' : '' }}" href="{{ route('no-surat.masuk-keluar.index') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">Masuk & Keluar</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('no-surat.tim*') ? 'active' : '' }}" href="{{ route('no-surat.tim.index') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">Tim Kerja</span>
						</a>
					</div>
				</div>
			</div>
			@endif

			<!-- Menu: Anggaran -->
			<div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ request()->routeIs('pok*') ? 'here show' : '' }}">
				<span class="menu-link">
					<span class="menu-icon">
						<i class="ki-duotone ki-dollar fs-2">
							<span class="path1"></span>
							<span class="path2"></span>
							<span class="path3"></span>
							<span class="path4"></span>
						</i>
					</span>
					<span class="menu-title">Anggaran</span>
					<span class="menu-arrow"></span>
				</span>
				<div class="menu-sub menu-sub-accordion">
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('pok.index') ? 'active' : '' }}" href="{{ route('pok.index') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">POK</span>
						</a>
					</div>
					@if(session('role') && (session('role')->contains('name', 'administrator') || session('role')->contains('name', 'ppk')))
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('pok.impor*') ? 'active' : '' }}" href="{{ route('pok.impor') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">Impor POK</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('pok.list*') ? 'active' : '' }}" href="{{ route('pok.list') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">Hapus POK</span>
						</a>
					</div>
					@endif
				</div>
			</div>

			<!-- Menu: Kegiatan -->
			<div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ request()->routeIs('kegiatan*') ? 'here show' : '' }}">
				<span class="menu-link">
					<span class="menu-icon">
						<i class="ki-duotone ki-briefcase fs-2">
							<span class="path1"></span>
							<span class="path2"></span>
						</i>
					</span>
					<span class="menu-title">Kegiatan</span>
					<span class="menu-arrow"></span>
				</span>
				<div class="menu-sub menu-sub-accordion">
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('kegiatan.index') ? 'active' : '' }}" href="{{ route('kegiatan.index') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">Kegiatan</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('kegiatan.kak.*') ? 'active' : '' }}" href="{{ route('kegiatan.kak.index') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">KAK</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('kegiatan.sk.*') ? 'active' : '' }}" href="{{ route('kegiatan.sk.index') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">SK</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('kegiatan.spj.*') ? 'active' : '' }}" href="{{ route('kegiatan.spj.index') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">Bukti Dukung SPJ</span>
						</a>
					</div>
				</div>
			</div>

			<!-- Menu: Matriks -->
			<div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ request()->routeIs('matriks.*') ? 'here show' : '' }}">
				<span class="menu-link">
					<span class="menu-icon">
						<i class="ki-duotone ki-menu fs-2">
							<span class="path1"></span>
							<span class="path2"></span>
							<span class="path3"></span>
							<span class="path4"></span>
						</i>
					</span>
					<span class="menu-title">Matriks</span>
					<span class="menu-arrow"></span>
				</span>
				<div class="menu-sub menu-sub-accordion">
					@if(false)
					<div class="menu-item">
						<a class="menu-link" href="{{ route('soon') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">Perjadin</span>
						</a>
					</div>
					@endif
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('matriks.honor.*') ? 'active' : '' }}" href="{{ route('matriks.honor.index') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">Honor</span>
						</a>
					</div>
				</div>
			</div>

			@if(session('role') && (session('role')->contains('name', 'administrator') || session('role')->contains('name', 'kepala') || session('role')->contains('name', 'ppk')))
			<!-- Section Label: Administrasi -->
			<div class="menu-item pt-4 pb-2">
				<div class="menu-content px-3">
					<span class="menu-heading fw-bold text-uppercase fs-8 text-gray-400 ls-1">Pengaturan</span>
				</div>
			</div>

			<!-- Menu: Master -->
			<div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ request()->routeIs('master.*', 'user-management.*') ? 'here show' : '' }}">
				<span class="menu-link">
					<span class="menu-icon">
						<i class="ki-duotone ki-abstract-26 fs-2">
							<span class="path1"></span>
							<span class="path2"></span>
						</i>
					</span>
					<span class="menu-title">Master</span>
					<span class="menu-arrow"></span>
				</span>
				<div class="menu-sub menu-sub-accordion">
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('master.referensi.*') ? 'active' : '' }}" href="{{ route('master.referensi.index') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">Referensi</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('master.tim.*') ? 'active' : '' }}" href="{{ route('master.tim.index') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">Tim Kerja</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('master.pegawai.*') ? 'active' : '' }}" href="{{ route('master.pegawai.index') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">Pegawai</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('master.mitra.*') ? 'active' : '' }}" href="{{ route('master.mitra.index') }}">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">Mitra</span>
						</a>
					</div>

					@if(session('role')->contains('name', 'administrator'))
					<div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ request()->routeIs('user-management.*') ? 'here show' : '' }}">
						<span class="menu-link">
							<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
							<span class="menu-title">User Management</span>
							<span class="menu-arrow"></span>
						</span>
						<div class="menu-sub menu-sub-accordion">
							<div class="menu-item">
								<a class="menu-link {{ request()->routeIs('user-management.users.*') ? 'active' : '' }}" href="{{ route('user-management.users.index') }}">
									<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
									<span class="menu-title">Users</span>
								</a>
							</div>
						</div>
					</div>
					@endif
				</div>
			</div>
			@endif

		</div>
		<!--end::Menu-->
	</div>
</div>
<!--end::Aside menu-->
<style>
	/* Warna latar sidebar halus (Light & Dark Adaptive) */
	#kt_aside.aside-modern-tint {
		background-color: #eef4fa !important;
		border-right: 1px solid #dce6f2 !important;
		transition: background-color 0.25s ease, border-color 0.25s ease;
	}

	[data-bs-theme="dark"] #kt_aside.aside-modern-tint {
		background-color: #1a1a27 !important;
		border-right: 1px solid #2b2b40 !important;
	}
</style>

<!--begin::Sidebar-->
<div id="kt_aside" class="aside aside-modern-tint pt-6 pb-5 pt-lg-10 pb-lg-7"
	data-kt-drawer="true"
	data-kt-drawer-name="aside"
	data-kt-drawer-activate="{default: true, lg: false}"
	data-kt-drawer-overlay="true"
	data-kt-drawer-width="{default:'240px', '300px': '265px'}"
	data-kt-drawer-direction="start"
	data-kt-drawer-toggle="#kt_aside_toggle">

	@include(config('settings.KT_THEME_LAYOUT_DIR').'/partials/sidebar-layout/sidebar/_brand')
	@include(config('settings.KT_THEME_LAYOUT_DIR').'/partials/sidebar-layout/sidebar/_user')
	@include(config('settings.KT_THEME_LAYOUT_DIR').'/partials/sidebar-layout/sidebar/_menu')
	@include(config('settings.KT_THEME_LAYOUT_DIR').'/partials/sidebar-layout/sidebar/_footer')

</div>
<!--end::Sidebar-->
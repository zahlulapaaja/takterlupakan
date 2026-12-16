<!--begin::Aside user-->
<div class="aside-user px-5 mb-6 mb-lg-8" id="kt_aside_user">
	<div class="d-flex align-items-center flex-column bg-body border border-primary border-opacity-15 rounded-4 p-5 shadow-xs">
		<!--begin::Avatar-->
		<div class="symbol symbol-65px symbol-circle mb-3 p-1 bg-body shadow-xs">
			<img src="{{ avatar(session('avatar')) }}" alt="Avatar" class="object-cover object-top rounded-circle" />
		</div>
		<!--end::Avatar-->

		<!--begin::Info-->
		<div class="text-center w-100">
			<a href="{{ route('profile.show') }}" class="text-gray-900 text-hover-primary fs-5 fw-bolder d-block text-truncate px-2">
				{{ session('name') }}
			</a>

			<div class="mt-2 d-flex flex-wrap justify-content-center gap-1">
				@if(session('role'))
				@foreach(session('role') as $r)
				<span class="badge badge-light-primary fw-bold fs-8 text-capitalize px-2 py-1">
					{{ $r->name }}
				</span>
				@endforeach
				@endif
			</div>
		</div>
		<!--end::Info-->

	</div>
</div>
<!--end::Aside user-->
	<link rel="stylesheet" href="{{ asset('assets/css/vendors_css.css') }}">

	<link rel="stylesheet" href="{{ asset('assets/css/horizontal-menu.css') }}">

	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

	<link rel="stylesheet" href="{{ asset('assets/css/skin_color.css') }}">

	<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
	@switch($layout)

		@case('dashboard')

			<link rel="stylesheet" href="{{ asset('assets/css/hseq/dashboard/dashboard.css') }}">

		@break

		@case('profile')

			<link rel="stylesheet" href="{{ asset('assets/css/hseq/profile/profile.css') }}">

		@break

		@case('leave')

			<link rel="stylesheet" href="{{ asset('assets/css/hseq/leave/leave.css') }}">

		@break

		@case('diary')
			<link rel="stylesheet" href="{{ asset('assets/css/hseq/diary/diary.css') }}">
		@break

		@case('timesheet')

			<link rel="stylesheet" href="{{ asset('assets/css/hseq/timesheet/timesheet.css') }}">

		@break

		@case('receipt')

			<link rel="stylesheet" href="{{ asset('assets/css/hseq/receipt/receipt.css') }}">

		@break

        @case('project')

			<link rel="stylesheet" href="{{ asset('assets/css/hseq/project/project.css') }}">
			<link href="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}" rel="stylesheet" />

		@break

		@case('document')

		    <link rel="stylesheet" href="{{ asset('assets/css/hseq/document/document.css') }}">

        @break

        @case('photo')

            <link rel="stylesheet" href="{{ asset('assets/css/hseq/photo/photo.css') }}">

        @break



		@default

		<link rel="stylesheet" href="{{ asset('assets/css/hseq/dashboard/dashboard.css') }}">

	@endswitch


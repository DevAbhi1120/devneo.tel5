	<link rel="stylesheet" href="{{ asset('assets/css/vendors_css.css') }}">

	<link rel="stylesheet" href="{{ asset('assets/css/horizontal-menu.css') }}">

	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

	<link rel="stylesheet" href="{{ asset('assets/css/skin_color.css') }}">

	@switch($layout)

		@case('dashboard')

			<link rel="stylesheet" href="{{ asset('assets/css/leading/dashboard/dashboard.css') }}">

		@break

		@case('profile')

			<link rel="stylesheet" href="{{ asset('assets/css/leading/profile/profile.css') }}">

		@break

		@case('leave')

			<link rel="stylesheet" href="{{ asset('assets/css/leading/leave/leave.css') }}">

		@break

		@case('user')

			<link rel="stylesheet" href="{{ asset('assets/css/leading/user/user.css') }}">

		@break

		@case('timesheet')

			<link rel="stylesheet" href="{{ asset('assets/css/leading/timesheet/timesheet.css') }}">

		@break

		@case('receipt')

			<link rel="stylesheet" href="{{ asset('assets/css/leading/receipt/receipt.css') }}">

		@break

		@case('document')

			<link rel="stylesheet" href="{{ asset('assets/css/leading/document/document.css') }}">

		@break

		@case('diary')

			<link rel="stylesheet" href="{{ asset('assets/css/leading/diary/diary.css') }}">

		@break

		@case('docket')
			
			<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
			<link rel="stylesheet" href="{{ asset('assets/css/leading/docket/docket.css') }}">

		@break

		@case('subcontractor')

			<link rel="stylesheet" href="{{ asset('assets/css/leading/subcontractor/subcontractor.css') }}">

		@break

        @case('supplier')

			<link rel="stylesheet" href="{{ asset('assets/css/leading/supplier/supplier.css') }}">

		@break

		@case('asset')

			<link rel="stylesheet" href="{{ asset('assets/css/leading/asset/asset.css') }}">

		@break

		@default

		<link rel="stylesheet" href="{{ asset('assets/css/leading/dashboard/dashboard.css') }}">

	@endswitch


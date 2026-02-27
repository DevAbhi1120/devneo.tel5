	<link rel="stylesheet" href="{{ asset('assets/css/vendors_css.css') }}">

	<link rel="stylesheet" href="{{ asset('assets/css/horizontal-menu.css') }}"> 

	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

	<link rel="stylesheet" href="{{ asset('assets/css/skin_color.css') }}">

	@switch($layout)

		@case('dashboard')

			<link rel="stylesheet" href="{{ asset('assets/css/account/dashboard/dashboard.css') }}">

		@break

		@case('supplier')

			<link rel="stylesheet" href="{{ asset('assets/css/account/supplier/supplier.css') }}">

		@break

		@case('asset')

			<link rel="stylesheet" href="{{ asset('assets/css/account/asset/asset.css') }}">

		@break

		@case('payment_rule')

			<link rel="stylesheet" href="{{ asset('assets/css/account/payment_rule/payment_rule.css') }}">

		@break

		@case('docket')
			<link rel="stylesheet" href="{{ asset('assets/css/account/docket/docket.css') }}">
		@break

		@case('diary')

			<link rel="stylesheet" href="{{ asset('assets/css/account/diary/diary.css') }}">

		@break

		@case('invoice')

			<link rel="stylesheet" href="{{ asset('assets/css/account/invoice/invoice.css') }}">

		@break

		@case('profile')

			<link rel="stylesheet" href="{{ asset('assets/css/account/profile/profile.css') }}">

		@break

		@case('leave')

			<link rel="stylesheet" href="{{ asset('assets/css/account/leave/leave.css') }}">

		@break

		@case('timesheet')

			<link rel="stylesheet" href="{{ asset('assets/css/account/timesheet/timesheet.css') }}">

		@break

		@case('receipt')

			<link rel="stylesheet" href="{{ asset('assets/css/account/receipt/receipt.css') }}">

		@break

		@default

		<link rel="stylesheet" href="{{ asset('assets/css/field/dashboard/dashboard.css') }}">

	@endswitch
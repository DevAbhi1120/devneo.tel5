	<link rel="stylesheet" href="{{ asset('assets/css/vendors_css.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/horizontal-menu.css') }}"> 
	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/skin_color.css') }}">
	@switch($layout)
		@case('dashboard')
			<link rel="stylesheet" href="{{ asset('assets/css/field/dashboard/dashboard.css') }}">
		@break
		@case('profile')
			<link rel="stylesheet" href="{{ asset('assets/css/field/profile/profile.css') }}">
		@break
		@case('leave')
			<link rel="stylesheet" href="{{ asset('assets/css/field/leave/leave.css') }}">
		@break
		@case('timesheet')
			<link rel="stylesheet" href="{{ asset('assets/css/field/timesheet/timesheet.css') }}">
		@break
		@case('receipt')
			<link rel="stylesheet" href="{{ asset('assets/css/field/receipt/receipt.css') }}">
		@break
		@case('expenseClaim')
			<link rel="stylesheet" href="{{ asset('assets/css/field/expenseClaim/receipt.css') }}">
		@break
		@case('document')
			<link rel="stylesheet" href="{{ asset('assets/css/field/document/document.css') }}">
		@break
		@case('docket')
			<link rel="stylesheet" href="{{ asset('assets/css/field/docket/docket.css') }}">
		@break
		@case('photo')
			<link rel="stylesheet" href="{{ asset('assets/css/field/photo/photo.css') }}">
		@break
		@default
		<link rel="stylesheet" href="{{ asset('assets/css/field/dashboard/dashboard.css') }}">
	@endswitch
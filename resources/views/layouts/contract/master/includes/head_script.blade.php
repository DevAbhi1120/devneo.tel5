	<link rel="stylesheet" href="{{ asset('assets/css/vendors_css.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/horizontal-menu.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/skin_color.css') }}">
	@switch($layout)
		@case('dashboard')
			<link rel="stylesheet" href="{{ asset('assets/css/contract/dashboard/dashboard.css') }}">
		@break
		@case('profile')
			<link rel="stylesheet" href="{{ asset('assets/css/contract/profile/profile.css') }}">
		@break
		@case('leave')
			<link rel="stylesheet" href="{{ asset('assets/css/contract/leave/leave.css') }}">
		@break
        @case('user')
			<link rel="stylesheet" href="{{ asset('assets/css/contract/user/user.css') }}">
		@break
		@case('client')
			<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.0.1/css/buttons.dataTables.min.css"/>
			<link rel="stylesheet" href="{{ asset('assets/css/contract/client/client.css') }}">
		@break
		@case('timesheet')
			<link rel="stylesheet" href="{{ asset('assets/css/contract/timesheet/timesheet.css') }}">
		@break
		@case('receipt')
			<link rel="stylesheet" href="{{ asset('assets/css/contract/receipt/receipt.css') }}">
		@break
		@case('document')
			<link rel="stylesheet" href="{{ asset('assets/css/contract/document/document.css') }}">
		@break
		@case('diary')
			<link rel="stylesheet" href="{{ asset('assets/css/contract/diary/diary.css') }}">
		@break
		@case('docket')
			<link rel="stylesheet" href="{{ asset('assets/css/contract/docket/docket.css') }}">
		@break
		@case('subcontractor')
			<link rel="stylesheet" href="{{ asset('assets/css/contract/subcontractor/subcontractor.css') }}">
		@break
        @case('supplier')
			<link rel="stylesheet" href="{{ asset('assets/css/contract/supplier/supplier.css') }}">
		@break
		@case('asset')
			<link rel="stylesheet" href="{{ asset('assets/css/contract/asset/asset.css') }}">
		@break
        @case('invoice')
            <link rel="stylesheet" href="{{ asset('assets/css/contract/invoice/invoice.css') }}">
        @break
		@default
		<link rel="stylesheet" href="{{ asset('assets/css/contract/dashboard/dashboard.css') }}">
	@endswitch

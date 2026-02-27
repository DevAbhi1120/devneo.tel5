	<link rel="stylesheet" href="{{ asset('assets/css/vendors_css.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/horizontal-menu.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/skin_color.css') }}">
	@switch($layout)
		@case('dashboard')
			<link rel="stylesheet" href="{{ asset('assets/css/account_admin/dashboard/dashboard.css') }}">
		@break
		@case('profile')
			<link rel="stylesheet" href="{{ asset('assets/css/account_admin/profile/profile.css') }}">
		@break
		@case('leave')
			<link rel="stylesheet" href="{{ asset('assets/css/account_admin/leave/leave.css') }}">
		@break
		@case('docket')
			<link rel="stylesheet" href="{{ asset('assets/css/account_admin/docket/docket.css') }}">
		@break
		@case('payment_rule')
			<link rel="stylesheet" href="{{ asset('assets/css/account_admin/payment_rule/payment_rule.css') }}">
		@break
		@case('diary')
			<link rel="stylesheet" href="{{ asset('assets/css/account_admin/diary/diary.css') }}">
		@break
		@case('timesheet')
			<link rel="stylesheet" href="{{ asset('assets/css/account_admin/timesheet/timesheet.css') }}">
			<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
		@break
		@case('receipt')
			<link rel="stylesheet" href="{{ asset('assets/css/account_admin/receipt/receipt.css') }}">
		@break
		@case('expenseClaim')
			<link rel="stylesheet" href="{{ asset('assets/css/account_admin/expenseClaim/receipt.css') }}">
		@break
		@case('supplier')
			<link rel="stylesheet" href="{{ asset('assets/css/account_admin/supplier/supplier.css') }}">
		@break
        @case('direct_debit')
			<link rel="stylesheet" href="{{ asset('assets/css/account_admin/direct_debit/debit.css') }}">
		@break
        @case('spend_money')
            <link rel="stylesheet" href="{{ asset('assets/css/account_admin/spend_money/money.css') }}">
        @break        
        @case('invoice')
			<link rel="stylesheet" href="{{ asset('assets/css/account_admin/invoice/invoice.css') }}">
			<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
		@break
		@default
		<link rel="stylesheet" href="{{ asset('assets/css/account_admin/dashboard/dashboard.css') }}">
	@endswitch

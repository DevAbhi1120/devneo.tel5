	<link rel="stylesheet" href="{{ asset('assets/css/vendors_css.css') }}">

	<link rel="stylesheet" href="{{ asset('assets/css/horizontal-menu.css') }}">

	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

	<link rel="stylesheet" href="{{ asset('assets/css/skin_color.css') }}">
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">

	@switch($layout)
		@case('dashboard')
			<link rel="stylesheet" href="{{ asset('assets/css/hr/dashboard/dashboard.css') }}">
		@break

        @case('report')
            <link rel="stylesheet" href="{{ asset('assets/css/buttons.bootstrap4.min.css') }}">
            <link rel="stylesheet" href="{{ asset('assets/css/hr/report/report.css') }}">
        @break

		@case('profile')
			<link rel="stylesheet" href="{{ asset('assets/css/hr/profile/profile.css') }}">
		@break

		@case('leave')
			<link rel="stylesheet" href="{{ asset('assets/css/hr/leave/leave.css') }}">
		@break

		@case('diary')
			<link rel="stylesheet" href="{{ asset('assets/css/hr/diary/diary.css') }}">
		@break

		@case('timesheet')
			<link rel="stylesheet" href="{{ asset('assets/css/hr/timesheet/timesheet.css') }}">
		@break

		@case('receipt')
			<link rel="stylesheet" href="{{ asset('assets/css/hr/receipt/receipt.css') }}">
		@break

		@case('newForm')
			<link rel="stylesheet" href="{{ asset('assets/css/hr/newForm/newForm.css') }}">
		@break

		@case('HrReport')
			<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
            <link rel="stylesheet" href="{{ asset('assets/css/hr/report/report.css') }}">
        @break

		@case('officeAsset')
			<link rel="stylesheet" href="{{ asset('assets/css/hr/officeAsset/officeAsset.css') }}">
		@break

		@case('user')
			<link rel="stylesheet" href="{{ asset('assets/css/hr/user/user.css') }}">
		@break

		@case('training')
			<link rel="stylesheet" href="{{ asset('assets/css/hr/training/training.css') }}">
		@break

		@case('orgTest')
		<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
		<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/orgchart/3.1.3/css/jquery.orgchart.min.css'>
		<link rel="stylesheet" href="{{ asset('assets/css/hr/orgStructure/test.css') }}">
		@break

		@default
		<link rel="stylesheet" href="{{ asset('assets/css/hr/dashboard/training.css') }}">
	@endswitch
	<style type="text/css">
		i.ti-save-alt {
	    display: none !important;
	}
	</style>
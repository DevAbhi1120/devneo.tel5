	<link rel="stylesheet" href="{{ asset('assets/css/vendors_css.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/horizontal-menu.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/skin_color.css') }}">
	@switch($layout)
		@case('dashboard')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/dashboard/dashboard.css') }}">
		@break
		@case('profile')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/profile/profile.css') }}">
		@break
        @case('user')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/user/user.css') }}">
		@break
		@case('client')
			<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.0.1/css/buttons.dataTables.min.css"/>
			<link rel="stylesheet" href="{{ asset('assets/css/manager/client/client.css') }}">
		@break
		@case('leave')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/leave/leave.css') }}">
		@break
		@case('timesheet')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/timesheet/timesheet.css') }}">
		@break
		@case('receipt')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/receipt/receipt.css') }}">
		@break
        @case('HrReport')
            <link rel="stylesheet" href="{{ asset('assets/css/buttons.bootstrap4.min.css') }}">
            <link rel="stylesheet" href="{{ asset('assets/css/manager/report/hr/report.css') }}">
        @break
        @case('field_form')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/field_form/document.css') }}">
		@break
		@case('diary')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/diary/diary.css') }}">
		@break
		@case('docket')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/docket/docket.css') }}">
		@break
        @case('document')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/document/document.css') }}">
		@break
        @case('photo')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/photo/photo.css') }}">
		@break
		@case('subcontractor')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/subcontractor/subcontractor.css') }}">
		@break
        @case('supplier')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/supplier/supplier.css') }}">
		@break
		@case('asset')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/asset/asset.css') }}">
		@break
        @case('payment_rule')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/payment_rule/payment_rule.css') }}">
		@break
        @case('direct_debit')
			<link rel="stylesheet" href="{{ asset('assets/css/manager/direct_debit/debit.css') }}">
		@break
        @case('spend_money')
            <link rel="stylesheet" href="{{ asset('assets/css/manager/spend_money/money.css') }}">
        @break
        @case('invoice')
            <link rel="stylesheet" href="{{ asset('assets/css/manager/invoice/invoice.css') }}">
            <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
        @break
        @case('project')
            <link rel="stylesheet" href="{{ asset('assets/css/manager/project/project.css') }}">
        @break
        @case('projectReport')
            @if($type=='dashboard')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/dashboard/dashboard.css') }}">
            @elseif($type=='claim_register')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/project/claim_register.css') }}">
            @elseif($type=='invoiceSummary')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/project/invoice_summary.css') }}">
            @elseif($type=='variationRegister')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/project/variationRegister.css') }}">
            @elseif($type=='EotRegister')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/project/EotRegister.css') }}">
            @elseif($type=='plantRegister')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/project/plantRegister.css') }}">
            @elseif($type=='labourRegister')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/project/labourRegister.css') }}">
            @elseif($type=='fieldDocRegister')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/project/fieldDocRegister.css') }}">
            @elseif($type=='claimProgressSchedule')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/project/claimProgressSchedule.css') }}">
            @elseif($type=='jcc')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/project/jcc.css') }}">
            @elseif($type=='projectForecasting')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/project/projectForecasting.css') }}">
            @endif
		@break
        @case('supplierReport')
            <link rel="stylesheet" href="{{ asset('assets/css/manager/report/supplier/supplier.css') }}">
		@break
        @case('cashflowReport')

            @if($type=='invoice')
                <link rel="stylesheet" href="{{ asset('assets/css/manager/report/cashflow/invoice.css') }}">
            @elseif($type=='receipt')
                <link rel="stylesheet" href="{{ asset('assets/css/manager/report/cashflow/receipt.css') }}">
            @elseif($type=='directDebit')
                <link rel="stylesheet" href="{{ asset('assets/css/manager/report/cashflow/direct_debit.css') }}">
            @elseif($type=='spendMoney')
                <link rel="stylesheet" href="{{ asset('assets/css/manager/report/cashflow/spendMoney.css') }}">
            @elseif($type=='receiveMoney')
                <link rel="stylesheet" href="{{ asset('assets/css/manager/report/cashflow/receiveMoney.css') }}">
            @elseif($type=='dashboard')
                <link rel="stylesheet" href="{{ asset('assets/css/manager/dashboard/dashboard.css') }}">
            @endif

		@break
		@default
		<link rel="stylesheet" href="{{ asset('assets/css/manager/dashboard/dashboard.css') }}">
	@endswitch

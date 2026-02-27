	<link rel="stylesheet" href="{{ asset('assets/css/vendors_css.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/horizontal-menu.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/skin_color.css') }}">
	<style type="text/css">
		i.ti-save-alt {
		    display: none !important;
		}
	</style>
	@switch($layout)
		@case('dashboard')
			<link rel="stylesheet" href="{{ asset('assets/css/supervisor/dashboard/dashboard.css') }}">
		@break
		@case('profile')
			<link rel="stylesheet" href="{{ asset('assets/css/supervisor/profile/profile.css') }}">
		@break
        @case('user')
			<link rel="stylesheet" href="{{ asset('assets/css/supervisor/user/user.css') }}">
		@break
		@case('client')
			<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.0.1/css/buttons.dataTables.min.css"/>
			<link rel="stylesheet" href="{{ asset('assets/css/supervisor/client/client.css') }}">
		@break
		@case('leave')
			<link rel="stylesheet" href="{{ asset('assets/css/supervisor/leave/leave.css') }}">
		@break
		@case('timesheet')
			<link rel="stylesheet" href="{{ asset('assets/css/supervisor/timesheet/timesheet.css') }}">
		@break
		@case('receipt')
			<link rel="stylesheet" href="{{ asset('assets/css/supervisor/receipt/receipt.css') }}">
		@break
        @case('expenseClaim')
			<link rel="stylesheet" href="{{ asset('assets/css/supervisor/expenseClaim/receipt.css') }}">
		@break
        @case('document')
			<link rel="stylesheet" href="{{ asset('assets/css/supervisor/document/document.css') }}">
		@break
        @case('HrReport')
            <link rel="stylesheet" href="{{ asset('assets/css/buttons.bootstrap4.min.css') }}">
            <link rel="stylesheet" href="{{ asset('assets/css/supervisor/report/hr/report.css') }}">
        @break
		@case('diary')
			<link rel="stylesheet" href="{{ asset('assets/css/supervisor/diary/diary.css') }}">
		@break
		@case('docket')
			<link rel="stylesheet" href="{{ asset('assets/css/supervisor/docket/docket.css') }}">
		@break
		@case('subcontractor')
			<link rel="stylesheet" href="{{ asset('assets/css/supervisor/subcontractor/subcontractor.css') }}">
		@break
        @case('supplier')
			<link rel="stylesheet" href="{{ asset('assets/css/supervisor/supplier/supplier.css') }}">
		@break
		@case('asset')
			<link rel="stylesheet" href="{{ asset('assets/css/supervisor/asset/asset.css') }}">
		@break
        @case('direct_debit')
			<link rel="stylesheet" href="{{ asset('assets/css/supervisor/direct_debit/debit.css') }}">
		@break
        @case('spend_money')
            <link rel="stylesheet" href="{{ asset('assets/css/supervisor/spend_money/money.css') }}">
        @break
        @case('invoice')
            <link rel="stylesheet" href="{{ asset('assets/css/supervisor/invoice/invoice.css') }}">
        @break
        @case('project')
            <link rel="stylesheet" href="{{ asset('assets/css/supervisor/project/project.css') }}">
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
            <link rel="stylesheet" href="{{ asset('assets/css/supervisor/report/supplier/supplier.css') }}">
		@break
        @case('cashflowReport')

            @if($type=='invoice')
                <link rel="stylesheet" href="{{ asset('assets/css/supervisor/report/cashflow/invoice.css') }}">
            @elseif($type=='receipt')
                <link rel="stylesheet" href="{{ asset('assets/css/supervisor/report/cashflow/receipt.css') }}">
            @elseif($type=='directDebit')
                <link rel="stylesheet" href="{{ asset('assets/css/supervisor/report/cashflow/direct_debit.css') }}">
            @elseif($type=='spendMoney')
                <link rel="stylesheet" href="{{ asset('assets/css/supervisor/report/cashflow/spendMoney.css') }}">
            @elseif($type=='receiveMoney')
                <link rel="stylesheet" href="{{ asset('assets/css/supervisor/report/cashflow/receiveMoney.css') }}">
            @elseif($type=='dashboard')
                <link rel="stylesheet" href="{{ asset('assets/css/supervisor/dashboard/dashboard.css') }}">
            @endif

		@break
		@default
		<link rel="stylesheet" href="{{ asset('assets/css/supervisor/dashboard/dashboard.css') }}">
	@endswitch

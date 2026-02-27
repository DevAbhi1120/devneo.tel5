	<link rel="stylesheet" href="{{ asset('assets/css/vendors_css.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/horizontal-menu.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/skin_color.css') }}">
	<style type="text/css">
		i.ti-save-alt {
		    display: none;
		}
	</style>
	@switch($layout)
		@case('dashboard')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/dashboard/dashboard.css') }}">
		@break
		@case('profile')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/profile/profile.css') }}">
		@break
        @case('user')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/user/user.css') }}">
		@break
		@case('client')
			<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.0.1/css/buttons.dataTables.min.css"/>
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/client/client.css') }}">
		@break
		@case('leave')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/leave/leave.css') }}">
		@break
        @case('field_form')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/field_form/document.css') }}">
		@break
		@case('timesheet')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/timesheet/timesheet.css') }}">
		@break
		@case('receipt')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/receipt/receipt.css') }}">
		@break
        @case('expenseClaim')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/expenseClaim/receipt.css') }}">
		@break
        @case('HrReport')
            <link rel="stylesheet" href="{{ asset('assets/css/buttons.bootstrap4.min.css') }}">
            <link rel="stylesheet" href="{{ asset('assets/css/project_manager/report/hr/report.css') }}">
        @break
		@case('diary')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/diary/diary.css') }}">
		@break
		@case('docket')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/docket/docket.css') }}">
		@break
        @case('document')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/document/document.css') }}">
		@break
        @case('photo')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/photo/photo.css') }}">
		@break
		@case('subcontractor')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/subcontractor/subcontractor.css') }}">
		@break
        @case('supplier')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/supplier/supplier.css') }}">
		@break
		@case('asset')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/asset/asset.css') }}">
		@break
        @case('direct_debit')
			<link rel="stylesheet" href="{{ asset('assets/css/project_manager/direct_debit/debit.css') }}">
		@break
        @case('spend_money')
            <link rel="stylesheet" href="{{ asset('assets/css/project_manager/spend_money/money.css') }}">
        @break
        @case('invoice')
            <link rel="stylesheet" href="{{ asset('assets/css/project_manager/invoice/invoice.css') }}">
            <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
        @break
        @case('project')
            <link rel="stylesheet" href="{{ asset('assets/css/project_manager/project/project.css') }}">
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
            <link rel="stylesheet" href="{{ asset('assets/css/project_manager/report/supplier/supplier.css') }}">
		@break
        @case('cashflowReport')
            @if($type=='invoice')
                <link rel="stylesheet" href="{{ asset('assets/css/project_manager/report/cashflow/invoice.css') }}">
            @elseif($type=='receipt')
                <link rel="stylesheet" href="{{ asset('assets/css/project_manager/report/cashflow/receipt.css') }}">
            @elseif($type=='directDebit')
                <link rel="stylesheet" href="{{ asset('assets/css/project_manager/report/cashflow/direct_debit.css') }}">
            @elseif($type=='spendMoney')
                <link rel="stylesheet" href="{{ asset('assets/css/project_manager/report/cashflow/spendMoney.css') }}">
            @elseif($type=='receiveMoney')
                <link rel="stylesheet" href="{{ asset('assets/css/project_manager/report/cashflow/receiveMoney.css') }}">
            @elseif($type=='dashboard')
                <link rel="stylesheet" href="{{ asset('assets/css/project_manager/dashboard/dashboard.css') }}">
            @endif

		@break
		@default
		<link rel="stylesheet" href="{{ asset('assets/css/project_manager/dashboard/dashboard.css') }}">
	@endswitch

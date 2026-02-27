	<link rel="stylesheet" href="{{ asset('assets/css/vendors_css.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/horizontal-menu.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/skin_color.css') }}">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
	@switch($layout)
		@case('dashboard')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/dashboard/dashboard.css') }}">
		@break
		@case('profile')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/profile/profile.css') }}">
		@break
		@case('email_template')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/email_template/email_template.css') }}">
		@break
		@case('role')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/role/role.css') }}">
		@break
		@case('user')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/user/user.css') }}">
		@break
		@case('client')
			<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.0.1/css/buttons.dataTables.min.css"/>
			<link rel="stylesheet" href="{{ asset('assets/css/admin/client/client.css') }}">
		@break
		@case('checklist')
			<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.0.1/css/buttons.dataTables.min.css"/>
			<link rel="stylesheet" href="{{ asset('assets/css/admin/checklist/checklist.css') }}">
		@break
		@case('new-checklist')
			<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.0.1/css/buttons.dataTables.min.css"/>
			<link rel="stylesheet" href="{{ asset('assets/css/admin/checklist/new-checklist.css') }}">
		@break
		@case('project')
			<link href="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}" rel="stylesheet" />
			<link rel="stylesheet" href="{{ asset('assets/css/admin/project/project.css') }}">
		@break
		@case('diary')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/diary/diary.css') }}">
		@break
		@case('timesheet')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/timesheet/timesheet.css') }}">
		@break
		@case('permission')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/permission/permission.css') }}">
		@break
		@case('supplier')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/supplier/supplier.css') }}">
		@break
		@case('asset')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/asset/asset.css') }}">
			<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
		@break
		@case('payment_rule')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/payment_rule/payment_rule.css') }}">
		@break
		@case('unit')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/unit/unit.css') }}">
		@break
		@case('subcontractor')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/subcontractor/subcontractor.css') }}">
		@break
		@case('product')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/product/product.css') }}">
		@break
		@case('leave')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/leave/leave.css') }}">
		@break
		@case('docket')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/docket/docket.css') }}">
		@break
		@case('fueldocket')
			<link href="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}" rel="stylesheet" />
			<link rel="stylesheet" href="{{ asset('assets/css/admin/fueldocket/docket.css') }}">
		@break
		@case('setting')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/setting/setting.css') }}">
		@break
        @case('document')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/document/document.css') }}">
		@break
        @case('photo')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/photo/photo.css') }}">
		@break
        @case('direct_debit')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/direct_debit/debit.css') }}">
		@break
        @case('receive_money')
            <link rel="stylesheet" href="{{ asset('assets/css/admin/receive_money/receive.css') }}">
        @break
        @case('spend_money')
            <link rel="stylesheet" href="{{ asset('assets/css/admin/spend_money/money.css') }}">
        @break
		@case('diary_product')
            <link rel="stylesheet" href="{{ asset('assets/css/admin/diaryProduct/diary_product.css') }}">
        @break
        @case('receipt')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/receipt/receipt.css') }}">
		@break
		@case('expenseClaim')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/expenseClaim/receipt.css') }}">
		@break
        @case('invoice')
            <link rel="stylesheet" href="{{ asset('assets/css/admin/invoice/invoice.css') }}">
        @break
		{{-- @case('invoice_listing')
            <link rel="stylesheet" href="{{ asset('assets/css/admin/invoice/invoice.css') }}">
        @break --}}
		@case('forecast')
			<link rel="stylesheet" href="{{ asset('assets/css/admin/forecast/forecast.css') }}">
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
        @case('HrReport')
			<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
            {{-- <link rel="stylesheet" href="{{ asset('assets/css/buttons.bootstrap4.min.css') }}"> --}}
            <link rel="stylesheet" href="{{ asset('assets/css/admin/report/hr/report.css') }}">
        @break
        @case('supplierReport')
            <link rel="stylesheet" href="{{ asset('assets/css/admin/report/supplier/supplier.css') }}">
		@break
        @case('cashflowReport')
            @if($type=='invoice')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/cashflow/invoice.css') }}">
			@elseif($type=='invoice_listing')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/cashflow/invoice.css') }}">
            @elseif($type=='receipt')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/cashflow/receipt.css') }}">
            @elseif($type=='directDebit')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/cashflow/direct_debit.css') }}">
            @elseif($type=='spendMoney')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/cashflow/spendMoney.css') }}">
            @elseif($type=='receiveMoney')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/report/cashflow/receiveMoney.css') }}">
            @elseif($type=='dashboard')
                <link rel="stylesheet" href="{{ asset('assets/css/admin/dashboard/dashboard.css') }}">
            @endif
		@break
        @case('error')
			<link rel="stylesheet" href="{{ asset('assets/css/error.css') }}">
		@break
		@default
		    <link rel="stylesheet" href="{{ asset('assets/css/admin/dashboard/dashboard.css') }}">
	@endswitch

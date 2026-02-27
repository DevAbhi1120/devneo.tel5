<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="robots" content="noindex" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="description" content="">
		<meta name="author" content="">
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<link rel="icon" href="{{ asset('assets/images/logo.svg') }}">
		<title>@yield('title')</title>
		@include('layouts.admin.master.includes.head_script')
	</head>
	<body class="layout-top-nav light-skin theme-primary">
		<div class="wrapper">
			<div id="loader"></div>
			@include('layouts.admin.master.includes.header')
			@if($layout != 'error')
				@include('layouts.admin.master.includes.nav')
			@endif
			<div class="content-wrapper">
				<div class="container-full">
					@yield('content')
				</div>
			</div>
			@include('layouts.admin.master.includes.footer')
		</div>
		<script>
			var getNotificationsRoute = "{{ route('get-notifications') }}";
			var markAsReadRoute = "{{ route('mark-as-read') }}";
			var clearAllRoute = "{{ route('clear-all-notifications') }}";
			var claimPaymentSummarystatusUpdate = "{{ route('admin.project.claim.payment.status.update') }}";
			var claimAmountPaidUpdate = "{{ route('admin.project.amount.paid.update') }}";
			var variationstatusUpdate = "{{ route('admin.project.variation.status.update') }}";
			var diaryStatusUpdate = "{{ route('admin.diary.status.update') }}";
			var supplierRankUpdate = "{{ route('admin.supplier.rank.update') }}";
			var getLabourNeoLatestRecordRoute = "{{ route('admin.diary.labour.getLabourNeoLatestRecord') }}";
			var getLabourHireLatestRecordRoute = "{{ route('admin.diary.labour.getLabourHireLatestRecord') }}";
			var getDryPlantLatestRecordRoute = "{{ route('admin.diary.dry.plant.getDryPlantLatestRecord') }}";
			var getMaterialLatestRecordRoute = "{{ route('admin.diary.material.getMaterialLatestRecord') }}";
			var getSubcontractorLatestRecordRoute = "{{ route('admin.diary.subcontractor.getSubcontractorLatestRecord') }}";
			var updateClaimScheduleUrl = "{{ route('admin.project.claim.schedule.update') }}";
			var invoiceListing = "{{ route('admin.invoice.InvoiceListing') }}";
			var getReceiptTypeCardsURL = "{{ route('admin.receipt.user.getReceiptTypeCards', ['id' => '__ID__']) }}";
			var checklistSearchURL = "{{ route('admin.checklist.index') }}";
			var leaveSearchURL = "{{ route('admin.leave.list.index') }}";
			var clientSearchURL = "{{ route('admin.client.search') }}";
			var projectLabourSearchURL = "{{ route('admin.project.labour.search') }}";
			var diaryProductChangeStatusURL = "{{ route('admin.diaryProduct.changeStatus') }}";
			var updateProductStatusURL = "{{ route('admin.project.update.status') }}";
			var projectMaterialSearchURL = "{{ route('admin.project.material.search') }}";
		</script>
		@include('layouts.admin.master.includes.footer_script')
		@switch($layout)
			@case('client')
				@yield('flash')
			@break
			@case('checklist')
				@yield('flash')
			@break
			@case('timesheet')
				@yield('flash')
			@break
			@case('project')
				@yield('flash')
			@break
			@case('supplier')
				@yield('flash')
			@break
			@case('asset')
				@yield('flash')
			@break
			@case('payment_rule')
				@yield('flash')
			@break
			@case('profile')
				@yield('flash')
			@break
			@case('unit')
				@yield('flash')
			@break
			@case('subcontractor')
				@yield('flash')
			@break
			@case('docket')
				@yield('flash')
			@break
			@case('diary-product')
				@yield('flash')
			@break
			@case('fueldocket')
				@yield('flash')
			@break
			@case('document')
				@yield('flash')
			@break
			@case('photo')
				@yield('flash')
			@break
			@case('direct_debit')
				@yield('flash')
			@break
			@case('spend_money')
				@yield('flash')
			@break
			@case('receipt')
				@yield('flash')
			@break
			@case('expenseClaim')
				@yield('flash')
			@break
			@case('leave')
				@yield('flash')
			@break
			@case('diary')
				@yield('flash')
			@break
		@endswitch
	</body>
</html>

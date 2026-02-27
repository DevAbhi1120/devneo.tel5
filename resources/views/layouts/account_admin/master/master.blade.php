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
    @include('layouts.account_admin.master.includes.head_script')
  </head>
<body class="layout-top-nav light-skin theme-primary">
<div class="wrapper">
	<div id="loader"></div>
  @include('layouts.account_admin.master.includes.header')
  @include('layouts.account_admin.master.includes.nav')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Main content -->
      @yield('content')
		<!-- /.content -->
	  </div>
  </div>
  <!-- /.content-wrapper -->
  @include('layouts.account_admin.master.includes.footer')

</div>
<!-- ./wrapper -->
  @include('layouts.account_admin.master.includes.footer_script')
<script>
    var getNotificationsRoute = "{{ route('get-notifications') }}";
    var markAsReadRoute = "{{ route('mark-as-read') }}";
    var clearAllRoute = "{{ route('clear-all-notifications') }}";
    var diaryStatusUpdate = "{{ route('admin.diary.status.update') }}";
    var getInvoiceValueUrl = "{{ route('manager.invoice.getLatestValue', ['invoiceId' => ':invoiceId']) }}";
    var leaveSearchURL = "{{ route('account.admin.leave.list.index') }}";
    var getReceiptTypeCardsURL = "{{ route('account.admin.receipt.user.getReceiptTypeCards', ['id' => '__ID__']) }}";
    var getPaymentStatusUpdateRoute = "{{ route('account.admin.timesheet.payment.update') }}";
</script>


  <!-- Toastr Alerts after server side action -->
  @switch($layout)
    @case('leave')
      @yield('flash')
    @break
    @case('timesheet')
      @yield('flash')
    @break
    @case('payment_rule')
				@yield('flash')
		@break
    @case('manager')
      @yield('flash')
    @break
    @case('receipt')
      @yield('flash')
    @break
    @case('expenseClaim')
      @yield('flash')
    @break
    @case('invoice')
        @yield('flash')
    @break
    @case('profile')
      @yield('flash')
    @break
  @endswitch
</body>
</html>

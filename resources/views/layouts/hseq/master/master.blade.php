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
    @include('layouts.hseq.master.includes.head_script')
  </head>
<body class="layout-top-nav light-skin theme-primary">
<div class="wrapper">
	<div id="loader"></div>
  @include('layouts.hseq.master.includes.header')
  @include('layouts.hseq.master.includes.nav')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Main content -->
      @yield('content')
		<!-- /.content -->
	  </div>
  </div>
  <!-- /.content-wrapper -->
  @include('layouts.hseq.master.includes.footer')

</div>
<!-- ./wrapper -->
  @include('layouts.hseq.master.includes.footer_script')
<script>
    var getNotificationsRoute = "{{ route('get-notifications') }}";
    var markAsReadRoute = "{{ route('mark-as-read') }}";
    var clearAllRoute = "{{ route('clear-all-notifications') }}";
    var diaryStatusUpdate = "{{ route('hseq.diary.status.update') }}";
    var updateClaimScheduleUrl = "{{ route('hseq.project.claim.schedule.update') }}";
    var getReceiptTypeCardsURL = "{{ route('hseq.receipt.user.getReceiptTypeCards', ['id' => '__ID__']) }}";
</script>
  <!-- Toastr Alerts after server side action -->
  @switch($layout)
    @case('leave')
      @yield('flash')
    @break
    @case('timesheet')
      @yield('flash')
    @break
    @case('manager')
      @yield('flash')
    @break
    @case('receipt')
      @yield('flash')
    @break
    @case('profile')
      @yield('flash')
    @break
    @case('project')
        @yield('flash')
    @break
    @case('document')
        @yield('flash')
    @break
    @case('photo')
        @yield('flash')
    @break
  @endswitch
</body>
</html>

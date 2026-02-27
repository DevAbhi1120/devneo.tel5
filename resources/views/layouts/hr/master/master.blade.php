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
    @include('layouts.hr.master.includes.head_script')
  </head>
<body class="layout-top-nav light-skin theme-primary">
<div class="wrapper">
    <div id="loader"></div>
    @include('layouts.hr.master.includes.header')
    @include('layouts.hr.master.includes.nav')
    <div class="content-wrapper">
      <div class="container-full">
        @yield('content')
      </div>
    </div>
    @include('layouts.hr.master.includes.footer')
</div>
@include('layouts.hr.master.includes.footer_script')
<script>
    var getNotificationsRoute = "{{ route('get-notifications') }}";
    var markAsReadRoute = "{{ route('mark-as-read') }}";
    var clearAllRoute = "{{ route('clear-all-notifications') }}";
    
    var diaryStatusUpdate = "{{ route('hr.diary.status.update') }}";
    var getLabourNeoLatestRecordRoute = "{{ route('hr.diary.labour.getLabourNeoLatestRecord') }}";
    var getLabourHireLatestRecordRoute = "{{ route('hr.diary.labour.getLabourHireLatestRecord') }}";
    var getDryPlantLatestRecordRoute = "{{ route('hr.diary.dry.plant.getDryPlantLatestRecord') }}";
    var getMaterialLatestRecordRoute = "{{ route('hr.diary.material.getMaterialLatestRecord') }}";
    var getSubcontractorLatestRecordRoute = "{{ route('hr.diary.subcontractor.getSubcontractorLatestRecord') }}";
    var getPaymentStatusUpdateRoute = "{{ route('hr.timesheet.payment.update') }}";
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
  @endswitch
</body>
</html>

<nav class="main-nav" role="navigation">

	<!-- Mobile menu toggle button (hamburger/x icon) -->

	<input id="main-menu-state" type="checkbox" />

	<label class="main-menu-btn" for="main-menu-state">

	  <span class="main-menu-btn-icon"></span> Toggle main menu visibility

	</label>

	@php

		$user 			= Auth::user();

		$permissions 	= $user->getAllPermissions()->pluck('name')->toArray();

	@endphp

  	<!-- Sample menu definition -->

	<ul id="main-menu" class="sm sm-blue">

	  <li><a href="{{ route('leading.dashboard') }}"><i class="icon-Layout-4-blocks"><span class="path1"></span><span class="path2"></span></i>Dashboard</a></li>

	  <!-- <li>

		<a href="javascript:void(0)"><i class="fa fa-users-gear"></i>Users</a>

		<ul>

			<li><a href="{{ route('leading.user.create') }}"><i class="iconsmind-Add-User"><span class="path1"></span><span class="path2"></span></i>Add User</a></li>

			<li><a href="{{ route('leading.user.index') }}"><i class="iconsmind-Find-User"><span class="path1"></span><span class="path2"></span></i>User List</a></li>

		</ul>

	</li> -->

		<li>
			<a href="javascript:void(0)"><i class="fa fa-clock-o"><span class="path1"></span><span class="path2"></span></i>Manage Timesheet</a>
			<ul>
				<li><a href="{{ route('leading.timesheet.user.add') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Timesheet</a></li>
				<li><a href="{{ route('leading.timesheet.list.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Timesheet List</a></li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa-solid fa-receipt"><span class="path1"></span><span class="path2"></span></i>Manage Receipt</a>
			<ul>
				<li><a href="{{ route('leading.receipt.user.add') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Receipt</a></li>
				<li><a href="{{ route('leading.receipt.user.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Receipt List</a></li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa fa-file-text"><span class="path1"></span><span class="path2"></span></i>Manage Leaves</a>
			<ul>
				<li><a href="{{ route('leading.leave.list.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Leave List</a></li>
			</ul>
		</li>

<!--
	  <li>

		<a href="javascript:void(0)"><i class="fa fa-clock-o"><span class="path1"></span><span class="path2"></span></i>Manage Timesheet</a>

		<ul>

			<li><a href="{{ route('leading.timesheet.list.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Timesheet List</a></li>

			<li><a href="{{ route('leading.timesheet.list.office.index') }}"><i class="fa-solid fa-file-arrow-up"><span class="path1"></span><span class="path2"></span></i>Timesheet Upload - Office</a></li>

		</ul>

	  </li>

	  <li>

		<a href="javascript:void(0)"><i class="fa-solid fa-receipt"><span class="path1"></span><span class="path2"></span></i>Manage Receipt</a>

		<ul>

			<li><a href="{{ route('leading.receipt.user.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Receipt Request List</a></li>

		</ul>

	  </li> -->

	  <li>

		<a href="javascript:void(0)"><i class="fa-solid fa-book"><span class="path1"></span><span class="path2"></span></i>Manage Daily Diary Entry</a>

		<ul>

			<li><a href="{{ route('leading.diary.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Daily Diary Register</a></li>

			<li><a href="{{ route('leading.diary.add') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Add Daily Diary Entry</a></li>

		</ul>

	  </li>

	  <li>

		<a href="javascript:void(0)"><i class="fa-solid fa-users mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Docket</a>

		<ul>

			<li><a href="{{ route('leading.docket.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Project Docket Register</a></li>

			<li><a href="{{ route('docket.leading.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Add Docket Entry</a></li>

		</ul>

	  </li>

	<li>
		<a href="javascript:void(0)"><i class="fa-solid fa-users mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Subcontractor Register</a>
		<ul>
			<li><a href="{{ route('subcontractor.leading.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i> Add New Subcontractor Register</a></li>
			<li><a href="{{ route('leading.subcontractor.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i> Subcontractor Register</a></li>
		</ul>
	</li>
	<li>
		<a href="javascript:void(0)"><i class="fa-solid fa-industry mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Supplier Register</a>
		<ul>
			<li><a href="{{ route('leading.supplier.create') }}"><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i> Add New Supplier Register</a></li>
			<li><a href="{{ route('leading.supplier.list') }}"><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Supplier Register List</a></li>
		</ul>
	</li>

	<li>
		<a href="javascript:void(0)"><i class="fas fa-th-list"></i>Manage Asset Register</a>
		<ul>
			<li><a href="{{ route('leading.asset.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Add New Asset Register</a></li>
			<li><a href="{{ route('leading.asset.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Asset Register List</a></li>
		</ul>
	</li>
	<li>
        <a href="javascript:void(0)"><i class="fas fa-plus"></i>Manage Field Form</a>
        <ul>
            <li><a href="{{ route('leading.document.user.add') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Add Field Form</a></li>
            <li><a href="{{ route('leading.document.user.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Field Form List</a></li>
        </ul>
  	</li> 
	<!-- <li>
		<a href="javascript:void(0)"><i class="fas fa-user-edit"><span class="path1"></span><span class="path2"></span></i>My Profile</a>
		<ul>
			<li><a href="{{ route('leading.edit.my.detail',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Detail</a></li>

			<li><a href="{{ route('leading.edit.my.contract',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Contract</a></li>

			<li><a href="{{ route('leading.edit.my.certificates',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Certificates and Qualifications</a></li>
		</ul>
	</li> -->

	  {{-- <li><a href="#"><i class="icon-Chat-locked"><span class="path1"></span><span class="path2"></span></i>Upload New Invoice</a></li>

	  <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cash Flow Register</a></li>

	  <li><a href="#"><i class="icon-Write"><span class="path1"></span><span class="path2"></span></i>Add/Edit Rule</a></li>

	  <li><a href="#"><i class="icon-Brush"><span class="path1"></span><span class="path2"></span></i>Payment Schedule</a></li>

	  <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Generate Report</a></li>			   --}}
	</ul>
  </nav>


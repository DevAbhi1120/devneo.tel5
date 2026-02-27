<style>
	.profile-submenu-items {
		display: none;
		padding-left: 1.5rem;
	}
	.profile-submenu:hover .profile-submenu-items {
		display: block;
	}

	.profile-submenu .dropdown-item {
		font-size: 14px;
		white-space: nowrap;
	}

</style>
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

	  <li><a href="{{ route('hseq.dashboard') }}"><i class="icon-Layout-4-blocks"><span class="path1"></span><span class="path2"></span></i>Dashboard</a></li>

	  <li>

		<a href="javascript:void(0)"><i class="fa fa-file-text"><span class="path1"></span><span class="path2"></span></i>Manage Leaves</a>

		<ul>

			<li><a href="{{ route('hseq.leave.user.add') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Leave</a></li>
			<li><a href="{{ route('hseq.leave.list.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Leave List</a></li>

		</ul>

	  </li>

	  <li>

		<a href="javascript:void(0)"><i class="fa fa-clock-o"><span class="path1"></span><span class="path2"></span></i>Manage Timesheet</a>

		<ul>

			<li><a href="{{ route('hseq.timesheet.list.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Timesheet List</a></li>

			<li><a href="{{ route('hseq.timesheet.list.office.index') }}"><i class="fa-solid fa-file-arrow-up"><span class="path1"></span><span class="path2"></span></i>Timesheet Upload - Office</a></li>

		</ul>

	  </li>

	  <li>
		<a href="javascript:void(0)"><i class="fa-solid fa-receipt"><span class="path1"></span><span class="path2"></span></i>Manage Receipt</a>
		<ul>
			<li><a href="{{ route('hseq.receipt.user.add') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Add New Receipt</a></li>
			<li><a href="{{ route('hseq.receipt.user.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Receipt Request List</a></li>
		</ul>
	  </li>
      <li>
		<a href="javascript:void(0)"><i class="fa-solid fa-registered"><span class="path1"></span><span class="path2"></span></i>My Project Register</a>
		<ul>
			<li><a href="{{ route('hseq.my.project.register.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>My Project Register List</a></li>
		</ul>
	  </li>
	  <li>
		<a href="javascript:void(0)"><i class="fa-solid fa-network-wired"><span class="path1"></span><span class="path2"></span></i>Manage Field Form</a>
		<ul>
			<li><a href="{{ route('hseq.document.user.add') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Add New Field Form</a></li>
			<li><a href="{{ route('hseq.document.user.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Field Form List</a></li>
		</ul>
	  </li>
	  <!-- <li>
		<a href="javascript:void(0)"><i class="fas fa-user-edit"><span class="path1"></span><span class="path2"></span></i>My Profile</a>
		<ul>
			<li><a href="{{ route('hseq.edit.my.detail',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Detail</a></li>

			<li><a href="{{ route('hseq.edit.my.contract',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Contract</a></li>

			<li><a href="{{ route('hseq.edit.my.certificates',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Certificates and Qualifications</a></li>

		</ul>

	  </li> -->

	  {{-- <li><a href="#"><i class="icon-Chat-locked"><span class="path1"></span><span class="path2"></span></i>Upload New Invoice</a></li>

	  <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cash Flow Register</a></li>

	  <li><a href="#"><i class="icon-Write"><span class="path1"></span><span class="path2"></span></i>Add/Edit Rule</a></li>

	  <li><a href="#"><i class="icon-Brush"><span class="path1"></span><span class="path2"></span></i>Payment Schedule</a></li>

	  <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Generate Report</a></li>			   --}}

	</ul>

  </nav>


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
	<ul id="main-menu" class="sm sm-blue">
		<li><a href="{{ route('account.dashboard') }}"><i class="icon-Layout-4-blocks"><span class="path1"></span><span class="path2"></span></i>Dashboard</a></li>
		<li>
			<a href="javascript:void(0)"><i class="fa fa-file-text"><span class="path1"></span><span class="path2"></span></i>Manage Leaves</a>
			<ul>
				<li><a href="{{ route('account.leave.list.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Leave List</a></li>
			</ul>
	  	</li>
		<li>
			<a href="javascript:void(0)"><i class="fa-solid fa-book"><span class="path1"></span><span class="path2"></span></i>Manage Daily Diary Entry</a>
			<ul>
				<li><a href="{{ route('account.diary.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Daily Diary List</a></li>
				<li><a href="{{ route('account.diary.add') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Daily Diary</a></li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa-solid fa-folder"><span class="path1"></span><span class="path2"></span></i>Manage Dockets</a>
			<ul>
				<li><a href="{{ route('account.docket.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Docket List</a></li>
				<li><a href="{{ route('docket.account.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Docket</a></li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa-solid fa-folder"><span class="path1"></span><span class="path2"></span></i>Manage Payment Rule</a>
			<ul>
				<li><a href="{{ route('account.payment.rule.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Payment Rule List</a></li>
			</ul>
		</li>
	  	<li>
			<a href="javascript:void(0)"><i class="fa fa-clock-o"><span class="path1"></span><span class="path2"></span></i>Manage Timesheet</a>
			<ul>
				<li><a href="{{ route('account.timesheet.list.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Timesheet List</a></li>

				<li><a href="{{ route('account.timesheet.list.office.index') }}"><i class="fa-solid fa-file-arrow-up"><span class="path1"></span><span class="path2"></span></i>Timesheet Upload - Office</a></li>
			</ul>
	  	</li>
	  	<li>
			<a href="javascript:void(0)"><i class="fa-solid fa-receipt"><span class="path1"></span><span class="path2"></span></i>Manage Receipt</a>
			<ul>
				<li><a href="{{ route('account.receipt.user.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Receipt Request List</a></li>
			</ul>
	  	</li>
	  	{{-- <li>
			<a href="javascript:void(0)"><i class="fas fa-user-edit"><span class="path1"></span><span class="path2"></span></i>My Profile</a>
			<ul>
				<li><a href="{{ route('account.edit.my.detail',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Detail</a></li>

				<li><a href="{{ route('account.edit.my.contract',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Contract</a></li>

				<li><a href="{{ route('account.edit.my.certificates',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Certificates and Qualifications</a></li>
			</ul>
	  	</li> --}}
	</ul>
</nav>


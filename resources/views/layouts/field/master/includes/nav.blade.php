<nav class="main-nav" role="navigation">
	<input id="main-menu-state" type="checkbox" />
	<label class="main-menu-btn" for="main-menu-state">
	  <span class="main-menu-btn-icon"></span> Toggle main menu visibility
	</label>
	@php
		$user 			= Auth::user();
		$permissions 	= $user->getAllPermissions()->pluck('name')->toArray();
	@endphp
	<ul id="main-menu" class="sm sm-blue">
	  	<li>
			<a href="{{ route('dashboard') }}"><i class="icon-Layout-4-blocks"><span class="path1"></span><span class="path2"></span></i>Dashboard</a>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa fa-file-text"><span class="path1"></span><span class="path2"></span></i>Manage Leave Form</a>
			<ul>
				<li><a href="{{ route('leave.user.add')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Leave Form</a></li> 

				<li><a href="{{ route('leave.list.index')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Leave Form List</a></li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa fa-clock-o"><span class="path1"></span><span class="path2"></span></i>Manage Upload Timesheet</a>
			<ul>
				<li><a href="{{ route('timesheet.user.add')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Upload New Timesheet</a></li> 

				<li><a href="{{ route('timesheet.list.index')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Timesheet List</a></li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa fa-upload"><span class="path1"></span><span class="path2"></span></i>Manage Upload Receipt</a>
			<ul>
				<li><a href="{{ route('receipt.user.add')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Receipt</a></li> 
				<li><a href="{{ route('receipt.user.list')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Receipt List</a></li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa fa-upload"><span class="path1"></span><span class="path2"></span></i>Manage Expense Claim</a>
			<ul>
				<li><a href="{{ route('expense.claim.user.add')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Expense Claim</a></li> 
				<li><a href="{{ route('expense.claim.user.list')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Expense Claim List</a></li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa fa-files-o"><span class="path1"></span><span class="path2"></span></i>Manage Field Form</a>
			<ul>
				<li><a href="{{ route('document.user.add')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Field Form</a></li> 
				<li><a href="{{ route('document.user.list')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Field Form List</a></li>
			</ul>
		</li>
		<li>
		<a href="javascript:void(0)"><i class="fa-solid fa-users mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Dockets</a>
		<ul>
			<li><a href="{{ route('field.docket.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Docket List</a></li>

			<li><a href="{{ route('docket.field.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Add New Docket</a></li>

		</ul>

	  </li>
	  	<!-- <li>
			<a href="javascript:void(0)"><i class="fas fa-user-edit"><span class="path1"></span><span class="path2"></span></i>My Profile</a>
			<ul> 
				<li><a href="{{ route('profile.edit.my.detail',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Details</a></li>

				<li><a href="{{ route('profile.edit.my.contract',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Contract</a></li>

				<li><a href="{{ route('profile.edit.my.certificates',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Certificates and Qualifications</a></li>
			</ul>
		</li> -->
		{{-- <li><a href="#"><i class="icon-Chat-locked"><span class="path1"></span><span class="path2"></span></i>Upload New Invoice</a></li>

		<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cash Flow Register</a></li>

		<li><a href="#"><i class="icon-Write"><span class="path1"></span><span class="path2"></span></i>Add/Edit Rule</a></li>

		<li><a href="#"><i class="icon-Brush"><span class="path1"></span><span class="path2"></span></i>Payment Schedule</a></li>

		<li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Generate Report</a></li>			   --}}
	</ul>
  </nav>
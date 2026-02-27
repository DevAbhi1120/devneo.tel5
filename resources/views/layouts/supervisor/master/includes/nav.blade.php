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

	   <li><a href="{{ route('supervisor.dashboard') }}"><i class="icon-Layout-4-blocks"><span class="path1"></span><span class="path2"></span></i>Dashboard</a></li>

	    <!-- <li>

		    <a href="javascript:void(0)"><i class="fa fa-users-gear"></i>Users</a>

            <ul>

                <li><a href="{{ route('supervisor.user.create') }}"><i class="iconsmind-Add-User"><span class="path1"></span><span class="path2"></span></i>Add User</a></li>

                <li><a href="{{ route('supervisor.user.index') }}"><i class="iconsmind-Find-User"><span class="path1"></span><span class="path2"></span></i>User List</a></li>

            </ul>

	    </li> -->

        <li>

		    <a href="javascript:void(0)"><i class="fa fa-file-text"><span class="path1"></span><span class="path2"></span></i>Manage Leaves</a>

            <ul>

                <li><a href="{{ route('supervisor.leave.list.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Leave List</a></li>

            </ul>

	    </li>



	    <li>

            <a href="javascript:void(0)"><i class="fa fa-clock-o"><span class="path1"></span><span class="path2"></span></i>Manage Timesheets</a>

            <ul>

                <li><a href="{{ route('supervisor.timesheet.list.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Timesheet List</a></li>

                <li><a href="{{ route('supervisor.timesheet.list.office.index') }}"><i class="fa-solid fa-file-arrow-up"><span class="path1"></span><span class="path2"></span></i>Timesheet Upload - Office</a></li>

            </ul>

	    </li>

	    <li>

            <a href="javascript:void(0)"><i class="fa-solid fa-receipt"><span class="path1"></span><span class="path2"></span></i>Manage Receipts</a>

            <ul>
				<li><a href="{{ route('supervisor.receipt.user.add') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Add New Receipt</a></li>
                <li><a href="{{ route('supervisor.receipt.user.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Receipt Request List</a></li>

            </ul>

	    </li>
		<li>
			<a href="javascript:void(0)"><i class="fa fa-upload"><span class="path1"></span><span class="path2"></span></i>Manage Expense Claim</a>
			<ul>
				<li><a href="{{ route('supervisor.expense.claim.add')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Expense Claim</a></li> 
				<li><a href="{{ route('supervisor.expense.claim.list')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Expense Claim List</a></li>
			</ul>
		</li>

	  <li>

		<a href="javascript:void(0)"><i class="fa-solid fa-book"><span class="path1"></span><span class="path2"></span></i>Manage Daily Diary Entry</a>

		<ul>

			<li><a href="{{ route('supervisor.diary.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Daily Diary Entry List</a></li>

			<li><a href="{{ route('supervisor.diary.add') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Add New Daily Diary Entry</a></li>

		</ul>

	  </li>

	  <li>

		<a href="javascript:void(0)"><i class="fa-solid fa-users mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Dockets</a>

		<ul>

			<li><a href="{{ route('supervisor.docket.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Docket List</a></li>

			<li><a href="{{ route('docket.supervisor.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Add New Docket</a></li>

		</ul>

	  </li>
	  <li>

		<a href="javascript:void(0)"><i class="fa-solid fa-users mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Field Form</a>

		<ul>

			<li><a href="{{ route('supervisor.document.user.add') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Add New Field Form</a></li>
			<li><a href="{{ route('supervisor.document.user.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Field Form List</a></li>


		</ul>

	  </li>

	  {{-- <li>

		<a href="javascript:void(0)"><i class="fa-solid fa-users mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Sub Contractor</a>

		<ul>

			<li><a href="{{ route('supervisor.subcontractor.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i> Sub Contractor List</a></li>

			<li><a href="{{ route('subcontractor.supervisor.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i> Add New Sub Contractor</a></li>

		</ul>

	  </li> --}}

      {{-- <li>

		<a href="javascript:void(0)"><i class="fas fa-industry"></i>Manage Supplier</a>

		<ul>

			<li><a href="{{ route('supervisor.supplier.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Supplier List</a></li>

			<li><a href="{{ route('supervisor.supplier.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Add New Supplier</a></li>

		</ul>

	  </li> --}}

	  {{-- <li>

		<a href="javascript:void(0)"><i class="fas fa-th-list"></i>Asset</a>

		<ul>

			<li><a href="{{ route('supervisor.asset.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Asset List</a></li>

			<li><a href="{{ route('supervisor.asset.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Add Asset</a></li>

		</ul>

	  </li>  --}}

	  <!-- <li>

		<a href="javascript:void(0)"><i class="fas fa-user-edit"><span class="path1"></span><span class="path2"></span></i>My Profile</a>

		<ul>

			<li><a href="{{ route('supervisor.edit.my.detail',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Detail</a></li>

			<li><a href="{{ route('supervisor.edit.my.contract',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Contract</a></li>

			<li><a href="{{ route('supervisor.edit.my.certificates',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Certificates and Qualifications</a></li>

		</ul>

	  </li> -->

	  {{-- <li><a href="#"><i class="icon-Chat-locked"><span class="path1"></span><span class="path2"></span></i>Upload New Invoice</a></li>

	  <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cash Flow Register</a></li>

	  <li><a href="#"><i class="icon-Write"><span class="path1"></span><span class="path2"></span></i>Add/Edit Rule</a></li>

	  <li><a href="#"><i class="icon-Brush"><span class="path1"></span><span class="path2"></span></i>Payment Schedule</a></li>

	  <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Generate Report</a></li>			   --}}

	</ul>

  </nav>


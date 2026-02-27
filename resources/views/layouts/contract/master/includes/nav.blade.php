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
	  <li><a href="{{ route('contract.dashboard') }}"><i class="icon-Layout-4-blocks"><span class="path1"></span><span class="path2"></span></i>Dashboard</a></li>
        <li>
		    <a href="javascript:void(0)"><i class="fa fa-users-gear"></i>Manage Users</a>
            <ul>
                <li><a href="{{ route('contract.user.create') }}"><i class="iconsmind-Add-User"><span class="path1"></span><span class="path2"></span></i>Add New User</a></li>
                <li><a href="{{ route('contract.user.index') }}"><i class="iconsmind-Find-User"><span class="path1"></span><span class="path2"></span></i>User List</a></li>
            </ul>
	    </li>
        <!-- <li>
            <a href="{{ route('contract.client.index') }}"><i class="fa-solid fa-users"></i>Clients</a>
            <ul>                 
                <li><a href="{{ route('contract.client.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Client List</a></li>
            </ul>
        </li> -->
	    <li>
            <a href="javascript:void(0)"><i class="fa fa-file-text"><span class="path1"></span><span class="path2"></span></i>Manage Leaves</a>
            <ul>
                <li><a href="{{ route('contract.leave.list.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Leave List</a></li>
            </ul>
	    </li>

        <li>
            <a href="javascript:void(0)"><i class="fa fa-clock-o"><span class="path1"></span><span class="path2"></span></i>Manage Timesheet</a>
            <ul>
                <li><a href="{{ route('contract.timesheet.list.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Timesheet List</a></li>
                <li><a href="{{ route('contract.timesheet.list.office.index') }}"><i class="fa-solid fa-file-arrow-up"><span class="path1"></span><span class="path2"></span></i>Timesheet Upload - Office</a></li>
            </ul>
        </li>
        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-receipt"><span class="path1"></span><span class="path2"></span></i>Manage Receipt</a>
            <ul>
                <li><a href="{{ route('contract.receipt.user.add') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Add New Receipt</a></li>
                <li><a href="{{ route('contract.receipt.user.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Receipt Request List</a></li>
            </ul>
        </li>
	    <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-book"><span class="path1"></span><span class="path2"></span></i>Manage Daily Diary Entry</a>
            <ul>
                <li><a href="{{ route('contract.diary.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Daily Diary Entry List</a></li>
                <li><a href="{{ route('contract.diary.add') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Add Daily Diary Entry</a></li>
            </ul>
	    </li>
        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-users mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Docket</a>
            <ul>
                <li><a href="{{ route('contract.docket.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Docket List</a></li>
                <li><a href="{{ route('docket.contract.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Add Docket Entry</a></li>
            </ul>
        </li>
        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-users mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Sub Contractor</a>
            <ul>
                <li><a href="{{ route('contract.subcontractor.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i> Sub Contractor List</a></li>
                <li><a href="{{ route('subcontractor.contract.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i> Add Sub Contractor Entry</a></li>
            </ul>
        </li>
        <li>
            <a href="javascript:void(0)"><i class="fas fa-industry"></i>Supplier</a>
            <ul>
                <li><a href="{{ route('contract.supplier.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Supplier List</a></li>
                <li><a href="{{ route('contract.supplier.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Add Supplier</a></li>
            </ul>
        </li>
        <!-- <li>
            <a href="javascript:void(0)"><i class="fas fa-th-list"></i>Asset</a>
            <ul>
                <li><a href="{{ route('contract.asset.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Asset List</a></li>
                <li><a href="{{ route('contract.asset.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Add Asset</a></li>
            </ul>
        </li> -->
        <!-- <li><a href="{{ route('contract.invoice.summary') }}"><i class="fa-solid fa-cash-register mb-1"><span class="path1"><span><span class="path2"></span></i>Cashflow Register</a></li> -->
        <!-- <li>
            <a href="javascript:void(0)"><i class="fas fa-user-edit"><span class="path1"></span><span class="path2"></span></i>My Profile</a>
            <ul>
                <li><a href="{{ route('contract.edit.my.detail',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Detail</a></li>
                <li><a href="{{ route('contract.edit.my.contract',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Contract</a></li>
                <li><a href="{{ route('contract.edit.my.certificates',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Certificates and Qualifications</a></li>
            </ul>
        </li> -->

	  <!-- <li><a href="#"><i class="icon-Chat-locked"><span class="path1"></span><span class="path2"></span></i>Upload New Invoice</a></li>
	  <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cash Flow Register</a></li>
	  <li><a href="#"><i class="icon-Write"><span class="path1"></span><span class="path2"></span></i>Add/Edit Rule</a></li>
	  <li><a href="#"><i class="icon-Brush"><span class="path1"></span><span class="path2"></span></i>Payment Schedule</a></li>
	  <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Generate Report</a></li>	 -->
	</ul>
  </nav>

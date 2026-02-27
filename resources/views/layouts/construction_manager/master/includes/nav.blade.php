<nav class="main-nav" role="navigation">
	<!-- Mobile menu toggle button (hamburger/x icon) -->
	<input id="main-menu-state" type="checkbox" />
	<label class="main-menu-btn" for="main-menu-state">
	  <span class="main-menu-btn-icon"></span> Toggle main menu visibility
	</label>
	@php
		$user 			= Auth::user();
		$permissions 	= $user->getAllPermissions()->pluck('name')->toArray();
        $role           = $user->roles->first();
        $role_id        = $role->id;
	@endphp
  	<!-- Sample menu definition -->
	<ul id="main-menu" class="sm sm-blue">
	    <li><a href="{{ route('construction.manager.dashboard') }}"><i class="icon-Layout-4-blocks"><span class="path1"></span><span class="path2"></span></i>Dashboard</a></li>
        @if($role_id !=9)
        <li>
		    <a href="javascript:void(0)"><i class="fa fa-users-gear"></i>Manage Users</a>
		    <ul>
			    <li><a href="{{ route('construction.manager.user.create') }}"><i class="iconsmind-Add-User"><span class="path1"></span><span class="path2"></span></i>Add New User</a></li>
			    <li><a href="{{ route('construction.manager.user.index') }}"><i class="iconsmind-Find-User"><span class="path1"></span><span class="path2"></span></i>User List</a></li>
		    </ul>
	    </li>
        <li>
            <a href="{{ route('construction.manager.client.index') }}"><i class="fa-solid fa-users"></i>Manage Clients</a>
            <ul> 
                <li><a href="{{ route('construction.manager.client.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Client</a></li>
                <li><a href="{{ route('construction.manager.client.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Client List</a></li>
            </ul>
        </li>
        @endif

	    <li>
		    <a href="javascript:void(0)"><i class="fa fa-file-text"><span class="path1"></span><span class="path2"></span></i>Manage Leaves</a>
            <ul>
                <li>
                    <a href="{{ route('construction.manager.leave.list.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Leave List</a>
                </li>
                <li>
                    <a href="{{ route('construction.manager.leave.user.add') }} "><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Leave Request Form</a>
                </li>
            </ul>
	    </li>
        <li>
            <a href="javascript:void(0)"><i class="fa fa-clock-o"><span class="path1"></span><span class="path2"></span></i>Manage Timesheets</a>
            <ul>
                <li><a href="{{ route('construction.manager.timesheet.list.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Timesheet List</a></li>
                <li><a href="{{ route('construction.manager.timesheet.list.office.index') }}"><i class="fa-solid fa-file-arrow-up"><span class="path1"></span><span class="path2"></span></i>Timesheet Upload - Office</a></li>
            </ul>
        </li>
        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-receipt"><span class="path1"></span><span class="path2"></span></i>Manage Receipts</a>
            <ul>
                <li>
                    <a href="{{ route('construction.manager.receipt.user.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Receipt Request List</a>
                </li>
            </ul>
        </li>
        {{-- <li>
            <a href="{{ route('construction.manager.project.index') }}"><i class="fa-solid fa-network-wired"></i></i>Manage Projects</a>
            <ul>
                <li><a href="{{ route('construction.manager.project.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Project</a></li>
                <li><a href="{{ route('construction.manager.project.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Project List</a></li>

                <li><a href="{{ route('construction.manager.my.project.register.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Project Register</a></li>
            </ul>
        </li> --}}
        @if($role_id !=9)

        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-book"><span class="path1"></span><span class="path2"></span></i>Manage Daily Diary Entry</a>
            <ul>
                <li><a href="{{ route('construction.manager.diary.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Daily Diary Entry List</a></li>
                <li><a href="{{ route('construction.manager.diary.add') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Add Daily Diary Entry</a></li>
            </ul>
        </li>
        @endif
        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-folder mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Dockets</a>
            <ul>
                <li><a href="{{ route('construction.manager.docket.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Docket List</a></li>
                <li><a href="{{ route('docket.construction.manager.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Add New Docket Entry</a></li>
            </ul>
        </li>
        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-plus mb-1"><span class="path1"></span><span class="path2"></span></i> Manage Field Form </a>
            <ul>
                <li><a href="{{ route('construction.manager.field.form.user.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Field Form List</a></li>
                <li><a href="{{ route('construction.manager.field.form.user.add') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Add New Field Form</a></li>
            </ul>
        </li>

        {{-- <li>
            <a href="#"><i class="fa-solid fa-users"></i>Manage Reports</a>
            <ul>
                <li><a href="{{ route('construction.manager.project.report.dashboard') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Project Reports</a></li>
                @if($role_id ==7 || $role_id ==4)
                    <li><a href="{{ route('construction.manager.cashflow.report.dashboard') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cashflow Reports</a></li>
                @endif
                <li><a href="{{ route('construction.manager.supplier.report.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Supplier Reports</a></li>
                <li><a href="{{ route('construction.manager.hr.report.dashboard') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Hr Reports</a></li>
            </ul>
        </li> --}}
        {{-- <li> --}}

            @if($role_id !=9)
            {{-- <li>
                <a href="javascript:void(0)"><i class="fa-solid fa-users mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Sub Contractors</a>
                <ul>
                    <li><a href="{{ route('construction.manager.subcontractor.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i> Sub Contractor List</a></li>
                    <li><a href="{{ route('subcontractor.construction.manager.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i> Add New Sub Contractor Entry</a></li>
                </ul>
            </li> --}}
            {{-- <li>
                <a href="javascript:void(0)"><i class="fas fa-industry"></i>Manage Supplier</a>
                <ul>
                    <li><a href="{{ route('construction.manager.supplier.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Supplier List</a></li>
                    <li><a href="{{ route('construction.manager.supplier.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Add New Supplier</a></li>
                </ul>
            </li>
            <li>
                <a href="javascript:void(0)"><i class="fas fa-th-list"></i>Manage Asset</a>
                <ul>
                    <li><a href="{{ route('construction.manager.asset.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Asset List</a></li>
                    <li><a href="{{ route('construction.manager.asset.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Add New Asset</a></li>
                </ul>
            </li> --}}
        @endif
        {{-- <li><a href="{{ route('construction.manager.invoice.upload.list') }}"><i   class="icon-Chat-locked"><span class="path1"></span><span class="path2"></span></i>Upload New Invoice</a></li> --}}
            {{-- <li>
                <a href="{{ route('construction.manager.invoice.summary') }}"><i class="fa-solid fa-cash-register mb-1"><span class="path1"><span><span class="path2"></span></i>Cashflow Register</a>
            </li> --}}
        <!-- <li>
            <a href="javascript:void(0)"><i class="fas fa-user-edit"><span class="path1"></span><span class="path2"></span></i>My Profile</a>
            <ul>
                <li><a href="{{ route('construction.manager.edit.my.detail',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Detail</a></li>
                <li><a href="{{ route('construction.manager.edit.my.contract',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Contract</a></li>
                <li><a href="{{ route('construction.manager.edit.my.certificates',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Certificates and Qualifications</a></li>
            </ul>
        </li> -->


	 {{-- <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cash Flow Register</a></li>
	  <li><a href="#"><i class="icon-Write"><span class="path1"></span><span class="path2"></span></i>Add/Edit Rule</a></li>
	  <li><a href="#"><i class="icon-Brush"><span class="path1"></span><span class="path2"></span></i>Payment Schedule</a></li>
	  <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Generate Report</a></li>			   --}}
	</ul>
  </nav>

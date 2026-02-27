<nav class="main-nav" role="navigation">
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
	<ul id="main-menu" class="sm sm-blue">
	    <li><a href="{{ route('manager.dashboard') }}"><i class="icon-Layout-4-blocks"><span class="path1"></span><span class="path2"></span></i>Dashboard</a></li>
        @if($role_id !=9)
        <li>
		    <a href="javascript:void(0)"><i class="fa fa-users-gear"></i>Manage Users</a>
		    <ul>
			    <li><a href="{{ route('manager.user.create') }}"><i class="iconsmind-Add-User"><span class="path1"></span><span class="path2"></span></i>Add New User</a></li>
			    <li><a href="{{ route('manager.user.index') }}"><i class="iconsmind-Find-User"><span class="path1"></span><span class="path2"></span></i>User List</a></li>
		    </ul>
	    </li>
        <li>
            <a href="{{ route('manager.client.index') }}"><i class="fa-solid fa-users"></i>Manage Clients</a>
            <ul> 
                <li><a href="{{ route('manager.client.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Client</a></li>
                <li><a href="{{ route('manager.client.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Client List</a></li>
            </ul>
        </li>
        @endif

	    <li>
		    <a href="javascript:void(0)"><i class="fa fa-file-text"><span class="path1"></span><span class="path2"></span></i>Manage Leaves</a>
            <ul>
                <li><a href="{{ route('manager.leave.list.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Leave List</a></li>
            </ul>
	    </li>
        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-cash-register mb-1"></i>Cashflow</a>
            <ul>
                <li><a href="{{ route('manager.receipt.user.list') }} "><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Receipt Request List</a></li>
                <li><a href="{{ route('manager.timesheet.list.index') }} "><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Timesheet List</a></li>
                <li><a href="{{ route('manager.payment.rule.list') }} "><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Payment Rule List</a></li>
            </ul>
        </li>
        <li>
			<a href="javascript:void(0)"><i class="fa-solid fa-receipt"><span class="path1"></span><span class="path2"></span></i>Invoice List</a>
			<ul>
				<li><a href="{{ route('manager.invoice.new.upload') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Upload New Invoice</a></li>
				<li><a href="{{ route('manager.invoice.upload.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Invoice List</a></li>
			</ul>
		</li>
        <li>
            <a href="javascript:void(0)"><i class="fas fa-th-list"><span class="path1"></span><span class="path2"></span></i>Manage Field Form</a>
            <ul>
                <li><a href="{{ route('manager.field.form.user.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Field Form List</a></li>
            </ul>
        </li>
        <!-- <li>
            <a href="{{ route('manager.project.index') }}"><i class="fa-solid fa-network-wired"></i></i>Manage Projects</a>
            <ul>
                <li><a href="{{ route('manager.project.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Project</a></li>
                <li><a href="{{ route('manager.project.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Project List</a></li>

                <li><a href="{{ route('manager.my.project.register.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Project Register</a></li>
            </ul>
          </li> -->
        @if($role_id !=9)

        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-book"><span class="path1"></span><span class="path2"></span></i>Manage Daily Diary Entry</a>
            <ul>
                <li><a href="{{ route('manager.diary.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Daily Diary Entry List</a></li>
                <li><a href="{{ route('manager.diary.add') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Add Daily Diary Entry</a></li>
            </ul>
        </li>
        @endif
        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-users mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Docket</a>
            <ul>
                <li><a href="{{ route('manager.docket.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Docket List</a></li>
                <li><a href="{{ route('docket.manager.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Add New Docket Entry</a></li>
            </ul>
        </li>

            <!-- <li>
                <a href="#"><i class="fa-solid fa-users"></i>Manage Reports</a>
                <ul>
                    <li><a href="{{ route('manager.project.report.dashboard') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Project Reports</a></li>
                    @if($role_id ==7 || $role_id ==4)
                        <li><a href="{{ route('manager.cashflow.report.dashboard') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cashflow Reports</a></li>
                    @endif
                    <li><a href="{{ route('manager.supplier.report.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Supplier Reports</a></li>
                    <li><a href="{{ route('manager.hr.report.dashboard') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Hr Reports</a></li>
                </ul>
            </li> -->
            <li>

        @if($role_id !=9)
            <!-- <li>
                <a href="javascript:void(0)"><i class="fa-solid fa-users mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Sub Contractor</a>
                <ul>
                    <li><a href="{{ route('manager.subcontractor.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i> Sub Contractor List</a></li>
                    <li><a href="{{ route('subcontractor.manager.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i> Add New Sub Contractor Entry</a></li>
                </ul>
            </li> -->
            <!-- <li>
                <a href="javascript:void(0)"><i class="fas fa-industry"></i>Manage Supplier</a>
                <ul>
                    <li><a href="{{ route('manager.supplier.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Supplier List</a></li>
                    <li><a href="{{ route('manager.supplier.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Add New Supplier</a></li>
                </ul>
            </li>
            <li>
                <a href="javascript:void(0)"><i class="fas fa-th-list"></i>Manage Asset</a>
                <ul>
                    <li><a href="{{ route('manager.asset.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Asset List</a></li>
                    <li><a href="{{ route('manager.asset.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Add New Asset</a></li>
                </ul>
            </li> -->
        @endif
        {{-- <li><a href="{{ route('manager.invoice.upload.list') }}"><i class="icon-Chat-locked"><span class="path1"></span><span class="path2"></span></i>Upload New Invoice</a></li> --}}
        <li><a href="{{ route('manager.invoice.summary') }}"><i class="fa-solid fa-cash-register mb-1"><span class="path1"><span><span class="path2"></span></i>Cashflow Register</a></li>
        {{-- <li>
            <a href="javascript:void(0)"><i class="fas fa-user-edit"><span class="path1"></span><span class="path2"></span></i>My Profile</a>
            <ul>
                <li><a href="{{ route('manager.edit.my.detail',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Detail</a></li>
                <li><a href="{{ route('manager.edit.my.contract',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Contract</a></li>
                <li><a href="{{ route('manager.edit.my.certificates',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Certificates and Qualifications</a></li>
            </ul>
        </li> --}}


	 {{-- <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cash Flow Register</a></li>
	  <li><a href="#"><i class="icon-Write"><span class="path1"></span><span class="path2"></span></i>Add/Edit Rule</a></li>
	  <li><a href="#"><i class="icon-Brush"><span class="path1"></span><span class="path2"></span></i>Payment Schedule</a></li>
	  <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Generate Report</a></li>			   --}}
	</ul>
  </nav>

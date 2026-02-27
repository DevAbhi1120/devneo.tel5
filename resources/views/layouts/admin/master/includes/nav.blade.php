@auth()
<nav id="main-nav" class="main-nav" role="navigation">
	<input id="main-menu-state" type="checkbox" />
	<label class="main-menu-btn" for="main-menu-state">
	  <span class="main-menu-btn-icon"></span> Toggle main menu visibility
	</label>
	@php
		$user 			= Auth::user();
		$permissions 	= $user->getAllPermissions()->pluck('name')->toArray();
	@endphp
	<ul id="main-menu" class="sm sm-blue">
		@if(in_array('dashboard',$permissions))
        <li>
            <a href="{{ route('admin.dashboard') }}"><i class="icon-Layout-4-blocks"><span class="path1"></span><span class="path2"></span></i>Dashboard</a>
            <ul>
                {{-- <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Admin</a></li> --}}
                <li><a href="{{ route('admin.project.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Projects</a></li>
                <li><a href="{{ route('admin.invoice.summary') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cashflow</a></li>
                {{-- <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Register</a></li> --}}
                <li><a href="{{ route('project.report.dashboard') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Reports</a></li>
            </ul>
        </li>
		@endif
        <li>
            <a href="{{ route('admin.dashboard') }}"><i class="iconsmind-Add-User"><span class="path1"></span><span class="path2"></span></i>Admin</a>
            <ul>
                <li><a href="{{ route('admin.project.configuration') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Configuration</a></li>
            </ul>
        </li>
        <li class="mega">
            {{-- <a href="javascript:void(0)"><i class="fa fa-cog"></i></i>Admin</a>
            <ul>
                <li><a href="{{ route('admin.project.configuration') }}"><i class="iconsmind-Add-User"><span class="path1"></span><span class="path2"></span></i>Configuration</a></li>
            </ul> --}}
            {{-- <ul>
                <li class="d-none">
                    <div class="mega_submenu">
                        <h4> <i class="fa fa-envelope ml-2" aria-hidden="true"></i> Email Template</h4>
                        <a href="{{ route('admin.email.template') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Email Template List</a>
                    </div>
                </li>
                <li>
                    <div class="mega_submenu">
                        <h4> <i class="fa-solid fa-network-wired" aria-hidden="true"></i>Project</h4>
                        <a href="{{ route('admin.project.configuration') }}" target="_blank"><i class="fa fa-cog" aria-hidden="true"></i> Configuration</a>
                    </div>
                </li>
                <li>
                    <div class="mega_submenu">
                        <h4> <i class="fa fa-users-gear" aria-hidden="true"></i>User</h4>
                        <a href="{{ route('admin.user.configuration') }}" target="_blank"><i class="fa fa-cog" aria-hidden="true"></i> Configuration</a>
                    </div>
                </li>
                <li>
                    <div class="mega_submenu">
                        <h4> <i class="fas fa-industry" aria-hidden="true"></i>Supplier</h4>
                        <a href="{{ route('admin.supplier.configuration') }}" target="_blank"><i class="fa fa-cog" aria-hidden="true"></i> Configuration</a>
                    </div>
                </li>
                <li>
                    <div class="mega_submenu">
                        <h4> <i class="fa fa-credit-card" aria-hidden="true"></i>Payment Rule</h4>
                        <a href="{{ route('admin.payment.configuration') }}" target="_blank"><i class="fa fa-cog" aria-hidden="true"></i> Configuration</a>
                    </div>
                </li>
                <li>
                    <div class="mega_submenu">
                        <h4> <i class="fa fa-balance-scale" aria-hidden="true"></i>Unit</h4>
                        <a href="{{ route('admin.unit.configuration') }}" target="_blank"><i class="fa fa-cog" aria-hidden="true"></i> Configuration</a>
                    </div>
                </li>
                <li>
                    <div class="mega_submenu">
                        <h4> <i class="fa fa-balance-scale" aria-hidden="true"></i>Subcontractor</h4>
                        <a href="{{ route('admin.subcontractor.configuration') }}" target="_blank"><i class="fa fa-cog" aria-hidden="true"></i> Configuration</a>
                    </div>
                </li>
                <li>
                    <div class="mega_submenu">
                        <h4> <i class="fa fa-balance-scale" aria-hidden="true"></i>Products</h4>
                        <a href="{{ route('admin.product.category.configuration') }}" target="_blank"><i class="fa fa-cog" aria-hidden="true"></i> Configuration</a>
                    </div>
                </li>
            </ul> --}}
          </li>

          <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-network-wired"></i>Projects</a>
            <ul>
                <li><a href="{{ route('admin.project.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Projects</a></li>
                <li><a href="{{ route('admin.client.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Clients</a></li>
                {{-- <li><a href="{{ route('admin.hr.report.office.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Office Asset Register</a></li> --}}
                <li><a href="{{ route('admin.diary.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Daily Diaries</a></li>
                <li><a href="{{ route('admin.diaryProduct.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Diary Products</a></li>
                <li><a href="{{ route('admin.docket.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Dockets</a></li>
                <li><a href="{{ route('admin.fueldocket.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Fuel Dockets</a></li>
                <li><a href="{{route('admin.project.labour.listing')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Labour Register</a></li>
                <li><a href="{{route('admin.project.material.listing')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Material Register</a></li>
                <li><a href="{{ route('admin.subcontractor.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Subcontractors</a></li>
                <li><a href="{{ route('project.field.doc.register.report') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Project Document Report</a></li>
            </ul>
        </li>
		{{-- @if(in_array('user',$permissions))
        <li>
            <a href="javascript:void(0)"><i class="fa fa-users-gear"></i>Manage Users</a>
            <ul>
                <li><a href="{{ route('admin.user.create') }}"><i class="iconsmind-Add-User"><span class="path1"></span><span class="path2"></span></i>Add New User</a></li>
                <li><a href="{{ route('admin.user.index') }}"><i class="iconsmind-Find-User"><span class="path1"></span><span class="path2"></span></i>User List</a></li>
            </ul>
        </li>
		@endif --}}
        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-cash-register mb-1"></i>Cashflow</a>
            <ul>
                <li><a href="{{ route('admin.supplier.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Supplier Register</a></li>
                <li><a href="{{ route('admin.invoice.summary') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cashflow Register</a></li>
                <li><a href="{{ route('admin.payment.rule.list') }} "><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Payment Rule List</a></li>
            </ul>
        </li>
	  {{-- <li>
		<a href="{{ route('admin.client.index') }}"><i class="fa-solid fa-users"></i>Manage Clients</a>
		<ul>
			<li><a href="{{ route('admin.client.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Client</a></li>
			<li><a href="{{ route('admin.client.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Client List</a></li>
		</ul>
	  </li> --}}
        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-users"></i>Registers</a>
            <ul>
                <li><a href="{{ route('admin.user.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Users</a></li>
                <li><a href="{{ route('admin.checklist.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Checklist</a></li>

                <li><a href="{{ route('admin.timesheet.list.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Timesheet</a></li>
                <li><a href="{{ route('admin.asset.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Asset Register</a></li>
                {{-- <li><a href="{{ route('admin.hr.report.office.assets') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Office Asset Register</a></li> --}}
                <li><a href="{{ route('admin.hr.report.office.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Office Asset Register</a></li>
                <li><a href="{{ route('admin.leave.list.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Leave Register</a></li>
            </ul>
        </li>
        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-book"><span class="path1"></span><span class="path2"></span></i>Reports</a>
            <ul>
                <li><a href="{{ route('cashflow.report.dashboard') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cashflow Reports</a></li>
                <li><a href="{{ route('project.report.dashboard') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Project Reports</a></li>
                <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Register Reports</a></li>
                <li><a href="{{ route('admin.hr.report.office.assets') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Manage Office Asset Report</a></li>
                <li><a href="{{ route('admin.hr.report.dashboard') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>HR Reports</a></li>
                
            </ul>
        </li>
        {{-- <li>
            <a href="{{ route('admin.checklist.index') }}"><i class="fa-solid fa-users"></i>Manage Checklist</a>
            <ul>
                <li><a href="{{ route('admin.checklist.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Checklist</a></li>
                <li><a href="{{ route('admin.checklist.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Checklist List</a></li>

                <li><a href="{{ route('admin.asset.checklist.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Employee Checklist</a></li>
                <li><a href="{{ route('admin.asset.checklist.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Employee Checklist List</a></li>
            </ul>
        </li> --}}
        {{-- <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-book"><span class="path1"></span><span class="path2"></span></i>Manage Daily Diary Entry</a>
            <ul>
                <li><a href="{{ route('admin.diary.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Daily Diary Entry List</a></li>
                <li><a href="{{ route('admin.diary.add') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Add New Daily Diary Entry</a></li>
            </ul>
        </li> --}}
	  {{-- <li>
		<a href="{{ route('admin.project.index') }}"><i class="fa-solid fa-network-wired"></i></i>Manage Projects</a>
		<ul>
			<li><a href="{{ route('admin.project.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Project</a></li>
			<li><a href="{{ route('admin.project.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Project List</a></li>

            <li><a href="{{ route('admin.my.project.register.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Project Register</a></li>
		</ul>
	  </li> --}}
	  {{-- <li>
		<a href="javascript:void(0)"><i class="fa-solid fa-clock"></i>Timesheet Approval</a>
		<ul>
			<li><a href="{{ route('admin.office.timesheet.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Request for Approval Timesheet List</a></li>
			<li><a href="{{ route('admin.office.approval.timesheet.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Approval Timesheet List</a></li>
		</ul>
	  </li> --}}
        {{-- <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-users mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Docket</a>
            <ul>
                <li><a href="{{ route('admin.docket.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Docket List</a></li>
                <li><a href="{{ route('docket.admin.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i>Add New Docket Entry</a></li>
            </ul>
        </li> --}}
        {{-- <li>
            <a href="#"><i class="fa-solid fa-users"></i>Manage Reports</a>
            <ul>
                <li><a href="{{ route('project.report.dashboard') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Project Reports</a></li>
                <li><a href="{{ route('cashflow.report.dashboard') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cashflow Reports</a></li>
                <li><a href="{{ route('supplier.report.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Supplier Reports</a></li>
                <li><a href="{{ route('admin.hr.report.dashboard') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>HR Reports</a></li>
            </ul>
        </li> --}}
        {{-- <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-users mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Sub Contractor</a>
            <ul>
                <li><a href="{{ route('admin.subcontractor.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i> Sub Contractor List</a></li>
                <li><a href="{{ route('subcontractor.admin.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i> Add New Sub Contractor Entry</a></li>
            </ul>
        </li> --}}
        {{-- <li><a href="{{ route('admin.job.cost.control',[0]) }}"><i class="fa-solid fa-book mb-1"><span class="path1"><span><span class="path2"></span></i>Job Cost Control</a></li>
        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-dollar-sign mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Direct Debits</a>
            <ul>
                <li><a href="{{ route('admin.direct.debit.list') }}"><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Direct Debits List</a></li>
                <li><a href="{{ route('admin.direct.debit.add') }}"><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i> Add New Direct Debit</a></li>
            </ul>
        </li> --}}

        {{-- <li>
            <a href="javascript:void(0)"><i class="fas fa-industry mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Supplier Register</a>
            <ul>
                <li><a href="{{ route('admin.supplier.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i> Supplier Register List</a></li>
                <li><a href="{{ route('admin.supplier.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i> Add New Supplier Register Entry</a></li>
            </ul>
        </li> --}}
        {{-- <li>
            <a href="javascript:void(0)"><i class="fas fa-th-list mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Asset Register</a>
            <ul>
                <li><a href="{{ route('admin.asset.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i> Asset Register List</a></li>
                <li><a href="{{ route('admin.asset.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i> Add New Asset Register Entry</a></li>
            </ul>
        </li>
        <li>
            <a href="javascript:void(0)"><i class="fas fa-th-list mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Receipt</a>
            <ul>
                <li><a href="{{ route('admin.receipt.user.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i> Receipt List</a></li>

            </ul>
        </li> --}}
    {{-- <li>
        <a href="javascript:void(0)"><i class="fas fa-th-list mb-1"><span class="path1"></span><span class="path2"></span></i>Manage Asset Register</a>
        <ul>
            <li><a href="{{ route('admin.asset.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i> Asset Register List</a></li>
            <li><a href="{{ route('admin.asset.create') }} "><i class="fa fa-plus-circle"><span class="path1"></span><span class="path2"></span></i> Add New Asset Register Entry</a></li>
        </ul>
    </li> --}}


        {{-- <li>
            <a href="javascript:void(0)"><i class="fa fa-file-text"><span class="path1"></span><span class="path2"></span></i>Manage Leaves</a>
            <ul>
                <li><a href="{{ route('admin.leave.list.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Leave List</a></li>
            </ul>
        </li>

        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-money-bill"><span class="path1"></span><span class="path2"></span></i>Manage Spend Money</a>
            <ul>
                <li><a href="{{ route('admin.spend.money.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Spend Money List</a></li>
                <li><a href="{{ route('admin.spend.money.add') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Spend Money</a></li>
            </ul>
        </li> --}}

      {{-- <li>
		<a href="javascript:void(0)"><i class="fa-solid fa-money-bill"><span class="path1"></span><span class="path2"></span></i>Manage Receive Money</a>
		<ul>
			<li><a href="{{ route('admin.receive.money.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Receive Money List</a></li>
            <li><a href="{{ route('admin.receive.money.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add New Receive Money</a></li>
        </ul>
	  </li> --}}

        {{-- <li><a href="{{ route('admin.invoice.summary') }}"><i class="fa-solid fa-cash-register mb-1"><span class="path1"><span><span class="path2"></span></i>Cashflow Register</a></li>
        <li>
            <a href="javascript:void(0)"><i class="fa-solid fa-chart-bar"><span class="path1"></span><span class="path2"></span></i>Manage Forecast Setup</a>
            <ul>
                <li><a href="{{ route('admin.forcast.set_up.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Forecast Setup List</a></li>

            </ul>
        </li> --}}
    </ul>
  </nav>
  @endauth


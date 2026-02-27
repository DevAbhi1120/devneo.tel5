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
			<a href="{{ route('account.admin.dashboard') }}"><i class="icon-Layout-4-blocks"><span class="path1"></span><span class="path2"></span></i>Dashboard</a>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa fa-file-text"><span class="path1"></span><span class="path2"></span></i>Manage Leaves</a>
			<ul>
				<li><a href="{{ route('account.admin.leave.list.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Leave List</a></li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa fa-clock-o"><span class="path1"></span><span class="path2"></span></i>Manage Timesheet</a>
			<ul>
				<li><a href="{{ route('account.admin.timesheet.list.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Timesheet List</a></li>
				<li><a href="{{ route('account.admin.timesheet.list.office.index') }}"><i class="fa-solid fa-file-arrow-up"><span class="path1"></span><span class="path2"></span></i>Timesheet Upload - Office</a></li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa-solid fa-receipt"><span class="path1"></span><span class="path2"></span></i>Manage Receipt</a>
			<ul>
				{{-- <li><a href="{{ route('account.admin.receipt.user.add') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Add New Receipt</a></li> --}}
				<li><a href="{{ route('account.admin.receipt.user.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Receipt Request List</a></li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa-solid fa-receipt"><span class="path1"></span><span class="path2"></span></i>Invoice List</a>
			<ul>
				<li><a href="{{ route('account.admin.invoice.new.upload') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Upload New Invoice</a></li>
				<li><a href="{{ route('account.admin.invoice.upload.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Invoice List</a></li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa-solid fa-users"><span class="path1"></span><span class="path2"></span></i>Manage Dockets</a>
			<ul>
				<li><a href="{{ route('docket.account.admin.create') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Add New Dockets</a></li>
				<li><a href="{{ route('account.admin.docket.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Dockets List</a></li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa-solid fa-users"><span class="path1"></span><span class="path2"></span></i>Manage Payment Rule</a>
			<ul>
				<li><a href="{{ route('account.admin.payment.rule.create') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Add New Payment Rule</a></li>
				<li><a href="{{ route('account.admin.payment.rule.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Payment Rule List</a></li>
			</ul>
		</li>
		
		<li>
			<a href="javascript:void(0)"><i class="fa fa-upload"><span class="path1"></span><span class="path2"></span></i>Manage Expense Claim</a>
			<ul>
				<li><a href="{{ route('account.admin.expense.claim.list')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Expense Claim List</a></li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fas fa-industry"></i>Manage Supplier</a>
			<ul>
				<li><a href="{{ route('account.admin.supplier.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Supplier List</a></li>
				<li><a href="{{ route('account.admin.supplier.create') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Add New Supplier</a></li>
			</ul>
		</li>
		<li>
			<a href="javascript:void(0)"><i class="fa-solid fa-book"><span class="path1"></span><span class="path2"></span></i>Manage Daily Diary Entry</a>
			<ul>
				<li><a href="{{ route('account.admin.diary.add') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Add New Daily Diary</a></li>
				<li><a href="{{ route('account.admin.diary.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Daily Diary List</a></li>
			</ul>
		</li>

      <!-- <li>
		<a href="javascript:void(0)"><i class="fas fa-file-invoice-dollar"></i>Upload New Invoice</a>
		<ul>
			<li><a href="{{ route('account.admin.invoice.upload.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Invoice List</a></li>
			<li><a href="{{ route('account.admin.invoice.new.upload') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Upload New Invoice</a></li>
		</ul>
	  </li> -->

	<!-- <li>
		<a href="javascript:void(0)"><i class="fas fa-user-edit"><span class="path1"></span><span class="path2"></span></i>My Profile</a>
		<ul>
			<li>
				<a href="{{ route('account.admin.edit.my.detail',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Detail</a>
			</li>
			<li>
				<a href="{{ route('account.admin.edit.my.contract',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Contract</a>
			</li>
			<li>
				<a href="{{ route('account.admin.edit.my.certificates',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Certificates and Qualifications</a>
			</li>
		</ul>
	</li> -->

	  {{-- <li><a href="#"><i class="icon-Chat-locked"><span class="path1"></span><span class="path2"></span></i>Upload New Invoice</a></li>

	  <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cash Flow Register</a></li>

	  <li><a href="#"><i class="icon-Write"><span class="path1"></span><span class="path2"></span></i>Add/Edit Rule</a></li>

	  <li><a href="#"><i class="icon-Brush"><span class="path1"></span><span class="path2"></span></i>Payment Schedule</a></li>

	  <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Generate Report</a></li>			   --}}

	</ul>

  </nav>


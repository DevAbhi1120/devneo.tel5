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
      <li><a href="{{ route('hr.dashboard') }}"><i class="icon-Layout-4-blocks"><span class="path1"></span><span class="path2"></span></i>Dashboard</a></li>

      @if(in_array('user',$permissions))
         <li>
            <a href="javascript:void(0)"><i class="fa fa-users-gear"></i>Manage Users</a>
            <ul>
               <li><a href="{{ route('hr.user.create') }}"><i class="iconsmind-Find-User"><span class="path1"></span><span class="path2"></span></i>Add New User</a></li>
               <li><a href="{{ route('hr.user.index') }}"><i class="iconsmind-Find-User"><span class="path1"></span><span class="path2"></span></i>User List</a></li>
            </ul>
         </li>
      @endif
      <li>
         <a href="javascript:void(0)"><i class="fa fa-plus"><span class="path1"></span><span class="path2"></span></i>Manage New Forms</a>
         <ul>
            <li><a href="{{ route('hr.contract.adjustment.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Contract Adjustment</a></li>
            <li><a href="{{ route('hr.disciplinary.notice.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Disciplinary Notice</a></li>
            <li><a href="{{ route('hr.company.induction.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Company Induction</a></li>
            <!-- <li><a href="{{ route('hr.company.induction.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Grievance Investigation Form</a></li> -->
         </ul>
      </li>
      <li><a href="{{ route('hr.office.asset.register.index') }}"><i class="fa fa-clipboard"><span class="path1"></span><span class="path2"></span></i>Manage Office Asset Register</a></li>
      {{-- <li>
         <a href="javascript:void(0)"><i class="fa fa-file-text"><span class="path1"></span><span class="path2"></span></i>Manage Office Asset Register</a>
         <ul>
            <li><a href="{{ route('hr.office.asset.register.list') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Office Asset List</a></li>
         </ul>
      </li>
      <li>
         <a href="javascript:void(0)"><i class="fa fa-file-text"><span class="path1"></span><span class="path2"></span></i>Manage Office Asset Assignment</a>
         <ul>
            <li><a href="{{ route('hr.office.asset.assignments') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Office Asset Assignment List</a></li>
         </ul>
      </li> --}}
      <li>
         <a href="javascript:void(0)"><i class="fa fa-file-text"><span class="path1"></span><span class="path2"></span></i>Manage Leaves</a>
         <ul>
            <li><a href="{{ route('hr.leave.list.index') }}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Leave List</a></li>
         </ul>
      </li>
      <li>
         <a href="javascript:void(0)"><i class="fa fa-clock-o"><span class="path1"></span><span class="path2"></span></i>Manage Timesheet</a>
         <ul>
            <li><a href="{{ route('hr.timesheet.list.index') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Timesheet List</a></li>
            <li><a href="{{ route('hr.timesheet.list.office.index') }}"><i class="fa-solid fa-file-arrow-up"><span class="path1"></span><span class="path2"></span></i>Timesheet Upload - Office</a></li>
         </ul>
      </li>
      <li>
         <a href="javascript:void(0)"><i class="fa-solid fa-receipt"><span class="path1"></span><span class="path2"></span></i>Manage Receipt</a>
         <ul>
            <li><a href="{{ route('hr.receipt.user.list') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Receipt Request List</a></li>
         </ul>
      </li>
      <li>
         <a href="javascript:void(0)"><i class="fa-solid fa-book"><span class="path1"></span><span class="path2"></span></i>Manage Daily Diary Entery</a>
         <ul>
            <li><a href="{{ route('hr.diary.add') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Add New Daily Diary</a></li>
            <li><a href="{{ route('hr.diary.list') }}"><i class="fa-solid fa-file-arrow-up"><span class="path1"></span><span class="path2"></span></i>Daily Diary List</a></li>
         </ul>
      </li>
      <li>
        <a href="javascript:void(0)"><i class="fa-solid fa-check"><span class="path1"></span><span class="path2"></span></i>Manage Reports</a>
        <ul>
           <li><a href="{{ route('hr.report.dashboard') }} "><i class="fa-solid fa-list"><span class="path1"></span><span class="path2"></span></i>Manage Reports</a></li>
        </ul>
     </li>


      <!-- <li>
         <a href="javascript:void(0)"><i class="fas fa-user-edit"><span class="path1"></span><span class="path2"></span></i>My Profile</a>
         <ul>
            <li><a href="{{ route('hr.edit.my.detail',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Detail</a></li>
            <li><a href="{{ route('hr.edit.my.contract',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>My Contract</a></li>
            <li><a href="{{ route('hr.edit.my.certificates',[Auth::user()->id])}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Certificates and Qualifications</a></li>
         </ul>
      </li> -->
      {{--
      <li><a href="#"><i class="icon-Chat-locked"><span class="path1"></span><span class="path2"></span></i>Upload New Invoice</a></li>
      <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Cash Flow Register</a></li>
      <li><a href="#"><i class="icon-Write"><span class="path1"></span><span class="path2"></span></i>Add/Edit Rule</a></li>
      <li><a href="#"><i class="icon-Brush"><span class="path1"></span><span class="path2"></span></i>Payment Schedule</a></li>
      <li><a href="#"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Generate Report</a></li>
      --}}
   </ul>
</nav>

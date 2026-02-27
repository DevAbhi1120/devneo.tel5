<?php
	use Illuminate\Support\Facades\Auth;
	$roleName = Auth::check() ? Auth::user()->roles->first()?->name : null;
?>
<header class="main-header">
	<div class="inside-header">
	  <div class="d-flex align-items-center logo-box justify-content-start">
		  <a href="{{ route('admin.dashboard') }}" class="logo">
			<div class="logo-lg">
				<span class="light-logo"><img src="{{ asset('assets/images/logo.svg') }}" width="300" height="60" alt="logo"></span>
				{{-- <span class="dark-logo"><img src="{{ asset('assets/images/logo-light-text.png') }}" alt="logo"></span>
				<span class="light-logo"><p class="logo_heading">Neo App</p></span> --}}
			</div>
		  </a>
	  </div>
	  <nav class="navbar navbar-static-top">
		<div class="app-menu ">
		  <ul class="header-megamenu nav d-none">
			  <li class="btn-group nav-item d-none d-xl-inline-block">
				  <a href="javascript:void(0)" class="waves-effect waves-light nav-link svg-bt-icon" title="Taskboard">
					  <i class="icon-Clipboard-check"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
				  </a>
			  </li>
		  </ul>
		</div>
		<div class="navbar-custom-menu r-side">
		   <ul class="nav navbar-nav">
			<li class="dropdown user user-menu">
				 <button type="button" class="btn btn-primary mt-10" title="Role">
					<i class="fa-duotone fa-solid fa-award">
						<span class="path1"></span><span class="path2"></span>
					</i> {{ $roleName }}
				</button>
			</li>
			<li class="btn-group nav-item d-lg-inline-flex d-none">
				<a href="#" data-provide="fullscreen" class="waves-effect waves-light nav-link full-screen" title="Full Screen">
					<i class="icon-Expand-arrows"><span class="path1"></span><span class="path2"></span>
					</i>
				</a>
			</li>
			<li class="btn-group d-lg-inline-flex d-none">
				<div class="app-menu">
					<div class="search-bx mx-5">
						<form>
							<div class="input-group">
								<input type="search" class="form-control" placeholder="Search" aria-label="Search" aria-describedby="button-addon2">
								<div class="input-group-append">
								  <button class="btn" type="submit" id="button-addon3"><i class="ti-search"></i></button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</li>
			<li class="dropdown notifications-menu">
				<a href="javascript:void()" class="waves-effect waves-light dropdown-toggle" data-bs-toggle="dropdown" title="Notifications" id="markAsRead">
					<span class="notification-count" id="notificationCount"></span>
					<i class="icon-Notifications"><span class="path1"></span><span class="path2"></span></i>
				</a>
				<ul class="dropdown-menu animated bounceIn">
					<li class="header">
					<div class="p-20">
						<div class="flexbox">
							<div>
								<h4 class="mb-0 mt-0">Notifications</h4>
							</div>
							<div>
								<a href="javascript:void()" class="text-danger" id="clearAll">Clear All</a>
							</div>
						</div>
					</div>
					</li>
					<li>
						<!-- inner menu: contains the actual data -->
						<ul class="menu sm-scrol" id="notificationList">
						</ul>
					</li>
					{{-- <li class="footer">
						<a href="#">View all</a>
					</li> --}}
				</ul>
			</li>

			<!-- User Account-->
			<li class="dropdown user user-menu">
				<a href="#" class="waves-effect waves-light dropdown-toggle" data-bs-toggle="dropdown" title="User">
					<i class="icon-User"><span class="path1"></span><span class="path2"></span></i>
				</a>
				<ul class="dropdown-menu animated flipInX">
					<li class="user-body">
					<a class="dropdown-item" href="{{ route('admin.edit.my.detail', [Auth::user()?->id ?? 0])}}"><i class="ti-user text-muted me-2"></i> Profile</a>
					<a class="dropdown-item" href="{{ route('admin.change.password.index') }}"><i class="ti-lock text-muted me-2"></i> Change Password</a>
					<a class="dropdown-item" href="#"><i class="ti-wallet text-muted me-2"></i> My Wallet</a>
					<a class="dropdown-item" href="{{ route('admin.setting.list') }}"><i class="ti-settings text-muted me-2"></i> Settings</a>
					<div class="dropdown-divider"></div>
					<a class="dropdown-item" href="{{ route('admin.logout') }}"><i class="ti-lock text-muted me-2"></i> Logout</a>
					</li>
				</ul>
			</li>

			<!-- Control Sidebar Toggle Button -->
			<li>
				<a href="#" data-toggle="control-sidebar" title="Setting" class="waves-effect waves-light">
				  <i class="icon-Settings"><span class="path1"></span><span class="path2"></span></i>
				</a>
			</li>

		  </ul>
		</div>
	  </nav>
	</div>
</header>

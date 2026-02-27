@extends('layouts.admin.master.master',['layout'=>'user'])
@section('title', 'NEO - Manage Users')
@section('content')
<!-- Main content -->
<section class="content user list">
	<style>
		.pagination {
			display: flex;
			justify-content: center;
			margin-top: 1rem;
		}

		.pagination .page-item .page-link {
			border: 1px solid #82a74e;
			color: #50712b;
			padding: 6px 12px;
			margin: 0 3px;
			border-radius: 4px;
			background-color: white;
			transition: 0.2s;
		}

		.pagination .page-item .page-link:hover {
			background-color: #d5e8b6;
			border-color: #6e953a;
		}

		.pagination .page-item.active .page-link {
			background-color: #82a74e; /* Green like image */
			color: white;
			border-color: #6e953a;
		}

	</style>
	<div class="row">
		<div class="col-12">
			<div class="box">
				<div class="box-header">
				<h4 class="box-title text-uppercase">Manage Users</h4>
				</div>
				<div class="box-body">
					@if ($message = Session::get('success'))
					<div class="alert alert-success d-flex align-items-center" role="alert">
						<svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
						<div>
						{{ $message }}
						</div>
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					</div>
					@endif
					<div class="box-header d-flex justify-content-end">
						<a href="{{ route('admin.user.create') }}" class="waves-effect waves-light btn mb-3 bg-gradient-danger text-uppercase"><i class="fa-solid fa-plus"></i> Add New User</a>
					</div>
					<div class="table-responsive mt-3">
						<table id="user_list_table" class="table table-striped table-bordered display">
							<thead>
								<tr>
								<th>S.No.</th>
								<th>Name</th>
								<th>Email</th>
								<th>Role</th>
								<th>Status</th>
								<th>Action</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($users as $key => $user)
								<tr>
								<!-- <td>{{ $loop->iteration }}</td> -->
								<td>{{ $users->firstItem() + $key }}</td>
								<td>{{ ucfirst($user->name) }}</td>
								<td>{{ $user->email }}</td>
								<td>
									{{ $user->roles->pluck('name')[0] ?? '' }}
								</td>
								<td>
									@php
										$today = \Carbon\Carbon::today();
										$startDate = \Carbon\Carbon::parse($user->start_date);
										$finishDate = \Carbon\Carbon::parse($user->finish_date);
									@endphp

									@if($today->between($startDate, $finishDate))
										<button class="btn btn-success">Active</button>
									@else
										<button class="btn btn-danger">Inactive</button>
									@endif
									</td>
								<td>
									<a class="btn btn-primary" href="{{ route('admin.user.edit',$user->id) }}" title="Edit User">Edit</a>
									<!-- @if($user->timeSheetCount->count() == 0 )
										<a class="btn btn-primary" onclick="return confirm('Are you sure you want to remove this user?');" href="{{ route('admin.user.delete',$user->id) }}" title="Delete User">Delete</a>
									@endif -->
									</td>
								</tr>
							@endforeach
						</table>
						@if($users->count() > 0)
							{!! $users->withQueryString()->links('pagination::bootstrap-5') !!}
						@endif
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection

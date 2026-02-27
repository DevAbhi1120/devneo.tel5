@extends('layouts.admin.master.master',['layout'=>'diary_product'])
@section('title', 'NEO - Manage Diary Product')
@section('content')
<style>
	.switch {
	position: relative;
	display: inline-block;
	width: 50px;
	height: 25px;
	}
	.switch input { display: none; }
	.slider {
	position: absolute;
	cursor: pointer;
	top: 0; left: 0;
	right: 0; bottom: 0;
	background-color: #ccc;
	transition: .4s;
	border-radius: 25px;
	}
	.slider:before {
	position: absolute;
	content: "";
	height: 19px; width: 19px;
	left: 3px; bottom: 3px;
	background-color: white;
	transition: .4s;
	border-radius: 50%;
	}
	input:checked + .slider {
	background-color: #28a745;
	}
	input:checked + .slider:before {
	transform: translateX(24px);
	}
</style>
<div class="content-header view Diary Product">
	<div class="d-flex align-items-center">
		<div class="me-auto">
			<h3 class="page-title text-uppercase">Diary Product Register</h3>
		</div>
		<div class="float-end d-flex gap-2">
			<a href="{{ route('admin.diaryProduct.create') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i>Add New Diary Product </a>
		</div>
	</div>
</div>
<section class="content diary-product list">
	<div class="row">
		<div class="col-12">
			<div class="box">
				<div class="box-body">
					<div class="table-responsive mt-3">
						<table id="diary_product_list_table" class="table table-striped table-bordered display">
							<thead>
								<tr>
									<th>S.No.</th>
									<th>Name</th>
									<th>Diary Product Category</th>
									<th>Status</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								@if($diaryProducts->count() > 0)
									@foreach ($diaryProducts as $diaryProduct)
										<tr>
											<td>{{ $loop->iteration }}</td>
											<td>{{ $diaryProduct->name ?? ''}}</td>
											<td>{{ $diaryProduct->category->name ?? ''}}</td>
											<td>
												<label class="switch">
													<input type="checkbox" class="status-toggle"
														data-id="{{ $diaryProduct->id }}"
														{{ $diaryProduct->status == 1 ? 'checked' : '' }}>
													<span class="slider"></span>
												</label>
											</td>
											<td class="action">
												<a href="{{ route('admin.diaryProduct.edit',[$diaryProduct->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Edit diaryProduct" ><i class="fa fa-pencil"></i></a>
												<a href="{{ route('admin.diaryProduct.view',[$diaryProduct->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="View diaryProduct"><i class="fa fa-eye"></i></a>
											</td>
										</tr>
									@endforeach
								@else
									<tr> 
										<td colspan="9" class="text-center">No diaryProduct Found!</td>
									</tr>
								@endif
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection
@section('flash')
  @include('admin.flash_message.message')
@endsection

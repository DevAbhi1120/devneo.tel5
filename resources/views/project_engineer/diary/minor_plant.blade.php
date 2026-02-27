	@extends('layouts.project_engineer.master.master',['layout'=>'diary'])
	@section('title', 'NEO Daily Diary Entry')
	@section('content')
	<div class="content-header">
	<div class="d-flex align-items-center">
		<div class="me-auto">
			<h3 class="page-title">Daily Material Diary List</h3>
		</div>
	</div>
	</div>

	<section class="content diary">
	<div class="row">
		<div class="col-xl-12 col-12">
			<div class="row align-items-start">
				<div class="col-12">
					<div class="box">
						<div class="box-body d-block px-0">
							<table class="table table-responsive" id="material_diary_list_table">
								<thead class="table-light">
									<tr>
										<th>S.No.</th>
										<th>Diary Date</th>
										<th>submitted By</th>
										<th>Leg Rammer 1 Supplier</th>
										<th>Leg Rammer 2 Supplier</th>
										<th>DPU Supplier</th>
										<th>Quick Fill Supplier</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									@if($allPlants)
										@foreach($allPlants as $plant)
										<tr>
											<td>{{ \Carbon\Carbon::parse($plant->diary_date)->format('d-m-Y') }}</td>
											<td>{{ $plant->created_by }}</td>
											<td>{{ $plant->leg_1_rammer_supplier}}</td>
											<td>{{ $plant->leg_2_rammer_supplier}}</td>
											<td>{{ $plant->dpu_supplier}}</td>
											<td>{{ $plant->quick_fill_supplier  }}</td>
											<td>{{ $plant->diary_date}}</td>
											<td>
												<a href="{{ route('project.engineer.diary.minor.plant.show',[$plant->diary_date,$plant->submitted_by,$plant->diary_id]) }}" class="btn btn-primary">
													<i class="fas fa-eye"></i> View
												</a>
											</td>
										</tr>
										@endforeach
									@endif
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="form-group d-flex align-items-center justify-content-center">
			<a class="btn btn-primary back-btn" href="{{ route('project.engineer.diary.list') }}">Back</a>
		</div>
	</div>
	</section>
	@endsection
	@section('flash')
	@include('project_engineer.flash_message.message')
	@endsection
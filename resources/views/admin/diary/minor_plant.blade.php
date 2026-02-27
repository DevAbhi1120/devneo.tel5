	@extends('layouts.admin.master.master',['layout'=>'diary'])
	@section('title', 'NEO Daily Diary Entry')
	@section('content')
	<div class="content-header">
	<div class="d-flex align-items-center">
		<div class="me-auto">
			<h3 class="page-title">Daily Minor Plant Diary List</h3>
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
							{{-- <table class="table table-responsive" id="material_diary_list_table">
								<thead class="table-light">
									<tr>
										<th>S.No.</th>
										<th>Diary Date</th>
										<th>Submitted By</th>
										<th>Leg Rammer 1 Supplier</th>
										<th>Leg Rammer 2 Supplier</th>
										<th>DPU Supplier</th>
										<th>Quick Fill Supplier</th>
										<th>Vibe Plate 1 Supplier</th>
										<th>Vibe Plate 2 Supplier</th>
										<th>Site Toilet</th>
										<th>Site Toilet Block</th>
										<th>Site Office Small</th>
										<th>Site Office Large</th>
										<th>Internet</th>
										<th>Printer</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									@if($allPlants)
										@foreach($allPlants as $plant)
											<tr>
												<td>{{ $loop->iteration }}</td>
												<td>{{ \Carbon\Carbon::parse($plant->diary_date)->format('d-m-Y') }}</td>
												<td>{{ $plant->submitted_by ?? '-' }}</td>
												<td>{{ $plant->leg_1_rammer_supplier }}</td>
												<td>{{ $plant->leg_2_rammer_supplier }}</td>
												<td>{{ $plant->dpu_supplier }}</td>
												<td>{{ $plant->quick_fill_supplier }}</td>
												<td>{{ $plant->vibe_plate_1_supplier }}</td>
												<td>{{ $plant->vibe_plate_2_supplier }}</td>
												<td>{{ $plant->site_toilet }}</td>
												<td>{{ $plant->site_toilet_block }}</td>
												<td>{{ $plant->site_office_small }}</td>
												<td>{{ $plant->site_office_large }}</td>
												<td>{{ $plant->internet }}</td>
												<td>{{ $plant->printer }}</td>
												<td>
													<a href="{{ route('admin.diary.minor.plant.show', [$plant->diary_date, $plant->submitted_by, $plant->diary_id]) }}" 
													class="btn btn-primary btn-sm">
														<i class="fas fa-eye"></i> View
													</a>
												</td>
											</tr>
										@endforeach
									@endif
								</tbody>
							</table> --}}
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
											<td>{{ $loop->iteration }}</td>
											<td>{{ \Carbon\Carbon::parse($plant->diary_date)->format('d-m-Y') }}</td>
											<td>{{ $plant->leg_1_rammer_supplier}}</td>
											<td>{{ $plant->leg_2_rammer_supplier}}</td>
											<td>{{ $plant->dpu_supplier}}</td>
											<td>{{ $plant->quick_fill_supplier  }}</td>
											<td>{{ $plant->diary_date}}</td>
											<td>
												<a href="{{ route('admin.diary.minor.plant.show',[$plant->diary_date,$plant->submitted_by,$plant->diary_id]) }}" class="btn btn-primary">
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
			{{-- <a class="btn btn-primary back-btn me-2" href="{{ route('admin.diary.create',[$date,$user_id,$uid]) }}"> <i class="fa fa-arrow-left text-white"></i> Back</a> --}}
			<a class="btn btn-primary back-btn" href="{{ route('admin.diary.list') }}"> <i class="fa fa-arrow-left text-white"></i> Back</a>
		</div>
	</div>
	</section>
	@endsection
	@section('flash')
	@include('admin.flash_message.message')
	@endsection
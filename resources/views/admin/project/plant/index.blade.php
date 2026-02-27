@extends('layouts.admin.master.master',['layout'=>'project'])
@section('title', 'NEO - Plant Register')
@section('content')
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Dry Plant Register</h3>
    </div>
  </div>
</div>
<section class="content project list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
          <div class="row">
            @include('admin.project.my_project_register_inner_calculation',['nav'=>'plant_register','id'=>$project->id])
            @include('admin.project.my_project_register_nav',['nav'=>'plant_register','id'=>$project->id])
          </div>
          <div class="row filter_box">
            <div class="col-lg-4">
              <div class="form-group">
                <select name="variations_sort" id="variations_sort" class="form-select">
                  <option value="">SORT</option>
                  <option value="id_asc">PLANT NO. ASC</option>
                  <option value="id_desc">PLANT NO. DESC</option>
                </select>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <p class="plant-filter form-select"> FILTER </p>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="add-variation-section">
                <div class="form-group">
                  <!-- <button type="button" class="btn btn-secondary" id="downlaod_plant_report_button"><i class="fa-solid fa-download"></i> Download Plant Register</button> -->
                  <a class="btn btn-primary" href="{{ route('admin.project.download.plants',['id' => $project->id]) }}" alt="Checklist Export">
                    <i class="fa fa-file-excel"></i> Export Data
                  </a>
                  <a class="btn btn-primary" href="{{ route('admin.project.plants.create',[$project->id]) }}" alt="Add Plant"><i class="fa-solid fa-plus-circle"></i> Add New Plant</a>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <table class="table" id="plant_register" data-count="{{ $count }}" data-action="{{ route('admin.project.plants.datatable.list',[$project->id]) }}">
              <thead>
                <tr>
                  <th>Supplier Name</th>
                  <th>Plant ID No.</th>
                  <th>Plant Name</th>
                  <th>Make</th>
                  <th>Model</th>
                  <th>Date Use Commenced</th>
                  <th>Action</th>
                </tr>
              </thead>
            </table>
          </div>
          <div class="row">
            <div class="form-group d-flex align-items-center justify-content-center">
              <a class="btn btn-primary" href="{{ route('admin.my.project.register',[$project->id]) }}"> <i class="fa fa-arrow-left text-white"></i> Back</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@include('admin.project.plant.modal.plant_register_filter_modal')
@endsection
@section('flash')
@include('admin.flash_message.message')
@endsection
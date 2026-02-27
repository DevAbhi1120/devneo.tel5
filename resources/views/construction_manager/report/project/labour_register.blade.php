@extends('layouts.construction_manager.master.master',['layout'=>'projectReport','type'=>'labourRegister'])
@section('title', 'NEO - Manage Docket')
@section('content')
<!-- Main content -->
<div class="content-header view Docket">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Labour Register Report</h3>
    </div>
    <div class="float-end">
        <button type="submit" class="btn btn-primary" onclick="window.history.back();"><i class="fa fa-backward"></i> Back </button>
    </div>
  </div>
</div>
<section class="content docket list">
    <div class="row">
      <div class="col-12">
        <div class="box">
          <div class="box-body">
              <div class="row filter_box">
                  <div class="col-lg-4">
                      <div class="form-group">
                         <select name="variations_sort" id="variations_sort" class="form-select">
                            <option value="">SORT</option>
                            <option value="id_asc">VARIATION NO. ASC</option>
                            <option value="id_desc">VARIATION NO. DESC</option>
                         </select>
                      </div>
                   </div>
                   <div class="col-lg-4">
                      <div class="form-group">
                         <p class="labour-filter form-select"> FILTER </p>
                      </div>
                   </div>
                   <div class="col-lg-4">
                      <div class="add-variation-section">
                          <div class="form-group">
                              <button type="button" class="btn btn-secondary" id="downlaod_variation_report_button"><i class="fa-solid fa-download"></i> Download Report</button>
                          </div>
                      </div>
                  </div>
              </div>
            <div class="table-responsive mt-3">
              <table id="labour_list_table" class="table table-striped table-bordered display">
                <thead>
                  <tr>
                    <th>S.No.</th>
                    <th>Name</th>
                    <th>Employment Type</th>
                    <th>Project</th>
                    <th>Rate</th>
                    <th>Labour Type</th>
                  </tr>
                </thead>
                <tbody>
                  @if($allLabours)
                      @foreach ($allLabours as $labour)
                          <tr>
                              <td>{{ $loop->iteration }}</td>
                              <td>{{ $labour->name }}</td>
                              <td>{{ ($labour->employer_type == 1) ? 'Office Staff' : 'Field Staff' }}</td>
                              <td>{{ isset($labour->project) && isset($labour->project->project_name) ? $labour->project->project_name : '' }}</td>
                              <td>{{ $labour->rate }}</td>
                              <td>{{ ($labour->labour_type == '1') ? 'Neo' :' Hire' }}</td>
                          </tr>
                      @endforeach
                  @endif
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- /.col -->
    </div>
    <!-- /.row -->
  </section>
  <div class="modal center-modal fade" id="labour-filter-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title text-uppercase">Filter</h5>
               <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
              <div class="modal-body">
                  <div id="labour_loader" class="filter_loader"></div>
                  <div class="row">
                      <div class="col-lg-6">
                          <div class="form-group">
                              <input type="text" name="labour_name" id="labour_name" class="form-control" placeholder="Name" />
                          </div>
                      </div>
                      <div class="col-lg-6">
                          <div class="form-group">
                              <select name="employment_type" id="employment_type" class="form-control">
                                  <option value="">Select Employment Type</option>
                                  <option value="Office Staff">Office Staff</option>
                                  <option value="Field Staff">Field Staff</option>
                              </select>
                          </div>
                      </div>
                  </div>
                  <div class="row">
                      <div class="col-lg-6">
                          <div class="form-group">
                              <select name="labour_type" id="labour_type" class="form-control">
                                  <option value="">Select Labour Type</option>
                                  <option value="Neo">Neo</option>
                                  <option value="Hire">Hire</option>
                              </select>
                          </div>
                      </div>
                      <div class="col-lg-6">
                          <div class="form-group">
                              <select name="project" id="project" class="form-control">
                                  <option value="">Select Project</option>
                                  @if($allProjects)
                                      @foreach ($allProjects as $project)
                                          <option value="{{ $project->project_name }}">{{ $project->project_name }}</option>
                                      @endforeach
                                  @endif
                              </select>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="modal-footer d-flex">
                  <button type="button" class="btn btn-primary" id="filter-labour">Filter</button>
                  <button type="button" class="btn btn-danger clear-labour-filter">Clear Filter</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
          </div>
      </div>
  </div>
<!-- /.content -->
@endsection

@section('flash')
  @include('construction_manager.flash_message.message')
@endsection

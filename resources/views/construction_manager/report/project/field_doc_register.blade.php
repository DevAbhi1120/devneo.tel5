@extends('layouts.construction_manager.master.master',['layout'=>'projectReport','type'=>'fieldDocRegister'])
@section('title', 'NEO - Manage Docket')
@section('content')
<!-- Main content -->
<div class="content-header view Docket">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Field Document Register Report</h3>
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
                         <select name="document_sort" id="document_sort" class="form-select">
                            <option value="">SORT</option>
                            <option value="id_asc">ETO NO. ASC</option>
                            <option value="id_desc">ETO NO. DESC</option>
                         </select>
                      </div>
                   </div>
                   <div class="col-lg-4">
                      <div class="form-group">
                         <p class="document-filter form-select"> FILTER </p>
                      </div>
                   </div>
                   <div class="col-lg-4">
                      <div class="add-document-section">
                          <div class="form-group">
                              <button type="button" class="btn btn-secondary" id="downlaod_document_report_button"><i class="fa-solid fa-download"></i> Download Report</button>
                          </div>
                      </div>
                  </div>
              </div>
            <div class="table-responsive mt-3">
              <table id="field_document_list_table" class="table table-striped table-bordered display">
                <thead>
                  <tr>
                      <th>Document Title</th>
                      <th>Document Type</th>
                      <th>Project</th>
                      <th>Date Submitted</th>
                      <th>Submitted By</th>
                      <th>Job No</th>
                      <th>Notes</th>
                  </tr>
                </thead>
                <tbody>
                  @if($allDocuments)
                      @foreach ($allDocuments as $document)
                          @php
                              $type=getDocumentType($document->document_type);
                              $submitted_date=\Carbon\Carbon::parse($document->date_submitted)->format('d-m-Y');
                          @endphp
                          <tr>
                              <td>{{ $document->document_title }}</td>
                              <td>{{ $type[0] ?? '' }}</td>
                              <td>{{ getProjectName($document->project_id) }}</td>
                              <td>{{ $submitted_date }}</td>
                              <td>{{ getUserName($document->submitted_by) }}</td>
                              <td>{{ getJobCode($document->job_number) }}</td>
                              <td>{!! $document->notes !!}</td>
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
  <!-- /.content -->
  <div class="modal center-modal fade" id="document-filter-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title text-uppercase">Filter</h5>
               <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
              <div class="modal-body">
                  <div id="document_loader" class="filter_loader"></div>

                  <div class="row">
                      <div class="col-lg-6">
                          <div class="form-group">
                              <select name="document_type" id="document_type" class="form-control">
                                  <option value="">Plese Select Type</option>
                                  <option value="Safe Work Method Statement (SWMS)">Safe Work Method Statement (SWMS)</option>
                                  <option value="Job Safety Analysis (JSA)">Job Safety Analysis (JSA)</option>
                                  <option value="Personal Protective Equipment (PPE) Register">Personal Protective Equipment (PPE) Register</option>
                                  <option value="Site Safety Inspection Checklist">Site Safety Inspection Checklist</option>
                                  <option value="Hazard Report Form">Hazard Report Form</option>
                                  <option value="Incident Report Form">Incident Report Form</option>
                                  <option value="Risk Assessment Form">Risk Assessment Form</option>
                                  <option value="Emergency Response Plan">Emergency Response Plan</option>
                                  <option value="Work Health and Safety (WHS) Management Plan">Work Health and Safety (WHS) Management Plan</option>
                                  <option value="Site Induction Checklist">Site Induction Checklist</option>
                                  <option value="Toolbox Meeting Record">Toolbox Meeting Record</option>
                                  <option value="Plant and Equipment Register">Plant and Equipment Register</option>
                                  <option value="Chemical Register">Chemical Register</option>
                                  <option value="First Aid Register">First Aid Register</option>
                              </select>
                          </div>
                      </div>
                      <div class="col-lg-6">
                          <div class="form-group">
                              <select name="project_name" id="project_name" class="form-control">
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
                  <div class="row">
                      <div class="col-lg-5">
                          <div class="form-group">
                              <input type="text" name="job_code" id="job_code" class="form-control" placeholder="JOB CODE" />
                          </div>
                      </div>

                  </div>

              </div>
              <div class="modal-footer d-flex">
                  <button type="button" class="btn btn-primary" id="filter-document">Filter</button>
                  <button type="button" class="btn btn-danger clear-document-filter">Clear Filter</button>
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

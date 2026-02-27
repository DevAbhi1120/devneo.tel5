@extends('layouts.construction_manager.master.master',['layout'=>'project'])

@section('title', 'NEO - Extension Of Time Register')

@section('content')

<!-- Main content -->

<div class="content-header project">

  <div class="d-flex align-items-center">

    <div class="me-auto">

      <h3 class="page-title">Extension Of Time Register</h3>

    </div>

  </div>

</div>

<section class="content project list">

  <div class="row">

    <div class="col-12">

      <div class="box">

        <div class="box-body">

            <div class="row mb-4">

              @include('construction_manager.project.my_project_register_inner_calculation',['nav'=>'eto_register','id'=>$project->id])

              @include('construction_manager.project.my_project_register_nav',['nav'=>'eto_register','id'=>$project->id])

            </div>

            <div class="row filter_box">
              <div class="col-lg-4">

                  <div class="form-group">

                     <select name="eot_sort" id="eot_sort" class="form-select">

                        <option value="">SORT</option>

                        <option value="id_asc">ETO NO. ASC</option>

                        <option value="id_desc">ETO NO. DESC</option>

                     </select>

                  </div>

               </div>

               <div class="col-lg-4">

                  <div class="form-group">

                     <p class="eot-filter form-select"> FILTER </p>

                  </div>

               </div>
                <div class="col-lg-4">
                  <div class="add-eot-section">

                      <div class="form-group">

                        <button type="button" class="btn btn-secondary" id="downlaod_eot_report_button"><i class="fa-solid fa-download"></i> Download EOT Report</button>

                        <a class="btn btn-primary" href="{{ route('construction.manager.project.eot.create',[$project->id]) }}" alt="Add EOT"><i class="fa-solid fa-plus-circle"></i> Add EOT</a>

                      </div>

                  </div>
                </div>

            </div>            

            <div class="row">              

                <table class="table" id="eto_register" data-count="{{ $count }}" data-action="{{ route('construction.manager.project.eot.datatable.list',[$project->id]) }}" >

                  <thead>

                        <tr>

                            <th>Eot No.</th>

                            <th>Description</th>

                            <th>Date Notified</th>

                            <th>Days Requested</th>

                            <th>Status</th>

                            <th>Approved Days</th>

                            <th>Variation  No.</th>

                            <th>Date Of Approved</th>

                            <th>Action</th>

                        </tr>

                    </thead>

                    @if($eots)
                        @php
                            $totalSubmittedValue = 0;
                            $totalApprovedValue = 0;
                        @endphp
                        @foreach ($eots as $value)
                            @php
                                $totalSubmittedValue += $value->number_of_day;
                                $totalApprovedValue += $value->approve_days;
                            @endphp
                        @endforeach
                    @endif
                      <tfoot>
                        <tr>
                          <td colspan="3" style="text-align: right;"><strong>Total Days</strong></td>
                          <td><strong>{{ $totalSubmittedValue }}</strong></td>
                          <td></td>
                          <td><strong>{{ $totalApprovedValue }}</strong></td>
                          <td></td>
                        </tr>
                      </tfoot>

                </table>

            </div>

            <div class="row">

               <div class="form-group d-flex align-items-center justify-content-center">

                  <a class="btn btn-primary" href="{{ route('construction.manager.my.project.register',[$project->id]) }}">Back</a>

               </div>

            </div>

        </div>

      </div>

    </div>



    <!-- /.col -->

  </div>

  <!-- /.row -->

</section>

<!-- /.content -->

@include('construction_manager.project.eot.modal.eot_register_filter_modal')



@endsection



@section('flash')

  @include('construction_manager.flash_message.message')

@endsection




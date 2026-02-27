@extends('layouts.hseq.master.master',['layout'=>'project'])

@section('title', 'NEO - Variation Register')

@section('content')

<!-- Main content -->

<div class="content-header project">

  <div class="d-flex align-items-center">

    <div class="me-auto">

      <h3 class="page-title">Variation Register</h3>

    </div>

  </div>

</div>

<section class="content project list">

  <div class="row">

    <div class="col-12">

      <div class="box">

        <div class="box-body">

            <div class="row mb-4">

              @include('hseq.project.my_project_register_inner_calculation',['nav'=>'variation_register','id'=>$project->id])

              @include('hseq.project.my_project_register_nav',['nav'=>'variation_register','id'=>$project->id])

            </div>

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

                     <p class="variation-filter form-select"> FILTER </p>

                  </div>

                </div>
                <div class="col-lg-4">
                    <div class="add-variation-section">
                        <div class="form-group">
                            <button type="button" class="btn btn-secondary" id="downlaod_variation_report_button"><i class="fa-solid fa-download"></i> Download Variation Report</button>
                            <a class="btn btn-primary" href="{{ route('hseq.project.variation.create',[$project->id]) }}" alt="Add Variation"><i class="fa-solid fa-plus-circle"></i> Add Variation</a>
                        </div>
                    </div>
                </div>
            </div>            

            <div class="row">
              <?php
                $loginUser = auth()->user();
              ?>
                <table class="table" id="variation_register" data-login-user="{{$loginUser}}" data-count="{{ $count }}" data-action="{{ route('hseq.project.variation.datatable.list',[$project->id]) }}" >

                    <thead>

                        <tr>

                            <th>Variation No.</th>

                            <th>Description</th>

                            <th>Date Notified</th>

                            <th>Submitted Value</th>

                            <th>Status</th>

                            <th>Approved Value</th>

                            <th>EOT No.</th>

                            <th>Date Approved</th>

                            <th>Action</th>

                        </tr>

                    </thead>

                    <tfoot>
                        <tr>
                            <th></th>

                            <th></th>

                            <th>Total Value</th>

                            <th>Submitted Value</th>

                            <th></th>

                            <th>Approved Value</th>

                            <th></th>

                            <th></th>

                            <th></th>

                        </tr>
                        
                    </tfoot>

                  

                </table>

            </div>



            <div class="row">

               <div class="form-group d-flex align-items-center justify-content-center">

                  <a class="btn btn-primary" href="{{ route('hseq.my.project.register',[$project->id]) }}">Back</a>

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



@include('hseq.project.variation.modal.variation_register_filter_modal')



@endsection



@section('flash')

  @include('hseq.flash_message.message')

@endsection
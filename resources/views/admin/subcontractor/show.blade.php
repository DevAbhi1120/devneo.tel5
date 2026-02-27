@extends('layouts.admin.master.master',['layout'=>'subcontractor'])

@section('title', 'NEO - View Sub Contractor')

@section('content')

<div class="content-header view subcontractor">

   <div class="d-block">

      <div class="float-start pb-2">

         <h3 class="page-title">View Subcontractor</h3>

         <div class="d-inline-block align-items-center">

            <nav>

               <ol class="breadcrumb">

                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>

                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.subcontractor.index') }}"><i

                     class="fa fa-file-text"></i> Subcontractor List </a></li>

                  <li class="breadcrumb-item active" aria-current="page"></i> View Subcontractor</li>

               </ol>

            </nav>

         </div>

      </div>
      <div class="float-end">
        <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
      </div>

   </div>

</div>

<section class="content view">

   <div class="row">

      <div class="col-12">

         <div class="box">

            <!-- /.box-header -->

          <form>
  <div class="row">
    <div class="box-body">

      <div class="row">
        <div class="col-lg-4">
          <div class="form-group">
            <label for="business_name">Business Name</label>
            <input type="text" name="business_name" id="business_name"
                   value="{{ $subcontractor->business_name ?? '' }}"
                   class="form-control" disabled>
          </div>
        </div>

      <!--   @if(!empty($subcontractor->business_name_other))
        <div class="col-lg-4">
          <div class="form-group">
            <label for="business_name_other">Business Name Other</label>
            <input type="text" name="business_name_other" id="business_name_other"
                   value="{{ $subcontractor->business_name_other }}"
                   class="form-control" disabled>
          </div>
        </div>
        @endif -->

        <div class="col-lg-4">
          <div class="form-group">
            <label for="rep_name">Representative Name</label>
            <input type="text" name="rep_name" id="rep_name"
                   value="{{ $subcontractor->rep_name }}"
                   class="form-control" disabled>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-4">
          <div class="form-group">
            <label for="subcontractor_asset_id">Subcontractor Asset ID</label>
            <input type="text" name="subcontractor_asset_id" id="subcontractor_asset_id"
                   value="{{ $subcontractor->subcontractor_asset_id }}"
                   class="form-control" disabled>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="form-group">
            <label for="type_works">Type Of Work</label>
            <input type="text" name="type_works" id="type_works"
                   value="{{ $subcontractor->sub_work_type->name ?? '' }}"
                   class="form-control" disabled>
          </div>
        </div>

        @if(!empty($subcontractor->type_of_work_other))
        <div class="col-lg-4">
          <div class="form-group">
            <label for="type_of_work_other">Type Of Work Other</label>
            <input type="text" name="type_of_work_other" id="type_of_work_other"
                   value="{{ $subcontractor->type_of_work_other }}"
                   class="form-control" disabled>
          </div>
        </div>
        @endif
      </div>

       <div class="row">

                           <div class="col-md-12">

                              <div class="form-group">

                                 <label for="is_docket">Are Dockets Required?  <span class="danger">*</label>

                                 <input  type="checkbox" class="form-control ps-2" disabled name="is_docket" @if($subcontractor->is_docket ==1)  checked @endif id="is_docket" value="1" placeholder="Is Docket" autocomplete="no" />

                                 <label for="is_docket" class="pe-1">YES</label>

                                 <input  type="checkbox" class="form-control" disabled name="is_docket" id="is_docket_2" @if($subcontractor->is_docket ==0)  checked @endif  value="0" placeholder="Is Docket" autocomplete="no" />

                                 <label for="is_docket_2" class="pe-1"> NO</label>

                              </div>

                              <label id="is_docket-error" class="error" for="is_docket"> </label>

                           </div>

                        </div>


    </div>
  </div>
</form>


         </div>

         <!-- /.box -->

      </div>

   </div>

   <!-- /.row -->

</section>

@endsection
@extends('layouts.admin.master.master',['layout'=>'subcontractor'])

@section('title', 'NEO - Edit Sub Contractor')

@section('content')

<div class="content-header edit subcontractor">

   <div class="d-block">

      <div class="float-start pb-2">

         <h3 class="page-title">Edit SubContractor</h3>

         <div class="d-inline-block align-items-center">

            <nav>

               <ol class="breadcrumb">

                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>

                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.subcontractor.index') }}"><i

                     class="fa fa-file-text"></i> SubContractor List </a></li>

                  <li class="breadcrumb-item active" aria-current="page"></i> Edit SubContractor</li>

               </ol>

            </nav>

         </div>

      </div>
      <div class="float-end">
         <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
      </div>

   </div>

</div>

<section class="content edit">

   <div class="row">

      <div class="col-12">

         <div class="box">

            <!-- /.box-header -->

            <form class="form" name="subcontractor-edit" method="post" action="{{ route('subcontractor.admin.update',[$subcontractor->id]) }}" enctype="multipart/form-data" autocomplete="off">

               @csrf

               <div class="box-body">

                  <div class="row">

                     <div class="col-9">

                        <div class="row">

                           <div class="@if(!empty($subcontractor->business_name_other)) col-md-4 @else col-md-6 @endif business_name_1">

                              <div class="form-group">

                                 <label for="business_name"> Business Name<span class="danger">*</span></label>

                                       <input type="text" id="business_name" name="business_name" value="{{ $subcontractor->business_name ?? old('business_name')}}" class="form-control">
                                       <!-- <select id="business_name" name="business_name" class="form-select">

                                       <option value="">Seleect Business Name</option>

                                          @if($business_names)

                                             @foreach ($business_names as $row)

                                                <option value="{{ $row->id }}" data-name="{{ $row->rep_name }}" @if($row->id == $subcontractor->business_name) selected @endif>{{  $row->name }}</option>

                                             @endforeach

                                          @endif

                                       </select> -->

                                 @if ($errors->has('business_name'))

                                 <span class="text-danger error">{{ $errors->first('business_name') }}</span>

                                 @endif

                              </div>

                           </div>

                           

                           @if(!empty($subcontractor->business_name_other))

                              <div class="col-md-4 business_name_other @if($subcontractor->business_name_other) d-block @else d-none  @endif" >

                                 <div class="form-group">

                                    <label for="business_name_other">Business Name Other <span class="danger">*</span></label>

                                    <input type="text" class="form-control"   name="business_name_other" id="business_name_other" placeholder="Business Name Other" value="{{ $subcontractor->business_name_other ?? old('business_name_other')}}"  />

                                    @if ($errors->has('business_name_other'))

                                    <span class="text-danger error">{{ $errors->first('business_name_other') }}</span>

                                    @endif

                                 </div>

                              </div>

                              @else

                              <!-- <div class="col-md-4 business_name_other @if($subcontractor->business_name_other) d-block @else d-none  @endif" >

                                 <div class="form-group">

                                    <label for="business_name_other">Business Name Other <span class="danger">*</span></label>

                                    <input type="text" class="form-control"   name="business_name_other" id="business_name_other" placeholder="Business Name Other" value="{{ $subcontractor->business_name_other ?? old('business_name_other')}}"  />

                                    @if ($errors->has('business_name_other'))

                                    <span class="text-danger error">{{ $errors->first('business_name_other') }}</span>

                                    @endif

                                 </div>

                              </div> -->

                           @endif
                           <div class="@if(!empty($subcontractor->business_name_other)) col-md-4 @else col-md-6 @endif rep_name_1">

                              <div class="form-group">

                                 <label class="rep_name">Representative Name <span class="danger">*</span></label>

                                 <input type="text" class="form-control"   name="rep_name" id="rep_name" value="{{ $subcontractor->rep_name ?? old('rep_name')}}"  placeholder="Representative Name" {{ isset($subcontractor->business_name) && $subcontractor->business_name == 57 ? '' : 'readonly' }} />

                              </div>

                              @if ($errors->has('rep_name'))

                                 <span class="text-danger error">{{ $errors->first('rep_name') }}</span>

                              @endif

                           </div>

                        </div>

                        <div class="row">

                           <div class="@if(!empty($subcontractor->type_of_work_other)) col-md-4 @else col-md-6 @endif subcontractor_asset_id_1">

                              <div class="form-group">

                                 <label for="subcontractor_asset_id">Subcontractor Asset Id</label>

                                 <input type="text" class="form-control" name="subcontractor_asset_id" id="subcontractor_asset_id" value="{{ $subcontractor->subcontractor_asset_id ?? old('subcontractor_asset_id')}}" placeholder="Subcontractor Asset Id" autocomplete="no" />

                                 @if ($errors->has('subcontractor_asset_id'))

                                 <span class="text-danger error">{{ $errors->first('subcontractor_asset_id') }}</span>

                                 @endif

                              </div>

                           </div>

                           <div class="@if(!empty($subcontractor->type_of_work_other)) col-md-4 @else col-md-6 @endif type_works_1">

                              

                              <div class="form-group">

                                 <label for="type_works">Type Of Work <span class="danger">*</span></label>

                                 <select id="type_of_work" name="type_of_work" class="form-select">

                                    <option value="">Seleect Type of Work</option>

                                       @if($type_works)

                                          @foreach ($type_works as $row)

                                             <option value="{{ $row->id }}" @if($row->id == $subcontractor->type_of_work) selected @endif>{{  $row->name }}</option>

                                          @endforeach

                                       @endif

                                    </select>

                              @if ($errors->has('type_of_work'))

                              <span class="text-danger error">{{ $errors->first('type_of_work') }}</span>

                              @endif

                              </div>

                           </div>

                           <div class="col-md-4 type_of_work_other @if($subcontractor->type_of_work_other) d-block @else  d-none @endif">

                              <div class="form-group">

                                 <label for="type_of_work_other">Type Of Work Other <span class="danger">*</span></label>

                                 <input type="text" class="form-control" name="type_of_work_other" id="type_of_work_other" value="{{ $subcontractor->type_of_work_other ?? old('type_of_work_other')}}" placeholder="Type Of Work Other" autocomplete="no" />

                                 @if ($errors->has('type_of_work_other'))

                                 <span class="text-danger error">{{ $errors->first('type_of_work_other') }}</span>

                                 @endif

                              </div>

                           </div>

                        </div>

                        <div class="row">

                           <div class="col-md-12">

                              <div class="form-group">

                                 <label for="is_docket">Are Dockets Required?  <span class="danger">*</label>

                                 <input  type="checkbox" class="form-control ps-2" name="is_docket" @if($subcontractor->is_docket ==1)  checked @endif id="is_docket" value="1" placeholder="Is Docket" autocomplete="no" />

                                 <label for="is_docket" class="pe-1">YES</label>

                                 <input  type="checkbox" class="form-control" name="is_docket" id="is_docket_2" @if($subcontractor->is_docket ==0)  checked @endif  value="0" placeholder="Is Docket" autocomplete="no" />

                                 <label for="is_docket_2" class="pe-1"> NO</label>

                              </div>

                              <label id="is_docket-error" class="error" for="is_docket"> </label>

                           </div>

                        </div>

                        

                  </div>

               </div>

               <!-- /.box-body -->

               <div class="box-footer">

                  <button type="submit" class="btn btn-primary">Update</button>

               </div>

            </form>

         </div>

         <!-- /.box -->

      </div>

   </div>

   <!-- /.row -->

</section>

@endsection
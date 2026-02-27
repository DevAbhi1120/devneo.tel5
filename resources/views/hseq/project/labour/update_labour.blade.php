@extends('layouts.hseq.master.master',['layout'=>'project'])

@section('title', 'NEO - Edit Labour')

@section('content')

<div class="content-header create labour">

   <div class="d-block">

      <div class="float-start pb-2">

         <h3 class="page-title">Edit Labour</h3>

         <div class="d-inline-block align-items-center">

            <nav>

               <ol class="breadcrumb">

                  <li class="breadcrumb-item"><a href="{{ route('hseq.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Edit Labour</li>

               </ol>

            </nav>

         </div>

      </div>

   </div>

</div>

<section class="content">

   <div class="row">

      <div class="col-12">

         <div class="box">

            <!-- /.box-header -->
            <form class="labour-form" id="labour-add1" name="labour-add"  method="post" action="{{ route('hseq.project.labour.update',[$projectLabour->id]) }}" enctype="multipart/form-data" autocomplete="off" >
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <input type="hidden" name="pid" value="{{$pid}}" />
                            <input type="hidden" name="add_labour_data" value="add-labour-data" />

                            <div class="col-12">

                                <div class="row">

                                    <div class="col-md-4">

                                        <div class="form-group">

                                            <label class="name">NAME <span class="danger">*</span></label>

                                            <input type="text" class="form-control findLabour" data-route="{{ route('hseq.project.labour.autocomplete') }}" name="name" id="name" placeholder="TYPE..." value="{{$projectLabour->name}}" autocomplete="off" />

                                            @if ($errors->has('name'))

                                                <span class="text-danger error">{{ $errors->first('name') }}</span>

                                            @endif

                                        </div>

                                    </div>

                                    <div class="col-md-4">

                                        <div class="form-group">

                                            <label class="region">REGION <span class="danger">*</span></label>

                                            <select name="region" id="region" class="form-select region_select select2">

                                                <option value="">Select Region</option>

                                                @if($project_regions)

                                                    @foreach ($project_regions as $region)

                                                        <option value="{{ $region['id'] }}" @if($projectLabour->region_id == $region->id) selected @endif>{{ $region['name'] }}</option>

                                                    @endforeach

                                                @endif

                                            </select>



                                            @if ($errors->has('region'))

                                                <span class="text-danger error">{{ $errors->first('region') }}</span>

                                            @endif

                                        </div>
                                        <input type="text" name="region_name" id="edit_region_name" class="form-control" placeholder="Type region name" style="display:none">

                                    </div>

                                    <div class="col-md-4">

                                        <div class="form-group">

                                            <label class="employment_type">EMPLOYMENT TYPE <span class="danger">*</span></label>

                                            <select name="employment_type" id="employment_type" class="form-select select2">

                                                <option value="">Select Type</option>

                                                 @if($employment_types)

                                                    @foreach($employment_types as $type)

                                                        <option value="{{ $type->id }}" @if($projectLabour->employment_type == $type->id) selected @endif>{{ $type->name }}</option>

                                                    @endforeach

                                                 @endif

                                            </select>

                                            @if ($errors->has('employment_type'))

                                                <span class="text-danger error">{{ $errors->first('employment_type') }}</span>

                                            @endif

                                        </div>

                                    </div>

                                </div>

                                <div class="row">

                                    <div class="col-md-4">

                                        <div class="form-group">

                                            <label class="employer_position">TITLE <span class="danger">*</span></label>

                                            <select name="employer_position" id="employer_position" class="form-select select2" readonly>

                                                <option value="">Select Title</option>

                                                 @if($labour_positions)

                                                    @foreach($labour_positions as $position)

                                                        <option value="{{ $position->id }}" @if($projectLabour->labour_type == $position->id) selected @endif>{{ $position->name }}</option>

                                                    @endforeach

                                                 @endif

                                            </select>

                                            @if ($errors->has('employer_position'))

                                                <span class="text-danger error">{{ $errors->first('employer_position') }}</span>

                                            @endif

                                        </div>

                                    </div>

                                    <div class="col-md-4">

                                        <div class="form-group">

                                            <label class="employer_supplier">EMPLOYER <span class="danger">*</span></label>

                                            <select name="employer_supplier" id="employer_supplier" class="form-select select2">

                                                <option value="">Select Employer</option>

                                                @if($suppliers)

                                                    @foreach ($suppliers as $supplier)

                                                        <option value="{{ $supplier['id'] }}" @if($projectLabour->employer_supplier == $supplier['id']) selected @endif>{{ $supplier['name'] }}</option>

                                                    @endforeach

                                                @endif

                                            </select>

                                            @if ($errors->has('employer_supplier'))

                                                <span class="text-danger error">{{ $errors->first('employer_supplier') }}</span>

                                            @endif

                                        </div>

                                    </div>

                                    <div class="col-md-4">

                                        <div class="form-group">

                                            <label class="employer_rate">RATE <span class="danger">*</span></label>

                                            <input type="text" class="form-control" name="employer_rate" id="employer_rate" value="{{$projectLabour->rate}}" autocomplete="off" readonly />

                                            @if ($errors->has('employer_rate'))

                                                <span class="text-danger error">{{ $errors->first('employer_rate') }}</span>

                                            @endif

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="modal-footer d-flex">

                        <button type="submit" class="btn btn-primary">Submit</button>

                    </div>

                </form>

         </div>

         <!-- /.box -->

      </div>

   </div>

   <!-- /.row -->

</section>

@endsection
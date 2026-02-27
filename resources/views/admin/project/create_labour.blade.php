@extends('layouts.admin.master.master',['layout'=>'client'])

@section('title', 'NEO - Add Labour')

@section('content')

<div class="content-header create labour">

   <div class="d-block">

      <div class="float-start pb-2">

         <h3 class="page-title">Add Labour</h3>

         <div class="d-inline-block align-items-center">

            <nav>

               <ol class="breadcrumb">

                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Add Labour</li>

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
            <form class="labour-form" id="labour-add" name="labour-add"  method="post" action="{{ route('admin.project.labour.store') }}" enctype="multipart/form-data" autocomplete="off" >

                @csrf

                <div class="modal-body">
                    <input type="hidden" class="form-control" name="pid" value="{{$pid}}" />

                    <div class="row">

                        <div class="col-12">
                            <input type="hidden" class="form-control" name="add_labour_data" value="add-labour-data" />
                            <div class="row">

                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="name">NAME <span class="danger">*</span></label>

                                        <input type="text" class="form-control findLabour" data-route="{{ route('admin.project.labour.autocomplete') }}" name="name" id="name" placeholder="TYPE..." value="{{old('name')}}" autocomplete="off" />

                                        {{-- <select name="name" id="labour_name" class="form-select" data-route="{{ route('admin.project.labour.autocomplete') }}">

                                            <option value="">SELECT NAME</option>

                                            @if($labour_list)

                                               @foreach ($labour_list as $labour)

                                                   <option value="{{ $labour->id }}">{{ $labour->name }}</option>

                                               @endforeach

                                            @endif

                                        </select> --}}

                                        @if ($errors->has('name'))

                                            <span class="text-danger error">{{ $errors->first('name') }}</span>

                                        @endif

                                    </div>

                                </div>

                                <!-- <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="employer_type">REGION <span class="danger">*</span></label>

                                        {{-- <input type="text" class="form-control" name="employer_type" id="employer_type"  value="{{old('employer_type')}}" autocomplete="off" readonly  /> --}}

                                        <select name="employer_type" class="form-select" id="employer_type" disabled>

                                            <option value="">Select Type</option>

                                            <option value="1">Office Staff</option>

                                            <option value="2">Field Staff</option>

                                        </select>

                                        @if ($errors->has('employer_type'))

                                            <span class="text-danger error">{{ $errors->first('employer_type') }}</span>

                                        @endif

                                    </div>

                                </div> -->

                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="region">REGION <span class="danger">*</span></label>

                                        <select name="region" id="region" class="form-select">

                                            <option value="">Select Region</option>

                                            @if($project_regions)

                                                @foreach ($project_regions as $region)

                                                    <option value="{{ $region['id'] }}">{{ $region['name'] }}</option>

                                                @endforeach

                                            @endif

                                        </select>



                                        @if ($errors->has('region'))

                                            <span class="text-danger error">{{ $errors->first('region') }}</span>

                                        @endif

                                    </div>

                                </div>

                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="employment_type">EMPLOYMENT TYPE <span class="danger">*</span></label>

                                        <select name="employment_type" id="employment_type" class="form-select">

                                            <option value="">Select Type</option>

                                             @if($employment_types)

                                                 @foreach($employment_types as $type)

                                                    <option value="{{ $type->id }}">{{ $type->name }}</option>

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

                                        <select name="employer_position" id="employer_position" class="form-select" readonly>

                                            <option value="">Select Title</option>

                                             @if($labour_positions)

                                                 @foreach($labour_positions as $position)

                                                    <option value="{{ $position->id }}">{{ $position->name }}</option>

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

                                        <select name="employer_supplier" id="employer_supplier" class="form-select">

                                            <option value="">Select Employer</option>

                                            @if($suppliers)

                                                @foreach ($suppliers as $supplier)

                                                    <option value="{{ $supplier['id'] }}">{{ $supplier['name'] }}</option>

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

                                        <input type="text" class="form-control" name="employer_rate" id="employer_rate" value="{{old('employer_rate')}}" autocomplete="off" readonly />

                                        @if ($errors->has('employer_rate'))

                                            <span class="text-danger error">{{ $errors->first('employer_rate') }}</span>

                                        @endif

                                    </div>

                                </div>

                            </div>



                            <!-- <div class="row">

                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="labour_type">LABOUR AGENCY <span class="danger">*</span></label>

                                        <input type="text" class="form-control" name="labour_type" id="labour_type" value="{{old('labour_type')}}" autocomplete="off" readonly />

                                    </div>

                                </div>

                            </div> -->



                        </div>

                    </div>

                </div>

                <div class="modal-footer d-flex">

                    <button type="submit" class="btn btn-primary save-labour">Submit</button>

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                </div>

            </form>

         </div>

         <!-- /.box -->

      </div>

   </div>

   <!-- /.row -->

</section>

@endsection
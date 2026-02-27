@extends('layouts.construction_manager.master.master',['layout'=>'receipt'])

@section('title', 'NEO Add Receipt')

@section('content')

<section class="content receipt">

   <div class="content-header create receipt">

      <div class="d-block">

        <div class="float-start pb-2">

          <h3 class="page-title">Create Receipt Upload</h3>

          <div class="d-inline-block align-items-center">

            <nav>

              <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{ route('construction.manager.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>

                <li class="breadcrumb-item" aria-current="page"><a href="{{ route('construction.manager.dashboard') }}"><i

                      class="mdi mdi-view-dashboard"></i> Profile Dashboard</a></li>

                <li class="breadcrumb-item" aria-current="page"><a href="{{ route('construction.manager.receipt.user.list') }}"><i

                        class="fa fa-file-text"></i> Receipt Request Form List </a></li>

                <li class="breadcrumb-item active" aria-current="page"></i>New Receipt Upload</li>

              </ol>

            </nav>

          </div>

        </div>

      </div>

    </div>

   <div class="row">

      <div class="col-xl-12 col-12">

         <div class="row align-items-start">

            <div class="col-12">

               <div class="box">

                  <form name="receipt_create" id="receipt_create" method="post" action="{{ route('construction.manager.receipt.user.save') }}" enctype="multipart/form-data">

                     @csrf

                     <div class="box-body d-flex px-0">

                        <div class="col-lg-12">

                           <div class="row">

                              <div class="col-lg-3">

                                 <div class="form-group">

                                    <label for="date">Date of Receipt <span class="danger">*</span></label>

                                    <input type="text" name="receipt_date" id="receipt_date" class="form-control" placeholder="Date of Receipt" />

                                 </div>

                                 @if ($errors->has('receipt_date'))

                                    <span class="text-danger error">{{ $errors->first('receipt_date') }}</span>

                                 @endif

                              </div>

                              <div class="col-lg-3">

                                 <div class="form-group">

                                    <label for="employee_name">Employee Name <span class="danger">*</span></label>

                               
                                    <select name="employee_name" id="employee_name" class="form-select">

                                       <option value="">Select</option>

                                        @if($field_users)

                                          @foreach ($field_users as $user)

                                             <option value="{{ $user->id }}">{{ $user->name }}</option>

                                          @endforeach

                                        @endif

                                    </select>

                                 </div>

                                 @if ($errors->has('employee_name'))

                                    <span class="text-danger error">{{ $errors->first('employee_name') }}</span>

                                 @endif

                              </div>

                              <div class="col-lg-3">

                                 <div class="form-group">

                                    <label for="recept_type">Receipt Type <span class="danger">*</span></label>

                                    <select name="recept_type" id="recept_type" class="form-select">

                                       <option value="">SELECT</option>

                                       <option value="1">Credit Card</option>
                                       <option value="4">Merchant Card</option>                                       

                                       <option value="2">Fuel Card</option>

                                       <option value="3">Expense Claim</option>

                                    </select>

                                 </div>

                                 @if ($errors->has('recept_type'))

                                    <span class="text-danger error">{{ $errors->first('recept_type') }}</span>

                                 @endif

                              </div>

                              <div class="col-lg-3 d-none" id="card_detail">

                                 <div class="form-group">

                                    <label for="card_detail">Card Details <span class="danger">*</span></label>

                                    <select name="card_detail" id="card_detail" class="form-select">

                                       <option value="">SELECT</option>

                                       <option value="1">Credit Card 1</option>

                                       <option value="2">Credit Card 2</option>

                                    </select>

                                 </div>

                                 @if ($errors->has('card_detail'))

                                    <span class="text-danger error">{{ $errors->first('card_detail') }}</span>

                                 @endif

                              </div>

                           </div>

                           <div class="row">

                              <div class="col-lg-4 card_photo">

                                 <div class="form-group">

                                    <label for="card_photo">Upload Photo <span class="danger">*</span></label>

                                    <input type="file" name="card_photo" id="card_photo" class="form-control" />

                                    <label id="card_photo-error" class="error" for="card_photo"></label>

                                 </div>

                                 @if ($errors->has('card_photo'))

                                    <span class="text-danger error">{{ $errors->first('card_photo') }}</span>

                                 @endif

                              </div>

                           </div>

                           <div class="row mb-1" id="job_sheet_list">

                              <div class="col-10">

                                 <table class="table table-striped">

                                    <thead class="job-list">

                                       <tr>

                                          <!-- <th>Item</th> -->

                                          <th>Value</th>

                                          <th>Cost Code</th>

                                          <!-- <th>Job Code</th> -->

                                       </tr>

                                    </thead>

                                    <tbody>

                                       <tr>

                                          <!-- <td>

                                             <select class="form-select" name="project_code" id="project_code">

                                                <option value="">SELECT</option>

                                                <option value="all">All</option>

                                                @if($projects)

                                                  @foreach ($projects as $project)

                                                      <option value="{{ $project['id'] }}">{{ $project['project_number'] }}</option>

                                                  @endforeach

                                                @endif

                                             </select>

                                             @if ($errors->has('project_code'))

                                                <span class="text-danger error">{{ $errors->first('project_code') }}</span>

                                             @endif

                                          </td> -->

                                          <td>

                                             <input type="number" name="item_value" id="item_value" class="form-control" placeholder="ENTER (In $)" />

                                             @if ($errors->has('item_value'))

                                                <span class="text-danger error">{{ $errors->first('item_value') }}</span>

                                             @endif

                                          </td>

                                          <td>

                                             <select class="form-select" name="job_item" id="job_item">

                                                <option value="">SELECT</option>

                                                <option value="all">All</option>

                                                <option value="1">Job 1</option>

                                                <option value="2">Job 2</option>

                                                <option value="3">Job 3</option>

                                                <option value="4">Job 4</option>

                                             </select>

                                             @if ($errors->has('job_item'))

                                                <span class="text-danger error">{{ $errors->first('job_item') }}</span>

                                             @endif

                                          </td>

                                          <!-- <td>

                                             <select class="form-select" name="job_code" id="job_code">

                                                <option value="">SELECT</option>

                                                <option value="all">All</option>

                                                <option value="1">PSV001</option>

                                                <option value="2">PSV002</option>

                                                <option value="3">PSV003</option>

                                                <option value="4">PSV004</option>

                                             </select>

                                             @if ($errors->has('job_code'))

                                                <span class="text-danger error">{{ $errors->first('job_code') }}</span>

                                             @endif

                                          </td> -->

                                       </tr>

                                    </tbody>

                                 </table>

                              </div>

                              <!-- <div class="col-4">

                                 <div class="form-group d-flex float-start">

                                    <div class="checkbox">

                                       <input type="checkbox" name="is_fuel" id="is_fuel">

                                       <label for="is_fuel">Fuel</label>

                                    </div>

                                 </div>

                                 <div class="form-group d-flex ps-3">

                                    <div class="checkbox">

                                       <input type="checkbox" name="is_assign_to_asset" id="is_assign_to_asset">

                                       <label for="is_assign_to_asset">Assign to asset</label>

                                    </div>

                                 </div>

                              </div> -->

                           </div>

                           <div class="row mb-1">

                              <div class="col-lg-6">

                                 <div class="form-group">

                                    <label for="claimed_value">Total Receipt Value (In $)<span class="danger">*</span></label>

                                    <input type="number" name="claimed_value" id="claimed_value" class="form-control" />

                                 </div>

                                 @if ($errors->has('claimed_value'))

                                    <span class="text-danger error">{{ $errors->first('claimed_value') }}</span>

                                 @endif

                              </div>

                              <div class="col-lg-6">

                                 <div class="form-group">

                                    <label for="value_ex_gst">Value Ex. Gst (In $)<span class="danger">*</span></label>

                                    <input type="number" name="value_ex_gst" id="value_ex_gst" class="form-control" />

                                 </div>

                                 @if ($errors->has('value_ex_gst'))

                                    <span class="text-danger error">{{ $errors->first('value_ex_gst') }}</span>

                                 @endif

                              </div>

                           </div>



                           <div class="row mb-1">

                              <!-- <div class="col-lg-6">

                                 <div class="form-group">

                                    <label for="submitted_by">Submitted By <span class="danger">*</span></label>

                                    <select name="submitted_by" id="submitted_by" class="form-select">

                                       <option value="">Select</option>

                                       <option value="{{ Auth::user()->id }}">{{ Auth::user()->name }}</option>

                                    </select>

                                    {{-- <input type="text" name="submitted_by" id="submitted_by" placeholder="TYPE" class="form-control" /> --}}

                                 </div>

                                 @if ($errors->has('submitted_by'))

                                    <span class="text-danger error">{{ $errors->first('submitted_by') }}</span>

                                 @endif

                              </div> -->

                              <div class="col-lg-6">

                                 <div class="form-group">

                                    <label for="assigned_to">Assigned to <span class="danger">*</span></label>

                                    {{-- <input type="text" name="assigned_to" id="assigned_to" placeholder="TYPE" class="form-control" /> --}}

                                    <select name="assigned_to" id="assigned_to" class="form-select">

                                       <option value="">Select</option>

                                        @if($managers)

                                          @foreach ($managers as $manager)

                                             <option value="{{ $manager->id }}">{{ $manager->name }}</option>

                                          @endforeach

                                        @endif

                                    </select>

                                 </div>

                                 @if ($errors->has('assigned_to'))

                                    <span class="text-danger error">{{ $errors->first('assigned_to') }}</span>

                                 @endif

                              </div>

                           </div>

                           <div class="row mb-1">

                              <div class="form-group text-center">

                                 <input type="submit" name="submit" id="submit" value="SUBMIT FOR APPROVAL" class="btn btn-primary" />

                              </div>

                           </div>

                        </div>

                     </div>

                  </form>

               </div>

            </div>

         </div>

      </div>

   </div>

</section>

@endsection
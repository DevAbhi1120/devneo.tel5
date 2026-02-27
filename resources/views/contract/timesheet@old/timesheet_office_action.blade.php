@extends('layouts.contract.master.master',['layout'=>'timesheet'])

@section('title', 'NEO Timesheet Upload Office')

@section('content')

<div class="content-header">

   <div class="d-flex align-items-center">

      <div class="me-auto">

         <h3 class="page-title">Timesheet Upload Office</h3>

      </div>

   </div>

</div>

<section class="content timesheet">

   <div class="row">

      <div class="col-xl-12 col-12">

         <div class="row align-items-start">

            <div class="col-12">

               <div class="box" id="data-ajax">

                  <form action="{{ route('contract.timesheet.office.save.data',[$id]) }}" name="save-office-form" id="save-office-form"  enctype="multipart/form-data" method="POST">

                     @csrf

                     <div class="box-body d-block px-0">

                        <div class="row office-filter">

                           <div class="col-lg-4">

                              <label for="employee_name">Employee Name</label>

                              <p class="info">{{ getUserName($timesheet->user_id) }}</p> 

                           </div>

                           <div class="col-lg-4">

                              <div class="form-group">

                                 <label for="week-commencing">Week Commencing</label>

                                 <input type="text" name="week_commencing_date" id="week_commencing_date" value="" data-action="{{ route('contract.timesheet.office.action.data',[$timesheet->id]) }}" class="form-control" placeholder="Select" />

                                 @if ($errors->has('week_commencing_date'))

                                    <span class="text-danger error">{{ $errors->first('week_commencing_date') }}</span>

                                 @endif

                              </div>

                           </div>

                           <div class="col-lg-4">

                              <div class="form-group">

                                 <label for="assigned_to">Assigned to <span class="danger">*</span></label>

                                 <select name="assigned_to" id="assigned_to" class="form-control select2"  data-placeholder="Select Manager" style="width: 100%;" tabindex="-1" aria-hidden="true">

                                       <option value="">Select</option>

                                       @if($administators)

                                          @foreach($administators as $administator)

                                             <option value="{{ $administator->id }}">{{ $administator->name }}</option>

                                          @endforeach

                                       @endif

                                 </select>

                                 <label id="assigned_to-error" class="error" for="assigned_to"></label>

                                 @if ($errors->has('assigned_to'))

                                    <span class="text-danger error">{{ $errors->first('assigned_to') }}</span>

                                 @endif

                              </div>

                           </div>

                        </div>
                        


                        <div id="ajax_respones"></div>

                     </div>

                  </form>

               </div>

            </div>

         </div>

      </div>

   </div>

</section>

@endsection

@section('flash')

@include('contract.flash_message.message')

@endsection
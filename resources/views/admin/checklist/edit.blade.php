@extends('layouts.admin.master.master',['layout'=>'checklist'])
@section('title', 'NEO - Edit Checklist')
@section('content')

<div class="content-header create client">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">Edit Checklist</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.checklist.index') }}"><i
                     class="fa fa-file-text"></i> Checklist List </a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Edit Checklist</li>
               </ol>
            </nav>
         </div>
      </div>
      <div class="float-end pb-2">
         <div class="form-group">
            <a class="btn btn-primary" href="{{route('admin.checklist.index')}}" alt="Back"> <i class="fa fa-arrow-left text-white"></i> Back</a>
         </div>      
      </div>
   </div>
</div>
<section class="content">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <!-- /.box-header -->
            <form class="form" name="client-add" method="post" action="{{ route('admin.checklist.update',[$checklist->id]) }}" enctype="multipart/form-data" autocomplete="off">
               @csrf
               <div class="box-body">
                  <div class="row">
                     <div class="col-12">
                        <div class="row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="client_name">First Name <span class="danger">*</span></label>
                                 <select name="user_id" id="user_id" class="form-select">
                                    <option value="">SELECT EMPLOYEE</option>
                                    @if($users)
                                       @foreach ($users as $user)
                                          <option value="{{ $user['id'] }}"  data-last_name="{{ $user->last_name }}" {{ $checklist->user_id == $user['id'] ? 'selected' : '' }}>{{ $user['first_name'] }}</option>
                                       @endforeach
                                    @endif
                                 </select>
                                 @if ($errors->has('user_id'))
                                 <span class="text-danger error">{{ $errors->first('user_id') }}</span>
                                 @endif
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="last_name">Last Name </label>
                                 <input type="text" class="form-control" name="last_name" id="last_name" readonly placeholder="Last Name" value="{{old('last_name')}}" autocomplete="no"/>
                                 @if ($errors->has('last_name'))
                                 <span class="text-danger error">{{ $errors->first('last_name') }}</span>
                                 @endif
                              </div>
                           </div>

                           <div class="col-md-4">
                        <div class="form-group">
                           <label for="emp_checklist_date" class="date-label">Date</label>
                           <input type="text" class="form-control flatpickr-input active emp_checklist_date" id="emp_checklist_date" name="emp_checklist_date" placeholder=" Date" value="{{ \Carbon\Carbon::parse($checklist->emp_date)->format('Y-m-d') }}" aria-invalid="false">
                        </div>
                     </div>

                        </div>
                     </div>
                  </div>
                  <div class="table-ui">
                     <div class="row">
                        <div class="col-md-12">
                           <table style="width: 100% !important;">
                              <th>
                              <td>Yes</td>
                              <td>No</td>
                              <td>N/A</td>
                              <td>Condition</td>
                              <td>Notes</td>
                              </th>
                              
                               <tbody>
                                 
                                 <tr class="readonly-radio">
                                    <td>Managers Notified?</td>

                                    <td><input type="radio"  name="manage_notify_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->manager_notified['option'] === 'yes' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="manage_notify_option" value="no" style="position: static;opacity: 1;" {{ $checklist->manager_notified['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="manage_notify_option" value="na" style="position: static;opacity: 1;" {{ $checklist->manager_notified['option'] === 'na' ? 'checked' : '' }}></td>
                                    <td>
                                       <select class="form-control readonly-select" name="manage_notify_condition">
                                          <option value="good" {{ $checklist->manager_notified['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->manager_notified['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->manager_notified['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="manage_notify_notes" value="{{$checklist->manager_notified['notes']}}" style="position: static;opacity: 1;"></td>
                                 </tr>

                                 <tr class="readonly-radio">
                                    <td>Car Returned?</td>

                                    <td><input type="radio"  name="car_rental_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->car_returned['option'] === 'yes' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="car_rental_option" value="no" style="position: static;opacity: 1;" {{ $checklist->car_returned['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="car_rental_option" value="na" style="position: static;opacity: 1;" {{ $checklist->car_returned['option'] === 'na' ? 'checked' : '' }}></td>
                                    <td>
                                       <select class="form-control readonly-select" name="car_rental_condition">
                                          <option value="good" {{ $checklist->car_returned['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->car_returned['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->car_returned['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="car_rental_notes" value="{{$checklist->car_returned['notes']}}" style="position: static;opacity: 1;"></td>
                                 </tr>
                               
                                 <tr class="readonly-radio">
                                    <td>Fuel Card Returned?</td>
                                    <td><input type="radio" name="fuel_card_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->fuel_card_returned['option'] === 'yes' ? 'checked' : '' }} ></td>
                                    <td><input type="radio" name="fuel_card_option" value="no" style="position: static;opacity: 1;" {{ $checklist->fuel_card_returned['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="fuel_card_option" value="na" style="position: static;opacity: 1;" {{ $checklist->fuel_card_returned['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="fuel_card_condition">
                                          <option value="good" {{ $checklist->fuel_card_returned['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->fuel_card_returned['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->fuel_card_returned['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="fuel_card_notes" value="{{$checklist->fuel_card_returned['notes']}}" style="position: static;opacity: 1;"></td>
                                 </tr>

                                 <tr class="readonly-radio">
                                    <td>Bunnings / Merchant Card Returned?</td>
                                    <td><input type="radio" name="merchant_card_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->merchant_card_returned['option'] === 'yes' ? 'checked' : '' }} ></td>
                                    <td><input type="radio" name="merchant_card_option" value="no" style="position: static;opacity: 1;" {{ $checklist->merchant_card_returned['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="merchant_card_option" value="na" style="position: static;opacity: 1;" {{ $checklist->merchant_card_returned['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="merchant_card_condition">
                                          <option value="good" {{ $checklist->merchant_card_returned['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->merchant_card_returned['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->merchant_card_returned['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="merchant_card_notes" value="{{$checklist->merchant_card_returned['notes']}}" style="position: static;opacity: 1;"></td>
                                 </tr>

                                 <tr class="readonly-radio">
                                    <td>Tools Returned?</td>
                                    <td><input type="radio" name="tools_returned_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->tools_returned['option'] === 'yes' ? 'checked' : '' }} ></td>
                                    <td><input type="radio" name="tools_returned_option" value="no" style="position: static;opacity: 1;" {{ $checklist->tools_returned['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="tools_returned_option" value="na" style="position: static;opacity: 1;" {{ $checklist->tools_returned['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="tools_returned_condition">
                                          <option value="good" {{ $checklist->tools_returned['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->tools_returned['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->tools_returned['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="tools_returned_notes" value="{{$checklist->tools_returned['notes']}}" style="position: static;opacity: 1;"></td>
                                 </tr>


                                 <tr class="readonly-radio">
                                    <td>Internet Modem / Dongle Returned?</td>
                                    <td><input type="radio" name="dongle_returned_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->doungle_returned['option'] === 'yes' ? 'checked' : '' }} ></td>
                                    <td><input type="radio" name="dongle_returned_option" value="no" style="position: static;opacity: 1;" {{ $checklist->doungle_returned['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="dongle_returned_option" value="na" style="position: static;opacity: 1;" {{ $checklist->doungle_returned['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="dongle_returned_condition">
                                          <option value="good" {{ $checklist->doungle_returned['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->doungle_returned['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->doungle_returned['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="dongle_returned_notes" value="{{$checklist->doungle_returned['notes']}}" style="position: static;opacity: 1;"></td>
                                 </tr>


                                  <tr class="readonly-radio">
                                    <td>Mobile Phone Returned?</td>
                                    <td><input type="radio" name="phone_returned_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->phone_returned['option'] === 'yes' ? 'checked' : '' }} ></td>
                                    <td><input type="radio" name="phone_returned_option" value="no" style="position: static;opacity: 1;" {{ $checklist->phone_returned['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="phone_returned_option" value="na" style="position: static;opacity: 1;" {{ $checklist->phone_returned['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="phone_returned_condition">
                                          <option value="good" {{ $checklist->phone_returned['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->phone_returned['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->phone_returned['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="phone_returned_notes" value="{{$checklist->phone_returned['notes']}}" style="position: static;opacity: 1;"></td>
                                 </tr>


                                 <tr class="readonly-radio">
                                    <td>Laptop Returned?</td>
                                    <td><input type="radio" name="laptop_returned_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->laptop_returned['option'] === 'yes' ? 'checked' : '' }} ></td>
                                    <td><input type="radio" name="laptop_returned_option" value="no" style="position: static;opacity: 1;" {{ $checklist->laptop_returned['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="laptop_returned_option" value="na" style="position: static;opacity: 1;" {{ $checklist->laptop_returned['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="laptop_returned_condition">
                                          <option value="good" {{ $checklist->laptop_returned['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->laptop_returned['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->laptop_returned['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="laptop_returned_notes" value="{{$checklist->laptop_returned['notes']}}" style="position: static;opacity: 1;"></td>
                                 </tr>


                                 <tr class="readonly-radio">
                                    <td>Tablet Returned?</td>
                                    <td><input type="radio" name="tablet_returned_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->tablet_returned['option'] === 'yes' ? 'checked' : '' }} ></td>
                                    <td><input type="radio" name="tablet_returned_option" value="no" style="position: static;opacity: 1;" {{ $checklist->tablet_returned['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="tablet_returned_option" value="na" style="position: static;opacity: 1;" {{ $checklist->tablet_returned['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="tablet_returned_condition">
                                          <option value="good" {{ $checklist->tablet_returned['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->tablet_returned['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->tablet_returned['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="tablet_returned_notes" value="{{$checklist->tablet_returned['notes']}}" style="position: static;opacity: 1;"></td>
                                 </tr>

                                 <tr class="readonly-radio">
                                    <td>Credit Card Returned?</td>
                                    <td><input type="radio" name="credit_card_returned_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->credit_card_returned['option'] === 'yes' ? 'checked' : '' }} ></td>
                                    <td><input type="radio" name="credit_card_returned_option" value="no" style="position: static;opacity: 1;" {{ $checklist->credit_card_returned['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="credit_card_returned_option" value="na" style="position: static;opacity: 1;" {{ $checklist->credit_card_returned['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="credit_card_returned_condition">
                                          <option value="good" {{ $checklist->credit_card_returned['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->credit_card_returned['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->credit_card_returned['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="credit_card_returned_notes" value="{{$checklist->credit_card_returned['notes']}}" style="position: static;opacity: 1;"></td>
                                 </tr>


                                 <tr class="readonly-radio">
                                    <td>Office Key Returned?</td>

                                    <td><input type="radio" name="office_key_returned_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->office_key_returned['option'] === 'yes' ? 'checked' : '' }} ></td>
                                    <td><input type="radio" name="office_key_returned_option" value="no" style="position: static;opacity: 1;" {{ $checklist->office_key_returned['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="office_key_returned_option" value="na" style="position: static;opacity: 1;" {{ $checklist->office_key_returned['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="office_key_returned_condition">
                                          <option value="good" {{ $checklist->office_key_returned['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->office_key_returned['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->office_key_returned['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="office_key_returned_notes" value="{{$checklist->office_key_returned['notes']}}" style="position: static;opacity: 1;"></td>
                                 </tr>

                                  <tr class="readonly-radio">
                                    <td>Payroll Notified?</td>
                                    <td><input type="radio" name="payroll_notify_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->payroll_notified['option'] === 'yes' ? 'checked' : '' }} ></td>
                                    <td><input type="radio" name="payroll_notify_option" value="no" style="position: static;opacity: 1;" {{ $checklist->payroll_notified['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="payroll_notify_option" value="na" style="position: static;opacity: 1;" {{ $checklist->payroll_notified['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="payroll_notify_condition">
                                          <option value="good" {{ $checklist->payroll_notified['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->payroll_notified['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->payroll_notified['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="payroll_notify_notes" value="{{$checklist->payroll_notified['notes']}}" style="position: static;opacity: 1;"></td>
                                 </tr>

                                 <tr class="readonly-radio">
                                    <td>Exit Interview / Survey Offered?</td>
                                    <td><input type="radio" name="survey_offered_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->survey_offered['option'] === 'yes' ? 'checked' : '' }} ></td>
                                    <td><input type="radio" name="survey_offered_option" value="no" style="position: static;opacity: 1;" {{ $checklist->survey_offered['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="survey_offered_option" value="na" style="position: static;opacity: 1;" {{ $checklist->survey_offered['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="survey_offered_condition">
                                          <option value="good" {{ $checklist->survey_offered['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->survey_offered['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->survey_offered['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="survey_offered_notes" value="{{$checklist->survey_offered['notes']}}" style="position: static;opacity: 1;"></td>
                                 </tr>



                                  <tr class="readonly-radio">
                                    <td>IT Notified to Archive Email?</td>
                                    <td><input type="radio" name="it_notified_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->it_notified['option'] === 'yes' ? 'checked' : '' }} ></td>
                                    <td><input type="radio" name="it_notified_option" value="no" style="position: static;opacity: 1;" {{ $checklist->it_notified['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="it_notified_option" value="na" style="position: static;opacity: 1;" {{ $checklist->it_notified['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="it_notified_condition">
                                          <option value="good" {{ $checklist->it_notified['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->it_notified['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->it_notified['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="it_notified_notes" value="{{$checklist->it_notified['notes']}}" style="position: static;opacity: 1;"></td>
                                 </tr>


                                 <tr class="readonly-radio">
                                    <td>Employee Terminated in App?</td>
                                    <td><input type="radio" name="emp_terminated_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->emp_terminated['option'] === 'yes' ? 'checked' : '' }}  ></td>
                                    <td><input type="radio" name="emp_terminated_option" value="no" style="position: static;opacity: 1;" {{ $checklist->emp_terminated['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="emp_terminated_option" value="na" style="position: static;opacity: 1;" {{ $checklist->emp_terminated['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="emp_terminated_condition">
                                          <option value="good" {{ $checklist->emp_terminated['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->emp_terminated['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->emp_terminated['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="emp_terminated_notes" value="{{$checklist->emp_terminated['notes']}}" style="position: static;opacity: 1;"></td>
                                 </tr>
                                
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-12">
                        <div class="form-group">
                           <label for="supporting_doc" class="mb-2">Upload any supporting documents: </label>
                           <input type="file" name="supporting_doc"  id="supporting_doc" class="form-control" value="" />
                           @if(isset($checklist->supporting_doc) && $checklist->supporting_doc)
                           <br>
                           <a class="btn btn-primary" href="{{ asset('storage/checklist/' . $checklist->supporting_doc) }}" target="_blank" download>Download File</a>
                           @endif
                           <label id="supporting_doc-error" class="error" for="supporting_doc"></label>
                        </div>
                        @if ($errors->has('supporting_doc'))
                        <span class="text-danger error">{{ $errors->first('supporting_doc') }}</span>
                        @endif
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label class="completed_by_first_name">Frist Name </label>
                           <input type="text" class="form-control" name="completed_by_first_name" id="completed_by_first_name" placeholder="First Name" value="{{ $checklist->completed_by_first_name }}" autocomplete="no"/>
                           @if ($errors->has('completed_by_first_name'))
                           <span class="text-danger error">{{ $errors->first('completed_by_first_name') }}</span>
                           @endif
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label class="completed_by_last_name">Last Name </label>
                           <input type="text" class="form-control" name="completed_by_last_name" id="completed_by_last_name" placeholder="Last Name" value="{{ $checklist->completed_by_last_name }}" autocomplete="no"/>
                           @if ($errors->has('completed_by_last_name'))
                           <span class="text-danger error">{{ $errors->first('completed_by_last_name') }}</span>
                           @endif
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="completed_by_signature" class="mb-2">Signature: </label>
                           <input type="file" name="completed_by_signature"  id="completed_by_signature" class="form-control" value="" /><br/>
                           <img src="{{ asset('storage/checklist/' . $checklist->completed_by_signature) }}" height="150">
                           <label id="completed_by_signature-error" class="error" for="completed_by_signature"></label>
                        </div>
                        @if ($errors->has('completed_by_signature'))
                        <span class="text-danger error">{{ $errors->first('completed_by_signature') }}</span>
                        @endif
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="completed_by_date" class="form-label">Date</label>
                           <input type="text" class=" form-control flatpickr-input active completed_by_date" id="completed_by_date" name="completed_by_date" placeholder=" Date" value="{{ \Carbon\Carbon::parse($checklist->completed_by_date)->format('Y-m-d') }}" readonly="readonly" aria-invalid="false">
                        </div>
                     </div>
                  </div>
               </div>
         </div>
      </div>
      <!-- /.box-body -->
      <div class="box-footer">
      <button type="submit" class="btn btn-primary"> Update
      </button>
      </div>
      </form>
   </div>
   <!-- /.box -->
   </div>
   </div>
   <!-- /.row -->
</section>
@endsection
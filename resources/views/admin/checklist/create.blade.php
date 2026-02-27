@extends('layouts.admin.master.master',['layout'=>'checklist'])
@section('title', 'NEO - Add Checklist')
@section('content')
<div class="content-header create client">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">Add Checklist</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.checklist.index') }}"><i
                     class="fa fa-file-text"></i> Checklist List </a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Add Checklist</li>
               </ol>
            </nav>
         </div>
      </div>
      <div class="float-end">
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
            <form class="form" name="client-add" method="post" action="{{ route('admin.checklist.store') }}" enctype="multipart/form-data" autocomplete="off">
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
                                          <option value="{{ $user['id'] }}"  data-last_name="{{ $user->last_name }}">{{ $user['first_name'] }}</option>
                                       @endforeach
                                    @endif
                                 </select>
                                 @if($errors->has('user_id'))
                                    <span class="text-danger error">{{ $errors->first('user_id') }}</span>
                                 @endif
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="last_name">Last Name <span class="danger">*</span></label>
                                 <input type="text" class="form-control" name="last_name" id="last_name" readonly placeholder="Last Name" value="{{old('last_name')}}" autocomplete="no"/>
                                 @if ($errors->has('last_name'))
                                 <span class="text-danger error">{{ $errors->first('last_name') }}</span>
                                 @endif
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="emp_checklist_date" class="date-label">Date</label>
                                 <input type="text" class="form-control flatpickr-input active emp_checklist_date" id="emp_checklist_date" name="emp_checklist_date" placeholder=" Date" value="" readonly="readonly" aria-invalid="false">
                              </div>
                           </div>
                        </div>
                     </div>
                     <!--  <div class="col-3 client_logo">
                        <div class="form-group">
                           <label for="client_logo" class="mb-2">Upload any supporting documents: <span class="danger">*</span></label>
                           <input type="file" name="client_logo"  id="client_logo" class="form-control" value="" />
                           <label id="client_logo-error" class="error" for="client_logo"></label>
                        </div>
                        @if ($errors->has('client_logo'))
                        <span class="text-danger error">{{ $errors->first('client_logo') }}</span>
                        @endif
                        </div> -->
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
                                 <tr>
                                    <td>Managers Notified?</td>
                                    <td><input type="radio"  name="manage_notify_option" value="yes" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="manage_notify_option" value="no" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="manage_notify_option" value="na" style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control" name="manage_notify_condition">
                                          <option value="good">Good</option>
                                          <option value="satisfactory">Satisfactory</option>
                                          <option value="poor">Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="manage_notify_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr>
                                    <td>Car Returned?</td>
                                    <td><input type="radio" name="car_rental_option" value="yes" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="car_rental_option" value="no" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="car_rental_option" value="na" style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control" name="car_rental_condition">
                                          <option value="good">Good</option>
                                          <option value="satisfactory">Satisfactory</option>
                                          <option value="poor">Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="car_rental_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr>
                                    <td>Fuel Card Returned?</td>
                                    <td><input type="radio" name="fuel_card_option" value="yes" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="fuel_card_option" value="no" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="fuel_card_option" value="na" style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control" name="fuel_card_condition">
                                          <option value="good">Good</option>
                                          <option value="satisfactory">Satisfactory</option>
                                          <option value="poor">Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="fuel_card_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr>
                                    <td>Bunnings / Merchant Card Returned?</td>
                                    <td><input type="radio" name="merchant_card_option" value="yes" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="merchant_card_option" value="no" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="merchant_card_option" value="na" style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control" name="merchant_card_condition">
                                          <option value="good">Good</option>
                                          <option value="satisfactory">Satisfactory</option>
                                          <option value="poor">Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="merchant_card_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr>
                                    <td>Tools Returned?</td>
                                    <td><input type="radio" name="tools_returned_option" value="yes" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="tools_returned_option" value="no" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="tools_returned_option" value="na" style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control" name="tools_returned_condition">
                                          <option value="good">Good</option>
                                          <option value="satisfactory">Satisfactory</option>
                                          <option value="poor">Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="tools_returned_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr>
                                    <td>Internet Modem / Dongle Returned?</td>
                                    <td><input type="radio" name="dongle_returned_option" value="yes" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="dongle_returned_option" value="no" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="dongle_returned_option" value="na" style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control" name="dongle_returned_condition">
                                          <option value="good">Good</option>
                                          <option value="satisfactory">Satisfactory</option>
                                          <option value="poor">Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="dongle_returned_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr>
                                    <td>Mobile Phone Returned?</td>
                                    <td><input type="radio" name="phone_returned_option" value="yes" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="phone_returned_option" value="no" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="phone_returned_option" value="na" style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control" name="phone_returned_condition">
                                          <option value="good">Good</option>
                                          <option value="satisfactory">Satisfactory</option>
                                          <option value="poor">Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="phone_returned_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr>
                                    <td>Laptop Returned?</td>
                                    <td><input type="radio" name="laptop_returned_option" value="yes" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="laptop_returned_option" value="no" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="laptop_returned_option" value="na" style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control" name="laptop_returned_condition">
                                          <option value="good">Good</option>
                                          <option value="satisfactory">Satisfactory</option>
                                          <option value="poor">Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="laptop_returned_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr>
                                    <td>Tablet Returned?</td>
                                    <td><input type="radio" name="tablet_returned_option" value="yes" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="tablet_returned_option" value="no" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="tablet_returned_option" value="na" style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control" name="tablet_returned_condition">
                                          <option value="good">Good</option>
                                          <option value="satisfactory">Satisfactory</option>
                                          <option value="poor">Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="tablet_returned_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr>
                                    <td>Credit Card Returned?</td>
                                    <td><input type="radio" name="credit_card_returned_option" value="yes" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="credit_card_returned_option" value="no" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="credit_card_returned_option" value="na" style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control" name="credit_card_returned_condition">
                                          <option value="good">Good</option>
                                          <option value="satisfactory">Satisfactory</option>
                                          <option value="poor">Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="credit_card_returned_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr>
                                    <td>Office Key Returned?</td>
                                    <td><input type="radio" name="office_key_returned_option" value="yes" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="office_key_returned_option" value="no" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="office_key_returned_option" value="na" style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control" name="office_key_returned_condition">
                                          <option value="good">Good</option>
                                          <option value="satisfactory">Satisfactory</option>
                                          <option value="poor">Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="office_key_returned_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr>
                                    <td>Payroll Notified?</td>
                                    <td><input type="radio" name="payroll_notify_option" value="yes" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="payroll_notify_option" value="no" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="payroll_notify_option" value="na" style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control" name="payroll_notify_condition">
                                          <option value="good">Good</option>
                                          <option value="satisfactory">Satisfactory</option>
                                          <option value="poor">Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="payroll_notify_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr>
                                    <td>Exit Interview / Survey Offered?</td>
                                    <td><input type="radio" name="survey_offered_option" value="yes" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="survey_offered_option" value="no" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="survey_offered_option" value="na" style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control" name="survey_offered_condition">
                                          <option value="good">Good</option>
                                          <option value="satisfactory">Satisfactory</option>
                                          <option value="poor">Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="survey_offered_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr>
                                    <td>IT Notified to Archive Email?</td>
                                    <td><input type="radio" name="it_notified_option" value="yes" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="it_notified_option" value="no" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="it_notified_option" value="na" style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control" name="it_notified_condition">
                                          <option value="good">Good</option>
                                          <option value="satisfactory">Satisfactory</option>
                                          <option value="poor">Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="it_notified_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr>
                                    <td>Employee Terminated in App?</td>
                                    <td><input type="radio" name="emp_terminated_option" value="yes" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="emp_terminated_option" value="no" style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="emp_terminated_option" value="na" style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control" name="emp_terminated_condition">
                                          <option value="good">Good</option>
                                          <option value="satisfactory">Satisfactory</option>
                                          <option value="poor">Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" name="emp_terminated_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-12">
                        <div class="form-group">
                           <label for="supporting_doc" class="mb-2">Upload any supporting documents:</label>
                           <input type="file" name="supporting_doc"  id="supporting_doc" class="form-control" value="" />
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
                           <label class="completed_by_first_name">Frist Name</label>
                           <input type="text" class="form-control" name="completed_by_first_name" id="completed_by_first_name" placeholder="First Name" value="{{old('completed_by_first_name')}}" autocomplete="no"/>
                           @if ($errors->has('completed_by_first_name'))
                           <span class="text-danger error">{{ $errors->first('completed_by_first_name') }}</span>
                           @endif
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label class="completed_by_last_name">Last Name</label>
                           <input type="text" class="form-control" name="completed_by_last_name" id="completed_by_last_name" placeholder="Last Name" value="{{old('completed_by_last_name')}}" autocomplete="no"/>
                           @if ($errors->has('completed_by_last_name'))
                           <span class="text-danger error">{{ $errors->first('completed_by_last_name') }}</span>
                           @endif
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="completed_by_signature" class="mb-2">Signature:</label>
                           <input type="file" name="completed_by_signature"  id="completed_by_signature" class="form-control" value="" />
                           <label id="completed_by_signature-error" class="error" for="completed_by_signature"></label>
                        </div>
                        @if ($errors->has('completed_by_signature'))
                           <span class="text-danger error">{{ $errors->first('completed_by_signature') }}</span>
                        @endif
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="completed_by_date" class="form-label">Date</label>
                           <input type="text" class="form-control flatpickr-input active completed_by_date" id="completed_by_date" name="completed_by_date" placeholder=" Date" value="" readonly="readonly" aria-invalid="false">
                        </div>
                     </div>
                  </div>
               </div>
         </div>
      </div>
      <div class="box-footer">
         <button type="submit" class="btn btn-primary"> Submit </button>
      </div>
      </form>
   </div>
   </div>
   </div>
</section>
@endsection
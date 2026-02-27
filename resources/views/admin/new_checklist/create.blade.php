@extends('layouts.admin.master.master',['layout'=>'new-checklist'])
@section('title', 'NEO - Add New Checklist')
@section('content')
<div class="content-header create client">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">Add Checklist</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.asset.checklist.index') }}"><i
                     class="fa fa-file-text"></i> Checklist List </a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Add Checklist</li>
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
            <form class="form" name="client-add" method="post" action="{{ route('admin.asset.checklist.store') }}" enctype="multipart/form-data" autocomplete="off">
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
                                    <option value="{{ $user['id'] }}" data-first_name ="{{ $user->first_name }}"  data-last_name="{{ $user->last_name }}">{{ $user['first_name'] }}</option>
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
                  </div>
                  <div class="table-ui">
                  <div class="row">
                     <div class="col-md-7">
                        <table>
                           <th>
                           <td>Yes</td>
                           <td>No</td>
                           <td>N/A</td>
                           <td>Condition</td>
                           <td>Asset No.</td>
                           <td>Notes</td>
                           </th>
                           <tbody>
                              <tr class="">
                                 <td>Company Car</td>
                                 <td><input type="radio"  name="company_car_option" value="yes" style="position: static;opacity: 1;" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="company_car_option" value="no" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="company_car_option" value="na" style="position: static;opacity: 1;" ></td>
                                 <td>
                                    <select class="form-control" name="company_car_condition">
                                       <option value="good">Good</option>
                                       <option value="satisfactory">Satisfactory</option>
                                       <option value="poor">Poor</option>
                                    </select>
                                 </td>
                                 <td><input type="text" class="form-control" value="" name="company_car_asset" style="position: static;opacity: 1;"></td>
                                 <td><input type="text" class="form-control" value="" name="company_car_notes" style="position: static;opacity: 1;"></td>
                              </tr>
                              <tr class="">
                                 <td>Fuel Card </td>
                                 <td><input type="radio" name="fuel_card_option" value="yes" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="fuel_card_option" value="no" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="fuel_card_option" value="na" style="position: static;opacity: 1;"></td>
                                 <td>
                                    <select class="form-control" name="fuel_card_condition">
                                       <option value="good">Good</option>
                                       <option value="satisfactory">Satisfactory</option>
                                       <option value="poor">Poor</option>
                                    </select>
                                 </td>
                                 <td><input type="text" class="form-control" value="" name="fuel_card_asset" style="position: static;opacity: 1;"></td>
                                 <td><input type="text" class="form-control" value="" name="fuel_card_notes" style="position: static;opacity: 1;"></td>
                              </tr>
                              <tr class="">
                                 <td>Bunnings / Merchant Card</td>
                                 <td><input type="radio" name="merchant_card_option" value="yes" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="merchant_card_option" value="no" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="merchant_card_option" value="na" style="position: static;opacity: 1;"></td>
                                 <td>
                                    <select class="form-control" name="merchant_card_condition">
                                       <option value="good">Good</option>
                                       <option value="satisfactory">Satisfactory</option>
                                       <option value="poor">Poor</option>
                                    </select>
                                 </td>
                                 <td><input type="text" class="form-control" value="" name="merchant_card_asset" style="position: static;opacity: 1;"></td>
                                 <td><input type="text" class="form-control" value="" name="merchant_card_notes" style="position: static;opacity: 1;"></td>
                              </tr>
                              <tr class="">
                                 <td>Tools</td>
                                 <td><input type="radio" name="tools_option" value="yes" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="tools_option" value="no" style="position: static;opacity: 1;" ></td>
                                 <td><input type="radio" name="tools_option" value="na" style="position: static;opacity: 1;"></td>
                                 <td>
                                    <select class="form-control" name="tools_condition">
                                       <option value="good">Good</option>
                                       <option value="satisfactory">Satisfactory</option>
                                       <option value="poor">Poor</option>
                                    </select>
                                 </td>
                                 <td><input type="text" class="form-control" value="" name="tools_asset" style="position: static;opacity: 1;"></td>
                                 <td><input type="text" class="form-control" value="" name="tools_notes" style="position: static;opacity: 1;"></td>
                              </tr>
                              <tr class="">
                                 <td>Internet Modem / Dongle </td>
                                 <td><input type="radio" name="dongle_option" value="yes" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="dongle_option" value="no" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="dongle_option" value="na" style="position: static;opacity: 1;"></td>
                                 <td>
                                    <select class="form-control" name="dongle_condition">
                                       <option value="good">Good</option>
                                       <option value="satisfactory">Satisfactory</option>
                                       <option value="poor">Poor</option>
                                    </select>
                                 </td>
                                 <td><input type="text" class="form-control" value="" name="dongle_asset" style="position: static;opacity: 1;"></td>
                                 <td><input type="text" class="form-control" value="" name="dongle_notes" style="position: static;opacity: 1;"></td>
                              </tr>
                              <tr class="">
                                 <td>Mobile Phone</td>
                                 <td><input type="radio" name="mobile_phone_option" value="yes" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="mobile_phone_option" value="no" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="mobile_phone_option" value="na" style="position: static;opacity: 1;"></td>
                                 <td>
                                    <select class="form-control" name="mobile_phone_condition">
                                       <option value="good">Good</option>
                                       <option value="satisfactory">Satisfactory</option>
                                       <option value="poor">Poor</option>
                                    </select>
                                 </td>
                                 <td><input type="text" class="form-control" value="" name="mobile_phone_asset" style="position: static;opacity: 1;"></td>
                                 <td><input type="text" class="form-control" value="" name="mobile_phone_notes" style="position: static;opacity: 1;"></td>
                              </tr>
                              <tr class="">
                                 <td>Laptop</td>
                                 <td><input type="radio" name="laptop_option" value="yes" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="laptop_option" value="no" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="laptop_option" value="na" style="position: static;opacity: 1;"></td>
                                 <td>
                                    <select class="form-control" name="laptop_condition">
                                       <option value="good">Good</option>
                                       <option value="satisfactory">Satisfactory</option>
                                       <option value="poor">Poor</option>
                                    </select>
                                 </td>
                                 <td><input type="text" class="form-control" value=""  name="laptop_asset" style="position: static;opacity: 1;"></td>
                                 <td><input type="text" class="form-control" value="" name="laptop_notes" style="position: static;opacity: 1;"></td>
                              </tr>
                              <tr class="">
                                 <td>Tablet</td>
                                 <td><input type="radio" name="tablet_option" value="yes" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="tablet_option" value="no" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="tablet_option" value="na" style="position: static;opacity: 1;"></td>
                                 <td>
                                    <select class="form-control" name="tablet_condition">
                                       <option value="good">Good</option>
                                       <option value="satisfactory">Satisfactory</option>
                                       <option value="poor">Poor</option>
                                    </select>
                                 </td>
                                 <td><input type="text" class="form-control" value="" name="tablet_asset" style="position: static;opacity: 1;"></td>
                                 <td><input type="text" class="form-control" value="" name="tablet_notes" style="position: static;opacity: 1;"></td>
                              </tr>
                              <tr class="">
                                 <td>Credit Card</td>
                                 <td><input type="radio" name="credit_card_option" value="yes" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="credit_card_option" value="no" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="credit_card_option" value="na" style="position: static;opacity: 1;"></td>
                                 <td>
                                    <select class="form-control" name="credit_card_condition">
                                       <option value="good">Good</option>
                                       <option value="satisfactory">Satisfactory</option>
                                       <option value="poor">Poor</option>
                                    </select>
                                 </td>
                                 <td><input type="text" class="form-control" value="" name="credit_card_asset" style="position: static;opacity: 1;"></td>
                                 <td><input type="text" class="form-control" value="" name="credit_card_notes" style="position: static;opacity: 1;"></td>
                              </tr>
                              <tr class="">
                                 <td>Office Key</td>
                                 <td><input type="radio" name="office_key_option" value="yes" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="office_key_option" value="no" style="position: static;opacity: 1;"></td>
                                 <td><input type="radio" name="office_key_option" value="na" style="position: static;opacity: 1;"></td>
                                 <td>
                                    <select class="form-control" name="office_key_condition">
                                       <option value="good">Good</option>
                                       <option value="satisfactory">Satisfactory</option>
                                       <option value="poor">Poor</option>
                                    </select>
                                 </td>
                                 <td><input type="text" class="form-control" value="" name="office_key_asset" style="position: static;opacity: 1;"></td>
                                 <td><input type="text" class="form-control" value="" name="office_key_notes" style="position: static;opacity: 1;"></td>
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

                  <p>I <input type="text" class="emp_fname" readonly>  <input type="text" class="emp_lname" readonly> understand that having been issued with the above work items that it is my responsibility to protect them against theft and damage and will ensure they are used in conformance with any associated company policies. I also understand that the items are for work purposes only and should not be used for private applications unless approval has been granted from the General Manager.</p>


                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="employee_signature" class="mb-2">Signature of Employee:</label>
                           <input type="file" name="employee_signature"  id="employee_signature" class="form-control" value="" />
                           <label id="employee_signature-error" class="error" for="employee_signature"></label>
                        </div>
                        @if ($errors->has('employee_signature'))
                        <span class="text-danger error">{{ $errors->first('employee_signature') }}</span>
                        @endif
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="employee_date" class="form-label">Date</label>
                           <input type="text" class="form-control flatpickr-input active employee_date" id="employee_date" name="employee_date" placeholder=" Date" value="" readonly="readonly" aria-invalid="false">
                        </div>
                     </div>
                  </div>
               </div>
         </div>
      </div>
      <!-- /.box-body -->
      <div class="box-footer">
      <button type="submit" class="btn btn-primary">
      <i class="ti-save-alt"></i> Submit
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
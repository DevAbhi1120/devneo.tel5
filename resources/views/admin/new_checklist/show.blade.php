@extends('layouts.admin.master.master',['layout'=>'new-checklist'])
@section('title', 'NEO - View Checklist')
@section('content')

<div class="content-header create client">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">View Checklist</h3>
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
            <form class="form" name="client-add" method="post" action="{{ route('admin.checklist.store') }}" enctype="multipart/form-data" autocomplete="off">
               @csrf
               <div class="box-body">
                  <div class="row">
                     <div class="col-12">
                        <div class="row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="first_name">First Name <span class="danger">*</span></label>
                                 <input type="text" readonly class="form-control" name="first_name" id="first_name" readonly placeholder="First Name" value="{{ $checklist->user->first_name }}" autocomplete="no"/>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="last_name">Last Name <span class="danger">*</span></label>
                                 <input type="text" readonly class="form-control" name="last_name" id="edit_last_name" readonly placeholder="Last Name" value="{{ $checklist->last_name }}" autocomplete="no"/>
                              </div>
                           </div>
                           <div class="col-md-4">
                        <div class="form-group">
                           <label for="emp_checklist_date" class="date-label">Date<span class="danger">*</span></label>
                           <input type="text" readonly class="form-control flatpickr-input active emp_checklist_dat" id="emp_checklist_date" name="emp_checklist_date"placeholder="dd-mm-yy" value="{{ \Carbon\Carbon::parse($checklist->emp_date)->format('Y-m-d') }}" readonly aria-invalid="false">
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
                                 <tr class="readonly-radio">
                                    <td>Company Car</td>
                                    <td><input type="radio"  name="company_car_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->company_car['option'] === 'yes' ? 'checked' : '' }} style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="company_car_option" value="no" {{ $checklist->company_car['option'] === 'no' ? 'checked' : '' }} style="position: static;opacity: 1;"></td>
                                    <td><input type="radio" name="company_car_option" value="na" {{ $checklist->company_car['option'] === 'na' ? 'checked' : '' }} style="position: static;opacity: 1;" ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="company_car_condition">
                                          <option value="good" {{ $checklist->company_car['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->company_car['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->company_car['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->company_car['asset']}}" name="company_car_asset" style="position: static;opacity: 1;"></td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->company_car['notes']}}" name="company_car_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr class="readonly-radio">
                                    <td>Fuel Card </td>
                                    <td><input type="radio" name="fuel_card_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->fuel_card['option'] === 'yes' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="fuel_card_option" value="no" style="position: static;opacity: 1;" {{ $checklist->fuel_card['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="fuel_card_option" value="na" style="position: static;opacity: 1;" {{ $checklist->fuel_card['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="fuel_card_condition">
                                          <option value="good" {{ $checklist->fuel_card['condition'] === 'good' ? 'selected' : '' }} >Good</option>
                                          <option value="satisfactory" {{ $checklist->fuel_card['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->fuel_card['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->fuel_card['asset']}}" name="fuel_card_asset" style="position: static;opacity: 1;"></td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->fuel_card['notes']}}" name="fuel_card_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr class="readonly-radio">
                                    <td>Bunnings / Merchant Card</td>
                                    <td><input type="radio" name="merchant_card_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->merchant_card['option'] === 'yes' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="merchant_card_option" value="no" style="position: static;opacity: 1;" {{ $checklist->merchant_card['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="merchant_card_option" value="na" style="position: static;opacity: 1;" {{ $checklist->merchant_card['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="merchant_card_condition">
                                          <option value="good" {{ $checklist->merchant_card['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->merchant_card['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->merchant_card['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->merchant_card['asset']}}" name="merchant_card_asset" style="position: static;opacity: 1;"></td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->merchant_card['notes']}}" name="merchant_card_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr class="readonly-radio">
                                    <td>Tools</td>
                                    <td><input type="radio" name="tools_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->tools['option'] === 'yes' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="tools_option" value="no" style="position: static;opacity: 1;" {{ $checklist->tools['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="tools_option" value="na" style="position: static;opacity: 1;" {{ $checklist->tools['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="tools_condition">
                                          <option value="good" {{ $checklist->tools['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->tools['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->tools['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->tools['asset']}}" name="tools_asset" style="position: static;opacity: 1;"></td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->tools['notes']}}" name="tools_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr class="readonly-radio">
                                    <td>Internet Modem / Dongle </td>
                                    <td><input type="radio" name="dongle_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->dongle['option'] === 'yes' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="dongle_option" value="no" style="position: static;opacity: 1;" {{ $checklist->dongle['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="dongle_option" value="na" style="position: static;opacity: 1;" {{ $checklist->dongle['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="dongle_condition">
                                          <option value="good"  {{ $checklist->dongle['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory"  {{ $checklist->dongle['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor"  {{ $checklist->dongle['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->dongle['asset']}}" name="dongle_asset" style="position: static;opacity: 1;"></td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->dongle['notes']}}" name="dongle_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr class="readonly-radio">
                                    <td>Mobile Phone</td>
                                    <td><input type="radio" name="mobile_phone_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->mobile_phone['option'] === 'yes' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="mobile_phone_option" value="no" style="position: static;opacity: 1;" {{ $checklist->mobile_phone['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="mobile_phone_option" value="na" style="position: static;opacity: 1;" {{ $checklist->mobile_phone['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="mobile_phone_condition">
                                          <option value="good" {{ $checklist->mobile_phone['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->mobile_phone['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->mobile_phone['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->mobile_phone['asset']}}" name="mobile_phone_asset" style="position: static;opacity: 1;"></td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->mobile_phone['notes']}}" name="mobile_phone_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr class="readonly-radio">
                                    <td>Laptop</td>
                                    <td><input type="radio" name="laptop_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->laptop['option'] === 'yes' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="laptop_option" value="no" style="position: static;opacity: 1;" {{ $checklist->laptop['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="laptop_option" value="na" style="position: static;opacity: 1;" {{ $checklist->laptop['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="laptop_condition">
                                          <option value="good" {{ $checklist->laptop['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->laptop['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->laptop['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->laptop['asset']}}"  name="laptop_asset" style="position: static;opacity: 1;"></td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->laptop['notes']}}" name="laptop_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr class="readonly-radio">
                                    <td>Tablet</td>
                                    <td><input type="radio" name="tablet_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->tablet['option'] === 'yes' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="tablet_option" value="no" style="position: static;opacity: 1;" {{ $checklist->tablet['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="tablet_option" value="na" style="position: static;opacity: 1;" {{ $checklist->tablet['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="tablet_condition">
                                          <option value="good" {{ $checklist->credit_card['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->credit_card['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->credit_card['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->tablet['asset']}}" name="tablet_asset" style="position: static;opacity: 1;"></td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->tablet['notes']}}" name="tablet_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr class="readonly-radio">
                                    <td>Credit Card</td>
                                    <td><input type="radio" name="credit_card_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->credit_card['option'] === 'yes' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="credit_card_option" value="no" style="position: static;opacity: 1;" {{ $checklist->credit_card['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="credit_card_option" value="na" style="position: static;opacity: 1;" {{ $checklist->credit_card['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="credit_card_condition">
                                          <option value="good" {{ $checklist->credit_card['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->credit_card['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->credit_card['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->credit_card['asset']}}" name="credit_card_asset" style="position: static;opacity: 1;"></td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->credit_card['notes']}}" name="credit_card_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                                 <tr class="readonly-radio">
                                    <td>Office Key</td>
                                    <td><input type="radio" name="office_key_option" value="yes" style="position: static;opacity: 1;" {{ $checklist->office_key['option'] === 'yes' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="office_key_option" value="no" style="position: static;opacity: 1;" {{ $checklist->office_key['option'] === 'no' ? 'checked' : '' }}></td>
                                    <td><input type="radio" name="office_key_option" value="na" style="position: static;opacity: 1;" {{ $checklist->office_key['option'] === 'na' ? 'checked' : '' }} ></td>
                                    <td>
                                       <select class="form-control readonly-select" name="office_key_condition">
                                          <option value="good" {{ $checklist->office_key['condition'] === 'good' ? 'selected' : '' }}>Good</option>
                                          <option value="satisfactory" {{ $checklist->office_key['condition'] === 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                          <option value="poor" {{ $checklist->office_key['condition'] === 'poor' ? 'selected' : '' }}>Poor</option>
                                       </select>
                                    </td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->office_key['asset']}}" name="office_key_asset" style="position: static;opacity: 1;"></td>
                                    <td><input type="text" class="form-control" readonly value="{{$checklist->office_key['notes']}}" name="office_key_notes" style="position: static;opacity: 1;"></td>
                                 </tr>
                        
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-12">
                        <div class="form-group">
                           <label for="supporting_doc" class="mb-2">Upload any supporting documents: <span class="danger">*</span></label><br/>
                            <a class="btn btn-primary" href="{{ asset('storage/checklist/' . $checklist->supporting_doc) }}" target="_blank" download>Download File</a>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label class="completed_by_first_name">Frist Name <span class="danger">*</span></label>
                           <input type="text" readonly class="form-control" name="completed_by_first_name" id="completed_by_first_name" placeholder="First Name" value="{{ $checklist->completed_by_first_name }}" autocomplete="no" readonly />
                           @if ($errors->has('completed_by_first_name'))
                           <span class="text-danger error">{{ $errors->first('completed_by_first_name') }}</span>
                           @endif
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label class="completed_by_last_name">Last Name <span class="danger">*</span></label>
                           <input type="text" readonly class="form-control" name="completed_by_last_name" id="completed_by_last_name" placeholder="Last Name" value="{{ $checklist->completed_by_last_name }}" autocomplete="no" readonly />
                           @if ($errors->has('completed_by_last_name'))
                           <span class="text-danger error">{{ $errors->first('completed_by_last_name') }}</span>
                           @endif
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="completed_by_signature" class="mb-2">Signature: <span class="danger">*</span></label><br/>
                              <img src="{{ asset('storage/checklist/' . $checklist->completed_by_signature) }}" height="150">
                           
                        </div>
                        
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="completed_by_date" class="form-label">Date<span class="danger">*</span></label>
                           <input type="text" readonly class="form-control flatpickr-input active completed_by_dat" id="completed_by_date" name="completed_by_date" placeholder="dd-mm-yy" value="{{ \Carbon\Carbon::parse($checklist->completed_by_date)->format('Y-m-d') }}" readonly aria-invalid="false">
                        </div>
                     </div>
                  </div>

                  <p>I <input type="text" value="{{ $checklist->user->first_name }}" readonly>  <input type="text" value="{{ $checklist->user->last_name }}" readonly> understand that having been issued with the above work items that it is my responsibility to protect them against theft and damage and will ensure they are used in conformance with any associated company policies. I also understand that the items are for work purposes only and should not be used for private applications unless approval has been granted from the General Manager.</p>


                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="employee_signature" class="mb-2">Signature of Employee:</label><br>
                            <img src="{{ asset('storage/checklist/' . $checklist->employee_signature) }}" height="150">
                        </div>
                        @if ($errors->has('employee_signature'))
                        <span class="text-danger error">{{ $errors->first('employee_signature') }}</span>
                        @endif
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="employee_date" class="form-label">Date</label>
                           <input type="text" class="form-control flatpickr-input active" id="employee_date" name="employee_date" placeholder=" Date" value="{{ \Carbon\Carbon::parse($checklist->employee_date)->format('Y-m-d') }}" readonly aria-invalid="false">
                        </div>
                     </div>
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
@extends('layouts.account.master.master',['layout'=>'profile'])

@section('title', 'NEO My Contract')

@section('content')

<div class="content-header create profile">

  <div class="d-block">

    <div class="float-start pb-2">

      <h3 class="page-title">My Contract</h3>

    </div>

  </div>

</div>

<section class="content">

  <div class="row">

    <div class="col-xl-12 col-12">

      <div class="row align-items-start">

        <div class="col-12">

          <div class="box">

            <div class="box-body">

              {{-- <form name="my-contract" id="my-contract" method="post" action ="{{ route('account.update.my.contract',[$user->id]) }}" enctype="multipart/form-data">

                @csrf --}}

                  <div class="row">

                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="employment_name" class="form-label">Employment Type<span class="danger">*</span></label>
                        <select class="form-control" id="employment" disabled name="employment" >
                            <option value="">Please Select Type</option>
                            <option value="1" {{ ($user->contract->employment_name == 1) ? 'selected' : '' }}>Salary</option>
                            <option value="2" {{ ($user->contract->employment_name == 2) ? 'selected' : '' }}>Full Time</option>
                            <option value="3" {{ ($user->contract->employment_name == 3) ? 'selected' : '' }}>Part Time</option>
                            <option value="4" {{ ($user->contract->employment_name == 4) ? 'selected' : '' }}>Casual</option>
                            <option value="5" {{ ($user->contract->employment_name == 5) ? 'selected' : '' }}>Labour Hire</option>
                        </select>                     
                      </div>
                      @if ($errors->has('employment'))
                          <span class="text-danger error">{{ $errors->first('employment') }}</span>
                      @endif
                    </div>

                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="salary_rate" class="form-label">Salary / HRLY Rate (In $) <span class="danger">*</span></label>
                        <input type="number" class="form-control" id="salary_rate" disabled name="salary_rate" value="{{ (!empty($user) && !empty($user->contract)) ?  $user->contract->salary_rate: '' }}" />
                      </div>
                      @if ($errors->has('salary_rate'))
                          <span class="text-danger error">{{ $errors->first('salary_rate') }}</span>
                      @endif
                    </div>

                  </div>

                  <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                          <label for="payment_made" class="form-label">Payments Frequency <span class="danger">*</span></label>
                          <select class="form-control" id="payment_made" disabled name="payment_made" >
                            <option value="">Please Select Type</option>
                            <option value="1" {{ ($user->contract->payment_made == 1) ? 'selected' : '' }}>Weekly</option>
                            <option value="2" {{ ($user->contract->payment_made == 2) ? 'selected' : '' }}>Fortnightly</option>
                        </select>
                      </div>
                      @if ($errors->has('payment_made'))
                          <span class="text-danger error">{{ $errors->first('payment_made') }}</span>
                      @endif
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="timesheet_required" class="form-label">Timesheets Required<span class="danger">*</span></label>
                         <select class="form-control" id="timesheet_required" disabled name="timesheet_required" >
                            <option value="">Please Select Type</option>
                            <option value="1" {{ ($user->contract->timesheet == 1) ? 'selected' : '' }}>Daily</option>
                            <option value="2" {{ ($user->contract->timesheet == 2) ? 'selected' : '' }}>Weekly</option>                            
                        </select> 
                      </div>
                      @if ($errors->has('timesheet_required'))
                        <span class="text-danger error">{{ $errors->first('timesheet_required') }}</span>
                      @endif
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      @if(!empty($user) && !empty($user->contract))
                          @if($user->contract->staff == 1)
                            @php $checked = 'checked'; @endphp
                          @else
                            @php $checked = ''; @endphp
                          @endif
                      @else
                          @php $checked = ''; @endphp
                      @endif
                      <div class="form-group">
                        <input type="checkbox" id="office_staff" name="staff" disabled value="1" {{ $checked }} />
                        <label for="office_staff" class="form-label">Office Staff </label>          
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                          @if(!empty($user) && !empty($user->contract))
                            @if($user->contract->staff == 2)
                              @php $checked = 'checked'; @endphp
                            @else
                              @php $checked = ''; @endphp
                            @endif
                         @endif
                        <input type="checkbox" id="field_staff" disabled name="staff" value="2" {{ $checked }}  />
                        <label for="field_staff" class="form-label">Field Staff </label>
                      </div>
                    </div>
                    @if ($errors->has('staff'))
                      <span class="text-danger error">{{ $errors->first('staff') }}</span>
                    @endif
                  </div>

                  </div>

                  {{-- <div class="row mt-4">

                    <div class="form-group text-center">

                      <input type="submit" class="btn btn-primary" name="submit" value="Update">

                    </div>

                  </div>

              </form> --}}

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

  </div>

</section>

@endsection

@section('flash')

  @include('account.flash_message.message')

@endsection
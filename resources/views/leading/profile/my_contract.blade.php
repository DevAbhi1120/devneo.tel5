@extends('layouts.leading.master.master',['layout'=>'profile'])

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

              {{-- <form name="my-contract" id="my-contract" method="post" action ="{{ route('leading.update.my.contract',[$user->id]) }}" enctype="multipart/form-data">

                @csrf --}}

                  <div class="row">

                    <div class="col-lg-6">

                      <div class="form-group">

                        <label for="employment_name" class="form-label">Employment Type<span class="danger">*</span></label>

                        <input type="text" class="form-control" disabled id="employment" name="employment" value="{{ (!empty($user) && !empty($user->contract)) ?  $user->contract->employmentTypes->name: '' }}" /> 

                      </div>

                      @if ($errors->has('employment'))

                          <span class="text-danger error">{{ $errors->first('employment') }}</span>

                      @endif

                    </div>

                    <div class="col-lg-6">

                      <div class="form-group">

                        <label for="salary_rate" class="form-label">Salary / HRLY Rate <span class="danger">*</span></label>

                        <input type="text" class="form-control" disabled id="salary_rate" name="salary_rate" value="{{ (!empty($user) && !empty($user->contract)) ?  $user->contract->salary_rate: '' }}" />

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

                          <input type="text" class="form-control" id="payment_made" name="payment_made" value="{{ (!empty($user) && !empty($user->contract)) && $user->contract->payment_made == 1  ?  'Weekly' : 'Fortnightly' }}" disabled/> 

                        </div>

                        @if ($errors->has('payment_made'))

                            <span class="text-danger error">{{ $errors->first('payment_made') }}</span>

                        @endif

                    </div>

                    <div class="col-lg-6">

                      <div class="form-group">

                        <label for="timesheet_required" class="form-label">Timesheets Required<span class="danger">*</span></label>

                        <input type="text" class="form-control" id="timesheet_required" name="timesheet_required" value="{{ (!empty($user) && !empty($user->contract)) && $user->contract->timesheet == 1  ?  'For Daily' : 'For Weekly' }}" disabled/>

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

                        <input type="checkbox" id="office_staff" name="staff" value="1" {{ $checked }}  disabled/>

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

                        <input type="checkbox" id="field_staff"  name="staff" value="2" {{ $checked }} disabled />

                        <label for="field_staff" class="form-label">Field Staff </label>

                      </div>

                    </div>



                    @if ($errors->has('staff'))

                        <span class="text-danger error">{{ $errors->first('staff') }}</span>

                    @endif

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
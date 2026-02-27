@extends('layouts.admin.master.master',['layout'=>'project'])

@section('title', 'NEO - Create Claim Payment Summary')

@section('content')

<!-- Main content -->

<div class="content-header project">

  <div class="d-flex align-items-center">

    <div class="me-auto">

      <h3 class="page-title">Create Claim Invoice</h3>

    </div>
    <div class="float-end">
		 <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
	  </div>

  </div>

</div>

<section class="content project list">

  <div class="row">

    <div class="col-12">

      <div class="box">

        <div class="box-body">

            <div class="row">

              @include('admin.project.my_project_register_inner_calculation',['nav'=>'claims_summary','id'=>$project->id])

              @include('admin.project.my_project_register_nav',['nav'=>'claims_summary','id'=>$project->id])

            </div>

            <form name="claim-payment-summary" id="claim-payment-summary" method="post" action="{{ route('admin.project.store.claim.summary',[$project->id]) }}" enctype="multipart/form-data">

               @csrf

               <div class="row">

                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="date">Date <span class="danger">*</span></label>

                        <input type="text" name="date" id="date" class="form-control" />

                     </div>

                     @if ($errors->has('date'))

                        <span class="text-danger error">{{ $errors->first('date') }}</span>

                     @endif

                  </div>

                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="claim_no">Claim No <span class="danger">*</span></label>

                        <input type="text" name="claim_no" id="claim_no" class="form-control" value="{{ old('claim_no') }}" />

                     </div>

                     @if ($errors->has('claim_no'))

                        <span class="text-danger error">{{ $errors->first('claim_no') }}</span>

                     @endif

                  </div>

                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="claim_period">Claim Period <span class="danger">*</span></label>

                        <input type="text" name="claim_period" id="claim_period" data-language='en' class="form-control" value="{{ old('claim_period') }}" />

                     </div>

                     @if ($errors->has('claim_period'))

                        <span class="text-danger error">{{ $errors->first('claim_period') }}</span>

                     @endif

                  </div>

               </div>

               <div class="row">


<!-- 
                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="gst">Gst <span class="danger">*</span></label>

                        {{-- <input type="text" name="gst" id="gst" class="form-control" onkeypress="return event.charCode >= 8 && event.charCode <= 57" value="{{ old('claim_period') }}" /> --}}

                        <select name="gst" id="gst" class="form-select">

                            <option value="">SELECT</option>

                            @if($gst_rates)

                              @foreach ($gst_rates as $option)

                                  <option value="{{ $option->id }}">{{ $option->rate }}%</option>

                              @endforeach

                            @endif

                        </select>

                     </div>

                     @if ($errors->has('gst'))

                        <span class="text-danger error">{{ $errors->first('gst') }}</span>

                     @endif

                  </div> -->



                   <div class="col-lg-4">
                        <div class="form-group">
                            <label for="gst">Gst <span class="danger">*</span></label>
                            <select name="gst" id="gst" class="form-select">
                                <option value="">SELECT</option>
                                @if($gst_rates)
                                    @foreach ($gst_rates as $option)
                                        <option value="{{ $option->id }}" {{ old('gst') == $option->id ? 'selected' : '' }}>
                                            {{ $option->rate }}%
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        @error('gst')
                            <span class="text-danger error">{{ $message }}</span>
                        @enderror
                    </div>



                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="value_exc_gst">Value Exc. Gst <span class="danger">*</span></label>

                        <input type="text" name="value_exc_gst" id="value_exc_gst" class="form-control" onkeypress="return event.charCode >= 8 && event.charCode <= 57" value="{{ old('value_inc_gst') }}" />

                     </div>

                     @if ($errors->has('value_exc_gst'))

                        <span class="text-danger error">{{ $errors->first('value_exc_gst') }}</span>

                     @endif

                  </div>



                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="value_inc_gst">Value Inc. Gst <span class="danger">*</span></label>

                        <input type="text" name="value_inc_gst" id="value_inc_gst" readonly class="form-control readonly" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  value="{{ old('value_inc_gst') }}"/>

                     </div>

                     @if ($errors->has('value_inc_gst'))

                        <span class="text-danger error">{{ $errors->first('value_inc_gst') }}</span>

                     @endif

                  </div>

               

                 

               </div>

               <div class="row">

                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="due_date">Due Date <span class="danger">*</span></label>

                        <input type="text" name="due_date" id="due_date" disabled class="form-control" />

                     </div>

                     @if ($errors->has('due_date'))

                        <span class="text-danger error">{{ $errors->first('due_date') }}</span>

                     @endif

                  </div>

                     <!-- <div class="col-lg-4">

                        <div class="form-group">

                           <label for="amount_paid">Amount Paid <span class="danger">*</span></label>

                           <input type="hidden" name="amount_paid" id="amount_paid" class="form-control" onkeypress="return event.charCode >= 8 && event.charCode <= 57" value="0" />

                        </div>

                        @if ($errors->has('amount_paid'))

                           <span class="text-danger error">{{ $errors->first('amount_paid') }}</span>

                        @endif

                     </div> -->

               </div>

               <div class="row float-end">

                  <div class="form-group">

                     <input type="submit" class="btn btn-primary" name="submit" id="submit" value="Submit" />

                  </div>

               </div>

            </form>

        </div>

      </div>

    </div>



    <!-- /.col -->

  </div>

  <!-- /.row -->

</section>

<!-- /.content -->

@endsection



@section('flash')

  @include('admin.flash_message.message')

@endsection
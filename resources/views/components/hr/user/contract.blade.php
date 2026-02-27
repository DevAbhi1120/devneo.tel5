<section>

  <div class="row">

    <div class="col-12">

      <div class="row">

        <div class="col-md-6">

          <div class="form-group">

            <label for="employment_name" class="form-label">Employment Type<span class="danger">*</span></label>

            {{-- <input type="text" class="form-control required" id="employment" name="employment" value="{{ (!empty($profile_data) && !empty($profile_data->contract)) ?  $profile_data->contract->employment_name: '' }}" />  --}}

            <select name="employment" id="employment" class="form-select">

              <option value="">Select Employment Type</option>

              @if($employment_types)

             

                @foreach ($employment_types as $type)

                 @php $selected = ''; @endphp

                  @if( (!empty($profile_data) && !empty($profile_data->contract)))

                    @if(!empty($profile_data->contract->employment_name))

                      @if($type->id  == $profile_data->contract->employment_name)

                        @php 

                          $selected = 'selected';

                        @endphp

                      @endif

                    @endif

                  @endif

                    <option value="{{ $type->id }}" {{ $selected }}>{{ $type->name }}</option>

                @endforeach

              @endif

            </select>

          </div>

        </div>

        <div class="col-lg-6">

            <div class="form-group">

              <label for="salary_rate" class="form-label">Salary / HRLY Rate<span class="danger">*</span></label>

              <input type="text" class="form-control required float" id="salary_rate" name="salary_rate" value="{{ (!empty($profile_data) && !empty($profile_data->contract)) ?  $profile_data->contract->salary_rate: '' }}" />

            </div>

        </div>

      </div>  





      <div class="row">

        <div class="col-md-6">

       

          <div class="form-group">

            <label for="payment_made" class="form-label">Payments Frequency<span class="danger payment_made">*</span></label>

            {{-- <input type="text" class="form-control required" id="payment_made" name="payment_made" value="{{ (!empty($profile_data) && !empty($profile_data->contract)) ?  $profile_data->contract->payment_made: '' }}"/>  --}}

            @php 

              $required  = '';

              if( (!empty($profile_data) && !empty($profile_data->contract))){

                if($profile_data->contract->employment_name == 6){

                    $required  = '';

                  }else if($profile_data->contract->employment_name == 7){

                    $required  = '';

                  }else{

                    $required  = 'required';

                  }

              }

          

            @endphp 





            <select name="payment_made" id="payment_made" class="form-select {{ $required }}">

              <option value="">Select Payments Frequency</option>

              @if($payment_frequency)

                @foreach ($payment_frequency as $frequency)

                   @php $selected = ''; @endphp

                   @if( (!empty($profile_data) && !empty($profile_data->contract)))

                    @if(!empty($profile_data->contract->payment_made))

                      @if($frequency->id  == $profile_data->contract->payment_made)

                        @php 

                          $selected = 'selected';

                        @endphp

                      @endif

                    @endif

                  @endif

                    <option value="{{ $frequency->id }}" {{ $selected }}>{{ $frequency->name }}</option>

                @endforeach

              @endif

            </select>

          </div>

          

        </div>

        <div class="col-md-6">

          <div class="form-group">

            @php 

             $required  = '';

              if( (!empty($profile_data) && !empty($profile_data->contract))){

                  if($profile_data->contract->employment_name == 7){

                    $required  = '';

                  }else{

                    $required  = 'required';

                  }

              }

            @endphp 



            <label for="timesheet_required" class="form-label">Timesheets Required <span class="danger timesheet_required">*</span></label>

            {{-- <input type="text" class="form-control required" id="timesheet_required" name="timesheet_required" value="{{ (!empty($profile_data) && !empty($profile_data->contract)) ?  $profile_data->contract->timesheet: '' }}"/> --}}

            <select name="timesheet_required" id="timesheet_required" class="form-select {{ $required }}">

              <option value="">Select</option>

              @if($timesheet_required)

                @foreach ($timesheet_required as $timesheet)

                    @php $selected = ''; @endphp

                    @if( (!empty($profile_data) && !empty($profile_data->contract)))

                      @if(!empty($profile_data->contract->timesheet))

                        @if($timesheet->id  == $profile_data->contract->timesheet)

                          @php 

                            $selected = 'selected';

                          @endphp

                        @endif

                      @endif

                    @endif

                    <option value="{{ $timesheet->id }}" {{ $selected }}>{{ $timesheet->name }}</option>

                @endforeach

              @endif

            </select>

          </div>

        </div>

      </div>

      <div class="row">

        <div class="col-md-6">
          	@if(!empty($profile_data) && !empty($profile_data->contract))
              	@if($profile_data->contract->staff == 1)
                	@php $checked = 'checked'; @endphp
              	@else
                	@php $checked = ''; @endphp
              	@endif
          	@else
              	@php $checked = ''; @endphp
          	@endif
          	<div class="form-group">
            	<input type="checkbox" id="md_checkbox_4" name="staff" checked value="1" {{ $checked }} />
            	<label for="md_checkbox_4" class="form-label">Office Staff <span class="danger md_checkbox_4">*</span> </label>          
          	</div>
        </div>
        
        <div class="col-md-6">
          	<div class="form-group">
			@if(!empty($profile_data) && !empty($profile_data->contract))
				@if($profile_data->contract->staff == 2)
                  	@php $checked = 'checked'; @endphp
                @else
                  @php $checked = ''; @endphp
                @endif
            @endif
            	<input type="checkbox" id="md_checkbox_3"  name="staff" value="2" {{ $checked }}  />
            	<label for="md_checkbox_3" class="form-label">Field Staff <span class="danger md_checkbox_3">*</span> </label>
          	</div>
        </div>

      </div>

      <div class="row">

        <div class="form-group">

          <label for="contract-file">Contract File (Pdf Only) <span class="danger">*</span></label>

          <input type="file" name="contract_file" id="contract_file" class="form-control" />

        </div>

        <label id="contract_file-error" class="text-danger" for="contract_file"></label>

        <input type="hidden" id="contract_file_path" value="{{ (!empty($profile_data) && !empty($profile_data->contract)) ?  $profile_data->contract->file_path: '' }}" />



      </div>

 

      @if(!empty($profile_data->contract->file_path))

      <div class="row">

          <div class="form-group">

            <label for="signature">Contract File</label>

              @php 

                $fileName             = 'user_contract_'.$profile_data->contract->user_id.'/'.$profile_data->contract->file_path;

                $signature_url        = Storage::url($fileName); 

              @endphp

            <div class="signature"> <i class="fa fa-pdf"></i> <a href="{{ $signature_url }}" class="btn btn-sm btn-primary" target="_blank">{{ $profile_data->contract->file_name ?? '' }}</a></div>

        </div>

      </div>

      @endif

      

    <div class="row">

      <div class="box-header px-auto">

        <h4 class="box-title">Notes</h4>

      </div>

      <div class="col-md-12">

        <div class="form-group">

          <textarea class="form-control" name="notes" id="notes">{{ (!empty($profile_data) && !empty($profile_data->contract)) ?  $profile_data->contract->notes: '' }}</textarea>

        </div>

    </div>

  </div>

    </div>
</section>
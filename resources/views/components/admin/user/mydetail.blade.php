<section>

    <div class="row">

      <div class="col-md-6">

        <div class="form-group">

          <label for="first_name" class="form-label"> First Name<span class="danger">*</span> </label>

          <input type="text" class="form-control required" id="first_name" name="first_name" value="{{ (!empty($profile_data)) ? $profile_data->first_name : '' }}" /> 

        </div>

      </div>

      <div class="col-md-6">

        <div class="form-group">

          <label for="last_name" class="form-label"> Last Name<span class="danger">*</span> </label>

          <input type="text" class="form-control required" id="last_name" name="last_name" value="{{ (!empty($profile_data)) ? $profile_data->last_name : '' }}" /> 

        </div>

      </div>

    </div>

    <div class="row">

      <div class="col-md-6">

        <div class="form-group">

          <label for="user_email" class="form-label">Email<span class="danger">*</span> </label>

          <input type="email" class="form-control required" id="user_email" name="user_email" value="{{ (!empty($profile_data)) ? $profile_data->email : '' }}" /> 

        </div>

      </div>

      <div class="col-md-6">

        <div class="form-group">

          <label for="start_date" class="form-label">Start Date<span class="danger">*</span></label>

          <input type="date" class="form-control required" name="start_date" @if(empty($profile_data->start_date)) min="{{date('Y-m-d')}}" @endif id="start_date" value="{{ (!empty($profile_data)) ? $profile_data->start_date : '' }}" /> 

        </div>

      </div>

      <div class="col-md-6">

        <div class="form-group">

          <label for="finish_date" class="form-label">Finish Date</label>

          <input type="date" class="form-control" name="finish_date" @if(empty($profile_data->finish_date)) @endif id="finish_date" value="{{ (!empty($profile_data)) ? $profile_data->finish_date : '' }}" /> 

        </div>

      </div>


      @if ($profile_data)
      {{-- Do not display the password field on the edit page --}}
      @else
        <div class="col-md-6">
            <div class="form-group">
                <label for="password" class="form-label">Password<span class="danger">*</span></label>
                <input type="password" class="form-control required" id="password" placeholder="Password" name="password" value="" />
            </div>
        </div>
      @endif


    </div>

  </section>
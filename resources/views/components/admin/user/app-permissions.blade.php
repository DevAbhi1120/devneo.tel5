@php $userRole = '';@endphp

@if(!empty($profile_data))

  @php 

    $user     = App\Models\User::find($profile_data->id);

    $userRole = $user->roles->first();

  @endphp

@endif



<section>

  <div class="row">

    <div class="spinner d-none" >

      <div class="d-flex justify-content-center">

        <div class="spinner-border" role="status">

          <span class="sr-only">Loading...</span>

        </div>

      </div>

    </div>

    <div class="col-md-12">

        @if($roles)

          <div class="form-group">

            <label class="form-label">Access Level</label>

            <select class="form-control required" name="user_role" id="user_role">

                <option value="">Select Level</option>

                {{-- @foreach($roles as $key=>$role)
                  <option value="{{$role->id}}" @if(!empty($userRole) && $userRole->id == $role->id) selected @endif>
                    {{$role->name}}
                  </option>
                @endforeach --}}
                @foreach($roles as $key => $role)
                <option value="{{$role->id}}" 
                  @if(!empty($userRole) && $userRole->id == $role->id) 
                    selected 
                  @endif
                >
                  @if($role->name == 'Account')
                    Account Manager
                  @else
                    {{$role->name}}
                  @endif
                </option>
              @endforeach

            </select>

            @if ($errors->has('user_role'))

                <span class="text-danger error">{{ $errors->first('user_role') }}</span>

            @endif

          </div>

        @endif

    </div>

  </div>

</section>
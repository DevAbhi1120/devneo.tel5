@extends('layouts.construction_manager.master.master',['layout'=>'user'])
 @section('title', 'NEO Chnage Password')
@section('content')
<div class="row align-items-center justify-content-md-center h-p100">	
			
  <div class="col-12">
    <div class="row justify-content-center g-0 mt-4">
      <div class="col-lg-8 col-md-8 col-8 ">
        <div class="bg-white rounded10 shadow-lg">
          <div class="content-top-agile p-20 pb-0">
            <h2 class="text-primary">Change Password</h2>
          </div>
          <div class="card">
            <div class="card-body">
                
                <form  name="change_password" action ="{{ route('construction.manager.change.password.update') }}" method="POST">
                    @csrf
                  
                    <div class="form-group row">
                        <label for="password" class="col-md-4 col-form-label text-md-right"> Old Password</label>
                        <div class="col-md-6">
                            <input type="password" id="old_password" class="form-control" name="old_password" required autofocus>
                            @if ($errors->has('old_password'))
                          <span class="text-danger error">{{ $errors->first('old_password') }}</span>
                        @endif
                        </div>
                        
                    </div>
                    <div class="form-group row">
                        <label for="password-confirm" class="col-md-4 col-form-label text-md-right">New Password</label>
                        <div class="col-md-6">
                            <input type="password" id="password_new" class="form-control" name="password_new" required autofocus>
                            @if ($errors->has('password_new'))
                            <span class="text-danger error">{{ $errors->first('password_new') }}</span>
                          @endif
                        </div>
                      
                    </div>
                    <div class="form-group row">
                      <label for="password-confirm" class="col-md-4 col-form-label text-md-right">Confirm Password</label>
                      <div class="col-md-6">
                          <input type="password" id="password_confirm" class="form-control" name="password_confirm" required autofocus>
                          @if ($errors->has('password_confirm'))
                          <span class="text-danger error">{{ $errors->first('password_confirm') }}</span>
                        @endif
                      </div>

                  </div>
                    <div class="col-md-6 offset-md-4">
                        <button type="submit" class="btn btn-primary">
                            Update Password
                        </button>
                    </div>
                </form>
                
            </div>
        </div>
          </div>						
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
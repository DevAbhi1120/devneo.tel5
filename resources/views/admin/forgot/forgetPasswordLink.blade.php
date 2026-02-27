@extends('layouts.unauth.masterunauth')
@section('title', 'NEO Reset Password')
@section('content')
<div class="row align-items-center justify-content-md-center h-p100">	
			
  <div class="col-12">
    <div class="row justify-content-center g-0">
      <div class="col-lg-8 col-md-8 col-12">
        <div class="bg-white rounded10 shadow-lg">
          <div class="content-top-agile p-20 pb-0">
            <h2 class="text-primary">Reset Password</h2>
          </div>
          <div class="card">
            <div class="card-body">
                @if($expaire == 0)
                <form action="{{ route('reset.password.post') }}" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                 
                    <div class="form-group row">
                        <label for="password" class="col-md-4 col-form-label text-md-right">Password</label>
                        <div class="col-md-6">
                            <input type="password" id="password" class="form-control" name="password" required autofocus>
                            @if ($errors->has('password'))
                                <span class="text-danger">{{ $errors->first('password') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="password-confirm" class="col-md-4 col-form-label text-md-right">Confirm Password</label>
                        <div class="col-md-6">
                            <input type="password" id="password-confirm" class="form-control" name="password_confirmation" required autofocus>
                            @if ($errors->has('password_confirmation'))
                                <span class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6 offset-md-4">
                        <button type="submit" class="btn btn-primary">
                            Reset Password
                        </button>
                    </div>
                </form>
                 @else
           
                 <div  class="expire_link">
                  <p> The password reset link has expired. Please request a new reset link.</p>
                  <p>To reset your password, please go to the Forgot Password page. <a href="{{ route('user.forgot.password') }}"> Click Here!!  </a></p>
                 </div>
                @endif
            </div>
        </div>
          </div>						
        </div>
        {{-- <div class="text-center">
          <p class="mt-20 text-white">- Sign With -</p>
          <p class="gap-items-2 mb-20">
            <a class="btn btn-social-icon btn-round btn-facebook" href="#"><i class="fa fa-facebook"></i></a>
            <a class="btn btn-social-icon btn-round btn-twitter" href="#"><i class="fa fa-twitter"></i></a>
            <a class="btn btn-social-icon btn-round btn-instagram" href="#"><i class="fa fa-instagram"></i></a>
          </p>	
        </div> --}}
      </div>
    </div>
  </div>
</div>
@endsection
@extends('layouts.unauth.masterunauth')
@section('title', 'NEO Forgot Password')
@section('content')
<div class="row align-items-center justify-content-md-center h-p100">	
			
  <div class="col-12">
    <div class="row justify-content-center g-0">
      <div class="col-lg-5 col-md-5 col-12">
        <div class="bg-white rounded10 shadow-lg">
          <div class="content-top-agile p-20 pb-0">
            <h2 class="text-primary">Forgot Password</h2>
            						
          </div>
          <div class="p-40">
            @if (Session::has('message'))
                      <div class="alert alert-success" role="alert">
                        {{ Session::get('message') }}
                    </div>
                @endif
            <form action="{{ route('user.forgot.password.check') }}" method="post" name="login">
              @csrf
              <div class="form-group">
                <div class="input-group mb-3">
                  <span class="input-group-text bg-transparent"><i class="ti-user"></i></span>
                  <input type="email" class="form-control ps-15 bg-transparent" name="user_email" id="user_email" placeholder="Email Address" />
                  @if ($errors->has('user_email'))
                      <span class="text-danger error">{{ $errors->first('user_email') }}</span>
                  @endif
                </div>
              </div>
              
           
                <!-- /.col -->
                <div class="col-12 text-center">
                  <button type="submit" class="btn btn-danger mt-10">Submit</button>
                </div>
                <!-- /.col -->
                </div>
            </form>	
            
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
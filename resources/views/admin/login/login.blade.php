@extends('layouts.unauth.masterunauth')

@section('title', 'NEO LOGIN')

@section('content')

<div class="row align-items-center justify-content-md-center h-p100">

  <div class="col-12">

    <div class="row justify-content-center g-0">

      <div class="col-lg-5 col-md-5 col-12">

        <div class="bg-white rounded10 shadow-lg">

          <div class="content-top-agile p-20 pb-0">

            <h2 class="text-primary">Let's Get Started</h2>

            <p class="mb-0">Sign in to continue to Neo Infrastructure</p>

          </div>

          <div class="p-40">

            @if (\Session::has('errorMsg'))

                <div class="alert alert-danger">

                    <ul>

                        <li>{!! \Session::get('errorMsg') !!}</li>

                    </ul>

                </div>

            @endif



            @if (\Session::has('success'))

                <div class="alert alert-success">

                    <ul>

                        <li>{!! \Session::get('success') !!}</li>

                    </ul>

                </div>

            @endif



            @php

              if(isset($_COOKIE['login_email']) && isset($_COOKIE['login_pass'])){

                $login_email = $_COOKIE['login_email'];

                $login_pass  = $_COOKIE['login_pass'];

                $is_remember = "checked='checked'";

            }

            else{

                $login_email ='';

                $login_pass = '';

                $is_remember = "";

              }

           @endphp

            <form action="{{ route('user.login') }}" method="post" name="login">

              @csrf

              <div class="form-group">

                <div class="input-group mb-3">

                  <span class="input-group-text bg-transparent"><i class="ti-user"></i></span>

                  <input type="email" class="form-control ps-15 bg-transparent" name="user_email" id="user_email" placeholder="Email Address" value="{{$login_email}}" />

                  @if ($errors->has('user_email'))

                      <span class="text-danger error">{{ $errors->first('user_email') }}</span>

                  @endif

                </div>

              </div>

				<div class="form-group">
					<div class="input-group mb-3">
						<span class="input-group-text bg-transparent"><i class="ti-lock"></i></span>

						<input type="password" class="form-control ps-15 bg-transparent" name="user_password" id="user_password" placeholder="Password" {{ $login_pass }} />

						<span class="input-group-text bg-transparent">
							<i class="fa fa-eye toggle-password" toggle="#user_password" style="cursor: pointer;"></i>
						</span>
					</div>

					@if ($errors->has('user_password'))
						<span class="text-danger error">{{ $errors->first('user_password') }}</span>
					@endif
				</div>

                <div class="row">

                <div class="col-6">

                  <div class="checkbox">

                  <input type="checkbox" name ="remember_me" {{ $is_remember}} id="basic_checkbox_1" >

                  <label for="basic_checkbox_1">Remember Me</label>

                  </div>

                </div>

                <!-- /.col -->

                <div class="col-6">

                    <div class="fog-pwd text-end">

                        <a href="{{ route('user.forgot.password') }}" class="hover-warning"><i class="ion ion-locked"></i> Forgot Password?</a><br>

                    </div>

                </div>

                <!-- /.col -->

                <div class="col-12 text-center">

                  <button type="submit" class="btn btn-danger mt-10">SIGN IN</button>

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


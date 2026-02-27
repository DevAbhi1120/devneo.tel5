@extends('layouts.unauth.masterunauth')

@section('title', 'NEO LOGIN')

@section('content')

<style>

    label.error {

        position: absolute;

        top: 34px;

        font-size: 12px;

        color: red;

        padding: 3px 2px 1px 2px;

        width: 100%;

        display: block;

    }

    span.text-danger.error{

        position: absolute;

        top: 34px;

        font-size: 12px;

        color: red;

        padding: 3px 2px 1px 2px;

        width: 100%;

        display: block;

    }

</style>

<div class="login-box">

  <div class="login-logo">

    <b>NEO ADMIN</b>

  </div>

  <!-- /.login-logo -->

  <div class="card">

    <div class="card-body login-card-body">

      <p class="login-box-msg">Sign in to start your session</p>

        @if (\Session::has('errorMsg'))

            <div class="alert alert-danger">

                <ul>

                    <li>{!! \Session::get('errorMsg') !!}</li>

                </ul>

            </div>

        @endif

      <form action="{{ route('user.login') }}" method="post" name="login">

        @csrf

        <div class="input-group mb-3">

          <input type="email" name="user_email" id="user_email" class="form-control" placeholder="Email Address" />

            @if ($errors->has('user_email'))

                <span class="text-danger error">{{ $errors->first('user_email') }}</span>

            @endif

          <div class="input-group-append">

            <div class="input-group-text">

              <span class="fas fa-envelope"></span>

            </div>

          </div>

        </div>

        <div class="input-group mt-3 mb-3">

          <input type="password" name="user_password" id="user_password" class="form-control" placeholder="Password" />

            @if ($errors->has('user_password'))

                <span class="text-danger error">{{ $errors->first('user_password') }}</span>

            @endif

          <div class="input-group-append">

            <div class="input-group-text">

              <span class="fas fa-lock"></span>

            </div>

          </div>

        </div>

        <div class="row">

          <div class="col-8">

            <div class="icheck-primary">

              <input type="checkbox" name="remember" id="remember">

              <label for="remember">

                Remember Me

              </label>

            </div>

          </div>

          <!-- /.col -->

          <div class="col-4">

            <button type="submit" class="btn btn-primary btn-block">Sign In</button>

          </div>

          <!-- /.col -->

        </div>

      </form>



      <!-- /.social-auth-links -->

        <div class="row mt-3">

            <div class="col-6">

                <p class="mb-1">

                    <a href="#">Forgot Password</a>

                </p>

            </div>

            <div class="col-6">

                <p class="mb-0">

                    <a href="#" class="text-center">Register Member</a>

                </p>

            </div>

        </div>

    </div>

    <!-- /.login-card-body -->

  </div>

</div>

@endsection
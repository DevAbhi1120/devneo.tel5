@extends('layouts.admin.master.master',['layout'=>'profile'])
@section('title', 'NEO My Detail')
@section('content')
<div class="content-header create profile">
  <div class="d-block">
    <div class="float-start pb-2">
      <h3 class="page-title">My Details</h3>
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
              <form name="my-detail" id="my-detail" method="post" action ="{{ route('admin.update.my.detail',[$user->id]) }}" enctype="multipart/form-data">
                @csrf
                  <div class="row">
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="first_name">Employee No. <span class="danger">*</span></label>
                        <input type="text" name="first_name" id="first_name" class="form-control" value="{{ (!empty($user) && !empty($user->id)) ?  $user->id: '' }}"  readonly />
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="first_name">First Name <span class="danger">*</span></label>
                        <input type="text" name="first_name" id="first_name" class="form-control" value="{{ (!empty($user) && !empty($user->first_name)) ?  $user->first_name: '' }}"  />
                      </div>
                      @if ($errors->has('first_name'))
                        <span class="text-danger error">{{ $errors->first('first_name') }}</span>
                      @endif
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="last_name">Last Name <span class="danger">*</span></label>
                        <input type="text" name="last_name" id="last_name" class="form-control" value="{{ (!empty($user) && !empty($user->last_name)) ?  $user->last_name: '' }}"  />
                      </div>
                      @if ($errors->has('last_name'))
                        <span class="text-danger error">{{ $errors->first('last_name') }}</span>
                      @endif
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                          <label for="user_email">Email</label>
                          <p class="info">{{ (!empty($user) && !empty($user->email)) ?  $user->email: '' }}</p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                        <label for="start_date">Start Date <span class="danger">*</span></label>
                          <p class="info">{{ (!empty($user) && !empty($user->start_date)) ?  $user->start_date: '' }}</p>
                        {{-- <input type="date" name="start_date" id="start_date" class="form-control" value="{{ (!empty($user) && !empty($user->start_date)) ?  $user->start_date: '' }}"  /> --}}
                      </div>
                    </div>
                  </div>
                  <div class="row mt-4">
                    <div class="form-group text-center">
                      <input type="submit" class="btn btn-primary" name="submit" value="Update">
                    </div>
                  </div>
              </form>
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
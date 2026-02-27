@extends('layouts.construction_manager.master.master',['layout'=>'user'])
@section('title', 'NEO - Edit User')
@section('content')
<section class="content user">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-header with-border">
          <h4 class="box-title text-uppercase">Edit User</h4>
        </div>
        <!-- /.box-header -->
          <div class="box-body wizard-content">
              <form class="validation-wizard wizard-circle" name="user-edit" method="post" action="{{ route('construction.manager.user.update',$profile_data->id) }}" autocomplete="off">
                @csrf

                @if (count($errors) > 0)
                  <div class="alert alert-danger">
                      <strong>Whoops!</strong> There were some problems with your input.<br><br>
                      <ul>
                          @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                          @endforeach
                      </ul>
                  </div>
                @endif

                <input type="hidden" name="user_id" id="user_id" value="{{ (!empty($profile_data)) ? $profile_data->id : '' }}" />
                <input type="hidden" name="form_step" id="form_step" value="{{ (!empty($profile_data)) ? $profile_data->step : 0 }}" />
                <input type="hidden" name="final_step" id="final_step" value="{{ route('construction.manager.user.index') }}" />
                <input type="hidden" name="step_mode" id="step_mode" value="edit" />
                <!-- Step 1 -->
                <h6>My Details</h6>
                @component('construction_manager.components.user.mydetail',['profile_data'=>$profile_data])@endcomponent
                <!-- Step 2 -->
                <h6>Certificates and Qualifications</h6>
                @component('construction_manager.components.user.certificates-qualifications',['profile_data'=>$profile_data,'usercertificatetitles'=>$usercertificatetitles])@endcomponent
                <!-- Step 3 -->
                <h6>Contract</h6>
                @component('construction_manager.components.user.contract',['profile_data'=>$profile_data,'employment_types'=>$employment_types,'payment_frequency'=>$payment_frequency,'timesheet_required'=>$timesheet_required])@endcomponent
                <!-- Step 4 -->
                <h6>App Permissions</h6>
                @component('construction_manager.components.user.app-permissions',['profile_data'=>$profile_data,'roles'=>$roles])@endcomponent

            </form>
          </div>
          </div>
          <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
  </div>
  <!-- /.row -->
</section>
@include('construction_manager.user.modal.certificates_qualifications_modal')
@include('construction_manager.user.modal.edit_certificates_qualifications_modal')
@include('construction_manager.user.modal.show_attachment_modal')
@include('construction_manager.user.modal.add_attachment_modal')
@endsection


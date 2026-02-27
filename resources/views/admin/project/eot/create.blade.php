<?php

use Illuminate\Support\Facades\Auth;
use App\Models\User;

$users = User::with('roles')->where('email', '!=', 'admin@gmail.com')->orderBy('name', 'asc')->get();
?>


@extends('layouts.admin.master.master', ['layout' => 'project'])

@section('title', 'NEO - ' . ucfirst($step_mode) . ' extension of time (eot) form')

@section('content')
    <!-- Main content -->



    <div class="content-header project">

        <div class="d-flex align-items-center">

            <div class="me-auto">

                <h3 class="page-title">{{ ucfirst($step_mode) }} extension of time (eot) form</h3>

            </div>
            <div class="float-end">
                <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i
                        class="fa fa-arrow-left text-white"></i> Back </button>
            </div>

        </div>

    </div>

    <section class="content project eot">

        <div class="row">

            <div class="col-12">

                <div class="box">

                    <div class="box-body wizard-content">

                        <div class="row">

                            @include('admin.project.my_project_register_inner_calculation', [
                                'nav' => 'eto_register',
                                'id' => $project->id,
                            ])

                            @include('admin.project.my_project_register_nav', [
                                'nav' => 'eto_register',
                                'id' => $project->id,
                            ])

                        </div>

                        <form action="{{ route('admin.project.eot.save', [$project->id]) }}" method="post"
                            class="eto_register" enctype="multipart/form-data">

                            <input type="hidden" name="project_id" id="project_id"
                                value="{{ !empty($project) ? $project->id : 0 }}" />

                            <input type="hidden" name="form_step" id="form_step"
                                value="{{ !empty($eot) ? $eot->step : 0 }}" />

                            <input type="hidden" name="final_step" id="final_step"
                                value="{{ route('admin.project.eot.list', [$project->id]) }}" />

                            <input type="hidden" name="step_mode" id="step_mode" value="{{ $step_mode }}" />

                            <input type="hidden" name="flag" id="flag" value="0" />

                            <input type="hidden" name="eot_id" id="eot_id" value="{{ !empty($eot) ? $eot->id : 0 }}" />

                            <!-- Step 1 -->

                            <h6>Eot Step </h6>
                            <?php
                            // echo "<pre>";
                            // print_r($project); die;
                            ?>
                            <section>

                                <div class="row">

                                    <div class="col-lg-4">

                                        <div class="form-group">

                                            <label for="project_name">Project Name <span class="danger">*</span></label>

                                            <input type="text" name="project_name" id="project_name"
                                                class="form-control readonly"
                                                value="{{ $project->project_region == 1 ? 'Metro' : 'Regional' }}"
                                                readonly />

                                        </div>

                                        @if ($errors->has('project_name'))
                                            <span class="text-danger error">{{ $errors->first('project_name') }}</span>
                                        @endif

                                    </div>

                                    <div class="col-lg-4">

                                        <div class="form-group">

                                            <label for="project_no">Project No. <span class="danger">*</span></label>

                                            <input type="text" name="project_no" id="project_no"
                                                class="form-control readonly" value="{{ $project->project_number }}"
                                                readonly />

                                        </div>

                                        @if ($errors->has('project_no'))
                                            <span class="text-danger error">{{ $errors->first('project_no') }}</span>
                                        @endif

                                    </div>

                                    <div class="col-lg-4">

                                        <div class="form-group">

                                            <label for="principal">Client <span class="danger">*</span></label>

                                            <input type="text" name="principal" id="principal"
                                                class="form-control readonly"
                                                value="{{ $project->client->client_name ?? '' }}" readonly />

                                        </div>

                                        @if ($errors->has('principal'))
                                            <span class="text-danger error">{{ $errors->first('principal') }}</span>
                                        @endif

                                    </div>

                                </div>

                                <div class="row">

                                    <div class="col-lg-4">

                                        <div class="form-group">

                                            <label for="client_representative">Client Representative <span
                                                    class="danger">*</span></label>

                                            <input type="text" name="client_representative" id="client_representative"
                                                value="{{ $project->client_representative }}" class="form-control readonly"
                                                readonly />

                                        </div>

                                        @if ($errors->has('client_representative'))
                                            <span
                                                class="text-danger error">{{ $errors->first('client_representative') }}</span>
                                        @endif

                                    </div>

                                    <div class="col-lg-4">

                                        <div class="form-group">

                                            <label for="neo_eot_no">Neo eot no. <span class="danger">*</span></label>

                                            <input type="text" name="neo_eot_no" id="neo_eot_no"
                                                class="form-control readonly"
                                                value="{{ getNeoEotNumber($project->project_number) }}" readonly />

                                        </div>

                                        @if ($errors->has('neo_eot_no'))
                                            <span class="text-danger error">{{ $errors->first('neo_eot_no') }}</span>
                                        @endif

                                    </div>

                                    <div class="col-lg-4">

                                        {{-- <div class="form-group m-0">

                           <label for="contract_no">Contract no. <span class="danger">*</span></label>

                        </div>

                        <div class="input-group">

                           <span class="input-group-text"><i class="fa-solid fa-0"></i></span>

                           <input type="text" name="contract_no" id="contract_no"  maxlength="9" class="form-control readonly" readonly value="{{ $project->contract_number }}" />

                        </div> --}}

                                        <div class="form-group">

                                            <label for="contract_no">Contract no. <span class="danger">*</span></label>

                                            <input type="text" name="contract_no" id="contract_no"
                                                class="form-control readonly" readonly
                                                value="{{ $project->contract_number }}" />

                                        </div>

                                        @if ($errors->has('contract_no'))
                                            <span class="text-danger error">{{ $errors->first('contract_no') }}</span>
                                        @endif

                                    </div>

                                </div>



                                <div class="row">

                                    <div class="heading-detail">

                                        <p>We notify the Superintendent that the work under the contract has been delayed by
                                            the event(s) stated below:</p>

                                    </div>

                                    <div class="case_of_delay">

                                        <h5>Cause of delay</h5>

                                    </div>
                                    <div class="form-group">

                                        <textarea name="case_of_delay" id="case_of_delay" class="form-control required" rows="10">{{ !empty($eot) ? strip_tags($eot->case_of_delay) : '' }}</textarea>

                                    </div>

                                    @if ($errors->has('case_of_delay'))
                                        <span class="text-danger error">{{ $errors->first('case_of_delay') }}</span>
                                    @endif



                                </div>



                                <div class="row mt-3">

                                    <div class="col-lg-6 d-inline w-auto">

                                        <div class="form-group">

                                            <label class="extention-days" for="extention-days">We claim an extension of
                                                time for Practical Completion of</label>

                                        </div>

                                    </div>

                                    <div class="col-lg-3 d-inline w-auto">

                                        <div class="form-group">

                                            <input type="text" name="number_of_day" id="number_of_day"
                                                class="form-control w-100"
                                                value="{{ !empty($eot) ? $eot->number_of_day : '' }}"
                                                onkeypress="return event.charCode >= 8 && event.charCode <= 57" />

                                        </div>

                                        @if ($errors->has('number_of_day'))
                                            <span class="text-danger error">{{ $errors->first('number_of_day') }}</span>
                                        @endif

                                    </div>

                                    <div class="col-lg-3 d-inline w-auto">

                                        <div class="form-group">

                                            <label class="extention-days" for="extention-days">Days due to delays outlined
                                                above.</label>

                                        </div>

                                    </div>

                                </div>



                                <div class="row mt-3">

                                    <div class="col-lg-8 d-inline w-auto">

                                        <div class="form-group">

                                            <label class="original_date_practical_completion"
                                                for="original_date_practical_completion">Original date for practical
                                                completion:</label>

                                        </div>

                                    </div>

                                    <div class="col-lg-4 d-inline w-auto">

                                        <div class="form-group">

                                            <input type="text" name="original_date_practical_completion"
                                                id="original_date_practical_completion"
                                                value="{{ !empty($eot) ? \Carbon\Carbon::parse($eot->original_date_practical_completion)->format('d-m-Y') : '' }}"
                                                class="form-select" placeholder="SELECT" />

                                        </div>

                                        @if ($errors->has('original_date_practical_completion'))
                                            <span
                                                class="text-danger error">{{ $errors->first('original_date_practical_completion') }}</span>
                                        @endif

                                    </div>

                                </div>

                                <div class="row mt-3">

                                    <div class="col-lg-8 d-inline w-auto">

                                        <div class="form-group">

                                            <label class="revised_date_practical_completion"
                                                for="revised_date_practical_completion">Revised date for practical
                                                completion:</label>

                                        </div>

                                    </div>

                                    <div class="col-lg-4 d-inline w-auto">



                                        <div class="form-group">

                                            <input type="text" name="revised_date_practical_completion"
                                                id="revised_date_practical_completion"
                                                value="{{ !empty($eot) ? \Carbon\Carbon::parse($eot->revised_date_practical_completion)->format('d-m-Y') : '' }}"
                                                class="form-select" readonly placeholder="SELECT" />

                                        </div>

                                        @if ($errors->has('revised_date_practical_completion'))
                                            <span
                                                class="text-danger error">{{ $errors->first('revised_date_practical_completion') }}</span>
                                        @endif

                                    </div>

                                </div>

                                <div class="row mt-3">

                                    <div class="col-lg-8">

                                        <div class="form-group d-inline w-auto">

                                            <label class="subject_variation" for="subject_variation">This extension of
                                                time is subject to a variation</label>

                                        </div>

                                        <div class="form-group d-inline w-auto ms-3">

                                            <input type="checkbox" name="is_variation" id="is_variation_yes"
                                                value="1" @if (!empty($eot) && $eot->is_variation == 1) checked @endif />

                                            <label for="is_variation_yes">Y</label>

                                        </div>

                                        <div class="form-group d-inline w-auto ms-3">

                                            <input type="checkbox" name="is_variation" id="is_variation_no"
                                                value="2" @if (!empty($eot) && $eot->is_variation == 2) checked @endif />

                                            <label for="is_variation_no">N</label>

                                        </div>

                                        <div class="is_variation-error">

                                            <label id="is_variation-error" class="text-danger"
                                                for="is_variation"></label>

                                        </div>

                                    </div>

                                    <div class="col-lg-4">

                                        <div class="form-group">

                                            <label for="variation_no">Variation No.</label>

                                            <input type="text" name="variation_no" id="variation_no"
                                                value="{{ !empty($eot) ? $eot->variation_no : '' }}" class="form-control"
                                                placeholder="TYPE" />

                                        </div>

                                        @if ($errors->has('variation_no'))
                                            <span class="text-danger error">{{ $errors->first('variation_no') }}</span>
                                        @endif

                                    </div>



                                </div>



                            </section>

                            <!-- Step 2 -->

                            <h6>Eot Step </h6>

                            <section>

                                <div class="row">

                                    <div class="form-group instruction">

                                        <p>If further delays resulting from the above qualifying cause of delay, further
                                            extension of time will be claimed once the delay can be fully quantified.</p>

                                        <p>Please contact me should you require any further information.</p>

                                        <p>Yours faithfully.</p>

                                    </div>

                                </div>

                                <div class="row mt-3">

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="name_display">Name <span class="danger">*</span></label>

                                            @php
                                                // Allowed role IDs
                                                $allowedRoleIds = [7, 8, 10, 3, 1, 11, 12, 9];
                                            @endphp

                                            <select id="name_display" class="form-control" required>
                                                <option value="">-- Select User --</option>

                                                @foreach ($users->filter(fn($u) => $u->roles->pluck('id')->intersect($allowedRoleIds)->isNotEmpty()) as $user)
                                                    @php
                                                        $userRoles = $user->roles->pluck('name')->implode(', ');
                                                        $roleIds = $user->roles->pluck('id')->implode(',');
                                                        $firstRoleId = $user->roles->first()?->id ?? '';
                                                    @endphp

                                                    <option value="{{ $user->id }}"
                                                        data-user-id="{{ $user->id }}"
                                                        data-role-id="{{ $firstRoleId }}"
                                                        data-role-ids="{{ $roleIds }}"
                                                        data-roles="{{ $userRoles ?: 'No roles assigned' }}">
                                                        {{ $user->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <input type="hidden" name="name" id="name"
                                                value="{{ !empty($eot) ? $eot->name : '' }}">
                                        </div>

                                        @if ($errors->has('name'))
                                            <span class="text-danger error">{{ $errors->first('name') }}</span>
                                        @endif

                                        <div class="form-group">
                                            <label for="title_display">Title <span class="danger">*</span></label>
                                            <input type="text" id="title_display" class="form-control"
                                                value="{{ !empty($eot) ? $eot->title : '' }}" readonly
                                                placeholder="Select a user to view role"
                                                style="background-color: #e9ecef; cursor: not-allowed;">

                                            <input type="hidden" name="title" id="title"
                                                value="{{ !empty($eot) ? $eot->title : '' }}">
                                        </div>

                                        @if ($errors->has('title'))
                                            <span class="text-danger error">{{ $errors->first('title') }}</span>
                                        @endif
                                    </div>


                                    <div class="col-lg-6">

                                        <div class="form-group">

                                            <input type="file" name="upload_signature" id="upload_signature"
                                                class="form-control" />

                                        </div>

                                        <label id="upload_signature-error" class="text-danger"
                                            for="upload_signature"></label>

                                        @if ($errors->has('upload_signature'))
                                            <span
                                                class="text-danger error">{{ $errors->first('upload_signature') }}</span>
                                        @endif

                                    </div>

                                </div>

                                @if (!empty($eot->user_signature) && $eot->user_signature)
                                    <div class="row mt-3">
                                        @php
                                            $fileName = 'eot/' . $project->id . '/' . $eot->user_signature;
                                            $url = Storage::url($fileName);
                                        @endphp
                                        <div class="col-lg-12 variation_signature">
                                            <label for="user_signature_1"
                                                class="float-start"><strong>Signature</strong></label>
                                            <div class="variation_signature_src">
                                                <img src="{{ $url }}" alt="User Signature">
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <hr />

                                <div class="row">

                                    <div class="col-lg-4">

                                        <div class="form-group">

                                            <p>I confirm the extension of time for the delay described at the number

                                                of days stated is approved</p>

                                        </div>

                                    </div>

                                    <div class="col-lg-4">

                                        <div class="form-group">

                                            <label for="eot_client_representative">Client Representative <span
                                                    class="danger">*</span></label>

                                            <input type="text" name="eot_client_representative"
                                                id="eot_client_representative"
                                                value="{{ $project->client_representative }}"
                                                class="form-control readonly" />

                                        </div>


                                        @if ($errors->has('client_representative'))
                                            <span
                                                class="text-danger error">{{ $errors->first('client_representative') }}</span>
                                        @endif

                                        <div class="form-group">

                                            <label for="approve_days">Approved Days <span class="danger">*</span></label>

                                            <input type="number" name="approve_days" id="approve_days"
                                                value="{{ isset($eot->approve_days) && $eot->approve_days ? $eot->approve_days : '' }}"
                                                class="form-control" />

                                        </div>

                                        @if ($errors->has('approve_days'))
                                            <span class="text-danger error">{{ $errors->first('approve_days') }}</span>
                                        @endif
                                    </div>

                                    <div class="col-lg-4">

                                        <div class="form-group">

                                            <label for="signed">Signed <span class="danger">*</span></label>

                                            <input type="text" name="signed" id="signed" class="form-control"
                                                value="{{ !empty($eot) ? $eot->signed : '' }}" />

                                        </div>

                                        @if ($errors->has('signed'))
                                            <span class="text-danger error">{{ $errors->first('signed') }}</span>
                                        @endif

                                        <div class="form-group">

                                            <label for="date_of_apporoval">Date Of Approval <span
                                                    class="danger">*</span></label>

                                            <input type="date" name="date_of_apporoval" id="date_of_apporoval"
                                                min="{{ date('Y-m-d') }}" class="form-control"
                                                value="{{ !empty($eot) ? $eot->date_of_apporoval : '' }}" />

                                        </div>

                                        @if ($errors->has('date_of_apporoval'))
                                            <span
                                                class="text-danger error">{{ $errors->first('date_of_apporoval') }}</span>
                                        @endif

                                    </div>

                                </div>

                            </section>

                        </form>

                    </div>

                </div>

            </div>



            <!-- /.col -->

        </div>

        <!-- /.row -->

    </section>

    <!-- /.content -->

@endsection



@section('flash')

    @include('admin.flash_message.message')

@endsection

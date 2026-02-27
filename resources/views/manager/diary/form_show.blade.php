@extends('layouts.manager.master.master',['layout'=>'diary'])
@section('title', 'NEO Create Daily Diary Entry')
@section('content')
<section class="content diary">
<style>
    .visitor {
        border-right: 2px solid #cfcfcf;
        padding: 23px; 
    }
    </style>
    <div class="content-header">
        <div class="d-flex align-items-center">
            <div class="me-auto">
                <h3 class="page-title">Create Daily Diary Entry</h3>
            </div>
            <div class="float-end">
                <a href="javascript:history.back()" class="btn btn-primary text-uppercase"><i class="fa-solid fa-arrow-left"></i>Back</a>
            </div>
       </div>
    </div>
    <section class="content dailydiaryentry-labour-section-plant">
        <div class="row mb-3">
            <div class="col-md-2">
               <label>Date</label>
               <input type="text" class="form-control" name="dairy_date" readonly value="{{ date('d-m-Y',strtotime($date)) }}">
            </div>
            <div class="col-md-2">
               <label>Day</label>
               <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $day }}">
            </div>
            <div class="col-md-2">
               <label>Prepared By</label>
               <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $user->name }}">
            </div>
        </div>
        <div class="title-labour-entry-page">
            <h2 class="text-uppercase text-center">Forms</h2>
         </div>
        
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-2">
                    
                    @php
                        $weatherConditions = isset($formData) && isset($formData->weather_conditions) && $formData->weather_conditions ? json_decode($formData->weather_conditions, true) : [];

                    @endphp
                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="mb-3 text-center">WEATHER CONDITIONS</h2>
                            <div class="mb-3 ">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="sun" name="weather_conditions[]" disabled value="sun" 
                                    @if(isset($weatherConditions) && in_array('sun', $weatherConditions)) checked @else disabled @endif >
                                    <label for="sun" class="custom-control-label"><Strong>SUN</Strong></label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="wind" name="weather_conditions[]" disabled value="wind" 
                                    @if(isset($weatherConditions) && in_array('wind', $weatherConditions)) checked @else disabled @endif >
                                    <label for="wind" class="custom-control-label"><Strong>WIND</Strong></label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="hot" name="weather_conditions[]" disabled value="hot"
                                    @if(isset($weatherConditions) && in_array('hot', $weatherConditions)) checked @else disabled @endif >
                                    <label for="hot" class="custom-control-label"><Strong>HOT</Strong></label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="rain" name="weather_conditions[]" disabled value="rain" 
                                    @if(isset($weatherConditions) && in_array('rain', $weatherConditions)) checked @else disabled @endif >
                                    <label for="rain" class="custom-control-label"><Strong>RAIN</Strong></label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="showers" name="weather_conditions[]" disabled value="showers" 
                                    @if(isset($weatherConditions) && in_array('showers', $weatherConditions)) checked @else disabled @endif >
                                    <label for="showers" class="custom-control-label"><Strong>SHOWERS</Strong></label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="dust" name="weather_conditions[]" disabled value="dust"
                                    @if(isset($weatherConditions) && in_array('dust', $weatherConditions)) checked @else disabled @endif >
                                    <label for="dust" class="custom-control-label"><Strong>DUST</Strong></label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="cloudy" name="weather_conditions[]" disabled value="cloudy"
                                    @if(isset($weatherConditions) && in_array('cloudy', $weatherConditions)) checked @else disabled @endif >
                                    <label for="cloudy" class="custom-control-label"><Strong>CLOUDY</Strong></label>
                                </div>
                            </div>
                            <h2 class="mb-3 text-center">NUMBER OF PERSONNEL ON SITE</h2>
                            <div class="custom-control text-center">
                                <input class="col-2 " type="text" id="track_qty" readonly name="number_of_personnels" value="{{ $formData->number_of_personals }}">
                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-md-10">
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-5">
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" type="checkbox" disabled id="prestart_meeting" name="prestart_meeting" @if($formData->prestart_meeting) checked @else disabled @endif>
                                                <label for="prestart_meeting">PRESTART MEETING</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            @if($formData->prestart_meeting)
                                                {{-- <img src="{{ asset('storage/diary/form/' . $formData->prestart_meeting) }}" alt="Prestart Meeting"   style="max-width: 60%; height: 60%;"> --}}
                                                <a href="{{ asset('storage/diary/form/' .$formData->prestart_meeting) }}" target="_blank">
                                                    View File
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" disabled type="checkbox" id="staff_induction" name="staff_induction" @if($formData->staff_inductions) checked @else disabled @endif>
                                                <label for="staff_induction">STAFF INDICATIONS</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            @if($formData->staff_inductions)
                                                {{-- <img src="{{ asset('storage/diary/form/' . $formData->staff_inductions) }}" alt="Prestart Meeting"   style="max-width: 60%; height: 60%;"> --}}
                                                <a href="{{ asset('storage/diary/form/' .$formData->staff_inductions) }}" target="_blank">
                                                    View File
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" disabled type="checkbox" id="incident_reports" name="incident_reports" @if($formData->incident_reports) checked @else disabled @endif>
                                                <label for="incident_reports">INCIDENT REPORTS</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            @if($formData->incident_reports)
                                                {{-- <img src="{{ asset('storage/diary/form/' . $formData->incident_reports) }}" alt="Prestart Meeting"   style="max-width: 60%; height: 60%;"> --}}
                                                <a href="{{ asset('storage/diary/form/' .$formData->incident_reports) }}" target="_blank">
                                                    View File
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" disabled type="checkbox" id="toolbox_meeting" name="toolbox_meeting" @if($formData->toolbox_meeting) checked @else disabled @endif>
                                                <label for="toolbox_meeting">TOOLBOX MEETING</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            @if($formData->toolbox_meeting)
                                                {{-- <img src="{{ asset('storage/diary/form/' . $formData->toolbox_meeting) }}" alt="Prestart Meeting"   style="max-width: 60%; height: 60%;"> --}}
                                                <a href="{{ asset('storage/diary/form/' .$formData->toolbox_meeting) }}" target="_blank">
                                                    View File
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" disabled type="checkbox" id="site_audit" name="site_audit"  @if($formData->site_audit) checked @else disabled @endif>
                                                <label for="site_audit">SITE AUDIT</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            @if($formData->site_audit)
                                                {{-- <img src="{{ asset('storage/diary/form/' . $formData->site_audit) }}" alt="Prestart Meeting"   style="max-width: 60%; height: 60%;"> --}}
                                                <a href="{{ asset('storage/diary/form/' .$formData->site_audit) }}" target="_blank">
                                                    View File
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" disabled type="checkbox" id="plant_movement_record" name="plant_movement_record" @if($formData->plant_movement_report) checked @else disabled @endif>
                                                <label for="plant_movement_record">PLANT MOVEMENT RECORD</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            @if($formData->plant_movement_report)
                                                {{-- <img src="{{ asset('storage/diary/form/' . $formData->plant_movement_report) }}" alt="Prestart Meeting"   style="max-width: 60%; height: 60%;"> --}}
                                                <a href="{{ asset('storage/diary/form/' .$formData->site_audit) }}" target="_blank">
                                                    View File
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" disabled type="checkbox" id="weekly_site_inspection" name="weekly_site_inspection" @if($formData->weekly_site_inspection) checked @else disabled @endif>
                                                <label for="weekly_site_inspection">WEEKLY SITE INSPECTION</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            @if($formData->weekly_site_inspection)
                                                {{-- <img src="{{ asset('storage/diary/form/' . $formData->weekly_site_inspection) }}" alt="Prestart Meeting"   style="max-width: 60%; height: 60%;"> --}}
                                                <a href="{{ asset('storage/diary/form/' .$formData->weekly_site_inspection) }}" target="_blank">
                                                    View File
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-3">
                        @if(isset($dailyFormVisitors) && $dailyFormVisitors)
                            <div class="card-body">
                                <div class="row">
                                    <!-- Show Visitors to Site only once -->
                                    <div class="col-md-8">
                                        <h5>Visitors to Site</h5>
                                    </div>
                                </div>
                            </div>
                                @foreach($dailyFormVisitors as $k => $dailyFormVisitor)
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="row visitor">
                                                <div class="col-4">
                                                    @if($loop->first)
                                                        <label for="region" class="form-label">Name</label>
                                                    @endif
                                                    <input type="text" class="form-control" placeholder="Name" name="visitor_name" value="{{ $dailyFormVisitor->visitor_name }}" readonly>
                                                </div>
                                                <div class="col-4">
                                                    @if($loop->first)
                                                        <label for="region" class="form-label">Organisation</label>
                                                    @endif
                                                    <input type="text" class="form-control" placeholder="Organisation" name="visitor_organisation" value="{{ $dailyFormVisitor->visitor_organisation }}" readonly>
                                                </div>
                                                <div class="col-2">
                                                    @if($loop->first)
                                                        <label for="region" class="form-label">Time In</label>
                                                    @endif
                                                    <input type="time" class="form-control" placeholder="Time In" name="time_in" value="{{ $dailyFormVisitor->time_in }}" readonly>
                                                </div>
                                                <div class="col-2">
                                                    @if($loop->first)
                                                        <label for="region" class="form-label">Time Out</label>
                                                    @endif
                                                    <input type="time" class="form-control" placeholder="Time Out" name="time_out" value="{{ $dailyFormVisitor->time_out }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    @if($loop->first)
                                        <div class="col-md-4">
                                                <h5>VARIATIONS</h5>
                                            <div class="row">
                                                <div class="col-12">
                                                    <textarea class="form-control" readonly name="variations" id="notes" rows="4" placeholder="Variations">{{ $dailyFormVisitor->variations }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                    @endif
                </div>
            </div>

                <div class="col-md-8">
                    <h5>SUMMARY OF DAY ACTIVITIES</h5>
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <textarea class="form-control" readonly name="summary_of_day" id="notes" rows="3" placeholder="SUMMARY OF DAY ACTIVITIES">{{ $formData->summary_of_day }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <h5>OTHER COMMENTS</h5>
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <textarea class="form-control" readonly name="other_comments" id="notes" rows="3" placeholder="OTHER COMMENTS">{{ $formData->other_comment }}</textarea>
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
@include('manager.flash_message.message')
@endsection

@extends('layouts.admin.master.master',['layout'=>'diary'])
@section('title', 'NEO Create Daily Diary Entry')
@section('content')
<section class="content diary">
<style>
    .visitor {
        border-right: 2px solid #cfcfcf; 
        padding: 23px; 
    }
    .dropify-wrapper {
        height: 80px !important;
    }
    .back-btn {
        font-size: 16px !important;     
        padding: 10px 20px !important;  
        height: 50px !important;        
        border: 0 !important;      
        background-color: #779c32 !important; 
        color: #fff !important;        
    }
    .checkbox-weather-conditions {
        padding: 0.75rem !important;
    }
</style>
    <div class="content-header">
        <div class="d-flex align-items-center">
            <div class="me-auto">
                <h3 class="page-title">Create Daily Diary Entry</h3>
            </div>
            {{-- <div class="float-end">
                <a href="javascript:history.back()" class="btn btn-primary text-uppercase"><i class="fa-solid fa-arrow-left"></i>Back</a>
            </div> --}}
       </div>
    </div>
    <section class="content dailydiaryentry-labour-section-plant">
        <div class="row mb-3">
            <div class="col-md-2">
               <label class="text-uppercase text-color"> Daily Diary Date</label>
               <input type="text" class="form-control" name="dairy_date" placeholder="dd-mm-yyyy" readonly value="{{ date('d-m-Y',strtotime($date)) }}">
            </div>
            <div class="col-md-2">
               <label class="text-uppercase text-color">Day</label>
               <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $day }}">
            </div>
            <div class="col-md-2">
               <label class="text-uppercase text-color">Prepared By</label>
               <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $user->name }}">
            </div>
        </div>
        <div class="title-labour-entry-page">
            <h2 class="text-uppercase text-center">Daily Forms</h2>
        </div>
        <form name="submit-diary" id="submit-diary" method="POST" action="{{ route('admin.diary.form.store',[$date,$user_id,$uid]) }}" enctype="multipart/form-data">
            @csrf
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-2">
                        <div class="card mb-3">
                            <div class="card-body checkbox-weather-conditions">
                                <h2 class="mb-3 text-center">WEATHER CONDITIONS</h2>
                                <div class="mb-3 ">
                                    <div class="custom-control custom-checkbox" >
                                        <input class="custom-control-input" type="checkbox" id="sun" name="weather_conditions[]" value="sun" >
                                        <label for="sun" class="custom-control-label"><Strong>SUN</Strong></label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="wind" name="weather_conditions[]" value="wind" >
                                        <label for="wind" class="custom-control-label"><Strong>WIND</Strong></label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="hot" name="weather_conditions[]" value="hot" >
                                        <label for="hot" class="custom-control-label"><Strong>HOT</Strong></label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="rain" name="weather_conditions[]" value="rain" >
                                        <label for="rain" class="custom-control-label"><Strong>RAIN</Strong></label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="showers" name="weather_conditions[]" value="showers" >
                                        <label for="showers" class="custom-control-label"><Strong>SHOWERS</Strong></label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="dust" name="weather_conditions[]" value="dust" >
                                        <label for="dust" class="custom-control-label"><Strong>DUST</Strong></label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="cloudy" name="weather_conditions[]" value="cloudy" >
                                        <label for="cloudy" class="custom-control-label"><Strong>CLOUDY</Strong></label>
                                    </div>
                                </div>
                                <h2 class="mb-3 text-center">NUMBER OF PERSONNEL ON SITE<span class="danger">*</span></h2>
                                <div class="custom-control text-center">
                                    <input class="col-4 " type="text" id="track_qty" min="0" name="number_of_personnels" required>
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
                                                    <input class="custom-control-input" type="checkbox" id="prestart_meeting" required name="prestart_meeting" >
                                                    <label for="prestart_meeting" id="prestart_meeting_label">PRESTART MEETING</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <input type="file" name="form[prestart_meeting][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                                                <small class="error-message"></small>
                                            </div>
                                        </div>
                                        <div class="row mb-4">
                                            <div class="col-6">
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" id="staff_induction" required name="staff_induction">
                                                    <label for="staff_induction" id="staff_induction_label">STAFF INDUCTIONS</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <input type="file" name="form[staff_indications][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                                                <small class="error-message"></small>
                                            </div>
                                        </div>
                                        <div class="row mb-4">
                                            <div class="col-6">
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" id="incident_reports" required name="incident_reports">
                                                    <label for="incident_reports" id="incident_reports_label">INCIDENT REPORTS</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <input type="file" name="form[incident_reports][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                                                <small class="error-message"></small>
                                            </div>
                                        </div>
                                        <div class="row mb-4">
                                            <div class="col-6">
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" id="toolbox_meeting" required name="toolbox_meeting">
                                                    <label for="toolbox_meeting" id="toolbox_meeting_label">TOOLBOX MEETING</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <input type="file" name="form[toolbox_meeting][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                                                <small class="error-message"></small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="row mb-4">
                                            <div class="col-6">
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" required id="site_audit" name="site_audit">
                                                    <label for="site_audit" id="site_audit_label">SITE AUDIT</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <input type="file" name="form[site_audit][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                                                <small class="error-message"></small>
                                            </div>
                                        </div>
                                        <div class="row mb-4">
                                            <div class="col-6">
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" required id="plant_movement_record" name="plant_movement_record">
                                                    <label for="plant_movement_record" id="plant_movement_record_label">PLANT MOVEMENT RECORD</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <input type="file" name="form[plant_movement_record][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                                                <small class="error-message"></small>
                                            </div>
                                        </div>
                                        <div class="row mb-4">
                                            <div class="col-6">
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input" type="checkbox" required id="weekly_site_inspection" name="weekly_site_inspection">
                                                    <label for="weekly_site_inspection" id="weekly_site_inspection_label">WEEKLY SITE INSPECTION</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <input type="file" name="form[weekly_site_inspection][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                                                <small class="error-message"></small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-1"></div>
                                </div>
                            </div>
                        </div>
                        <div class="card mb-3">
                            <div class="card-body visitor_site_add">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5>Visitors to Site</h5>
                                        <div id="visitor-container">
                                            <div class="row visitor">
                                                <div class="col-3">
                                                    <label for="region" class="form-label">Name</label>
                                                    <input type="text" class="form-control" placeholder="Name" name="visitor_data[visitor_name][]">
                                                </div>
                                                <div class="col-3">
                                                    <label for="region" class="form-label">Organisation</label>
                                                    <input type="text" class="form-control" placeholder="Organisation" name="visitor_data[visitor_organisation][]">
                                                </div>
                                                <div class="col-3">
                                                    <label for="region" class="form-label">Time In</label>
                                                    <input type="time" class="form-control" placeholder="Time In" name="visitor_data[time_in][]">
                                                </div>
                                                <div class="col-3">
                                                    <label for="region" class="form-label">Time Out</label>
                                                    <input type="time" class="form-control" placeholder="Time Out" name="visitor_data[time_out][]">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-primary mt-3" onclick="addVisitor()">Add More</button>
                                    </div>

                                    <div class="col-md-4">
                                        <h5>VARIATIONS</h5>
                                        <div class="row">
                                            <div class="col-12">
                                                <textarea class="form-control" name="visitor_data[variations][]" id="notes" rows="4" placeholder="Variations"></textarea>
                                            </div>
                                        </div>
                                    </div>  
                                </div>
                            </div>      
                        </div>
                    </div>
                    <script>
                        function addVisitor() {
                            var isFilled = true;
                            $('.visitor_site_add').first().find('input[required]').each(function() {
                                if ($(this).val().trim() === '') {
                                    isFilled = false;
                                    return false; 
                                }
                            });
                            if (!isFilled) {
                                alert("Please fill in all fields before adding more visitors.");
                                return;
                            }
                            var cardBodyClone = $('.visitor_site_add').first().clone();
                            cardBodyClone.find('input').each(function() {
                                $(this).val('');
                                $(this).attr('required', 'required'); 
                                var name = $(this).attr('name');
                                if (name) {
                                    var newName = name + '_clone';
                                    $(this).attr('name', newName);
                                }
                            });
                            cardBodyClone.find('.col-md-4').remove();
                            cardBodyClone.find('label').hide();
                            cardBodyClone.find('.col-md-2').find('button').remove();
                            cardBodyClone.find('.col-md-2').append('<button type="button" class="btn btn-danger mt-3 remove-btn">Remove</button>');
                            $('.visitor_site_add').last().after(cardBodyClone);
                            cardBodyClone.find('.remove-btn').on('click', function() {
                                $(this).closest('.visitor_site_add').remove();
                            });
                            if (typeof jQuery.validator !== 'undefined') {
                                $('form').validate().settings.ignore = ":hidden";
                            }
                        }
                        // document.addEventListener("DOMContentLoaded", function () {
                        //     const inputs = document.querySelectorAll(".visitor_site_add:first-child input[required]");
                        //     const addButton = document.querySelector("button[onclick='addVisitor()']");
                        //     function checkFields() {
                        //         let allFilled = true;
                        //         inputs.forEach(input => {
                        //             if (input.value.trim() === "") {
                        //                 allFilled = false;
                        //             }
                        //         });
                        //         addButton.disabled = !allFilled;
                        //     }
                        //     inputs.forEach(input => {
                        //         input.addEventListener("input", checkFields);
                        //     });
                        //     checkFields();
                        // });
                    </script>
                    <div class="col-md-8">
                        <h5>SUMMARY OF DAY'S ACTIVITIES</h5>
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <textarea class="form-control" name="summary_of_day" id="notes" rows="3" placeholder="SUMMARY OF DAY ACTIVITIES"></textarea>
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
                                        <textarea class="form-control" name="other_comments" id="notes" rows="3" placeholder="OTHER COMMENTS"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="fields_buttons d-flex align-items-center justify-content-center mb-3">
                    <!-- <a class="btn btn-secondary back-btn me-2" href="{{ route('admin.diary.create',[$date,$user_id,$uid]) }}">Back</a> -->
                     <a class="btn btn-secondary back-btn me-2" href="{{ route('admin.diary.create',[$date,$user_id,$uid]) }}"><i class="fa fa-arrow-left text-white"></i>Back</a>
                    <input type="submit" name="save_draft" id="save_draft" class="text-uppercase savedraft_btn me-2" value="Save Draft">
                    <input type="submit" name="submit" id="submit" class="text-uppercase submit-btn" value="Submit All">
                </div>
            </div>
        </form>
    </section>
<script>
    const trackQty = document.getElementById('track_qty');
    trackQty.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '');
    });
</script>
@endsection
@section('flash')
    @include('admin.flash_message.message')
@endsection

@extends('layouts.hseq.master.master',['layout'=>'diary'])
@section('title', 'NEO Create Daily Diary Entry')
@section('content')
<section class="content diary">
<style>
    .visitor {
        border-right: 2px solid #cfcfcf; /* You can customize the border style, color, and width as needed */
        padding: 23px; /* Optional: Add padding to create some space between the content and the border */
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
               <input type="text" class="form-control" name="dairy_date" placeholder="dd-mm-yyyy" readonly value="{{ date('d-m-Y',strtotime($date)) }}">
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
      
        <!-- Default box -->
        <form name="submit-diary" id="submit-diary" method="POST" action="{{ route('hseq.diary.form.store',[$date,$user_id,$uid]) }}" enctype="multipart/form-data">
            @csrf
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-2">

                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="mb-3 text-center">WEATHER CONDITIONS</h2>
                            <div class="mb-3 ">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="sun" name="weather_conditions[]" value="sun" >
                                    <label for="sun" class="custom-control-label"><Strong>SUN</Strong></label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="wind" name="weather_conditions[]" value="wind">
                                    <label for="wind" class="custom-control-label"><Strong>WIND</Strong></label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="hot" name="weather_conditions[]" value="hot">
                                    <label for="hot" class="custom-control-label"><Strong>HOT</Strong></label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="rain" name="weather_conditions[]" value="rain">
                                    <label for="rain" class="custom-control-label"><Strong>RAIN</Strong></label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="showers" name="weather_conditions[]" value="showers">
                                    <label for="showers" class="custom-control-label"><Strong>SHOWERS</Strong></label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="dust" name="weather_conditions[]" value="dust">
                                    <label for="dust" class="custom-control-label"><Strong>DUST</Strong></label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="cloudy" name="weather_conditions[]" value="cloudy">
                                    <label for="cloudy" class="custom-control-label"><Strong>CLOUDY</Strong></label>
                                </div>
                            </div>
                            <h2 class="mb-3 text-center">NUMBER OF PERSONNEL ON SITE</h2>
                            <div class="custom-control text-center">
                                <input class="col-2 " type="number" id="track_qty" min="0" name="number_of_personnels" >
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
                                                <input class="custom-control-input" type="checkbox" id="prestart_meeting" name="prestart_meeting">
                                                <label for="prestart_meeting">PRESTART MEETING</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <input type="file" name="form[prestart_meeting][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" type="checkbox" id="staff_induction" name="staff_induction">
                                                <label for="staff_induction">STAFF INDICATIONS</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <input type="file" name="form[staff_indications][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" type="checkbox" id="incident_reports" name="incident_reports">
                                                <label for="incident_reports">INCIDENT REPORTS</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <input type="file" name="form[incident_reports][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" type="checkbox" id="toolbox_meeting" name="toolbox_meeting">
                                                <label for="toolbox_meeting">TOOLBOX MEETING</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <input type="file" name="form[toolbox_meeting][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" type="checkbox" id="site_audit" name="site_audit">
                                                <label for="site_audit">SITE AUDIT</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <input type="file" name="form[site_audit][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" type="checkbox" id="plant_movement_record" name="plant_movement_record">
                                                <label for="plant_movement_record">PLANT MOVEMENT RECORD</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <input type="file" name="form[plant_movement_record][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-6">
                                            <div class="custom-control custom-checkbox">
                                                <input class="custom-control-input" type="checkbox" id="weekly_site_inspection" name="weekly_site_inspection">
                                                <label for="weekly_site_inspection">WEEKLY SITE INSPECTION</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <input type="file" name="form[weekly_site_inspection][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/*" class="form-control docket" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-1"></div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-3">
                        {{-- <div class="card-body visitor_site_add">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5>Visitors to Site</h5>
                                    <div class="row visitor">
                                        <div class="col-4">
                                            <label for="region" class="form-label">Name</label>
                                            <input type="text" class="form-control" placeholder="Name" name="visitor_name">
                                        </div>
                                        <div class="col-4">
                                            <label for="region" class="form-label">Organisation</label>
                                            <input type="text" class="form-control" placeholder="Organisation" name="visitor_organisation">
                                        </div>
                                        <div class="col-2">
                                            <label for="region" class="form-label">Time In</label>
                                            <input type="time" class="form-control" placeholder="Time In" name="time_in">
                                        </div>
                                        <div class="col-2">
                                            <label for="region" class="form-label">Time Out</label>
                                            <input type="time" class="form-control" placeholder="Time Out" name="time_out">
                                          </div>
                                      </div>
                                </div>

                                <div class="col-md-4">
                                    <h5>VARIATIONS</h5>
                                    <div class="row">
                                        <div class="col-12">
                                            <textarea class="form-control" name="variations" id="notes" rows="4" placeholder="Variations"></textarea>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div> --}}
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
                        
                                <div class="col-md-4">
                                    <h5>VARIATIONS</h5>
                                    <div class="row">
                                        <div class="col-12">
                                            <textarea class="form-control" name="visitor_data[variations][]" id="notes" rows="4" placeholder="Variations"></textarea>
                                        </div>
                                    </div>
                                </div>
                        
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-primary mt-3" onclick="addVisitor()">Add More</button>
                                </div>
                            </div>
                        </div>
                                              
                    </div>
                </div>
                <script>
                    function addVisitor() {
                        var cardBodyClone = $('.visitor_site_add').first().clone();
                        cardBodyClone.find('input').val('');
                        cardBodyClone.find('textarea').val('');
                        cardBodyClone.find('.col-md-2').find('button').remove();
                        cardBodyClone.find('.col-md-2').append('<button type="button" class="btn btn-danger mt-3 remove-btn">Remove</button>');
                        $('.visitor_site_add').last().after(cardBodyClone);
                        cardBodyClone.find('.remove-btn').on('click', function() {
                            $(this).closest('.visitor_site_add').remove();
                        });
                    }
                </script>

                <div class="col-md-8">
                    <h5>SUMMARY OF DAY ACTIVITIES</h5>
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

            <div class="fields_buttons">
                {{-- <input type="submit" name="save_draft" id="save_draft" class="text-uppercase savedraft_btn" value="Save Draft"> --}}
                <input type="submit" name="submit" id="submit" class="text-uppercase submit-btn" value="submit All">
             </div>
        </div>
        </form>
        <!-- /.card -->
    </section>

@endsection
@section('flash')
@include('hseq.flash_message.message')
@endsection

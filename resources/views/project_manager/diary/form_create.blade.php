@extends('layouts.project_manager.master.master',['layout'=>'diary'])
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
    <form name="submit-diary" id="submit-diary" method="POST" action="{{ route('project.manager.diary.form.store',[$date,$user_id,$uid]) }}" enctype="multipart/form-data">
            @csrf
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-2">
                    <div class="card mb-3">
                        <div class="card-body">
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
                                <input class="col-2 " type="number" id="track_qty" min="0" name="number_of_personnels" required>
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
                                                <input class="custom-control-input" type="checkbox" id="prestart_meeting" name="prestart_meeting" >
                                                <label for="prestart_meeting">PRESTART MEETING</label>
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
                                                <input class="custom-control-input" type="checkbox" id="staff_induction" name="staff_induction">
                                                <label for="staff_induction">STAFF INDICATIONS</label>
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
                                                <input class="custom-control-input" type="checkbox" id="incident_reports" name="incident_reports">
                                                <label for="incident_reports">INCIDENT REPORTS</label>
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
                                                <input class="custom-control-input" type="checkbox" id="toolbox_meeting" name="toolbox_meeting">
                                                <label for="toolbox_meeting">TOOLBOX MEETING</label>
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
                                                <input class="custom-control-input" type="checkbox" id="site_audit" name="site_audit">
                                                <label for="site_audit">SITE AUDIT</label>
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
                                                <input class="custom-control-input" type="checkbox" id="plant_movement_record" name="plant_movement_record">
                                                <label for="plant_movement_record">PLANT MOVEMENT RECORD</label>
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
                                                <input class="custom-control-input" type="checkbox" id="weekly_site_inspection" name="weekly_site_inspection">
                                                <label for="weekly_site_inspection">WEEKLY SITE INSPECTION</label>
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
                                                <label for="region" class="form-label">Name<span class="danger">*</span></label>
                                                <input type="text" class="form-control" placeholder="Name" name="visitor_data[visitor_name][]" required>
                                            </div>
                                            <div class="col-3">
                                                <label for="region" class="form-label">Organisation<span class="danger">*</span></label>
                                                <input type="text" class="form-control" placeholder="Organisation" name="visitor_data[visitor_organisation][]" required>
                                            </div>
                                            <div class="col-3">
                                                <label for="region" class="form-label">Time In<span class="danger">*</span></label>
                                                <input type="time" class="form-control" placeholder="Time In" name="visitor_data[time_in][]" required>
                                            </div>
                                            <div class="col-3">
                                                <label for="region" class="form-label">Time Out<span class="danger">*</span></label>
                                                <input type="time" class="form-control" placeholder="Time Out" name="visitor_data[time_out][]" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        
                                <div class="col-md-4">
                                    <h5>VARIATIONS<span class="danger">*</span></h5>
                                    <div class="row">
                                        <div class="col-12">
                                            <textarea class="form-control" name="visitor_data[variations][]" id="notes" rows="4" placeholder="Variations" required></textarea>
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
                    // function addVisitor() {
                    //     var cardBodyClone = $('.visitor_site_add').first().clone();
                    //     $('.visitor_site_add').first().find('input, textarea').prop('required', true);
                    //     cardBodyClone.find('input, textarea').each(function() {
                    //         $(this).val(''); 
                    //         $(this).removeAttr('required'); 
                    //     });
                    //     cardBodyClone.find('label').hide();
                    //     cardBodyClone.find('input').val('');
                    //     cardBodyClone.find('textarea').val('');
                    //     cardBodyClone.find('.col-md-2').find('button').remove();
                    //     cardBodyClone.find('.col-md-2').append('<button type="button" class="btn btn-danger mt-3 remove-btn">Remove</button>');
                    //     $('.visitor_site_add').last().after(cardBodyClone);
                    //     cardBodyClone.find('.remove-btn').on('click', function() {
                    //         $(this).closest('.visitor_site_add').remove();
                    //     });
                    // }

                    // function addVisitor() {
                    //     var cardBodyClone = $('.visitor_site_add').first().clone();
                    //     cardBodyClone.find('h5').each(function() {
                    //         $(this).text('');
                    //     });
                    //     cardBodyClone.find('input, textarea').each(function() {
                    //         $(this).val('');
                    //         $(this).removeAttr('required');
                    //     });
                    //     cardBodyClone.find('label').hide();
                    //     cardBodyClone.find('.col-md-2').find('button').remove();
                    //     cardBodyClone.find('.col-md-2').append('<button type="button" class="btn btn-danger mt-3 remove-btn">Remove</button>');
                    //     $('.visitor_site_add').last().after(cardBodyClone);
                    //     cardBodyClone.find('.remove-btn').on('click', function() {
                    //         $(this).closest('.visitor_site_add').remove();
                    //     });
                    // }

                    // function addVisitor() {
                    //     var cardBodyClone = $('.visitor_site_add').first().clone();
                    //     cardBodyClone.find('h5').each(function() {
                    //         $(this).text('');
                    //     });
                    //     cardBodyClone.find('input, textarea').each(function() {
                    //         $(this).val(''); 
                    //         $(this).attr('required', 'required'); 
                    //         var name = $(this).attr('name');
                    //         if (name) {
                    //             var newName = name + '_clone'; 
                    //             $(this).attr('name', newName);
                    //         }
                    //     });
                    //     cardBodyClone.find('label').hide();
                    //     cardBodyClone.find('.col-md-2').find('button').remove();
                    //     cardBodyClone.find('.col-md-2').append('<button type="button" class="btn btn-danger mt-3 remove-btn">Remove</button>');
                    //     $('.visitor_site_add').last().after(cardBodyClone);
                    //     cardBodyClone.find('.remove-btn').on('click', function() {
                    //         $(this).closest('.visitor_site_add').remove();
                    //     });
                    //     if (typeof jQuery.validator !== 'undefined') {
                    //         $('form').validate().settings.ignore = ":hidden";
                    //     }
                    // }



function addVisitor() {
    // Validate if all fields in the first visitor row are filled
    var isFilled = true;
    $('.visitor_site_add').first().find('input[required]').each(function() {
        if ($(this).val().trim() === '') {
            isFilled = false;
            return false; // Break loop early if an empty field is found
        }
    });

    if (!isFilled) {
        alert("Please fill in all fields before adding more visitors.");
        return;
    }

    var cardBodyClone = $('.visitor_site_add').first().clone();

    // Clear input fields but NOT the textarea
    cardBodyClone.find('input').each(function() {
        $(this).val('');
        $(this).attr('required', 'required'); 
        var name = $(this).attr('name');
        if (name) {
            var newName = name + '_clone';
            $(this).attr('name', newName);
        }
    });

    // Remove the VARIATIONS section (label + textarea)
    cardBodyClone.find('.col-md-4').remove();

    // Hide labels inside the cloned section
    cardBodyClone.find('label').hide();

    // Remove the existing button and add a remove button
    cardBodyClone.find('.col-md-2').find('button').remove();
    cardBodyClone.find('.col-md-2').append('<button type="button" class="btn btn-danger mt-3 remove-btn">Remove</button>');

    // Append the cloned visitor entry after the last one
    $('.visitor_site_add').last().after(cardBodyClone);

    // Attach event listener to the remove button
    cardBodyClone.find('.remove-btn').on('click', function() {
        $(this).closest('.visitor_site_add').remove();
    });

    // Ensure form validation works
    if (typeof jQuery.validator !== 'undefined') {
        $('form').validate().settings.ignore = ":hidden";
    }
}

// Disable "Add More" button if fields are not filled
document.addEventListener("DOMContentLoaded", function () {
    const inputs = document.querySelectorAll(".visitor_site_add:first-child input[required]");
    const addButton = document.querySelector("button[onclick='addVisitor()']");

    function checkFields() {
        let allFilled = true;
        inputs.forEach(input => {
            if (input.value.trim() === "") {
                allFilled = false;
            }
        });
        addButton.disabled = !allFilled;
    }

    inputs.forEach(input => {
        input.addEventListener("input", checkFields);
    });

    checkFields();
});



                    // function addVisitor() {
                    //     // Create new row for visitor form fields
                    //     var newVisitorRow = `
                    //         <div class="row visitor">
                    //             <div class="col-3">
                    //                 <label for="visitor_name" class="form-label">Name<span class="danger">*</span></label>
                    //                 <input type="text" class="form-control" placeholder="Name" name="visitor_data[visitor_name][]" required>
                    //             </div>
                    //             <div class="col-3">
                    //                 <label for="visitor_organisation" class="form-label">Organisation<span class="danger">*</span></label>
                    //                 <input type="text" class="form-control" placeholder="Organisation" name="visitor_data[visitor_organisation][]" required>
                    //             </div>
                    //             <div class="col-3">
                    //                 <label for="time_in" class="form-label">Time In<span class="danger">*</span></label>
                    //                 <input type="time" class="form-control" placeholder="Time In" name="visitor_data[time_in][]" required>
                    //             </div>
                    //             <div class="col-3">
                    //                 <label for="time_out" class="form-label">Time Out<span class="danger">*</span></label>
                    //                 <input type="time" class="form-control" placeholder="Time Out" name="visitor_data[time_out][]" required>
                    //             </div>
                    //         </div>
                    //     `;

                    //     // Create new textarea for variations
                    //     var newVariation = `
                    //         <div class="row">
                    //             <div class="col-12">
                    //                 <textarea class="form-control" name="visitor_data[variations][]" id="notes" rows="4" placeholder="Variations" required></textarea>
                    //             </div>
                    //         </div>
                    //     `;

                    //     // Create new remove button and wrap all in container
                    //     var newVisitorCard = `
                    //         <div class="card-body visitor_site_add">
                    //             <div class="row">
                    //                 <div class="col-md-6">
                    //                     <div id="visitor-container">
                    //                         ${newVisitorRow}
                    //                     </div>
                    //                 </div>

                    //                 <div class="col-md-4">
                    //                     ${newVariation}
                    //                 </div>

                    //                 <div class="col-md-2">
                    //                     <button type="button" class="btn btn-danger mt-3 remove-btn">Remove</button>
                    //                 </div>
                    //             </div>
                    //         </div>
                    //     `;

                    //     // Append the new form to the last .visitor_site_add
                    //     $('.visitor_site_add').last().after(newVisitorCard);

                    //     // Delegate the click event for the remove button to a parent element
                    //     $(document).on('click', '.remove-btn', function() {
                    //         $(this).closest('.visitor_site_add').remove();
                    //     });

                    //     // If jQuery validation is used, reinitialize form validation
                    //     if (typeof jQuery.validator !== 'undefined') {
                    //         $('form').validate().settings.ignore = ":hidden";
                    //     }
                    // }

                    // function addVisitor() {
                    //     // Create new row for visitor form fields
                    //     var newVisitorRow = `
                    //         <div class="row visitor">
                    //             <div class="col-3">
                    //                 <label for="visitor_name" class="form-label">Name<span class="danger">*</span></label>
                    //                 <input type="text" class="form-control" placeholder="Name" name="visitor_data[visitor_name][]" required>
                    //             </div>
                    //             <div class="col-3">
                    //                 <label for="visitor_organisation" class="form-label">Organisation<span class="danger">*</span></label>
                    //                 <input type="text" class="form-control" placeholder="Organisation" name="visitor_data[visitor_organisation][]" required>
                    //             </div>
                    //             <div class="col-3">
                    //                 <label for="time_in" class="form-label">Time In<span class="danger">*</span></label>
                    //                 <input type="time" class="form-control" placeholder="Time In" name="visitor_data[time_in][]" required>
                    //             </div>
                    //             <div class="col-3">
                    //                 <label for="time_out" class="form-label">Time Out<span class="danger">*</span></label>
                    //                 <input type="time" class="form-control" placeholder="Time Out" name="visitor_data[time_out][]" required>
                    //             </div>
                    //         </div>
                    //     `;

                    //     // Create new textarea for variations
                    //     var newVariation = `
                    //         <div class="row">
                    //             <div class="col-12">
                    //                 <textarea class="form-control" name="visitor_data[variations][]" id="notes" rows="4" placeholder="Variations" required></textarea>
                    //             </div>
                    //         </div>
                    //     `;

                    //     // Create new remove button and wrap all in container
                    //     var newVisitorCard = `
                    //         <div class="card-body visitor_site_add">
                    //             <div class="row">
                    //                 <div class="col-md-6">
                    //                     <div id="visitor-container">
                    //                         ${newVisitorRow}
                    //                     </div>
                    //                 </div>

                    //                 <div class="col-md-4">
                    //                     ${newVariation}
                    //                 </div>

                    //                 <div class="col-md-2">
                    //                     <button type="button" class="btn btn-danger mt-3 remove-btn">Remove</button>
                    //                 </div>
                    //             </div>
                    //         </div>
                    //     `;

                    //     // Append the new form to the last .visitor_site_add
                    //     $('.visitor_site_add').last().after(newVisitorCard);

                    //     // Delegate the click event for the remove button to a parent element
                    //     $(document).on('click', '.remove-btn', function() {
                    //         $(this).closest('.visitor_site_add').remove();
                    //     });

                    //     // Reinitialize form validation after adding the new fields
                    //     if (typeof jQuery.validator !== 'undefined') {
                    //         // Trigger validation on the newly added fields
                    //         $('form').validate().settings.ignore = ":hidden";
                    //         $('form').valid();  // Trigger validation manually to check the new fields
                    //     }
                    // }

                    // document.addEventListener("DOMContentLoaded", function () {
                    //     const inputs = document.querySelectorAll("#visitor-container .visitor input, #visitor-container .visitor textarea");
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


                    // document.querySelectorAll('input[type="time"]').forEach(function (timeInput) {
                    //     timeInput.addEventListener("input", function () {
                    //         if (this.value) {
                    //             this.classList.add("valid");
                    //         } else {
                    //             this.classList.remove("valid");
                    //         }
                    //         this.blur();
                    //     });
                    // });

                    // function addVisitor() {
                    //     // Get the first visitor container
                    //     let container = document.getElementById("visitor-container");

                    //     // Clone the first row (visitor entry)
                    //     let newVisitor = container.querySelector('.visitor').cloneNode(true);

                    //     // Clear input values in the cloned fields
                    //     newVisitor.querySelectorAll('input').forEach(input => {
                    //         input.value = "";
                    //     });
                        
                    //     // Add the new cloned visitor to the container
                    //     container.appendChild(newVisitor);
                    // }


                    // document.addEventListener('DOMContentLoaded', function() {
                    //     const form = document.getElementById('submit-diary');
                    //     window.addVisitor = function() {
                    //         const visitorContainer = document.getElementById('visitor-container');
                    //         const visitorRow = document.createElement('div');
                    //         visitorRow.classList.add('row', 'visitor');
                            
                    //         visitorRow.innerHTML = `
                    //             <div class="col-3">
                    //                 <label for="region" class="form-label">Name</label>
                    //                 <input type="text" class="form-control" placeholder="Name" name="visitor_data[visitor_name][]" >
                    //             </div>
                    //             <div class="col-3">
                    //                 <label for="region" class="form-label">Organisation</label>
                    //                 <input type="text" class="form-control" placeholder="Organisation" name="visitor_data[visitor_organisation][]" >
                    //             </div>
                    //             <div class="col-3">
                    //                 <label for="region" class="form-label">Time In</label>
                    //                 <input type="time" class="form-control" placeholder="Time In" name="visitor_data[time_in][]" >
                    //             </div>
                    //             <div class="col-3">
                    //                 <label for="region" class="form-label">Time Out</label>
                    //                 <input type="time" class="form-control" placeholder="Time Out" name="visitor_data[time_out][]" >
                    //             </div>
                    //         `;

                    //         visitorContainer.appendChild(visitorRow);
                    //     }
                    // });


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
@include('project_manager.flash_message.message')
@endsection

<?php
	use App\Models\ProjectCodeCategories;
	use App\Models\Projects;
?>
@extends('layouts.admin.master.master',['layout'=>'project'])
@section('title', 'NEO - ' . ucfirst($step_mode) . ' Project')
@section('content')
<div class="content-header create project">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">{{ ucfirst($step_mode) }} Project</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.project.index') }}"><i
                     class="fa fa-file-text"></i> Project List </a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> {{ ucfirst($step_mode) }} Project</li>
               </ol>
            </nav>
         </div>
      </div>
	  <div class="float-end">
		 <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
	  </div>
   </div>
</div>
<section class="content">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <div class="box-body wizard-content">
            <form  name="add-project" class="add-project tab-wizard vertical wizard-circle" action="{{ route('admin.project.store') }}" id="project_submit" enctype="multipart/form-data">
					<input type="hidden" name="project_id" id="project_id" value="{{ (!empty($project)) ? $project->id : '' }}" />
					<input type="hidden" name="form_step" id="form_step" value="{{ (!empty($project)) ? $project->step : 0 }}" />
					<input type="hidden" name="final_step" id="final_step" value="{{ route('admin.project.index') }}" />
					<input type="hidden" name="step_mode" id="step_mode" value="{{ $step_mode }}" />
					<h6>Project Details</h6>
					<section>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="project_id" class="form-label">Project Code <span class="danger">*</span></label>
    								<input type="text" name="project_code_id" id="project_id" class="form-control required" value="{{ old('project_code_id', $generatedProjectId) }}" placeholder="NEOP123" readonly />
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="project_name" class="form-label">Project Name <span class="danger">*</span></label>
									<input type="text" name="project_name" id="project_name" class="form-control required" value="{{ (!empty($project)) ? $project->project_name : '' }}" placeholder="TYPE" />
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6"> 
								<div class="form-group">
									<label for="region" class="form-label">Region<span class="danger">*</span></label>
									<select class="form-select required change-region @if($step_mode == 'edit') not-editable @endif" id="region" name="region" data-route="{{ route('admin.project.number.generate') }}">
										<option value="">Select Region</option>
										@if($project_regions)
											@foreach ($project_regions as $region)
												<option value="{{ $region->id }}" @if(!empty($project) && $project->project_region == $region->id) selected @endif>{{$region->name }}</option>
											@endforeach
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="project_number" class="form-label">Assigned Project Number<span class="danger">*</span></label>
									<input type="text" class="form-control required" id="project_number" name="project_number" readonly placeholder="Assigned Project Number" value="{{ (!empty($project)) ? $project->project_number : '' }}"/> 
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label for="project_description" class="form-label">Project Description</label>
									<textarea name="project_description" class="form-control"  required id="project_description" rows="10">{{ (!empty($project)) ? $project->project_description : '' }}</textarea>
								</div>
								<label id="project_description-error" class="error" for="project_description"></label>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label for="project_address" class="form-label">Project Location</label>
									<textarea name="project_address" class="form-control"  required id="project_address" rows="10">{{ (!empty($project)) ? $project->project_address : '' }}</textarea>
								</div>
								<label id="project_address-error" class="error" for="project_address"></label>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label for="project_notes" class="form-label">Project Notes<span class="danger">*</span></label>
									<textarea name="project_notes" class="form-control"  required id="project_notes" rows="10">{{ (!empty($project)) ? $project->project_notes : '' }}</textarea>
								</div>
								<label id="project_notes-error" class="error" for="project_notes"></label>
							</div>
						</div>
					</section>
					<!-- Step 2 -->
					<h6>Client Details</h6>
					<section>
						<div class="row">
							<div class="col-md-12">
								<div class="row">
									@if ($clients)
										<div class="col-md-8">
											<div class="form-group">
												<label for="Client" class="form-label">Client As Per Contract<span class="danger">*</span></label>
												<select name="client_id" id="client_id" class="form-select required" data-url="{{ route('admin.project.get.client') }}">
													<option value="">Select Client</option>
													@foreach ($clients as $client)
														<option value="{{ $client->id }}" @if(!empty($project) && $project->client_id == $client->id) selected @endif>{{ Str::title($client->client_name) }}</option>
													@endforeach
												</select>
												<div id="client_id-error" class="server-error"></div>
											</div>
										</div>
									@endif
									<div class="@if($clients)col-md-4 @else col-md-6 @endif new-client-section">
										<div class="form-group">
											<a class="btn btn-primary add-client"><i class="fa fa-plus"></i> Add New </a>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="client_representative" class="form-label">Client Rep <span class="danger">*</span></label>
									<input type="text" class="form-control required" name="client_representative" id="client_representative" placeholder="Client Rep" value="{{ (!empty($project)) ? $project->client_representative : '' }}"/>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="client_rep_email" class="form-label">Email<span class="danger">*</span></label>
									<input type="email" class="form-control required" name="client_rep_email" id="client_rep_email"  placeholder="Email Address" value="{{ (!empty($project)) ? $project->client_rep_email : '' }}" />
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="superintendent" class="form-label">Superintendent<span class="danger">*</span></label>
									<input type="text" class="form-control required" name="superintendent" id="superintendent"  value="{{ (!empty($project)) ? $project->superintendent : '' }}" placeholder="Superintendent">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-4">
								<div class="form-group">
									<label for="superintendent_rep" class="form-label">Superintendent Rep<span class="danger">*</span></label>
									<input type="text" class="form-control required" name="superintendent_rep" id="superintendent_rep"  value="{{ (!empty($project)) ? $project->superintendent : '' }}" placeholder="Superintendent">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="superintendent_rep_email" class="form-label">Email<span class="danger">*</span></label>
									<input type="email" class="form-control required" name="superintendent_rep_email" id="superintendent_rep_email"  value="{{ (!empty($project)) ? $project->superintendent_rep_email : '' }}" placeholder="Superintendent">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group m-0">
									<label for="client_phone_number" class="form-label">Phone<span class="danger">*</span></label>
								</div>
								<div class="input-group">
									<span class="input-group-text"><i class="fa-solid fa-0"></i></span>
									<input type="text" class="form-control required" name="client_phone_number" id="client_phone_number" maxlength="9"  value="{{ (!empty($project)) ? $project->client_phone_number : '' }}" placeholder="Phone Number" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label for="client_address" class="form-label">Address<span class="danger">*</span></label>
									<textarea name="client_address" class="form-control"  required id="client_address" rows="10">{{ (!empty($project)) ? $project->client_address : '' }}</textarea>
								</div>
								<label id="client_address-error" class="error" for="client_address"></label>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="invoices_sent_to" class="form-label">Invoices sent to<span class="danger">*</span></label>
									<input type="email" class="form-control required" name="invoices_sent_to" id="invoices_sent_to"  placeholder="Invoices sent to" value="{{ (!empty($project)) ? $project->invoices_sent_to : '' }}" />
								</div>
							</div>
						</div>
					</section>
					<h6>Assign Project Personnel</h6>
					<section>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="int2" class="form-label">Construction Manager<span class="danger">*</span></label>
									@if($construction_managers)
									<select name="construction_manager" id="construction_manager" class="form-select required">
										<option value="">Select Construction Manager</option>
										@foreach ($construction_managers as $manager)
											<option value="{{ $manager->id }}" @if(!empty($project) && $project->construction_manager == $manager->id) selected @endif>{{ Str::title($manager->name) }}</option>
										@endforeach
									</select>
									@endif
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="project_engineer" class="form-label">Project Engineer<span class="danger">*</span></label>
									@if($project_engineers)
									<select name="project_engineer" id="project_engineer" class="form-select required">
										<option value="">Select Project Engineer</option>
										@foreach ($project_engineers as $manager)
											<option value="{{ $manager->id }}" @if(!empty($project) && $project->project_engineer == $manager->id) selected @endif>{{ Str::title($manager->name) }}</option>
										@endforeach
									</select>
									@endif
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="supervisor" class="form-label">Contract Admin<span class="danger">*</span></label>
									@if($supervisors)
									<select class="form-select required" id="contract_admin" name="contract_admin">
										<option value="">Select Contract Admin</option>
										@foreach ($contract_admins as $admin)
											<option value="{{ $admin->id }}" @if(!empty($project) && $project->contract_admin == $admin->id) selected @endif>{{ Str::title($admin->name) }}</option>
										@endforeach
									</select>
									@endif
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="supervisor" class="form-label">Assigned Supervisor<span class="danger">*</span></label>
									@if($supervisors)
									<select class="form-select required" id="supervisor" data-placeholder="Type to search supervisor" name="supervisor">
										<option value="">Select Supervisor</option>
										@foreach ($supervisors as $supervisor)
											<option value="{{ $supervisor->id }}" @if(!empty($project) && $project->supervisor == $supervisor->id) selected @endif>{{ Str::title($supervisor->name) }}</option>
										@endforeach
									</select>
									@endif
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="int2" class="form-label">Project Manager<span class="danger">*</span></label>
									@if($project_managers)
									<select name="project_manager" id="project_manager" class="form-select required">
										<option value="">Select Project Manager</option>
										@foreach ($project_managers as $manager)
											<option value="{{ $manager->id }}" @if(!empty($project) && $project->project_manager == $manager->id) selected @endif>{{ Str::title($manager->name) }}</option>
										@endforeach
									</select>
									@endif
								</div>
							</div>
						</div>
					</section>
					<h6>Contract Detail</h6>
					<section>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="contract_type" class="form-label">Contract Type<span class="danger">*</span></label>
									@if($contract_type)
										<select class="form-select required" id="contract_type" name="contract_type" >
											<option value="">Select Contract Type</option>
											@foreach($contract_type as $type)
												<option value="{{ $type->id }}" @if(!empty($project) && $project->contract_type == $type->id) selected @endif>{{ $type->value }}</option>
											@endforeach
										</select>
									@endif
								</div>
							</div>
							<div class="col-md-6 @if(!empty($project) && !empty($project->contract_type_other )) d-block @else d-none @endif">
								<div class="form-group other-value @if(!empty($project) && !empty($project->contract_type_other )) d-block @else d-none @endif">
									<label for="contract_type_other" class="form-label">Contract Type Other <span class="danger">*</span></label>
									<input type="text" class="form-control"  id="contract_type_other" name="contract_type_other" value="{{ (!empty($project)) ? $project->contract_type_other : '' }}" placeholder="Other Contract Other">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="contract_number" class="form-label">Contract Number<span class="danger">*</span></label>
									<input type="text" class="form-control" id="contract_number"  name="contract_number" placeholder="Contract Number" value="{{ (!empty($project)) ? $project->contract_number : '' }}"/>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="commencement_date" class="form-label">Commencement Date<span class="danger">*</span></label>
									<input type="text" class="form-control commencement_date @if(!empty($project) && empty(!$project->commencement_date )) edit_commencement_date @endif" id="commencement_date" name="commencement_date" placeholder="Commencement Date" value="{{ (!empty($project)) ? \Carbon\Carbon::parse($project->commencement_date)->format('d-m-Y') : '' }}" />
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="completion_date" class="form-label">Practical Completion Date<span class="danger">*</span></label>
									<input type="text" class="form-control completion_date" @if(empty($project) && empty($project->completion_date )) disabled @endif  id="completion_date" name="completion_date" placeholder="Practical Completion Date" value="{{ (!empty($project)) ? \Carbon\Carbon::parse($project->completion_date)->format('d-m-Y') : '' }}" />
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="payment_term" class="form-label">Payment Terms<span class="danger">*</span></label>
									<select class="form-select" id="payment_term" name="payment_term">
										<option value="">Select Payment Terms</option>
										@if($payment_terms)
											@foreach ($payment_terms as $term)
												@if (str_contains($term->value, 'EOM')) 
													<option value="{{ $term->id }}" @if(!empty($project) && $project->payment_term == $term->id) selected @endif>{{ $term->value }}</option>
												@elseif((int) $term->value > 0)
													<option value="{{ $term->id }}" @if(!empty($project) && $project->payment_term == $term->id) selected @endif>{{ $term->value }} Days</option>
												@else
													<option value="{{ $term->id }}" @if(!empty($project) && $project->payment_term == $term->id) selected @endif>{{ $term->value }} Day</option>
												@endif
											@endforeach
											<option value="other" @if(!empty($project) && $project->payment_term == 'other') selected @endif>Other</option>
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group other-value @if(!empty($project) && !empty($project->payment_term_other )) d-block @else d-none @endif">
									<label for="payment_term_other" class="form-label">Other Payment Terms <span class="danger">*</span></label>
									<input type="text" class="form-control float"  id="payment_term_other" name="payment_term_other" value="{{ (!empty($project)) ? $project->payment_term_other : '' }}" placeholder="Other Payment Terms" onkeypress="return event.charCode >= 8&& event.charCode <= 57" >
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="claims_certification_period" class="form-label">Claims Certification Period<span class="danger">*</span></label>
									<select class="form-select" id="claims_certification_period" name="claims_certification_period">
										<option value="">Select Payment Terms</option>
										@if($payment_terms)
											@foreach ($payment_terms as $term)
												@if (str_contains($term->value, 'EOM')) 
													<option value="{{ $term->id }}" @if(!empty($project) && $project->claims_certification_period == $term->id) selected @endif>{{ $term->value }}</option>
												@elseif((int) $term->value > 0)
													<option value="{{ $term->id }}" @if(!empty($project) && $project->claims_certification_period == $term->id) selected @endif>{{ $term->value }} Days</option>
												@else
													<option value="{{ $term->id }}" @if(!empty($project) && $project->claims_certification_period == $term->id) selected @endif>{{ $term->value }} Day</option>
												@endif
											@endforeach
											<option value="other" @if(!empty($project) && $project->claims_certification_period == 'other') selected @endif>Other</option>
										@endif
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group other-value @if(!empty($project) && !empty($project->claims_certification_period_other )) d-block @else d-none @endif">
									<label for="claims_certification_period_other" class="form-label">Other Claims Certification Period <span class="danger">*</span></label>
									<input type="text" class="form-control"  id="claims_certification_period_other" name="claims_certification_period_other" value="{{ (!empty($project)) ? $project->claims_certification_period_other : '' }}" placeholder="Other Claims Certification Period">
								</div>
							</div>					
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">	
									<label for="defect_liability_period" class="form-label">Defects Liability Period<span class="danger">*</span></label>
									<select class="form-select required" id="defect_liability_period" name="defect_liability_period">
										<option value="">Select Payment Terms</option>	
										<option value="Not Applicable" @if(!empty($project) && $project->defect_liability_period == "Not Applicable") selected @endif>Not Applicable</option>	
										<option value="26 Weeks" @if(!empty($project) && $project->defect_liability_period == "26 Weeks") selected @endif>26 Weeks</option>	
										<option value="52 Weeks" @if(!empty($project) && $project->defect_liability_period == "52 Weeks") selected @endif>52 Weeks</option>
										<option value="104 Weeks" @if(!empty($project) && $project->defect_liability_period == "104 Weeks") selected @endif>104 Weeks</option>														
									</select>
								</div>
							</div>
							<div class="col-md-6 d-flex justify-content-center align-items-center">
							    <div class="form-group d-flex mb-0">
							        <div class="principal me-3 d-flex align-items-center">
							            <input type="checkbox" id="md_checkbox_4" checked="" name="contractor" value="1">
							            <label for="md_checkbox_4" class="form-label ms-2">Principal Contractor </label>
							        </div>
							        <div class="sub d-flex align-items-center">
							            <input type="checkbox" id="md_checkbox_3" name="contractor" value="2">
							            <label for="md_checkbox_3" class="form-label ms-2">Subcontractor </label>
							        </div>
							    </div>
							    <label id="contractor-error" class="text-danger" for="contractor" style="display: none;"></label>
							</div>
						</div>
					</section>
               <h6>Contract Value</h6>
					<section>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<input type="checkbox" id="lump_sum" name="project_type" 
										@if(!empty($project) && ($project->lump_sum == 1)) checked @endif value="1" />
									<label for="lump_sum" class="form-label">Lump Sum</label> 
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<input type="checkbox" id="schedule_of_rate" name="project_type" 
										@if(!empty($project) && ($project->schedule_of_rate == 1)) checked @endif value="1" />
									<label for="schedule_of_rate" class="form-label">Schedule Of Rates</label> 
								</div>
							</div>
						</div>
						<div class="row" id="parent_row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="contract_value" class="form-label">Contract Value <span id="contract_gst_text"></span> (Inc GST) <span> <span class="danger">*</span></label> 
									<input type="number" class="form-control required" id="contract_value" name="contract_value" placeholder="Contract Value" data-gstrate="{{ $gst_rate->rate }}" value="{{ (!empty($project)) ? $project->contract_value : '' }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="contract_value_gst" class="form-label">Contract Value <span id="contract_gst_text"></span> (Ex GST) <span class="danger">*</span></label> 
									<input type="number" class="form-control required" id="contract_value_gst" name="contract_value_gst" readonly value="{{ (!empty($project)) ? $project->contract_value_gst : '' }}" placeholder="" />
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="provisional_sum_total" class="form-label">Provisional Sum Total <span id="contract_gst_text"></span> (Inc GST) <span> <span class="danger">*</span></label> 
									<input type="number" class="form-control required" id="provisional_sum_total" name="provisional_sum_total" data-gstrate="{{ $gst_rate->rate }}" value="{{ (!empty($project)) ? $project->provisional_sum_total : '' }}" placeholder="Provisional Sum Total" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="provisional_sum_total_gst" class="form-label">Provisional Sum Total <span id="contract_gst_text"></span> (Ex GST) <span> <span id="provisional_sum_total_text"></span> <span class="danger">*</span></label> 
									<input type="number" class="form-control required" id="provisional_sum_total_gst" name="provisional_sum_total_gst" readonly  value="{{ (!empty($project)) ? $project->provisional_sum_total_gst : '' }}" placeholder="" />
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="assign_profit_margin" class="form-label">Assign Profit Margin <span id="contract_gst_text"></span> (%) <span> <span class="danger">*</span></label> 
									<input type="text" class="form-control required" id="assign_profit_margin" name="assign_profit_margin" placeholder="" data-gstrate="{{ $gst_rate->rate }}" value="{{ (!empty($project)) ? $project->assign_profit_margin : '' }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="assign_profit_margin_gst" class="form-label">Budget Value (EX GST) <span id="contract_gst_text"></span>  <span class="danger">*</span></label> 
									<input type="text" class="form-control required" id="assign_profit_margin_value" name="assign_profit_margin_value" readonly value="{{ (!empty($project)) ? $project->assign_profit_margin_value : '' }}" placeholder="" />
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="insurance_percentage" class="form-label">Insurance Percentage <span id="contract_gst_text"></span> (%) <span> <span class="danger">*</span></label> 
									<input type="text" class="form-control required" id="insurance_percentage" name="insurance_percentage" placeholder="" data-gstrate="{{ $gst_rate->rate }}" value="{{ (!empty($project)) ? $project->insurance_percentage : '' }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="insurance_percentage_gst" class="form-label">Insurance Value (Ex. GST)<span id="contract_gst_text"></span> <span class="danger">*</span></label> 
									<input type="text" class="form-control required" id="insurance_percentage_value" name="insurance_percentage_value" readonly value="{{ (!empty($project)) ? $project->insurance_percentage_value : '' }}" placeholder="" />
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="profit_value_gst" class="form-label">Profit Value<span id="profit_value_text"></span> <span class="danger">*</span></label> 
									<input type="text" class="form-control" id="profit_value" name="profit_value" readonly value="{{ (!empty($project)) ? $project->profit_value : '' }}" placeholder="" required />
								</div>
							</div>
						</div>
					</section>
               <h6>Bank Guarantee</h6>
					<section>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label for="bank_guarantee_required" class="form-label">Bank Guarantee Required? <span class="danger">*</span></label>
									<div class="bank_yes">
										<input type="checkbox" id="yes" name="bank_guarantee_required" value="1" @if(!empty($project) && ($project->bank_guarantee_required == 1 && $project->bank_guarantee_required != null )) checked @endif />
										<label for="yes" class="form-label">Yes</label>
									</div>
									<div class="bank_no">
										<input type="checkbox" id="no" name="bank_guarantee_required" value="0" @if(!empty($project) && ($project->bank_guarantee_required == 0 && $project->bank_guarantee_required != null)) checked @endif />
										<label for="no" class="form-label">No</label>
									</div>
								</div>
								<label id="bank_guarantee_required-error" class="text-danger" for="bank_guarantee_required"></label>
							</div>
						</div>
						<div class="row practical_completion">
							<div class="col-md-3">
								<div class="form-group">
									<label for="practical_completion" class="form-label">Practical Completion<span class="danger">*</span></label>
									<select name="practical_completion" id="practical_completion" class="form-select required" data-action="{{ route('admin.project.get.cash.retentions.amt') }}">
										<option value="">Select Practical Completion</option>
										<option value="0" @if(!empty($project) && $project->practical_completion!=null && $project->practical_completion == 0) selected @endif>0%</option>
										<option value="2.5" @if(!empty($project)  && $project->practical_completion!=null && $project->practical_completion == 2.5) selected @endif>2.5%</option>
										<option value="5" @if(!empty($project)  && $project->practical_completion!=null && $project->practical_completion == 5) selected @endif>5%</option>
										<option value="custom" @if(!empty($project)  && $project->practical_completion!=null && $project->practical_completion == 'custom') selected @endif>Custom</option>
									</select>
								</div>
							</div>
							<div class="col-md-3 custom_practical_completion @if(!empty($project) && !empty($project->custom_practical_completion)) d-block @else d-none @endif">
								<div class="form-group">
									<label for="custom_practical_completion" class="form-label">Custom Percentage</label>
									<input type="text" name="custom_practical_completion" id="custom_practical_completion" class="form-control" placeholder="Custom Percentage" value="{{ (!empty($project)) ? $project->custom_practical_completion : '' }}" oninput="if (parseFloat(this.value) > 99.99) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" />
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="practical_completion_amount" class="form-label"></label>
									 <input type="text" readonly name="practical_completion_amount" id="practical_completion_amount" value="{{ (!empty($project)) ? $project->practical_completion_amount : '' }}" class="form-control" />
								</div>
							</div>
						</div>
						<div class="row final_completion">
							<div class="col-md-3">
								<div class="form-group">
									<label for="final_completion" class="form-label">Final Completion<span class="danger">*</span></label>
									<select name="final_completion" id="final_completion" class="form-select required" data-action="{{ route('admin.project.get.cash.retentions.amt') }}">
										<option value="">Select Final Completion</option>
										<option value="0" @if(!empty($project)  && $project->final_completion!=null && $project->final_completion == 0) selected @endif>0%</option>
										<option value="2.5" @if(!empty($project) && $project->final_completion!=null && $project->final_completion == 2.5) selected @endif>2.5%</option>
										<option value="5" @if(!empty($project) && $project->final_completion!=null && $project->final_completion == 5) selected @endif>5%</option>
										<option value="custom" @if(!empty($project) && $project->final_completion!=null && $project->final_completion == 'custom') selected @endif>Custom</option>
									</select>
								</div>
							</div>
							<div class="col-md-3 custom_final_completion @if(!empty($project) && !empty($project->custom_final_completion)) d-block @else d-none @endif">
								<div class="form-group">
									<label for="custom_final_completion" class="form-label">Custom Percentage</label>
									<input type="text" name="custom_final_completion" id="custom_final_completion" class="form-control" placeholder="Custom Percentage" value="{{ (!empty($project)) ? $project->custom_final_completion : '' }}" oninput="if (parseFloat(this.value) > 99.99) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" />
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label for="final_completion_amount" class="form-label"></label>
									 <input type="text" readonly name="final_completion_amount" id="final_completion_amount"  value="{{ (!empty($project)) ? $project->final_completion_amount : '' }}" class="form-control" />
								</div>
							</div>
						</div>
					</section>
               <h6>Cash Retentions</h6>
			   <section>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="cash_retentions_required" class="form-label">Cash Retentions Required? <span class="danger">*</span></label>
							<div class="cash_yes">
								<input type="checkbox" id="cash_yes" name="cash_retentions_required" value="1" @if(!empty($project) && ($project->cash_retentions_required == 1 && $project->cash_retentions_required != null )) checked @endif />
								<label for="cash_yes" class="form-label">Yes</label>
							</div>
							<div class="cash_no">
								<input type="checkbox" id="cash_no" name="cash_retentions_required" value="0" @if(!empty($project) && ($project->cash_retentions_required == 0 && $project->cash_retentions_required != null)) checked @endif />
								<label for="cash_no" class="form-label">No</label>
							</div>
						</div>
						<label id="cash_retentions_required-error" class="text-danger" for="cash_retentions_required"></label>
					</div>
				</div>
				<div class="row cash_practical_completion">
					<div class="col-md-3">
						<div class="form-group">
							<label for="cash_practical_completion" class="form-label">Practical Completion <span class="danger">*</span></label>
							<select name="cash_practical_completion" id="cash_practical_completion" class="form-select required" data-action="{{ route('admin.project.get.bankguarantee.amt') }}">
								<option value="">Select Practical Completion</option>
								<option value="0" @if(!empty($project) && $project->cash_practical_completion!=null && $project->cash_practical_completion == 0) selected @endif>0%</option>
								<option value="2.5" @if(!empty($project)  && $project->cash_practical_completion!=null && $project->cash_practical_completion == 2.5) selected @endif>2.5%</option>
								<option value="5" @if(!empty($project)  && $project->cash_practical_completion!=null && $project->cash_practical_completion == 5) selected @endif>5%</option>
								<option value="custom" @if(!empty($project)  && $project->cash_practical_completion!=null && $project->cash_practical_completion == 'custom') selected @endif>Custom</option>
							</select>
						</div>
					</div>
					<div class="col-md-3 custom_cash_practical_completion @if(!empty($project) && !empty($project->custom_cash_practical_completion)) d-block @else d-none @endif">
						<div class="form-group">
							<label for="custom_cash_practical_completion" class="form-label">Custom Percentage</label>
							<input type="text" name="custom_cash_practical_completion" id="custom_cash_practical_completion" class="form-control" placeholder="Custom Percentage" value="{{ (!empty($project)) ? $project->custom_cash_practical_completion : '' }}" oninput="if (parseFloat(this.value) > 99.99) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" />
						</div>
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<label for="cash_practical_completion_amount" class="form-label"></label>
							 <input type="text" readonly name="cash_practical_completion_amount" id="cash_practical_completion_amount" value="{{ (!empty($project)) ? $project->cash_practical_completion_amount : '' }}" class="form-control" />
						</div>
					</div>
				</div>
				<div class="row cash_final_completion">
					<div class="col-md-3">
						<div class="form-group">
							<label for="cash_final_completion" class="form-label">Final Completion<span class="danger">*</span></label>
							<select name="cash_final_completion" id="cash_final_completion" class="form-select required" data-action="{{ route('admin.project.get.bankguarantee.amt') }}">
								<option value="">Select Final Completion</option>
								<option value="0" @if(!empty($project)  && $project->cash_final_completion!=null && $project->cash_final_completion == 0) selected @endif>0%</option>
								<option value="2.5" @if(!empty($project) && $project->cash_final_completion!=null && $project->cash_final_completion == 2.5) selected @endif>2.5%</option>
								<option value="5" @if(!empty($project) && $project->cash_final_completion!=null && $project->cash_final_completion == 5) selected @endif>5%</option>
								<option value="custom" @if(!empty($project) && $project->cash_final_completion!=null && $project->cash_final_completion == 'custom') selected @endif>Custom</option>
							</select>
						</div>
					</div>
					<div class="col-md-3 custom_cash_final_completion @if(!empty($project) && !empty($project->custom_cash_final_completion)) d-block @else d-none @endif">
						<div class="form-group">
							<label for="custom_cash_final_completion" class="form-label">Custom Percentage</label>
							<input type="text" name="custom_cash_final_completion" id="custom_cash_final_completion" class="form-control" placeholder="Custom Percentage" value="{{ (!empty($project)) ? $project->custom_cash_final_completion : '' }}" oninput="if (parseFloat(this.value) > 99.99) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" />
						</div>
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<label for="cash_final_completion_amount" class="form-label"></label>
							 <input type="text" readonly name="cash_final_completion_amount" id="cash_final_completion_amount"  value="{{ (!empty($project)) ? $project->cash_final_completion_amount : '' }}" class="form-control" />
						</div>
					</div>
				</div>
			</section>
               <h6>Pricing Schedule</h6>
					<section>
						<div class="row pricing_schedule">
							<div class="col-md-12">
								<div class="form-group">
									<label for="pricing_schedule" class="form-label">Pricing Schedule</label>
									{{-- <input type="file" name="pricing_schedule"  id="pricing_schedule" class="form-control" data-default-file="{{ isset($fileUrl) ? $fileUrl : '' }}" required/> --}}
									<input type="file" name="pricing_schedule" id="pricing_schedule" class="form-control" data-default-file="{{ isset($fileUrl) ?$fileUrl : '' }}" {{ isset($fileUrl) ? '' : 'required' }} />
									{{-- @if ( (!empty($project)) && $project->pricing_schedules->count() > 0) --}}
										<input type="hidden" name="pricing_schedule_count" id="pricing_schedule_count" value="{{ isset($project->pricing_schedules) && $project->pricing_schedules ? $project->pricing_schedules->count() : '' }}" />
									{{-- @endif --}}
								</div>
								<label id="pricing_schedule-error1" class="pricing_schedule-error1" for="pricing_schedule" style="display:none;"></label>
								<label id="pricing_schedule-error" class="text-danger pricing_schedule-error" for="pricing_schedule"></label>
							</div>
							<div class="download_sample">
								<a href="{{asset('assets/project/pricing_schedule_sample.xlsx')}}" download class="btn btn-secondary"><i class="fa fa-download"></i> DOWNLOAD SAMPLE PRICING SCHEDULE</a>
							</div>
						</div>
					</section>
					{{-- <label id="pricing_schedule-error" class="text-danger pricing_schedule-error" for="pricing_schedule"></label> --}}
					<h6>Setup Codes</h6>
					<section>
						@if (Session::has('message'))
							<div class="alert alert-success" style="background-color: #799b3e !important" id="alert-message">
								{{ Session::get('message') }}
								<button type="button" class="close" style="margin-right: 0" data-dismiss="alert" aria-label="Close" onclick="closeAlert()">
									&times;
								</button>
							</div>
							<script>
								function closeAlert() {
									var alertMessage = document.getElementById('alert-message');
									alertMessage.style.display = 'none';
								}
							</script>
						@endif
						<div class="row">
							<div class="col-md-12">
								<h4>SET UP CODES</h4>
								<table class="table table-striped table-bordered" id="assign_code">
									<thead class="bg-success">
										<tr>
											<th>CODE</th>
											<th>DESCRIPTION </th>
											<th>ASSIGN MARGIN</th>
										</tr>
									</thead>
									@if($assign_codes)
										<tbody>
											@foreach ($assign_codes as $code)
											@php 
												if(!empty($project)){
													$assign_data = App\Models\ProjectAssignCodes::where(['project_id'=>$project->id,'code_id'=>$code->id])->first();
													if ( (!empty($project)) && $project->assign_codes->count() > 0 && !empty($assign_data)) {
														$assign_margin = $assign_data->assign_margin;
													}
													else{ 
														$assign_margin = $code->assign_margin; 
													}
												}else{
													$assign_margin = ''; 
												}
											@endphp
												<tr>
													<td>{{ $code->code_name }}</td>
													{{-- <td>{{ $code->name }}</td> --}}
													<td>
														<input type="text" class="form-control" name="desc_name[{{$code->id}}]" id="desc_name_{{ $code->name }}" value="{{ isset($code->name) && $code->name ? $code->name : $code->name }}"/>
													</td>
													<td>
														<input type="number" class="form-control" name="assign_margin[{{$code->id}}]" id="assign_margin_{{ $code->id }}" value="{{ $assign_margin }}" oninput="if (parseFloat(this.value) > 99.99) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" />
													</td>
												</tr>
											@endforeach
										</tbody>
									@endif
								</table>
							</div>
						</div>
					</section>
               		<h6>Assign Codes</h6>
					<section>
						<div class="row">
							<div class="col-md-12">
								<h4>Assign Codes</h4>
								<table class="table table-striped table-bordered" id="project_spreadsheet">
									<thead class="bg-success">
										<tr>
											<th>ITEM</th>
											<th>DESCRIPTION</th>
											<th>QTY</th>
											<th>UNIT</th>
											<th>RATE</th>
											<th>AMOUNT</th>
											<th>CODE</th>
										</tr>
									</thead>
									<?php
										$projectCodeCate = ProjectCodeCategories::get();
									?>
									<tbody data-assign-code="{{$assign_codes}}">
										@if ( (!empty($project)) && $project->pricing_schedules->count() > 0)
											@foreach ($project->pricing_schedules as $kr => $row)
												<tr>
													<td>{{ $row->item }}</td>
													{{-- <td>{{ $row->description }}</td> --}}
													<td>
														<input type="text" class="form-control code_{{$row->id}}" name="description[{{$row->id}}]" id="code_{{ $row->description }}" value="{{ isset($row->description) && $row->description ? $row->description : $row->description }}"/>
													</td>
													<td>{{ $row->qty }}</td>
													<td>{{ $row->unit }}</td>
													<td>${{ $row->rate }}</td>
													<td>${{ $row->amount }}</td>
													<td>
														@if($assign_codes)
															<select class="form-select code-select" name="code[{{$row->id}}]" data-row-id="{{ $row->id }}" id="code{{ $row->id }}" >
																@foreach ($assign_codes as $code)
																	<option value="{{ $code->id }}" data-code="{{$code->name}}" data-code-name="{{$code->code_name}}" @if($row->code == $code->code_name) selected @endif>{{ Str::limit($code->code_name,10) }}</option>
																@endforeach
															</select>
														@endif
													</td>
												</tr>
											@endforeach
										@endif
									</tbody>
								</table>
							</div>
						</div>
					</section>
               		<h6>Materials</h6>
					<section>
						<div class="row">
							<div class="col-md-12">
								<h4>MATERIALS</h4>
								<div class="action-button text-end">
                                    <a href="javascript:void(0)" class="btn btn-primary action-form add-project-material" data-modal="add-project-material-modal"><i class="fa fa-plus"></i> Add New Materials</a>
                                 </div>
								<table class="table table-striped table-bordered" id="project_materials" data-count="0" data-action="{{ route('admin.project.material.list') }}">
									<thead class="bg-success">
										<tr>
											<th>PRODUCT</th>
											<th>CATEGORY</th>
											<th>SUPPLIER</th>
											<th>UNIT</th>
											<th>RATE</th>
											<th>DOCKETS TO BE PROVIDED BY SUPPLIER?</th>
											<th>ADD TO DIARY</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody></tbody>
								</table>
							</div>
						</div>
					</section>
               <h6>Plant</h6>
			   <section>
				<div class="row">
					<div class="col-md-12">
						<h4>PLANT</h4>
						<div class="action-button text-end">
							<a href="javascript:void(0)" class="btn btn-primary action-form add-project-plant" data-plantRoute="{{ route('admin.project.plant.id.autocomplete') }}" data-modal="add-project-plant-modal"><i class="fa fa-plus"></i> Add New</a>
						 </div>
						<table class="table table-striped table-bordered" id="project_plant" data-count="0" data-action="{{ route('admin.project.plant.list') }}">
							<thead class="bg-success">
								<tr>
									<th>ASSET ID</th>
									<th>PLANT TYPE</th>
									<th>CAPACITY</th>
									<th>SUPPLIER</th>
									<th>PLANT DESCRIPTION</th>
									<th>UNIT</th>
									<th>RATE</th>
									<th>DOCKETS</th>
									<th>ADD TO DIARY</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
							</tbody>
						</table>
					</div>
				</div>
			</section>
               <h6>Labour</h6>
					<section>
						<div class="row">
							<div class="col-md-12">
								<h4>LABOUR</h4>
								<div class="action-button text-end">
									<a href="javascript:void(0)" class="btn btn-primary action-form add-project-labour" data-modal="add-project-labour-modal"><i class="fa fa-plus"></i> Add New</a>
								 </div>
								<table class="table table-striped table-bordered" id="project_labour" data-count="0" data-action="{{ route('admin.project.labour.list') }}">
									<thead class="bg-success">
										<tr>
											<th>NAME</th>
											<th>POSITION</th>
											<th>EMPLOYER</th>
											<th>EMPLOYMENT TYPE</th>
											<th>CURRENT PROJECT</th>
											<th>Region</th>
											<th>RATE</th>
											<th>ADD TO DIARY</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody></tbody>
								</table>
							</div>
						</div>
					</section>
				</form>
            </div>
         </div>
      </div>
   </div>
<script>
    var getProductUrl="{{ route('get-admin-products-withCategory') }}";
	var getAssignCodes="{{ $assign_codes }}";
</script>
</section>
@include('admin.project.modal.create_client_modal')
@include('admin.project.modal.create_project_material_modal')
@include('admin.project.modal.edit_project_material_modal')
@include('admin.project.modal.create_project_plant_modal')
@include('admin.project.modal.edit_project_plant_modal')
@include('admin.project.modal.create_project_labour_modal')
@include('admin.project.modal.edit_project_labour_modal')
@endsection
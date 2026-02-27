@extends('layouts.hr.master.master',['layout'=>'report','type'=>'document'])
@section('title', 'Document & Form Register')
@section('content')
<div class="content-header">
    <div class="d-flex align-items-center">
      <div class="me-auto">
        <h3 class="page-title text-uppercase">Document & Form Register Report</h3>
      </div>
      <div class="float-end">
        <button type="submit" class="btn btn-primary" onclick="window.history.back();"><i class="fa fa-backward"></i> Back </button>
      </div>
    </div>
</div>
<section class="content leave">
    <div class="row">
        <div class="col-xl-12 col-12">
            <div class="row align-items-start">
                <div class="col-12">
                    <h1>Documents</h1>
                    <div class="box">
                        <div class="box-body d-block px-0">

                                <form action="{{ route('hr.report.document.register') }}" method="GET">
                                    <div class="row filter_box">
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <select name="employee_name" id="employee_name" class="form-select">
                                                    <option value="" {{ (request('employee_name') === '' ) ? 'selected' : '' }}>Select User</option>
                                                    @if ($employees)
                                                        @foreach ($employees as $employee)
                                                            <option value="{{ $employee->id }}"  {{ (request('employee_name') ===  $employee->id ) ? 'selected' : '' }}>{{ $employee->name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="apply_filters_placeholder"></label>
                                            <button type="submit" class="btn btn-secondary btn-block filter-button">Apply Filters</button>
                                        </div>
                                    </div>
                                </form>
                              {{-- <div class="col-lg-4">
                                  <div class="add-eot-section">
                                      <div class="form-group">
                                          <button type="button" class="btn btn-secondary" id="downlaod_claim_payment_summary_report_button"><i class="fa-solid fa-download"></i> Download Progress Schedule</button>
                                      </div>
                                  </div>
                              </div> --}}

                            <table class="table table-responsive table-striped table-bordered" id="leave_list_table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Document Name</th>
                                        <th>Document Type</th>
                                        <th>Employee</th>
                                        <th>Submitted Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($allDocuments)
                                    @php
                                        $type=[
                                            '1'=>'Safe Work Method Statement (SWMS)',
                                            '2'=>'Job Safety Analysis (JSA)',
                                            '3'=>'Personal Protective Equipment (PPE) Register',
                                            '4'=>'Site Safety Inspection Checklist',
                                            '5'=>'Hazard Report Form',
                                            '6'=>'Incident Report Form',
                                            '7'=>'Risk Assessment Form',
                                            '8'=>'Emergency Response Plan',
                                            '9'=>'Work Health and Safety (WHS) Management Plan',
                                            '10'=>'Site Induction Checklist',
                                            '11'=>'Toolbox Meeting Record',
                                            '12'=>'Plant and Equipment Register',
                                            '13'=>'Chemical Register',
                                            '14'=>'First Aid Register',
                                ];
                                    @endphp
                                        @foreach ($allDocuments as $document)


                                            <tr>
                                                <td>{{ $document->document_title }}</td>
                                                <td>{{ $type[$document->document_type] }}</td>
                                                <td>{{ $document->user->name }}</td>
                                                <td>{{ date('d-m-Y', strtotime($document->date_submitted))  }}</td>
                                                <td>{{ $document->status }}</td>
                                            </tr>
                                        @endforeach
                                        @endif
                                </tbody>
                             </table>
                        </div>
                    </div>

                    <h1>Forms</h1>
                    <div class="box">
                        <div class="box-body d-block px-0">
                            <table class="table table-responsive table-striped table-bordered" id="leave_list_table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Weather Conditions</th>
                                        <th>Employee</th>
                                        <th>Form Type</th>
                                        <th>Visiter Name</th>
                                        <th>Visiter Organisation</th>
                                        <th>Visiter Time In</th>
                                        <th>Visiter Time Out</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($allForms)
                                    @php
                                        $formtype=[
                                            'contract_adjustment'=>'Contract Adjustment',
                                            'company_induction'=>'Company Induction',
                                            'disciplinary_action'=>'Disciplinary Action',
                                            'grievance_form'=>'Grievamce Form',
                                        ];

                                    @endphp
                                        @foreach ($allForms as $form)
                                            <tr>
                                                <?php
                                                    $weatherArray = json_decode($form->weather_conditions, true);
                                                ?>
                                                <td>
                                                    {{ isset($weatherArray) && is_array($weatherArray) ? implode(', ', array_map('ucfirst', $weatherArray)) : '' }}
                                                </td>
                                                <td>{{ $form->user->name ?? ''}}</td>
                                                <td>
                                                    {{ isset($form->formType) && isset($formtype[$form->formType->form_Type]) ? $formtype[$form->formType->form_Type] : 'Unknown' }}
                                                </td>
                                                
                                                <td>{{ $form->visitor_name}}</td>
                                                <td>{{ $form->visitor_organisation}}</td>
                                                <td>{{ $form->visitor_time_in}}</td>
                                                <td>{{ $form->visitor_time_out}}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                             </table>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
@endsection

@extends('layouts.field.master.master',['layout'=>'receipt'])
@section('title', 'NEO View Receipt Upload')
@section('content')
<section class="content receipt">
   <div class="content-header create receipt">
      <div class="d-block">
         <div class="float-start pb-2">
            <h3 class="page-title">View Receipt Upload</h3>
            <div class="d-inline-block align-items-center">
               <nav>
                  <ol class="breadcrumb">
                     <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                     <li class="breadcrumb-item" aria-current="page"><a href="{{ route('receipt.user.list') }}"><i
                           class="fa fa-file-text"></i> Receipt Request Form List </a></li>
                     <li class="breadcrumb-item active" aria-current="page"></i> View Receipt Upload</li>
                  </ol>
               </nav>
            </div>
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                     <div class="box-body d-flex">
                        <div class="@if($receipt_status)col-lg-8 recipt-left @else col-lg-12 @endif">
                           <div class="row">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="date">Date of Receipt </label>
                                    <p class="info"> {{ \Carbon\Carbon::parse($receipt->receipt_date)->format('d-m-Y') }}</p>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="employee_name">Submitted By</label>
                                    <p class="info">{{ getUserName($receipt->user_id) }}</p>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="recept_type">Receipt Type</label>
                                    <p class="info">{{ getReceptType($receipt->recept_type) }}</p>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="recept_type">Card Details</label>
                                    <p class="info">{{ getCardDetail($receipt->card_detail) }}</p>
                                 </div>
                              </div>
                              
                              {{-- <div class="col-lg-4 @if($receipt->recept_type == 1) d-block @else d-none @endif" id="card_detail">
                                 <div class="form-group">
                                    <label for="card_detail">Card Details 
                                    <p class="info">{{ getCardDetail($receipt->card_detail) }}</p>
                                 </div>
                              </div> --}}
                              @if(isset($receipt->supplier_id) && $receipt->supplier_id) 
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="recept_type">Supplier Name</label>
                                    <p class="info">{{ getSupplierName($receipt->supplier_id) }}</p>
                                 </div>
                              </div>
                              @endif
                              <div class="col-lg-4 card_photo">
                                 <div class="info info-author">
                                    <h4>Upload Photo</h4>
                                       @php 
                                          $fileName  = 'receipts/'.$receipt->user_id.'/'.$receipt->card_photo;
                                          $signature_url = Storage::url($fileName); 
                                       @endphp
                                    <div class="signature"><img  src="{{ $signature_url }}" alt="Card Photo" /></div>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="recept_type">Project</label>
                                    <p class="info">{{ $receipt->project_name }}</p>
                                 </div>
                              </div>
                              {{-- <div class="row mb-1"> --}}
                                 <div class="col-lg-4">
                                    <div class="form-group">
                                       <label for="assigned_to">Assigned to</label>
                                       <p class="info">{{ getUserName($receipt->assigned_to) }}</p>
                                    </div>
                                 </div>
                              {{-- </div> --}}
                           </div>
                           <br>
                           <div class="row mb-1" id="job_sheet_list">
                              <div class="col-12">

                                 <table class="table table-striped">
                                    <thead class="job-list">
                                       <tr class="text-center align-middle">
                                          <th style="width: 20%;">ITEM</th>
                                          <th style="width: 20%;">VALUE</th>
                                          <th style="width: 20%;">Coded To</th>
                                          <th style="width: 20%;">COST CODE</th>
                                          <th style="width: 20%;">PLANT / LABOUR / FUEL</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <tr>
                                          <td>
                                             <select class="form-control filled">
                                                <option value="">SELECT</option>
                                                <option value="all" @if($receipt->project_code == 'all') selected @endif>All</option>
                                                @if($projects)
                                                  @foreach ($projects as $project)
                                                      <option value="{{ $project['id'] }}" @if($receipt->project_code ==$project['id']) selected @endif>{{ $project['project_number'] }}</option>
                                                  @endforeach
                                                @endif
                                             </select>
                                          </td>
                                          <td>
                                             <input type="text" name="item_value" id="item_value" class="form-control filled" value="{{ $receipt->project_value }}"/>
                                          </td>
                                          <td>
                                             <select class="form-control filled">
                                                <option value="">SELECT</option>
                                                <option value="all" @if($receipt->job_number == 'all') selected @endif>All</option>
                                                <option value="1" @if($receipt->job_number == 1) selected @endif>Job 1</option>
                                                <option value="2" @if($receipt->job_number == 2) selected @endif>Job 2</option>
                                                <option value="3" @if($receipt->job_number == 3) selected @endif>Job 3</option>
                                                <option value="4" @if($receipt->job_number == 4) selected @endif>Job 4</option>
                                             </select>
                                          </td>
                                          <td>
                                             <select class="form-control filled">
                                                <option value="">SELECT</option>
                                                <option value="all" @if($receipt->job_code == 'all') selected @endif>All</option>
                                                <option value="1" @if($receipt->job_code == 1) selected @endif>PSV001</option>
                                                <option value="2" @if($receipt->job_code == 2) selected @endif>PSV002</option>
                                                <option value="3" @if($receipt->job_code == 3) selected @endif>PSV003</option>
                                                <option value="4" @if($receipt->job_code == 4) selected @endif>PSV004</option>
                                             </select>
                                          </td>
                                          <td>
                                             <div class="d-flex align-items-center gap-3">
                                                <div class="form-check">
                                                   <input class="form-check-input" type="checkbox" @if($receipt->is_plant == 1) checked @endif disabled id="is_plant">
                                                   <label class="form-check-label" for="is_plant">PLANT</label>
                                                </div>
                                                <div class="form-check">
                                                   <input class="form-check-input" type="checkbox" @if($receipt->is_labour == 1) checked @endif disabled id="is_labour">
                                                   <label class="form-check-label" for="is_labour">LABOUR</label>
                                                </div>
                                                <div class="form-check">
                                                   <input class="form-check-input" type="checkbox" @if($receipt->is_fuel == 1) checked @endif disabled id="is_fuel">
                                                   <label class="form-check-label" for="is_fuel">FUEL</label>
                                                </div>
                                             </div>
                                          </td>
                                       </tr>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                           <div class="row mb-1">
                              <div class="col-lg-6">
                                 <div class="form-group">
                                    <label for="claimed_value">Total Receipt Value (Inc. GST) </label>
                                    <p class="info">{{ $receipt->claimed_value }}</p>
                                 </div>
                              </div>
                              <div class="col-lg-6">
                                 <div class="form-group">
                                    <label for="value_ex_gst">Value (Exc. GST)</label>
                                    <p class="info">{{ $receipt->value_ex_gst }}</p>
                                 </div>
                              </div>
                              <div class="col-lg-6">
                                 <div class="form-group">
                                    <label for="value_ex_gst">Notes</label>
                                    <p class="info">{{ $receipt->notes }}</p>
                                 </div>
                              </div>
                              
                           </div>
                           
                           @if(!$receipt_status)
                              <div class="row mt-3 mb-3">
                                 <div class="col-lg-12">
                                    <div class="text-center">
                                       <a class="btn btn-primary" href="{{ route('receipt.user.list') }}">Back</a>
                                    </div>
                                 </div>
                              </div>
                           @endif
                        </div>
                        @if($receipt_status)
                           <div class="col-lg-4 recipt-right">
                              <div class="form-group">
                                 <label for="approved_date">Date</label>
                                 <p class="info">{{ \Carbon\Carbon::parse($receipt_status->approved_date)->format('d-m-Y') }}</p>
                              </div>
                              @if($receipt_status->comment)
                                 <div class="form-group comment">
                                    <label for="comment">Comment</label>
                                    <span class="info">{!! $receipt_status->comment !!}</span>
                                 </div>
                              @endif
                              <div class="form-group">
                                 <label for="signature">Signature</label>
                                 @php 
                                    $fileName = 'receipts/' . $receipt_status->action_by . '/' . $receipt_status->signature;
                                    $signature_url = Storage::url($fileName); 
                                    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                 @endphp

                                 <div class="signature">
                                    @if(in_array($extension, $image_extensions))
                                          <img src="{{ $signature_url }}" alt="Signature" style="max-width: 100%; height: auto;" />
                                    @elseif(in_array($extension, ['pdf', 'doc', 'docx']))
                                          <a href="{{ $signature_url }}" target="_blank" class="btn btn-sm btn-primary">
                                             View Signature File ({{ strtoupper($extension) }})
                                          </a>
                                    @else
                                          <span class="text-danger">Unsupported file type</span>
                                    @endif
                                 </div>
                              </div>
                              <div class="form-group status">
                                 <label for="status">Status</label>
                                 <p class="info">{{$receipt->status == 1 ? 'TO BE APPROVED' : ($receipt->status == 2 ? 'UNPROCESSED' : ($receipt->status == 3 ? 'PROCESSED' : 'Unknown status'))}}
                                 </p>
                              </div>
                           </div>
                        @endif
                     </div>
                     @if($receipt_status)
                     <div class="row mt-3 mb-3">
                        <div class="col-lg-12">
                           <div class="text-center">
                              <a class="btn btn-primary" href="{{ route('receipt.user.list') }}">Back</a>
                           </div>
                        </div>
                     </div>
                  @endif
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
@endsection
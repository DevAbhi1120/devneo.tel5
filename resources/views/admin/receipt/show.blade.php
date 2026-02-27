@extends('layouts.field.master.master', ['layout' => 'receipt'])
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
                     <li class="breadcrumb-item" aria-current="page"><a href="{{ route('receipt.user.list') }}"><i class="fa fa-file-text"></i> Receipt Request Form List </a></li>
                     <li class="breadcrumb-item active" aria-current="page">View Receipt Upload</li>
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
                     <div class="@if($receipt_status) col-lg-8 recipt-left @else col-lg-12 @endif">
                        <div class="row">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label>Date of Receipt</label>
                                 <p class="info">{{ \Carbon\Carbon::parse($receipt->receipt_date)->format('d-m-Y') }}</p>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label>Submitted By</label>
                                 <p class="info">{{ getUserName($receipt->user_id) }}</p>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label>Receipt Type</label>
                                 <p class="info">{{ getReceptType($receipt->recept_type) }}</p>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label>Card Details</label>
                                 <p class="info">{{ getCardDetail($receipt->card_detail) ?? 'N/A' }}</p>
                              </div>
                           </div>
                           @if($receipt->supplier_id)
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label>Supplier Name</label>
                                 <p class="info">{{ getSupplierName($receipt->supplier_id) }}</p>
                              </div>
                           </div>
                           @endif
                           <div class="col-lg-4 card_photo">
                              <div class="info info-author">
                                 <h4>Upload Photo</h4>
                                 @php
                                    $fileName = 'receipts/'.$receipt->user_id.'/'.$receipt->card_photo;
                                    $photo_url = Storage::url($fileName);
                                 @endphp
                                 <div class="signature">
                                    <img src="{{ $photo_url }}" alt="Card Photo" style="max-width: 250px; height: auto;" />
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label>Project</label>
                                 <p class="info">{{ $receipt->project_name ?? 'N/A' }}</p>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label>Assigned to</label>
                                 <p class="info">{{ getUserName($receipt->assigned_to) }}</p>
                              </div>
                           </div>
                        </div>

                        <br>
                        <div class="row mb-1">
                           <div class="col-lg-6">
                              <div class="form-group">
                                 <label>Total Receipt Value (Inc. GST)</label>
                                 <p class="info">${{ number_format($receipt->claimed_value, 2) }}</p>
                              </div>
                           </div>
                           <div class="col-lg-6">
                              <div class="form-group">
                                 <label>Value (Exc. GST)</label>
                                 <p class="info">${{ number_format($receipt->value_ex_gst, 2) }}</p>
                              </div>
                           </div>
                        </div>
                        <br>


                        <!-- Multiple Items Table -->
                        <div class="row mb-1" id="job_sheet_list">
                           <div class="col-12">
                              <h4>Items / Expenses</h4>
                              <table class="table table-striped table-bordered">
                                 <thead class="job-list">
                                    <tr class="text-center align-middle">
                                       <th style="width: 20%;">CATEGORY</th>
                                       <th style="width: 20%;">ITEM</th>
                                       <th style="width: 15%;">VALUE (Inc. GST)</th>
                                       <th style="width: 15%;">Coded To</th>
                                       <th style="width: 15%;">Cost Code</th>
                                       <th style="width: 15%;">PLANT / LABOUR / FUEL</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    @forelse ($receipt->items as $item)
                                       <tr>
                                          <td>{{ getCategoryName($item->category) }}</td>
                                          <td>{{ getItemName($item->item) }}</td>
                                          <td>${{ number_format($item->value, 2) }}</td>
                                          <td>{{ getCodedToName($item->coded_to) }}</td>
                                          <td>{{ getCostCodeName($item->cost_code) }}</td>
                                          <td>
                                             @if($item->is_plant) PLANT @endif
                                             @if($item->is_labour) LABOUR @endif
                                             @if($item->is_fuel) FUEL @endif
                                             @if(!$item->is_plant && !$item->is_labour && !$item->is_fuel) - @endif
                                          </td>
                                       </tr>
                                    @empty
                                       <tr>
                                          <td colspan="6" class="text-center text-muted">No items found</td>
                                       </tr>
                                    @endforelse
                                 </tbody>
                                 <tfoot>
                                    <tr>
                                       <td colspan="2" class="text-right fw-bold">Total Value:</td>
                                       <td class="fw-bold">${{ number_format($receipt->claimed_value, 2) }}</td>
                                       <td colspan="3"></td>
                                    </tr>
                                 </tfoot>
                              </table>
                           </div>
                        </div>


                           @if($receipt->notes)
                           <div class="col-lg-12">
                              <div class="form-group">
                                 <label>Notes</label>
                                 <p class="info">{{ $receipt->notes }}</p>
                              </div>
                           </div>
                           @endif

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
                              <label>Approval Date</label>
                              <p class="info">{{ \Carbon\Carbon::parse($receipt_status->approved_date)->format('d-m-Y') }}</p>
                           </div>
                           @if($receipt_status->comment)
                              <div class="form-group comment">
                                 <label>Comment</label>
                                 <span class="info">{!! nl2br(e($receipt_status->comment)) !!}</span>
                              </div>
                           @endif
                           <div class="form-group">
                              <label>Signature</label>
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
                              <label>Status</label>
                              <p class="info">
                                 {{ $receipt->status == 1 ? 'TO BE APPROVED' : 
                                    ($receipt->status == 2 ? 'UNPROCESSED' : 
                                    ($receipt->status == 3 ? 'PROCESSED' : 'Unknown')) }}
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
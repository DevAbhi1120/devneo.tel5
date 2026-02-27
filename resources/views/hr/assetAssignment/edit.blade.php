@extends('layouts.hr.master.master',['layout'=>'officeAsset'])
@section('title', 'NEO Edit Office Asset')
@section('content')
<div class="content-header create client">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">Edit Office Asset</h3>
         <div class="d-inline-block align-items-center">
           
         </div>
      </div>
   </div>
</div>

<section class="content">
   <div class="row">
      <div class="col-12">
         <div class="box">
            <!-- /.box-header -->
            <form class="form" name="client-add" method="post" action="{{ route('hr.update.office.asset',[$asset->id]) }}" enctype="multipart/form-data" autocomplete="off">
               @csrf
               <div class="box-body">
                  <div class="row">
                     <div class="col-12">
                        <div class="row">
                           <div class="col-md-4">
                              <div class="form-group pos-relative">
                                 <label class="asset_type">ASSET TYPE <span class="danger">*</span></label>                                 
                                 <select class="form-control" name="asset_type" id="asset_type" required>
                                 	<option>Please Select</option>
                                 	@foreach($assetsTypes as $val)
                                 		<option value="{{ $val->id }}" {{ ($asset->asset_type == $val->id ) ? 'selected' : '' }} >{{ $val->name }}</option>
                                 	@endforeach
                                 </select>                               
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="asset_id">ASSET ID<span class="danger">*</span></label>
                                 <input type="text" class="form-control" name="asset_id" id="asset_id" value="{{ $asset->asset_id }}" required/>
                              </div>
                           </div> 
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="asset_id">STATUS<span class="danger">*</span></label>
                                 <select class="form-control" name="status" id="status" required>
                                 	<option value="">Please Select</option> 
                                 	<option value="returned" {{ ($asset->status == 'returned' ) ? 'selected' : '' }}>Returned</option>
                                 	<option value="not_in_use" {{ ($asset->status == 'not_in_use' ) ? 'selected' : '' }}>Not in Use</option>
                                 </select>
                              </div>
                           </div> 
                        </div>

                        <div class="row">
                           <div class="col-md-4">
                              <div class="form-group pos-relative">
                                 <label class="client_name">Name of Employee<span class="danger">*</span></label>
                                 <input type="text" class="form-control" name="employee_name" id="employee_name" placeholder="Employee Name" value="{{ $asset->employee_name }}"   />
                                 <div id="suggestions"></div>
                                 @if ($errors->has('client_name'))
                                 <span class="text-danger error">{{ $errors->first('client_name') }}</span>
                                 @endif
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label class="returned_date">DATE RETURNED / NOT IN USE<span class="danger">*</span></label>
                                 <!-- <input type="text" id="returned_date" name="returned_date" class="form-control" placeholder="dd-mm-yyyy" value="{{ now()->toDateString() }}" required /> -->
                                  <input type="text" id="returned_date" name="returned_date" class="form-control" placeholder="dd-mm-yyyy" value="{{ date('d-m-Y',strtotime($asset->returned_date)) }}" required />
                              </div>
                           </div> 
                            <div class="col-md-4">
                              <div class="form-group pos-relative">
                                 <label class="client_name">RATE (IF APPLICABLE)</label>
                                 <input type="text" class="form-control editable_rate" name="rate" id="rate" placeholder="Rate " value="{{ $asset->rate }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />
                                 
                              </div>
                           	</div>
                           	<div class="col-md-4 effective_date" style="display: none;">
                              <div class="form-group">
                                 <label class="effective_date">EFFECTIVE DATE<span class="danger">*</span></label>
                                 <input type="text" id="effective_date" name="effective_date" class="form-control" placeholder="TYPE" value="{{ now()->toDateString() }}" />
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group pos-relative office-asset">
                                 <label class="attachment">Attachment</label>
                                 <input type="file" name="attachment"  accept=
                                                   "application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control docket" />                                 
                              </div>
                           	</div>
                           	@if($asset->attachment)
                           	<div class="col-md-4">
                              <div class="form-group pos-relative office-asset">
                                 <label class="attachment">View Attachment</label>
                                 <br>
                                 <!-- <div class="text-center">
                                 	<i class="fa fa-search" aria-hidden="true"></i><a href="{{ App\Http\Traits\OfficeAssetTrait::getAttachmentUrl($asset->attachment) }}" target="_blank">View</a>	
                                 </div>                                  -->
                                 <div class="text-center">
                                    <button class="btn btn-primary" onclick="window.open('{{ App\Http\Traits\OfficeAssetTrait::getAttachmentUrl($asset->attachment) }}', '_blank')">
                                       <i class="fa fa-eye" aria-hidden="true"></i> View Attachment
                                    </button>
                                 </div>
                              </div>
                           	</div>  
                           	@endif                         
                        </div>

                        <div class="row">  
                       		
                           	<div class="col-md-6">
                              <div class="form-group pos-relative">
                                 <label class="notes">Notes</label>
                                 <textarea name="notes" class="form-control" rows="5" id="notes" >{{ $asset->notes }}</textarea>
                                 
                              </div>
                           	</div>
                           	<div class="col-md-6">
                              <div class="form-group pos-relative office-asset">
                                 <label class="attachment">Asset History</label>
                                   <table class="table table-responsive  no-footer" id="receipt_list_table" role="grid" aria-describedby="receipt_list_table_info" >
			                        <thead>
			                           <tr role="row">
			                           		<th class="sorting" tabindex="0" aria-controls="receipt_list_table" rowspan="1" colspan="1" aria-label="S.No: activate to sort column ascending">STATUS</th>
			                           		<th class="sorting" tabindex="0" aria-controls="receipt_list_table" rowspan="1" colspan="1" aria-label="Date: activate to sort column ascending">DATE</th>
			                           		<th class="sorting_desc" tabindex="0" aria-controls="receipt_list_table" rowspan="1" colspan="1" aria-sort="descending" aria-label="Receipt Type: activate to sort column ascending" >ASSIGNED TO</th>
			                           		
			                           	</tr>
			                        </thead>
                        			<tbody>
                        				@foreach($asset_history as $history)
                        				<tr class="odd">
                        					<td>{{ $history->status }}</td>
                        					<td>{{ date('d-m-Y', strtotime($history->date)) }}</td>
                        					<td>{{ $history->assigned_to }}</td>
                        				</tr>
                        				@endforeach
                        			</tbody>
                     			</table>                             
                              </div>
                           	</div>  
                       	</div>
                     </div>
                     
                  </div>
               </div>
               <!-- /.box-body -->
               <div class="box-footer text-center">
                  <button type="submit" class="btn btn-primary">
                  <i class="ti-save-alt"></i> Submit
                  </button>
               </div>
            </form>
         </div>
         <!-- /.box -->
      </div>
   </div>
   <!-- /.row -->
</section>
@endsection
<script>
	var previousRate="{{ $asset->rate }}";
	var url="{{ route('hr.get.all.employees') }}";
</script>
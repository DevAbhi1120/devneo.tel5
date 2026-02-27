@extends('layouts.hr.master.master',['layout'=>'newForm'])
@section('title', 'NEO Document & Forms Register')
@section('content')
<div class="content-header view client">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Manage Document & Form Register</h3>
    </div>
      
    <div class="float-end">
      <a class="btn btn-secondary" href="{{ route('admin.document.download') }}" alt="Asset Export"><i class="fa-solid fa-download"></i> DOWNLOAD DOCS/FORMS</a>
    </div>
           
  </div>
</div>


<section class="content client list">
  <div class="row">
    <div class="col-12">
      <div class="box">          
         

        <div class="box-body">
          <div class="table-responsive mt-3">
            <table id="contract_list_table" class="table table-striped table-bordered display">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>TITLE</th>
                  <th>TYPE</th>
                  <th>EMPLOYEE</th>
                  <th>DATE</th>
                  <th>ATTACHMENT</th>               
                </tr>
              </thead>
              <tbody> 
                @if($combinedRecords)
                  @foreach($combinedRecords as $value)
                  	<tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ Str::title($value->title) }}</td>
                      <td>{{ $value->type }}</td>
                      <td>{{ ($value->employee_name) ?? '' }}</td>
                      <td>{{ optional($value->date)->format('d-m-Y') }}</td>
                      <td>
                      	@if($value->tableName =='user_documents')
                      		<a href="{{ $value->attachment }}" target="_blank">
                                <i class="fa fa-file-pdf-o" aria-hidden="true"></i> View PDF
                          </a>
                      	@else
                      		<a href="{{ $value->attachment }}" class="view_form" target="_blank">VIEW FORM</a>
                      	@endif                      
                      </td>                    
                    </tr>
                  @endforeach
                @else
                  <tr> <td colspan="9">No Notice Found!</td></tr>
                @endif 
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>
@endsection
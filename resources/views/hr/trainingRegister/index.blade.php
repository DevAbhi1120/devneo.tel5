@extends('layouts.hr.master.master',['layout'=>'training'])
@section('title', 'NEO Training Register List')
@section('content')
<div class="content-header view client">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Manage Training Register</h3>
    </div>
    <div class="float-end">
       <a class="btn btn-secondary" href="{{ route('admin.training.document.download') }}" alt="Asset Export"><i class="fa-solid fa-download"></i> DOWNLOAD REPORTS</a>  
      <a href="{{ route('hr.create.training.document.register') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i>TRAINING REGISTER</a>
    </div>
  </div>
</div>

<section class="content client list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
          <div class="table-responsive mt-3">
            <label for=""><strong>Filters:</strong></label> 
              <form action="{{ route('hr.training.document.registers') }}" method="GET">     
                <div class="row mb-3" style="border: solid 1px #d1d3e0; padding: 15px;">                 
                  
                  <div class="col-md-2">
                      <label for="employee_name">Employee Name:</label>
                      <input type="text" name="employee_name" id="employee_name" class="form-control" value="{{ request('employee_name') }}">
                  </div> 
                  <div class="col-md-2">
                      <label for="category">Category:</label>
                      <select name="category" class="form-control">
                          <option value="">Select Category</option>                          
                          <option value="Confined Space" {{ request('category') == 'Confined Space' ? 'selected' : '' }}>Confined Space</option>
                          <option value="First Aid" {{ request('category') == 'First Aid' ? 'selected' : '' }}>First Aid</option>
                          <option value="Elevated Working Platform" {{ request('category') == 'Elevated Working Platform' ? 'selected' : '' }}>Elevated Working Platform</option>
                          <option value="Forklift" {{ request('category') == 'Forklift' ? 'selected' : '' }}>Forklift</option>
                          <option value="Shoring" {{ request('category') == 'Shoring' ? 'selected' : '' }}>Shoring</option>
                          <option value="Traffic Management" {{ request('category') == 'Traffic Management' ? 'selected' : '' }}>Traffic Management</option>
                          <option value="HR Licence" {{ request('category') ==  'HR Licence' ? 'selected' : '' }}>HR Licence</option>
                          <option value="MR Licence" {{ request('category') == 'MR Licence' ? 'selected' : '' }}>MR Licence</option>
                          <option value="Chain of Responsibility" {{ request('category') == 'Chain of Responsibility' ? 'selected' : '' }}>Chain of Responsibility</option>
                          <option value="Fire Warden" {{ request('category') == 'Chain of Responsibility' ? 'selected' : '' }}>Fire Warden</option>
                          <option value="Fire General" {{ request('category') == 'Fire General' ? 'selected' : '' }}>Fire General</option>
                          <option value="Loader Ticket" {{ request('category') == 'Loader Ticket' ? 'selected' : '' }}>Loader Ticket</option>
                          <option value="Skidsteer Loader Ticket" {{ request('category') == 'Skidsteer Loader Ticket' ? 'selected' : '' }}>Skidsteer Loader Ticket</option>
                          <option value="Roller Ticket" {{ request('category') == 'Roller Ticket' ? 'selected' : '' }}>Roller Ticket</option>
                          <option value="Excavator Ticket" {{ request('category') == 'Excavator Ticket' ? 'selected' : '' }}>Excavator Ticket</option>
                          <option value="Grader Ticket" {{ request('category') == 'Grader Ticket' ? 'selected' : '' }}>Grader Ticket</option>
                          <option value="Compactor Ticket" {{ request('category') == 'Compactor Ticket' ? 'selected' : '' }}>Compactor Ticket</option>
                          <option value="Scraper Ticket" {{ request('category') == 'Scraper Ticket' ? 'selected' : '' }}>Scraper Ticket</option>
                          <option value="Backhoe Ticket" {{ request('category') == 'Backhoe Ticket' ? 'selected' : '' }}>Backhoe Ticket</option>
                          <option value="White Card" {{ request('category') == 'White Card' ? 'selected' : '' }}>White Card</option>
                          <option value="Site Safety" {{ request('category') == 'Site Safety' ? 'selected' : '' }}>Site Safety</option>
                          <option value="Water Ticket" {{ request('category') == 'Water Ticket' ? 'selected' : '' }}>Water Ticket</option>
                          <option value="Sewer Ticket" {{ request('category') == 'Sewer Ticket' ? 'selected' : '' }}>Sewer Ticket</option>                         
                      </select>                  
                  </div>
                  <div class="col-md-4">
                      <button type="submit" class="btn btn-primary mt-4">Filter</button>
                      <a href="{{ route('hr.training.document.registers') }}"><button type="button" class="btn btn-secondary mt-4">Reset</button></a>
                  </div>
                </div>
              </form>
            <table id="contract_list_table" class="table table-striped table-bordered display">
              <thead>
                <tr>
                  <th>Uploaded Date</th>
                  <th>Employee Name</th>
                  <th>Category</th>
                  <th>File</th>
                  <th>Expiry Date</th> 
                  <th>Action</th>                            
                </tr>
              </thead>
              <tbody>
                @if($allCertificates)
                  @foreach($allCertificates as $value)
                    <tr>
                      <td>{{ $value->created_at->format('d-m-Y') }}</td>
                      <td>{{ $value->employee_name }}</td>
                      <td>{{ $value->category }}</td>
                      <td>
                        <a href="{{ asset('storage/training_file/' . $value->training_file) }}" target="_blank">
                            <i class="fa fa-file-pdf-o" aria-hidden="true"></i> {{ $value->employee_name }} {{ $value->category }}.PDF
                        </a>
                      </td>
                      <td>{{ $value->expiry_date }}</td>
                      <td>
                        <a href="{{ route('hr.edit.training.register',[encrypt($value->id)] ) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Edit Asset" ><i class="fa fa-pencil"></i></a> 
                        <a href="javascript:void(0)" class="action-tooltip delete-record" data-id="{{ $value->id }}" data-toggle="tooltip" data-placement="top" title="Edit Asset" ><i class="fa fa-trash"></i></a>     
                      </td>
                    </tr>
                  @endforeach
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
<script>
  var deleteurl="{{ route('hr.delete.training.register') }}";
</script>
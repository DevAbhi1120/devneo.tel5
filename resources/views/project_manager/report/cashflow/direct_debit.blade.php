@extends('layouts.project_manager.master.master',['layout'=>'cashflowReport','type'=>'directDebit'])
@section('title', 'Cashflow Register - Direct Debits')
@section('content')
<!-- Main content -->
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">DIRECT DEBIT LIST</h3>
    </div>
  </div>
</div>
<section class="content project list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <!-- Add filter inputs above the table -->
            <div class="row mb-4 filter_box">
                <div class="col-md-3">
                    <label for="filter_supplier_by"><strong>Supplier Name:</strong></label>
                    <input type="text" class="form-control" id="filter_supplier_by" placeholder="Select suplier">
                </div>
                <div class="col-md-3">
                    <label for="filter_date_range"><strong>Date Range:</strong></label>
                    <div class="input-group">
                        <input type="date" class="form-control" id="filter_start_date" placeholder="dd/mm/yyyy">
                        {{-- <span class="input-group-text">to</span> --}}
                        <input type="date" class="form-control" id="filter_end_date" placeholder="dd/mm/yyyy">
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="filter_receipt_type"><strong>Recurring Type:</strong></label>
                    <select class="form-control" id="filter_recurring_type">
                        <option value="">All</option>
                        <option value="Weekly">Weekly</option>
                        <option value="Fortnightly">Fortnightly</option>
                        <option value="Monthly">Monthly</option>
                        <option value="Quarterly">Quarterly</option>
                        <option value="Annually">Annually</option>
                    </select>
                </div>
                <div class="col-md-2 export_csv_button mt-3">
                    <button type="button" class="btn btn-secondary" id="export_csv_button">Download Report</button>
                </div>
             </div>
             <div class="row mt-3 mb-2">
                <div class="col-md-12 d-flex justify-content-end">
                    <div style="width: 300px;">
                        <input type="text" id="direct_report_search_input" class="form-control" placeholder="Search...">
                    </div>
                </div>
            </div>
            <div class="row">
               <table class="table table-striped table-bordered" id="direct_report_list" data-count="" data-action="">
                    <thead>
                        <tr>
                            <th>Supplier</th>
                            <th>Payment Date</th>
                            <th>RECURRING</th>
                            <th>END DATE</th>
                            <th>Total Ammount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($directDebits)
                        @foreach ($directDebits as $debit)
                            @php
                            $types  = [1 => 'Weekly',2 => 'Fortnightly',3 => 'Monthly',4 => 'Quarterly',5 => 'Annually'];
                            @endphp
                        <tr>
                            <td>{{  $debit->supplier_name->name ?? ''; }}</td>
                            <td>{{ \Carbon\Carbon::parse($debit->payment_date)->format('d-m-Y') }}</td>
                            <td>{{ $types[$debit->recurring_type] ?? ''; }}</td>
                            <td>{{ \Carbon\Carbon::parse($debit->end_date)->format('d-m-Y') }}</td>
                            <td><span class="pending">{{ $debit->total_amount; }}</span></td>
                        </tr>
                        @endforeach
                        @else
                      <tr>
                        <td colspan="9" class="text-center">No Debit Fount!</td>
                      </tr>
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
<!-- /.content -->
@endsection

@section('flash')
  @include('project_manager.flash_message.message')
@endsection

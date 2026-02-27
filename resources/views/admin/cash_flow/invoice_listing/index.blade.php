@extends('layouts.admin.master.master', ['layout' => 'invoice_listing'])
@section('title', 'NEO - Invoice Listing')
@section('content')
    <!-- Main content -->
    <style>
        span.awaiting-credit {
            padding: 10px;
            background: #FFA500;
            border-radius: 5px;
            color: #fff;
        }

        span.approved {
            padding: 10px;
            background: #799B3E;
            border-radius: 5px;
            color: #fff;
        }

        span.pending {
            padding: 10px;
            background: #616362;
            border-radius: 5px;
            color: #fff;
        }

        span.no-ward {
            white-space: nowrap;
        }

        .overflowscroll {
            overflow-x: auto;
        }

        .content-header {
            background: #616362;
            height: 62px;
            margin: 10px auto 0;
            border-radius: 10px;
        }

        /*.content-header .page-title {
             padding: 0px 0px 0px 0px; 
        }*/
        .content-header .page-title {
            margin: 0 15px 0 0;
            display: block;
            padding: 7px 25px 7px 0;
            color: #fff;
        }

        #invoice_listing_data tr th {
            text-transform: uppercase;
        }
    </style>


    <div class="content-header project">
        <div class="d-flex align-items-center">
            <div class="me-auto">
                @if ($id)
                    <h3 class="page-title">INVOICE LIST</h3>
                @else
                    <h3 class="page-title">INVOICE LISTING</h3>
                @endif
            </div>
            <div class="float-end">
        		<button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
        	</div> 
        
        	
        </div>
    </div>
    <section class="content project list">
        <div class="row overflowscroll">
            <div class="col-12">
                <div class="box">
                    <div class="box-body">
                        @if ($id)
                        @else
                            <div class="row">
                                @include('admin.cash_flow.my_project_register_nav', [
                                    'nav' => 'invoice_listing',
                                ])
                            </div>
                        @endif
                        <div class="row mb-4 filter_box">
                            <!-- <div class="col-md-3">
                                                 <label for="filter_supplier"><strong>Search:</strong></label>
                                                 <input type="text" class="form-control" id="filter_supplier" placeholder="Search...">
                                                </div> -->
                            <div class="col-md-3">
                                <label for="filter_date_range"><strong>Date Range:</strong></label>
                                <div class="input-group">
                                    <input type="date" class="form-control" id="filter_start_date"
                                        placeholder="dd/mm/yyyy">
                                    <input type="date" class="form-control" id="filter_end_date"
                                        placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label for="invoice_filter_status"><strong>Payment Status:</strong></label>
                                <select class="form-control" id="invoice_filter_status">
                                    <option value="">All</option>
                                    @foreach (['Pending', 'Approved', 'Awaiting Credit', 'Void', 'Paid'] as $status)
                                        <option value="{{ $status }}">{{ $status }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="filter_supplier"><strong>Supplier:</strong></label>
                                <input type="text" class="form-control" id="filter_supplier"
                                    placeholder="Search Supplier">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-secondary" id="clear-filters-btn">Clear
                                    Filters</button>
                            </div>
                            <div class="col-md-2 export_csv_button">
                                <a class="btn btn-primary" href="{{ route('admin.invoice.listing.export', ['id' => $id]) }}"
                                    alt="Listing Export"><i class="fa fa-file-excel"></i> Export Data</a>
                            </div>
                        </div>
                        <table class="table table-striped table-bordered" id="invoice_listing_data">
                            <thead>
                                <tr>
                                    <th>Date Entered</th>
                                    <th>Invoice Date</th>
                                    <th>Invoice Number</th>
                                    <th>Invoice Value</th>
                                    <th>Supplier Name</th>
                                    <th>Assigned To</th>
                                    <th>Due Date</th>
                                    <!-- <th>Work Purchase No.</th> -->
                                    <th>Comment</th>
                                    <th>Notes</th>
                                    <th>Invoice Status</th>
                                    <th>Payment Status</th>
                                    <th>Paid Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($invoices)
                                    @foreach ($invoices as $invoice)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($invoice->date_entered)->format('d-m-Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') }}</td>
                                            <td>{{ $invoice->invoice_number }}</td>
                                            <td>{{ $invoice->invoice_value ? '$' . sprintf('%.2f', $invoice->invoice_value) : '' }}
                                            </td>
                                            <td>{{ $invoice->name }}</td>
                                            <td>{{ getUserName($invoice->assigned_to) ?? '—' }}</td>
                                            {{-- <td>{{ ucfirst($invoice->approved_status) }}</td> --}}
                                            <td>{{ \Carbon\Carbon::parse($invoice->due_date)->format('d-m-y') }}</td>
                                            <!-- <td>{{ $invoice->work_purchase_no }}</td> -->
                                            <td>{{ $invoice->comment }}</td>
                                            <td>{{ $invoice->notes }}</td>
                                            @if ($invoice->status === 'Pending')
                                                <td>
                                                    <span class="pending">
                                                        {{ $invoice->status }}
                                                    </span>
                                                </td>
                                            @elseif($invoice->status === 'Approved')
                                                <td>
                                                    <span class="approved">
                                                        {{ $invoice->status }}
                                                    </span>
                                                </td>
                                            @elseif($invoice->status === 'Awaiting Credit')
                                                <td>
                                                    <span class="awaiting-credit">
                                                        {{ $invoice->status }}
                                                    </span>
                                                </td>
                                            @elseif($invoice->status === 'Void')
                                                <td>
                                                    <span class="approved">
                                                        {{ $invoice->status }}
                                                    </span>
                                                </td>
                                            @elseif($invoice->status === 'Paid')
                                                <td>
                                                    <span class="approved">
                                                        {{ $invoice->status }}
                                                    </span>
                                                </td>
                                            @endif

                                            <td>
                                                @if ($invoice->status === 'Pending')
                                                    <span class=" no-ward pending">
                                                        Not Ready For Payment
                                                    </span>
                                                @elseif($invoice->status === 'Approved')
                                                    <span class=" no-ward approved">
                                                        Ready For Payment
                                                    </span>
                                                @elseif($invoice->status === 'Void')
                                                    <span class=" no-ward approved">
                                                        Payment Not Required
                                                    </span>
                                                @elseif($invoice->status === 'Paid')
                                                    <span class=" no-ward approved">
                                                        Paid
                                                    </span>
                                                @elseif($invoice->status === 'Awaiting Credit')
                                                    <span class=" no-ward pending">
                                                        Not Ready For Payment
                                                    </span>
                                                @else
                                                    <span class=" no-ward pending">
                                                        Not Ready For Payment
                                                    </span>
                                                @endif
                                            </td>

                                            <td style="text-align: center;">
                                                {{ $invoice->paid_date ? \Carbon\Carbon::parse($invoice->paid_date)->format('d-m-Y') : 'Null' }}
                                            </td>

                                            <td>
                                                <a href="{{ route('admin.invoice.view', [$invoice->id]) }}"
                                                    data-placement="top" title="View Invoice">
                                                    <i class="fa fa-eye"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    <!-- <tr>
                                                    <th colspan="3" style="text-align: center">
                                                     Total
                                                    </th>
                                                    <th colspan="1">
                                                     {{ isset($total) && $total ? '$' . $total : 0 }}
                                                    </th>
                                                   </tr> -->
                                @else
                                    <tr>
                                        <td colspan="9" class="text-center">No Invoice Found!</td>
                                    </tr>
                                @endif
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th colspan="3" style="text-align: center">
                                        Total
                                    </th>
                                    <th colspan="1" id="filtered-total" style="text-align: center;">
                                        {{ isset($total) && $total ? '$' . number_format($total, 2) : 'Null' }}
                                    </th>
                                    <th colspan="9"></th>
                                </tr>
                            </tfoot>
                            {{-- old tfoot --}}
                            {{-- <tfoot>
                                <tr>
                                    <th colspan="3" style="text-align: center">
                                        Total
                                    </th>
                                    <th colspan="1">
                                        {{ isset($total) && $total ? '$' . $total : 0 }}
                        </th>
                        </tr>
                        </tfoot> --}}
                        </table>
                        {{-- @if ($invoices->count() > 0)
                {!! $invoices->withQueryString()->links('pagination::bootstrap-5') !!}
              @endif --}}
                    </div>
                </div>
            </div>
        </div>



    </section>
@endsection

@section('flash')
    @include('admin.flash_message.message')
@endsection

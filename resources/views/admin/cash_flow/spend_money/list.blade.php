@extends('layouts.admin.master.master',['layout'=>'spend_money'])
@section('title', 'NEO - Invoice Summary')
@section('content')
<style>
    #spend_money_register tr th {
        text-transform: uppercase;
    }
</style>
<!-- Main content -->
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Spend Money</h3>
    </div>
  </div>
</div>
<section class="content project list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <div class="row">
               @include('admin.cash_flow.my_project_register_nav',['nav'=>'spend_money'])
            </div>
            <!-- Filters -->
            <div class="row mb-4 filter_box">
                <div class="col-md-3">
                    <label for="filter_supplier_by"><strong>Supplier Name:</strong></label>
                    <input type="text" class="form-control" id="filter_supplier_by" placeholder="Search supplier">
                </div>
                <div class="col-md-3">
                    <label for="filter_date_range"><strong>Date Range:</strong></label>
                    <div class="input-group">
                        <input type="date" class="form-control" id="filter_start_date">
                        <span class="input-group-text">to</span>
                        <input type="date" class="form-control" id="filter_end_date">
                    </div>
                </div>
                <div class="col-md-2">
                    <label for="filter_code"><strong>Code:</strong></label>
                    <select class="form-control" id="filter_code">
                        <option value="">All</option>
                        @foreach ($allCodesCategories as $code)
                            <option value="{{ trim($code->code_name) }}">{{ trim($code->code_name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-secondary" id="clear_search_btn">Clear Search</button>
                    <button type="button" class="btn btn-primary" id="export_csv_button">Export Data</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.spend.money.add') }}" class="btn btn-primary text-uppercase">
                        <i class="fa-solid fa-plus"></i> Add New Spend Money
                    </a>
                </div>
            </div>
            <div class="row mt-3 mb-2">
                <div class="col-md-12 d-flex justify-content-end">
                    <div style="width: 300px;">
                        <input type="text" id="spend_money_search_input" class="form-control" placeholder="Search...">
                    </div>
                </div>
            </div>
            <div class="row">
               <table class="table table-striped table-bordered" id="spend_money_register">
                    <thead>
                        <tr>
                            <th>Transaction Date</th>
                            <th>Supplier Name</th>
                            <th>Details</th>
                            <th>Paid Date</th>
                            <th>Value (INC. GST)</th>
                            <th>Value (EXC. GST)</th>
                            <th>Coded To</th>
                            <th>Cost Code</th>
                            <th>Note</th>
                            <th>Project Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="spend_money_tbody">
                        @if($spendMoneyList->count() > 0)
                            @foreach ($spendMoneyList as $spendMoney)
                            @php
                                $codedToArray = $spendMoney->getCategoryData->pluck('code_name')->map('trim')->toArray();
                                $jobCode = implode(', ', $codedToArray);

                                $costCodeArray = $spendMoney->getCategoryData->pluck('job_code')->map('trim')->toArray();
                                $jcode = implode(', ', $costCodeArray);
                            @endphp
                                <tr>
                                    <td data-date="{{ \Carbon\Carbon::parse($spendMoney->transaction_date)->format('Y-m-d') }}">
                                        {{ \Carbon\Carbon::parse($spendMoney->transaction_date)->format('d-m-Y') }}
                                    </td>
                                    <td>{{ $spendMoney->supplier_name->supplier_name ?? '' }}</td>
                                    <td>{{ $spendMoney->detail ?? '' }}</td>
                                    <td>{{ $spendMoney->payment_date ? \Carbon\Carbon::parse($spendMoney->payment_date)->format('d-m-Y') : '' }}</td>
                                    <td>{{ $spendMoney->value ? '$' . number_format($spendMoney->value, 2) : '' }}</td>
                                    <td>{{ $spendMoney->value_ex_gst ? '$' . number_format($spendMoney->value_ex_gst, 2) : '' }}</td>
                                    <td>{{ $jobCode }}</td>
                                    <td>{{ $jcode }}</td>
                                    <td>{{ $spendMoney->notes ?? '' }}</td>
                                    <td>{{ getProjectName($spendMoney->project_id) }}</td>
                                    <td>
                                        <a href='{{ route('admin.spend.money.edit', [$spendMoney->id]) }}' title='Edit Spend Money'>
                                            <i class='fa-solid fa-pencil'></i>
                                        </a>
                                        <a href='{{ route('admin.spend.money.view', [$spendMoney->id]) }}' title='View Spend Money'>
                                            <i class='fa-solid fa-eye'></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-center">Total</th>
                            <th id="total_inc_gst">${{ number_format($valueIncGst, 2) }}</th>
                            <th id="total_exc_gst">${{ number_format($valueExcGst, 2) }}</th>
                            <th colspan="5"></th>
                        </tr>
                    </tfoot>
                </table>
                @if($spendMoneyList->count() > 0)
                    <div id="pagination_container">
                        {!! $spendMoneyList->withQueryString()->links('pagination::bootstrap-5') !!}
                    </div>
                @endif
            </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const supplierInput = document.getElementById('filter_supplier_by');
    const startDate = document.getElementById('filter_start_date');
    const endDate = document.getElementById('filter_end_date');
    const codeFilter = document.getElementById('filter_code');
    const searchInput = document.getElementById('spend_money_search_input');
    const clearBtn = document.getElementById('clear_search_btn');
    const rows = document.querySelectorAll('#spend_money_tbody tr');

    const originalTotalInc = {{ $valueIncGst ?? 0 }};
    const originalTotalExc = {{ $valueExcGst ?? 0 }};

    function applyFilters() {
        const supplierVal = (supplierInput?.value || '').trim().toLowerCase();
        const searchVal = (searchInput?.value || '').trim().toLowerCase();
        const codeVal = (codeFilter?.value || '').trim().toLowerCase();

        const start = startDate?.value ? new Date(startDate.value) : null;
        const end = endDate?.value ? new Date(endDate.value) : null;
        if (end) end.setHours(23, 59, 59, 999);

        let visibleTotalInc = 0;
        let visibleTotalExc = 0;

        rows.forEach(row => {
            let visible = true;

            // Supplier filter
            if (visible && supplierVal) {
                const supplierText = (row.children[1]?.textContent || '').trim().toLowerCase();
                if (!supplierText.includes(supplierVal)) visible = false;
            }

            // Global search
            if (visible && searchVal) {
                const rowText = (row.textContent || '').toLowerCase();
                if (!rowText.includes(searchVal)) visible = false;
            }

            // Code filter - robust comma + space split
            if (visible && codeVal) {
                const codeText = (row.children[6]?.textContent || '').trim();
                const rowCodes = codeText.split(/,\s*/).map(c => c.trim().toLowerCase()).filter(c => c);
                if (!rowCodes.includes(codeVal)) visible = false;
            }

            // Date range
            if (visible && (start || end)) {
                const dateStr = row.children[0]?.dataset.date || '';
                if (dateStr) {
                    const rowDate = new Date(dateStr);
                    if (isNaN(rowDate.getTime())) {
                        visible = false;
                    } else {
                        if (start && rowDate < start) visible = false;
                        if (end && rowDate > end) visible = false;
                    }
                } else {
                    visible = false;
                }
            }

            // Set display and sum only if visible
            if (visible) {
                row.style.display = '';
                const incVal = parseFloat((row.children[4]?.textContent || '').replace(/[^0-9.-]+/g, '')) || 0;
                const excVal = parseFloat((row.children[5]?.textContent || '').replace(/[^0-9.-]+/g, '')) || 0;
                visibleTotalInc += incVal;
                visibleTotalExc += excVal;
            } else {
                row.style.display = 'none';
            }
        });

        // Update totals
        document.getElementById('total_inc_gst').innerText = '$' + visibleTotalInc.toFixed(2);
        document.getElementById('total_exc_gst').innerText = '$' + visibleTotalExc.toFixed(2);
    }

    // Event listeners
    supplierInput?.addEventListener('keyup', applyFilters);
    searchInput?.addEventListener('keyup', applyFilters);
    codeFilter?.addEventListener('change', applyFilters);
    startDate?.addEventListener('change', applyFilters);
    endDate?.addEventListener('change', applyFilters);

    // Clear button
    clearBtn?.addEventListener('click', function () {
        supplierInput.value = '';
        startDate.value = '';
        endDate.value = '';
        codeFilter.value = '';
        searchInput.value = '';

        rows.forEach(row => row.style.display = '');

        document.getElementById('total_inc_gst').innerText = '$' + originalTotalInc.toFixed(2);
        document.getElementById('total_exc_gst').innerText = '$' + originalTotalExc.toFixed(2);
    });

    // Initial filter apply
    applyFilters();
});
</script>
@endsection
@section('flash')
  @include('admin.flash_message.message')
@endsection
@extends('layouts.admin.master.master',['layout'=>'project'])
@section('title', 'NEO - Claim Progress Schedule')
@section('content')
<style type="text/css">
    .table.dataTable, table.claim-summary {
        width: auto !important;
        min-width: max-content;
        table-layout: auto;
    }
    .nowrap td { white-space: nowrap; }
    .table-scroll-wrapper { position: relative; }
    .table-scroll-top {
        overflow-x: auto;
        overflow-y: hidden;
        height: 18px;
        margin-bottom: 6px;
        white-space: nowrap;
        background: #fff;
        border-bottom: 1px solid #ccc;
        display: none;
    }
    .table-scroll-top .scroll-inner { height: 1px; display:block; }
    .table-scroll-main { overflow-x: auto; overflow-y: auto; width: 100%; }
    .sticky-col { position: sticky !important; left: 0; background-color: #fff !important; z-index: 3; border-right: 1px solid #ddd; }
    .description-th { background: #616362 !important; color: #fff; } */
</style>

<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Claim Progress Schedule</h3>
    </div>
  </div>
</div>

<section class="content project list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <div class="row">
              @php
                $totalAmountClaimed        = 0;
                $remainingDaysToComplete   = DayToCompletionProject($project->id);
                $totalBudget               = ProjectBudget($project->id);
                $budget                    = ProjectBudgetAmount($project->id);
                $currentExpenses           = 0;
                $claim_process             = calculateClaimProgress($totalAmountClaimed,$remainingDaysToComplete,$budget,$currentExpenses);
              @endphp
              @include('admin.project.my_project_register_inner_calculation',['nav'=>'claims_summary','id'=>$project->id])
              @include('admin.project.my_project_register_nav',['nav'=>'claims_summary','id'=>$project->id])
             <div class="claim-heading mt-3 mb-2">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group heading">
                            <h5>Claims Summary</h5>
                        </div>
                        <div class="form-group claim">
                            <p class="claim-total">@if($claim_process > 0) 
                                {{ $claim_process.'%' }} @else 0 %@endif
                            </p>
                            <label for="claimed">Claimed</label>
                        </div>
                        <div class="form-group button">
                            <a class="btn btn-secondary project-claim" href="{{ route('admin.project.create.claim.progress.schedule',[$project->id]) }}" alt="Add New">
                            <i class="fa fa-plus-circle" aria-hidden="true"></i> Add New Progress Claim
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row filter_box">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <p class="progress-schedule-filter form-select"> FILTER </p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="add-eot-section">
                            <div class="form-group">
                                <button type="button" class="btn btn-secondary" id="downlaod_claim_progress_schedule_report_button"><i class="fa-solid fa-download"></i> Download report</button>
                            </div>
                        </div>
                    </div>
                </div>
             </div>

            <div class="table-scroll-wrapper">
                <div class="table-scroll-top" aria-hidden="true">
                    <div class="scroll-inner"></div>
                </div>
                <div class="table-scroll-main" id="scrollMain">
                    <table class="table claim-summary mt-3 nowrap" id="claim_progress_schedule_table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th class="sticky-col description-th">Description</th>
                                <th>Qty</th>
                                <th>Unit</th>
                                <th>Rate</th>
                                <th>Amount</th>
                                @if($claimProgressSchedules->count() > 0)
                                    @foreach ($claimProgressSchedules as $index => $item)
                                        @php
                                            $date = \Carbon\Carbon::parse($item->applied_date)->format('M Y');
                                        @endphp
                                        <th colspan="2" class="text-center claim-month"> Claim {{ $index+1 }} - {{ $date }} </th>
                                    @endforeach
                                @endif
                                <th>Claim to Date %</th>
                                <th>Payment Outstanding</th>
                                <th>Qty Remaining</th>
                                <th>Claim Total</th>
                                <th>Total % Complete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($project->pricing_schedules->count() > 0)
                                @foreach ($project->pricing_schedules as $item)
                                    @php
                                        $margin = getProjectCodeMargin($item->code);
                                        if(!empty($margin)){
                                            $percentage = 100 - $margin;
                                            $qty_remaining = $margin . '%';
                                        } else {
                                            $percentage = 100;
                                            $qty_remaining = 0;
                                        }
                                        $claim_total = calculateClaimPercentage($item->amount, $percentage);
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="sticky-col">{{ $item->description ?? 'N/A' }}</td>
                                        <td>{{ $item->qty ?? 0 }}</td>
                                        <td>{{ $item->unit ?? 'N/A' }}</td>
                                        <td>{{ '$'.number_format($item->rate ?? 0, 2) }}</td>
                                        <td>{{ '$'.number_format($item->amount ?? 0, 2) }}</td>
                                        @php
                                            $totalClaimValue = 0;
                                            $totalClaimQty = 0;
                                        @endphp
                                        @if(!empty($claimProgressSchedules) && $claimProgressSchedules->count() > 0)
                                            @foreach ($claimProgressSchedules as $index => $claim)
                                                @php
                                                    $contractValue = $project->contract_value ?? 1; 
                                                    $claimTotal = $claim->total_amount_claim ?? 0;
                                                    $claimPercentage = ($contractValue > 0) ? calculateClaimProgressSchedulesPercentage($contractValue, $claimTotal) : 0;
                                                    $claimQty = 0;
                                                    foreach ($claim->claim_progress_schedule_list as $item2) {
                                                        if ($item2->code_id == $item->code_id) {
                                                            $claimQty = $item2->qty;
                                                            break;
                                                        }
                                                    }
                                                    $claimValue = $claimQty * ($item->rate ?? 0);
                                                    $totalClaimValue += $claimValue;
                                                    $totalClaimQty += $claimQty;
                                                @endphp
                                                <td class="claim-month">
                                                    <span class="sub-heading text-uppercase">Claim Qty</span>
                                                    <input type="text"
                                                    name="claim_qty[{{ $claim->id }}][{{ $item->code_id }}]"
                                                    class="form-control form-control-sm text-center claim-qty-input"
                                                    value="{{ isset($claimQty) && $claimQty ? $claimQty : 0 }}"
                                                    inputmode="decimal"
                                                    pattern="^\d*\.?\d*$"
                                                    data-claim-id="{{ $claim->id }}"
                                                    data-code-id="{{ $item->code_id }}"
                                                    data-project-id="{{ $project->id }}"
                                                    data-max-qty="{{ $item->qty }}"
                                                    data-url="{{ route('admin.project.claim.schedule.update') }}"
                                                    style="padding: 0px !important;" />
                                                </td>    

                                                <td class="claim-month">
                                                    <span class="sub-heading text-uppercase">Claim Value</span>
                                                    {{ number_format($claimValue, 2) }}
                                                </td>
                                            @endforeach
                                        @endif
                                        @php
                                            $paymentOutstand = $item->amount - $totalClaimValue;
                                            $qtyOutstand = $item->qty - $totalClaimQty;
                                            $completePerc = ($item->amount > 0) ? ($totalClaimValue / $item->amount) * 100 : 0;
                                            $claimToDate = ($item->amount > 0) ? ($paymentOutstand / $item->amount) * 100 : 0;
                                        @endphp
                                        <td>{{ 100 - number_format($claimToDate, 2) }}%</td>
                                        <td>{{ '$'.number_format($paymentOutstand ?? 0, 2) }}</td>
                                        <td>{{ $qtyOutstand ?? 0 }}</td>
                                        
                                        <td>{{ '$'.number_format($totalClaimValue ?? 0, 2) }}</td>
                                        <td>
                                            <div class="progress position-relative" style="height: 25px;">
                                                <div class="progress-bar bg-success" role="progressbar" 
                                                        style="width: {{ $completePerc }}%; color: black;" 
                                                        aria-valuenow="{{ $completePerc }}" aria-valuemin="0" aria-valuemax="100">
                                                </div>
                                                <span class="position-absolute w-100 text-center" style="top: 0; line-height: 25px;">
                                                    <strong>{{ number_format($completePerc, 2) }}%</strong>
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            </div>
            <div class="row">
              <div class="form-group d-flex align-items-center justify-content-center">
               <a class="btn btn-primary" href="{{ route('admin.my.project.register',[$project->id]) }}">Back</a>
              </div>
           </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
(function(){
    const DEBUG = false; 
    function setupNumericInputs() {
        document.querySelectorAll('.claim-qty-input').forEach(function(input) {
            input.addEventListener('input', function () {
                this.value = this.value
                    .replace(/[^0-9.]/g, '')
                    .replace(/(\..*)\./g, '$1');
            });
        });

        $(document).on('input', '.claim-qty-input', function() {
            var currentInput = $(this);
            var codeId = currentInput.data('code-id');
            var maxQty = parseFloat(currentInput.data('max-qty'));
            var totalClaimQty = 0;
            $('input.claim-qty-input[data-code-id="' + codeId + '"]').each(function() {
                var val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    totalClaimQty += val;
                }
            });
            if (totalClaimQty > maxQty) {
                var allowedQty = maxQty - (totalClaimQty - parseFloat(currentInput.val()));
                toastr.error(
                    'You can only add up to <strong>' + allowedQty.toFixed(2) + '</strong> more.',
                    'Exceeded Quantity'
                );
                currentInput.val('');
            }
        });
    }
    function measureTableNaturalWidth(table) {
        try {
            const clone = table.cloneNode(true);
            clone.style.visibility = 'hidden';
            clone.style.position = 'absolute';
            clone.style.left = '-9999px';
            clone.style.top = '0';
            clone.style.width = 'auto';
            clone.style.minWidth = '0';
            clone.style.maxWidth = 'none';
            clone.style.tableLayout = 'auto';
            clone.querySelectorAll('input, textarea, select').forEach(el => { el.value = el.value; });
            document.body.appendChild(clone);
            const width = clone.scrollWidth || clone.offsetWidth || clone.getBoundingClientRect().width;
            document.body.removeChild(clone);
            return Math.ceil(width);
        } catch (err) {
            if (DEBUG) console.error('measureTableNaturalWidth error', err);
            return table.scrollWidth || table.offsetWidth || 0;
        }
    }

    function debounce(fn, wait) {
        let t;
        return function() {
            clearTimeout(t);
            t = setTimeout(() => fn.apply(this, arguments), wait);
        };
    }

    function initTopScrollbarSync() {
        const topScroll = document.querySelector('.table-scroll-top');
        const topInner = topScroll ? topScroll.querySelector('.scroll-inner') : null;
        const mainScroll = document.querySelector('.table-scroll-main');
        const table = document.getElementById('claim_progress_schedule_table');

        if (!topScroll || !topInner || !mainScroll || !table) {
            if (DEBUG) console.warn('Top scrollbar elements missing');
            return;
        }
        if (topScroll.__scrollSyncInitialized) return;
        topScroll.__scrollSyncInitialized = true;

        let isSyncingTop = false;
        let isSyncingMain = false;

        function onTopScroll() {
            if (isSyncingTop) { isSyncingTop = false; return; }
            isSyncingMain = true;
            mainScroll.scrollLeft = topScroll.scrollLeft;
            setTimeout(()=> { isSyncingMain = false; }, 0);
        }

        function onMainScroll() {
            if (isSyncingMain) { isSyncingMain = false; return; }
            isSyncingTop = true;
            topScroll.scrollLeft = mainScroll.scrollLeft;
            setTimeout(()=> { isSyncingTop = false; }, 0);
        }

        topScroll.addEventListener('scroll', onTopScroll, { passive: true });
        mainScroll.addEventListener('scroll', onMainScroll, { passive: true });

        function syncWidths() {
            const naturalWidth = measureTableNaturalWidth(table) || table.scrollWidth || table.offsetWidth;
            if (DEBUG) console.log('naturalWidth', naturalWidth, 'main clientWidth', mainScroll.clientWidth);
            topInner.style.width = naturalWidth + 'px';
            if (naturalWidth > mainScroll.clientWidth + 1) {
                table.style.minWidth = naturalWidth + 'px';
                topScroll.style.display = 'block';
            } else {
                table.style.minWidth = '';
                topScroll.style.display = 'none';
                topScroll.scrollLeft = 0;
                mainScroll.scrollLeft = 0;
            }
        }

        const debouncedSync = debounce(syncWidths, 80);
        debouncedSync();
        if (typeof ResizeObserver !== 'undefined') {
            const ro = new ResizeObserver(debouncedSync);
            ro.observe(table);
            ro.observe(mainScroll);
        } else {
            const mo = new MutationObserver(debouncedSync);
            mo.observe(table, { childList: true, subtree: true, attributes: true, characterData: true });
        }
        window.addEventListener('resize', debouncedSync);
        if (window.jQuery && $.fn && $.fn.dataTable) {
            try {
                $(table).on('draw.dt', function() {
                    debouncedSync();
                });
            } catch(e) {
                if (DEBUG) console.warn('DataTables draw hook failed', e);
            }
        }
        return debouncedSync;
    }
    function bootstrap() {
        setupNumericInputs();
        let initFn;
        let tries = 0;
        const tryInit = function() {
            initFn = initTopScrollbarSync();
            if (!initFn && tries < 6) {
                tries++;
                setTimeout(tryInit, 300);
            } else if (initFn) {
                setTimeout(initFn, 300);
            }
        };
        tryInit();
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootstrap);
    } else {
        bootstrap();
    }
    })();


    window.ClaimProgressSchedule = window.ClaimProgressSchedule || {};
    function buildHeaders(table) {
    const headers = [];
    const ths = table.querySelectorAll("thead th");

    ths.forEach(th => {
        const colspan = parseInt(th.getAttribute("colspan")) || 1;
        const thText = th.textContent.trim().replace(/\s+/g, " ");

        if (colspan > 1 && /Claim/i.test(thText)) {
        for (let i = 0; i < colspan; i++) {
            headers.push(thText + (i % 2 === 0 ? " Qty" : " Value"));
        }
        } else if (colspan > 1) {
        for (let j = 0; j < colspan; j++) {
            headers.push(thText + " " + (j + 1));
        }
        } else {
        headers.push(thText);
        }
    });

    return headers;
    }

    function buildRows(table, headersLen) {
    const rows = [];
    const trs = table.querySelectorAll("tbody tr");

    trs.forEach(tr => {
        const row = [];
        const tds = tr.querySelectorAll("td");

        tds.forEach(td => {
        const input = td.querySelector("input, select, textarea");
        if (input) {
            row.push((input.value || "").trim());
            return;
        }
        const progressText = td.querySelector(".position-absolute, .progress-text");
        if (progressText) {
            row.push(progressText.textContent.trim());
            return;
        }
        const cloned = td.cloneNode(true);
        const removeSelectors = [
            "span.sub-heading",
            ".sub-heading",
            "input",
            "select",
            "textarea",
            "button",
            "a",
            "img",
            ".progress"
        ];
        removeSelectors.forEach(sel => {
            cloned.querySelectorAll(sel).forEach(el => el.remove());
        });

        const text = cloned.textContent.trim().replace(/\s+/g, " ");
        row.push(text);
        });
        while (row.length < headersLen) row.push("");
        if (row.length > headersLen) row.length = headersLen;

        rows.push(row);
    });

    return rows;
    }

    window.ClaimProgressSchedule.DownloadReport = function(filename) {
    const table = document.getElementById("claim_progress_schedule_table");
    if (!table) {
        alert("Table not found: #claim_progress_schedule_table");
        return;
    }

    const headers = buildHeaders(table);
    const rows = buildRows(table, headers.length);
    const csvLines = [];
    csvLines.push(headers.map(h => `"${String(h).replace(/"/g, '""')}"`).join(","));
    rows.forEach(row => {
        csvLines.push(row.map(cell => `"${String(cell ?? "").replace(/"/g, '""')}"`).join(","));
    });

    const csvString = csvLines.join("\r\n");
    const blob = new Blob([csvString], { type: "text/csv;charset=utf-8;" });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = filename || "Claim_Progress_Schedule_Report.csv";
    document.body.appendChild(link);
    link.click();
    setTimeout(() => {
        URL.revokeObjectURL(link.href);
        document.body.removeChild(link);
    }, 100);
    };

    document.addEventListener("DOMContentLoaded", () => {
    const btn = document.getElementById("export-claim-report");
    if (btn) {
        btn.addEventListener("click", e => {
        e.preventDefault();
        ClaimProgressSchedule.DownloadReport();
        });
    }
    });
    document.getElementById('downlaod_claim_progress_schedule_report_button').addEventListener('click', function() {
        ClaimProgressSchedule.DownloadReport('Claim_Progress_Schedule_Report.csv');
    });
</script>

@include('admin.project.claim_summary.modal.progress_schedule_filter_modal')
@endsection
@section('flash')
  @include('admin.flash_message.message')
@endsection

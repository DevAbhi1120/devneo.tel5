<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Variation PDF</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10px;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        /* Table Styling */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th {
            background-color: #5d5d5d;
            color: white;
            text-align: left;
            padding: 8px;
            border: 1px solid #444;
            font-weight: bold;
        }
        .items-table td {
            border: 1px solid #ccc;
            padding: 6px;
            height: 25px;
        }
        .footer-label {
            background-color: #fff;
            text-align: right;
            font-weight: bold;
            text-transform: uppercase;
            padding-right: 15px;
        }

        /* Section Header */
        .section-header {
            background-color: #5d5d5d;
            color: white;
            padding: 6px 10px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        /* Grid System */
        .row { width: 100%; clear: both; margin-bottom: 10px; }
        .col-3 { width: 32%; float: left; margin-right: 1.33%; }
        .last { margin-right: 0; }
        
        /* Form Element Styling */
        .label {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8px;
            margin-bottom: 3px;
            display: block;
        }
        .required { color: red; }
        
        .value-box {
            border: 1px solid #cbd5e0;
            padding: 5px;
            min-height: 18px;
            border-radius: 3px;
            background-color: #fff;
        }
        
        .rich-text-area {
            border: 1px solid #cbd5e0;
            min-height: 150px;
            width: 100%;
            margin-top: 5px;
        }

        .signature-box {
            border: 1px solid #cbd5e0;
            height: 35px;
            text-align: center;
        }
        .signature-box img { max-height: 30px; }

    </style>
</head>
<body>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 45%;">Item Description</th>
                <th style="width: 10%;">Qty</th>
                <th style="width: 10%;">Unit</th>
                <th style="width: 15%;">Rate</th>
                <th style="width: 20%;">Amount ( Ex. Gst )</th>
            </tr>
        </thead>
        <tbody>
            @foreach($variation->variation_value as $row)
            <tr>
                <td>{{ $row->variation_detail }}</td>
                <td style="text-align: center;">{{ $row->qty }}</td>
                <td style="text-align: center;">{{ optional($row->unitRelation)->name ?? $row->unit }}</td>
                <td>${{ number_format($row->rate, 2) }}</td>
                <td>${{ number_format($row->amount, 2) }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="4" class="footer-label">TOTAL OF VARIATION CLAIM (EXC. GST)</td>
                <td>${{ number_format($variation->total_variation_claim, 2) }}</td>
            </tr>
            <tr>
                <td colspan="4" class="footer-label">TO BE INCLUDED IN PROGRESS CLAIM NO.</td>
                <td>{{ $variation->claim_no }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-header">Further Information</div>

    <div class="row" style="margin-bottom: 20px;">
        <div style="float: left; width: 350px;">
            <span class="label">EXTENTION OF TIME REQUESTED TO COMPLETE ABOVE WORKS</span>
        </div>
        <div style="float: left; width: 60px;">
            <span class="label">DAYS</span>
            <div class="value-box" style="text-align: center;">{{ $variation->number_of_day ?? '0' }}</div>
        </div>
    </div>

    <div class="row">
        <div class="col-3">
            <span class="label">PREPARED BY</span>
            <div class="value-box">{{ optional($variation->preparedBy)->name ?? 'Admin' }}</div>
        </div>
        <div class="col-3">
            <span class="label">SIGNATURE</span>
            <div class="signature-box">
                @if(!empty($variation->user_signature))
                    <img src="{{ public_path('storage/variation/'.$project->id.'/'.$variation->user_signature) }}">
                @endif
            </div>
        </div>
        <div class="col-3 last">
            <span class="label">DATE OF APPROVAL</span>
            <div class="value-box">{{ $variation->date_approval ?? 'Select' }}</div>
        </div>
    </div>

    <div class="row" style="margin-top: 20px;">
        <div class="col-3">
            <span class="label">PROJECT <span class="required">*</span></span>
            <div class="value-box">{{ $project->project_name ?? 'Metro & Hills' }}</div>
        </div>
        <div class="col-3">
            <span class="label">PROJECT NO. <span class="required">*</span></span>
            <div class="value-box">{{ $project->project_number }}</div>
        </div>
        <div class="col-3 last">
            <span class="label">CLIENT <span class="required">*</span></span>
            <div class="value-box">{{ $project->client->client_name ?? '' }}</div>
        </div>
    </div>

    <div class="row">
        <div class="col-3">
            <span class="label">CLIENT REPRESENTATIVE <span class="required">*</span></span>
            <div class="value-box">{{ $project->client_representative }}</div>
        </div>
        <div class="col-3">
            <span class="label">NEO VAR NO. <span class="required">*</span></span>
            <div class="value-box">{{ $variation->neo_var_no }}</div>
        </div>
        <div class="col-3 last">
            <span class="label">CLIENT VAR NO.</span>
            <div class="value-box">{{ $variation->client_var_no ?? '' }}</div>
        </div>
    </div>

    <div class="row">
        <div class="col-3">
            <span class="label">SEP. PORTION</span>
            <div class="value-box">{{ $variation->sep_portion ?? '' }}</div>
        </div>
        <div class="col-3">
            <span class="label">CONTRACT NO. <span class="required">*</span></span>
            <div class="value-box">{{ $project->contract_number }}</div>
        </div>
        <div class="col-3 last">
            <span class="label">RFI REF NO.</span>
            <div class="value-box">{{ $variation->rfi_ref_no ?? '' }}</div>
        </div>
    </div>

    <div class="row" style="margin-top: 15px;">
        <span class="label">VARIATION DESCRIPTION AND LOCATION <span class="required">*</span></span>
        <div class="rich-text-area">
            <div style="padding: 10px;">
                {!! nl2br(e($variation->variation_description_location)) !!}
            </div>
        </div>
    </div>

</body>
</html>
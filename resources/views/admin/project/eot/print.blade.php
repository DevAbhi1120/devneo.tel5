<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>EOT PDF</title>

    <style>
        @media print {
            body { margin: 0; }
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #000;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        td, th {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
        }

        .label {
            width: 30%;
            font-weight: bold;
        }

        .no-border td {
            border: none;
        }

        .signature img {
            max-width: 150px;
        }

        .print-btn {
            margin-bottom: 15px;
            text-align: right;
        }

        @media print {
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="print-btn">
    <button onclick="window.print()">Print / Save as PDF</button>
</div>

<h2>Extension of Time (EOT)</h2>

<table>
    <tr>
        <td class="label">Project No</td>
        <td>{{ $project->project_number }}</td>
    </tr>
    <tr>
        <td class="label">Client</td>
        <td>{{ $project->client->client_name ?? '' }}</td>
    </tr>
    <tr>
        <td class="label">Client Representative</td>
        <td>{{ $project->client_representative }}</td>
    </tr>
    <tr>
        <td class="label">Neo EOT No</td>
        <td>{{ $eot->neo_eot_no }}</td>
    </tr>
</table>

<h4>Cause of Delay</h4>
<table>
    <tr>
        <td>{!! nl2br(e($eot->case_of_delay)) !!}</td>
    </tr>
</table>

<table>
    <tr>
        <td class="label">Days Requested</td>
        <td>{{ $eot->number_of_day }}</td>
    </tr>
    <tr>
        <td class="label">Original Completion Date</td>
        <td>{{ \Carbon\Carbon::parse($eot->original_date_practical_completion)->format('d-m-Y') }}</td>
    </tr>
    <tr>
        <td class="label">Revised Completion Date</td>
        <td>{{ \Carbon\Carbon::parse($eot->revised_date_practical_completion)->format('d-m-Y') }}</td>
    </tr>
    <tr>
        <td class="label">Variation</td>
        <td>{{ $eot->is_variation == 1 ? 'Yes' : 'No' }}</td>
    </tr>
    <tr>
        <td class="label">Variation No</td>
        <td>{{ $eot->variation_no ?? '-' }}</td>
    </tr>
</table>

<h4>Approval</h4>
<table>
    <tr>
        <td class="label">Name</td>
        <td>{{ $eot->name }}</td>
    </tr>
    <tr>
        <td class="label">Title</td>
        <td>{{ $eot->title }}</td>
    </tr>
    <tr>
        <td class="label">Approved Days</td>
        <td>{{ $eot->approve_days }}</td>
    </tr>
    <tr>
        <td class="label">Signed</td>
        <td>{{ $eot->signed }}</td>
    </tr>
    <tr>
        <td class="label">Approval Date</td>
        <td>{{ $eot->date_of_apporoval }}</td>
    </tr>
</table>

@if($eot->user_signature)
    <div class="signature">
        <strong>Signature</strong><br>
        <img src="{{ asset('storage/eot/'.$project->id.'/'.$eot->user_signature) }}">
    </div>
@endif

</body>
</html>

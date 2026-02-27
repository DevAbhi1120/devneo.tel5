<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <title>EOT PDF</title>
    <style>
      body {
        font-family: "Helvetica", "Arial", sans-serif;
        font-size: 11px;
        color: #333;
        line-height: 1.4;
        margin: 0;
        padding: 0;
      }
      .container {
        padding: 20px;
      }

      /* Form Helpers */
      .row {
        width: 100%;
        clear: both;
        margin-bottom: 10px;
      }
      .col-3 {
        width: 32%;
        float: left;
        margin-right: 1.33%;
      }
      .col-2 {
        width: 49%;
        float: left;
        margin-right: 1%;
      }
      .last {
        margin-right: 0;
      }

      .label {
        font-weight: bold;
        text-transform: uppercase;
        font-size: 9px;
        margin-bottom: 3px;
        display: block;
      }
      .required {
        color: red;
      }

      .value-box {
        border: 1px solid #ccc;
        padding: 6px;
        min-height: 15px;
        background-color: #fff;
        border-radius: 2px;
      }

      /* Cause of Delay Section */
      .section-header {
        background-color: #5d5d5d;
        color: white;
        padding: 8px 12px;
        font-weight: bold;
        margin-top: 15px;
      }
      .rich-text-box {
        border: 1px solid #999;
        min-height: 150px;
        padding: 10px;
        margin-bottom: 15px;
      }

      /* Dates & Variation */
      .date-row {
        margin: 15px 0;
      }
      .date-label {
        background-color: #5d5d5d;
        color: white;
        padding: 5px 10px;
        display: inline-block;
        width: 200px;
        font-weight: bold;
        text-transform: uppercase;
      }
      .date-value {
        border: 1px solid #ccc;
        padding: 4px 10px;
        display: inline-block;
        width: 100px;
        vertical-align: middle;
      }

      /* Signature Area */
      .sig-container {
        margin-top: 30px;
      }
      .sig-box {
        border: 1px solid #ccc;
        height: 120px;
        text-align: center;
        position: relative;
      }
      .sig-box img {
        max-height: 100px;
        margin-top: 10px;
      }

      /* Approval Footer */
      .approval-section {
        border-top: 1px solid #ccc;
        margin-top: 20px;
        padding-top: 15px;
      }
    </style>
  </head>
  <body>
    <div class="container">
      {{-- Header Info --}}
      <div class="row">
        <div class="col-3">
          <span class="label"
            >PROJECT NAME <span class="required">*</span></span
          >
          <div class="value-box">
            {{ $project->project_region == 1 ? 'Metro' : 'Regional' }}
          </div>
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
          <span class="label"
            >CLIENT REPRESENTATIVE <span class="required">*</span></span
          >
          <div class="value-box">{{ $project->client_representative }}</div>
        </div>
        <div class="col-3">
          <span class="label">NEO EOT NO. <span class="required">*</span></span>
          <div class="value-box">{{ $eot->neo_eot_no }}</div>
        </div>
        <div class="col-3 last">
          <span class="label"
            >CONTRACT NO. <span class="required">*</span></span
          >
          <div class="value-box">{{ $project->contract_number }}</div>
        </div>
      </div>

      <p style="margin-top: 20px">
        We notify the Superintendent that the work under the contract has been
        delayed by the event(s) stated below:
      </p>

      {{-- Cause of Delay --}}
      <div class="section-header">Cause of delay</div>
      <div class="rich-text-box">{!! nl2br(e($eot->case_of_delay)) !!}</div>

      <p>
        We claim an extension of time for Practical Completion of
        <span style="border: 1px solid #ccc; padding: 2px 10px; margin: 0 5px"
          >{{ $eot->number_of_day }}</span
        >
        Days due to delays outlined above.
      </p>

      {{-- Dates --}}
      <div class="date-row">
        <div class="date-label">Original Date for Practical Completion:</div>
        <div class="date-value">
          {{
          \Carbon\Carbon::parse($eot->original_date_practical_completion)->format('d-m-Y')
          }}
        </div>
      </div>
      <div class="date-row">
        <div class="date-label">Revised Date for Practical Completion:</div>
        <div class="date-value">
          {{
          \Carbon\Carbon::parse($eot->revised_date_practical_completion)->format('d-m-Y')
          }}
        </div>
      </div>

      {{-- Variation Section --}}
<div style="margin-top: 20px; width: 100%; clear: both; margin-bottom: 20px;">
    <div class="col-2">
        <span class="label">
            THIS EXTENSION OF TIME IS SUBJECT TO A VARIATION&nbsp;
            @if(!empty($eot))
                <strong>{{ $eot->is_variation == 1 ? 'Y' : 'N' }}</strong>
            @endif
        </span>
    </div>

    <div class="col-2 last">
        <span class="label">VARIATION NO.</span>
        <div class="value-box">{{ $eot->variation_no ?? '' }}</div>
    </div>
</div>


      <div style="width: 100%; font-size: 10px; margin-top: 20px; text-align: left;">
          <br/>
          <br/>
        If further delays resulting from the above qualifying cause of delay,
        further extension of time will be claimed once the delay can be fully
        quantified.<br />
        Please contact me should you require any further information.<br /><br />
        Yours faithfully.
      </div>

      {{-- Sign off --}}
      <div class="row sig-container">
          
        <div class="col-2">
          <div style="margin-bottom: 15px">
            <span class="label">NAME <span class="required">*</span></span>
            <div class="value-box">{{ $eot->name }}</div>
          </div>
          <div>
            <span class="label">TITLE <span class="required">*</span></span>
            <div class="value-box" style="background-color: #f5f5f5">
              {{ $eot->title }}
            </div>
          </div>
        </div>
        <div class="col-2 last">
          <div class="sig-box">
            @if($eot->user_signature)
            <img
              src="{{ public_path('storage/eot/'.$project->id.'/'.$eot->user_signature) }}"
            />
            @else
            <p style="color: #ccc; margin-top: 40px">Signature</p>
            @endif
          </div>
        </div>
      </div>

      {{-- Approval Section --}}

      <div style="width: 100%; border-top: 1px solid #ccc; margin-top: 25px;">
        <br/>
        <div
          style="
            width: 35%;
            vertical-align: top;
            padding-right: 20px;
            font-size: 10px;
            line-height: 1.4;
            margin-top: 10px;
          "
        >
          I confirm the extension of time for the delay described at the number
          of days stated is approved
        </div>
        <table
          style="
            width: 100%;
            padding-top: 15px;
            border-collapse: collapse;
          "
        >
          <tr>
            <td style="width: 65%; vertical-align: top">
              <table
                style="
                  width: 100%;
                  border-collapse: separate;
                  border-spacing: 0 12px;
                  margin-top: -12px;
                "
              >
                <tr>
                  <td style="width: 49%; padding-right: 2%">
                    <span class="label"
                      >CLIENT REPRESENTATIVE
                      <span class="required">*</span></span
                    >
                    <div
                      class="value-box"
                      style="
                        border: 1px solid #ccc;
                        padding: 6px;
                        min-height: 15px;
                      "
                    >
                      {{ $eot->client_representative }}
                    </div>
                  </td>
                  <td style="width: 49%">
                    <span class="label"
                      >SIGNED <span class="required">*</span></span
                    >
                    <div
                      class="value-box"
                      style="
                        border: 1px solid #ccc;
                        padding: 6px;
                        min-height: 15px;
                      "
                    >
                      {{ $eot->signed }}
                    </div>
                  </td>
                </tr>
                <tr>
                  <td style="width: 49%; padding-right: 2%">
                    <span class="label"
                      >APPROVED DAYS <span class="required">*</span></span
                    >
                    <div
                      class="value-box"
                      style="
                        border: 1px solid #ccc;
                        padding: 6px;
                        min-height: 15px;
                      "
                    >
                      {{ $eot->approve_days }}
                    </div>
                  </td>
                  <td style="width: 49%">
                    <span class="label"
                      >DATE OF APPROVAL <span class="required">*</span></span
                    >
                    <div
                      class="value-box"
                      style="
                        border: 1px solid #ccc;
                        padding: 6px;
                        min-height: 15px;
                      "
                    >
                      {{ $eot->date_of_apporoval }}
                    </div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </div>
    </div>
  </body>
</html>

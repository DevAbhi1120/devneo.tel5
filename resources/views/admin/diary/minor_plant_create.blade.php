@extends('layouts.admin.master.master',['layout'=>'diary'])
@section('title', 'NEO Create Daily Diary Entry')
@section('content')
<section class="content diary">
<style>
    .visitor {
        border-right: 2px solid #cfcfcf; 
        padding: 23px; 
    }
    .fields_buttons {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px; /* space between buttons */
        margin-top: 20px;
    }

    .fields_buttons .btn,
    .fields_buttons input[type="submit"] {
        min-width: 130px;
        text-align: center;
    }
    </style>
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <div>{{$error}}</div>
        @endforeach
    @endif
    <div class="content-header">
        <div class="d-flex align-items-center">
            <div class="me-auto">
                <h3 class="page-title">Create Daily Diary Entry</h3>
            </div>
            {{-- <div class="float-end">
                <a href="javascript:history.back()" class="btn btn-primary text-uppercase">Back</a>
            </div> --}}
       </div>
    </div>
    <section class="content dailydiaryentry-labour-section-plant">
        <div class="row mb-3">
            <div class="col-md-2">
               <label class="text-uppercase text-color">Daily Diary Date</label>
               <input type="text" class="form-control" name="dairy_date" readonly value="{{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}">
            </div>
            <div class="col-md-2">
               <label class="text-uppercase text-color">Day</label>
               <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $day }}">
            </div>
            <div class="col-md-2">
               <label class="text-uppercase text-color">Prepared By</label>
               <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $user->name }}">
            </div>
        </div>
         @php 
            $suppliers=[
                "Kennards Hire"=>"Kennards Hire",
                "Coates Hire"=>"Coates Hire",
                "Conplant"=>"Conplant",
                "CAT Rental"=>"CAT Rental",
                "KD Gore & Co"=>"KD Gore & Co",
                "Ready Fence"=>"Ready Fence",
                "1300 Temp Fencing"=>"1300 Temp Fencing",
                "3D Siteworx"=>"3D Siteworx",
                "Onsite"=>"Onsite",
                "Royal Wolf"=>"Royal Wolf",
                "Neo"=>"Neo",
            ];
         @endphp
        <form name="submit-diary" id="submit-diary" method="POST" action="{{ route('admin.diary.minor.plant.store',[$date,$user_id,$uid]) }}" enctype="multipart/form-data">
            @csrf
             <div class="title-labour-entry-page">
                <h2 class="text-uppercase text-center">Minor Plant</h2>
             </div>
            <table border="1" cellspacing="0" cellpadding="10" style="width: 100%; border-collapse: collapse;">
                <thead style="background-color: #f2f2f2;">
                    <tr>
                        <th>ITEM</th>
                        <th></th>
                        <th>SUPPLIER</th>
                        <th>ITEM</th>
                        <th></th>
                        <th>SUPPLIER</th>
                       
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>LEG RAMMER 1</td>
                        <td>
                            <div class="sub text-center">
                                <input type="hidden" name="leg_rammer_1_checkbox" value="0">
                                <input type="checkbox" id="leg_rammer_1_checkbox"  name="leg_rammer_1_checkbox" value="1">
                                <label for="leg_rammer_1_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select name="leg_rammer_1_supplier" id="leg_rammer_1_supplier" class="form-select" >
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}">{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>QUICK FILL</td>
                        <td>
                            <div class="sub text-center">
                                <input type="hidden" name="quick_fill_checkbox" value="0">
                                <input type="checkbox" id="quick_fill_checkbox" name="quick_fill_checkbox" value="1">
                                <label for="quick_fill_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select name="quick_fill_supplier" id="quick_fill_supplier" class="form-select" >
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}">{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>LEG RAMMER 2</td>
                        <td>
                            <div class="sub text-center">
                                <input type="hidden" name="leg_rammer_2_checkbox" value="0">
                                <input type="checkbox" id="leg_rammer_2_checkbox" name="leg_rammer_2_checkbox" value="1">
                                <label for="leg_rammer_2_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select name="leg_rammer_2_supplier" id="leg_rammer_2_supplier" class="form-select" >
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}">{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>VIBE PLATE 1</td>
                        <td>
                            <div class="sub text-center">
                                <input type="hidden" name="vibe_plate_1_checkbox" value="0">
                                <input type="checkbox" id="vibe_plate_1_checkbox" name="vibe_plate_1_checkbox" value="1">
                                <label for="vibe_plate_1_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select name="vibe_plate_1_supplier" id="vibe_plate_1_supplier" class="form-select" >
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}">{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>DPU</td>
                        <td>
                            <div class="sub text-center">
                                <input type="hidden" name="dpu_checkbox" value="0">
                                <input type="checkbox" id="dpu_checkbox" name="dpu_checkbox" value="1">
                                <label for="dpu_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select name="dpu_supplier" id="dpu_supplier" class="form-select" >
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}">{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>VIBE PLATE 2</td>
                        <td>
                            <div class="sub text-center">
                                <input type="hidden" name="vibe_plate_2_checkbox" value="0">
                                <input type="checkbox" id="vibe_plate_2_checkbox" name="vibe_plate_2_checkbox" value="1">
                                <label for="vibe_plate_2_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select name="vibe_plate_2_supplier" id="vibe_plate_2_supplier" class="form-select" >
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}">{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table> 
            <div class="title-labour-entry-page">
                <h2 class="text-uppercase text-center">SITE AMENITIES</h2>
             </div>
            <table border="1" cellspacing="0" cellpadding="10" style="width: 100%; border-collapse: collapse;">
                <thead style="background-color: #f2f2f2;">
                    <tr>
                        <th>ITEM</th>
                        <th></th>
                        <th>SUPPLIER</th>
                        <th>ITEM</th>
                        <th></th>
                        <th>SUPPLIER</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>TOILET</td>
                        <td>
                            <div class="sub text-center">
                                <input type="hidden" name="toilet_checkbox" value="0">
                                <input type="checkbox" id="toilet_checkbox" name="toilet_checkbox" value="1">
                                <label for="toilet_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select name="toilet_supplier" id="toilet_supplier" class="form-select" >
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}">{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>SITE OFFICE LARGE</td>
                        <td>
                            <div class="sub text-center">
                                <input type="hidden" name="site_office_large_checkbox" value="0">
                                <input type="checkbox" id="site_office_large_checkbox" name="site_office_large_checkbox" value="1">
                                <label for="site_office_large_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select name="site_office_large_supplier" id="site_office_large_supplier" class="form-select" >
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}">{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>TOILET BLOCK</td>
                        <td>
                            <div class="sub text-center">
                                <input type="hidden" name="toilet_block_checkbox" value="0">
                                <input type="checkbox" id="toilet_block_checkbox" name="toilet_block_checkbox" value="1">
                                <label for="toilet_block_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select name="toilet_block_supplier" id="toilet_block_supplier" class="form-select" >
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}">{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>INTERNET</td>
                        <td>
                            <div class="sub text-center">
                                <input type="hidden" name="internet_checkbox" value="0">
                                <input type="checkbox" id="internet_checkbox" name="internet_checkbox" value="1">
                                <label for="internet_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select name="internet_supplier" id="internet_supplier" class="form-select" >
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}">{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>SITE OFFICE SMALL</td>
                        <td>
                            <div class="sub text-center">
                                <input type="hidden" name="site_office_small_checkbox" value="0">
                                <input type="checkbox" id="site_office_small_checkbox" name="site_office_small_checkbox" value="1">
                                <label for="site_office_small_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select name="site_office_small_supplier" id="site_office_small_supplier" class="form-select" >
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}">{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>PRINTER</td>
                        <td>
                            <div class="sub text-center">
                                <input type="hidden" name="printer_checkbox" value="0">
                                <input type="checkbox" id="printer_checkbox" name="printer_checkbox" value="1">
                                <label for="printer_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select name="printer_supplier" id="printer_supplier" class="form-select" >
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}">{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>  
            <div class="block2-btn-labourcolumns mt-4">
              <div class="fields_col">
                <label for="">NOTES</label>
                 <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="NOTES"></textarea>
              </div>
              {{-- <div class="fields_buttons">
                <input type="submit" name="save_draft" id="save_draft" class="text-uppercase savedraft_btn" value="Save Draft">
                <input type="submit" name="submit" id="submit" class="text-uppercase submit-btn" value="submit all plant minor">
              </div> --}}
               <div class="fields_buttons d-flex align-items-center gap-2">
  <a
    class="text-uppercase savedraft_btn btn btn-primary d-flex justify-content-center align-items-center"
    href="{{ route('admin.diary.create',[$date,$user_id,$uid]) }}"
    style="width: 150px; height: 50px;"
  >
    <i class="fa fa-arrow-left text-white"></i> Back
  </a>

  <input
    type="submit"
    name="save_draft"
    id="save_draft"
    class="text-uppercase savedraft_btn btn btn-primary d-flex justify-content-center align-items-center"
    value="Save Draft"
  >

  <!-- ❗ RENAMED -->
  <input
    type="submit"
    name="final_submit"
    id="final_submit"
    class="text-uppercase submit-btn btn btn-success text-center"
    value="Submit"
  >
</div>

            </div> 
        </form>
    </section>
    {{-- <div class="row mt-3">
        <div class="form-group d-flex align-items-center justify-content-center">
            <!-- <button type="button" id="backAndSave" class="btn btn-primary">Back</button> -->
            <a class="btn btn-primary" href="{{ route('admin.diary.list') }}">Back</a>
        </div>
    </div> --}}
    <script>
      //   document.getElementById("backAndSave").addEventListener("click", function () {
      //    document.getElementById("save_draft").click();
      //    setTimeout(function () {
      //       window.history.back();
      //    }, 800);
      // });
    </script>
@endsection
{{-- <script>
document.addEventListener("DOMContentLoaded", function () {
    let checkboxes = document.querySelectorAll("input[type=checkbox]");

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener("change", function () {
            
            let row = this.closest("tr");
            if (row) {
                let select = row.querySelector("select");

                if (select) {
                    if (this.checked) {
                        select.setAttribute("required", "required"); // required लगाओ
                    } else {
                        select.removeAttribute("required"); // required हटाओ
                        select.value = ""; // reset भी कर दो
                    }
                }
            }
        });

        // Page load पर भी check कर लो
        let row = checkbox.closest("tr");
        if (row) {
            let select = row.querySelector("select");
            if (select) {
                if (checkbox.checked) {
                    select.setAttribute("required", "required");
                } else {
                    select.removeAttribute("required");
                }
            }
        }
    });
});
</script> --}}

@section('flash')
@include('admin.flash_message.message')
@endsection

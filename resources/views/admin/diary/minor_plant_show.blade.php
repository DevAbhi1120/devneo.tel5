@extends('layouts.admin.master.master', ['layout' => 'diary'])
@section('title', 'Minor Plant Details')
@section('content')
<div class="content-header">
    <div class="d-flex align-items-center">
        <div class="me-auto">
            <h3 class="page-title">Create Daily Diary Entry</h3>
        </div>
        <div class="float-end">
            <!-- <a href="{{ route('admin.diary.list') }}" class="btn btn-primary text-uppercase">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a> -->
            <!-- <a class="btn btn-primary" href="{{ route('admin.diary.create',[$date,$user_id,$uid]) }}">Back</a> -->
             <!-- <a class="btn btn-primary back-btn me-2" href="{{ route('admin.diary.create',[$date,$user_id,$uid]) }}"> <i class="fa fa-arrow-left text-white"></i> Back</a> -->
        </div>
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
                            <input type="checkbox" id="leg_rammer_1_checkbox" @if(isset($minorPlant->leg_rammer_1_checkbox) && $minorPlant->leg_rammer_1_checkbox == 1) checked @endif disabled>
                            <label for="leg_rammer_1_checkbox" class="form-label"> </label>
                        </div>
                    </td>
                    <td>
                        <select id="leg_rammer_1_supplier" class="form-select" disabled>
                            <option value="">SELECT</option>
                            @foreach ($suppliers as $key => $supplier)
                                <option @if(isset($supplier) && $supplier == $minorPlant->leg_1_rammer_supplier) selected @endif>{{ $supplier }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>QUICK FILL</td>
                    <td>
                        <div class="sub text-center">
                            <input type="checkbox" id="quick_fill_checkbox" @if(isset($minorPlant->quick_fill_checkbox) && $minorPlant->quick_fill_checkbox == 1) checked @endif disabled>
                            <label for="quick_fill_checkbox" class="form-label"> </label>
                        </div>
                    </td>
                    <td>
                        <select id="quick_fill_supplier" class="form-select" disabled>
                            <option value="">SELECT</option>
                            @foreach ($suppliers as $key => $supplier)
                                <option value="{{ $key }}" @if(isset($supplier) && $supplier == $minorPlant->quick_fill_supplier) selected @endif>{{ $supplier }}</option>
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>LEG RAMMER 2</td>
                    <td>
                        <div class="sub text-center">
                            <input type="checkbox" id="leg_rammer_2_checkbox" @if(isset($minorPlant->leg_rammer_2_checkbox) && $minorPlant->leg_rammer_2_checkbox == 1) checked @endif disabled>
                            <label for="leg_rammer_2_checkbox" class="form-label"> </label>
                        </div>
                    </td>
                    <td>
                        <select id="leg_rammer_2_supplier" class="form-select" disabled>
                            <option value="">SELECT</option>
                            @foreach ($suppliers as $key => $supplier)
                                <option value="{{ $key }}" @if(isset($supplier) && $supplier == $minorPlant->leg_2_rammer_supplier) selected @endif>{{ $supplier }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>VIBE PLATE 1</td>
                    <td>
                        <div class="sub text-center">
                            <input type="checkbox" id="vibe_plate_1_checkbox" @if(isset($minorPlant->vibe_plate_1_checkbox) && $minorPlant->vibe_plate_1_checkbox == 1) checked @endif disabled>
                            <label for="vibe_plate_1_checkbox" class="form-label"> </label>
                        </div>
                    </td>
                    <td>
                        <select id="vibe_plate_1_supplier" class="form-select" disabled>
                            <option value="">SELECT</option>
                            @foreach ($suppliers as $key => $supplier)
                                <option value="{{ $key }}" @if(isset($supplier) && $supplier == $minorPlant->vibe_plate_1_supplier) selected @endif>{{ $supplier }}</option>
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>DPU</td>
                    <td>
                        <div class="sub text-center">
                            <input type="checkbox" id="dpu_checkbox" @if(isset($minorPlant->dpu_checkbox) && $minorPlant->dpu_checkbox == 1) checked @endif disabled>
                            <label for="dpu_checkbox" class="form-label"> </label>
                        </div>
                    </td>
                    <td>
                        <select id="dpu_supplier" class="form-select" disabled>
                            <option value="">SELECT</option>
                            @foreach ($suppliers as $key => $supplier)
                                <option value="{{ $key }}" @if(isset($supplier) && $supplier == $minorPlant->dpu_supplier) selected @endif>{{ $supplier }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>VIBE PLATE 2</td>
                    <td>
                        <div class="sub text-center">
                            <input type="checkbox" id="vibe_plate_2_checkbox" @if(isset($minorPlant->vibe_plate_2_checkbox) && $minorPlant->vibe_plate_2_checkbox == 1) checked @endif disabled>
                            <label for="vibe_plate_2_checkbox" class="form-label"> </label>
                        </div>
                    </td>
                    <td>
                        <select id="vibe_plate_2_supplier" class="form-select" disabled>
                            <option value="">SELECT</option>
                            @foreach ($suppliers as $key => $supplier)
                                <option value="{{ $key }}" @if(isset($supplier) && $supplier == $minorPlant->vibe_plate_2_supplier) selected @endif>{{ $supplier }}</option>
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
                            <input type="checkbox" id="toilet_checkbox" @if(isset($minorPlant->toilet_checkbox) && $minorPlant->toilet_checkbox == 1) checked @endif disabled>
                            <label for="toilet_checkbox" class="form-label"> </label>
                        </div>
                    </td>
                    <td>
                        <select id="toilet_supplier" class="form-select" disabled>
                            <option value="">SELECT</option>
                            @foreach ($suppliers as $key => $supplier)
                                <option value="{{ $key }}" @if(isset($supplier) && $supplier == $minorPlant->site_toilet) selected @endif>{{ $supplier }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>SITE OFFICE LARGE</td>
                    <td>
                        <div class="sub text-center">
                            <input type="checkbox" id="site_office_large_checkbox" @if(isset($minorPlant->site_office_large_checkbox) && $minorPlant->site_office_large_checkbox == 1) checked @endif disabled>
                            <label for="site_office_large_checkbox" class="form-label"> </label>
                        </div>
                    </td>
                    <td>
                        <select id="site_office_large_supplier" class="form-select" disabled>
                            <option value="">SELECT</option>
                            @foreach ($suppliers as $key => $supplier)
                                <option value="{{ $key }}" @if(isset($supplier) && $supplier == $minorPlant->site_office_large) selected @endif>{{ $supplier }}</option>
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>TOILET BLOCK</td>
                    <td>
                        <div class="sub text-center">
                            <input type="checkbox" id="toilet_block_checkbox" @if(isset($minorPlant->toilet_block_checkbox) && $minorPlant->toilet_block_checkbox == 1) checked @endif disabled>
                            <label for="toilet_block_checkbox" class="form-label"> </label>
                        </div>
                    </td>
                    <td>
                        <select id="toilet_block_supplier" class="form-select" disabled>
                            <option value="">SELECT</option>
                            @foreach ($suppliers as $key => $supplier)
                                <option value="{{ $key }}" @if(isset($supplier) && $supplier == $minorPlant->site_toilet_block) selected @endif>{{ $supplier }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>INTERNET</td>
                    <td>
                        <div class="sub text-center">
                            <input type="checkbox" id="internet_checkbox" @if(isset($minorPlant->internet_checkbox) && $minorPlant->internet_checkbox == 1) checked @endif disabled>
                            <label for="internet_checkbox" class="form-label"> </label>
                        </div>
                    </td>
                    <td>
                        <select id="internet_supplier" class="form-select" disabled>
                            <option value="">SELECT</option>
                            @foreach ($suppliers as $key => $supplier)
                                <option value="{{ $key }}" @if(isset($supplier) && $supplier == $minorPlant->internet) selected @endif>{{ $supplier }}</option>
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>SITE OFFICE SMALL</td>
                    <td>
                        <div class="sub text-center">
                            <input type="checkbox" id="site_office_small_checkbox" @if(isset($minorPlant->site_office_small_checkbox) && $minorPlant->site_office_small_checkbox == 1) checked @endif disabled>
                            <label for="site_office_small_checkbox" class="form-label"> </label>
                        </div>
                    </td>
                    <td>
                        <select id="site_office_small_supplier" class="form-select" disabled>
                            <option value="">SELECT</option>
                            @foreach ($suppliers as $key => $supplier)
                                <option value="{{ $key }}" @if(isset($supplier) && $supplier == $minorPlant->site_office_small) selected @endif>{{ $supplier }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>PRINTER</td>
                    <td>
                        <div class="sub text-center">
                            <input type="checkbox" id="printer_checkbox" @if(isset($minorPlant->printer_checkbox) && $minorPlant->printer_checkbox == 1) checked @endif disabled>
                            <label for="printer_checkbox" class="form-label"> </label>
                        </div>
                    </td>
                    <td>
                        <select id="printer_supplier" class="form-select" disabled>
                            <option value="">SELECT</option>
                            @foreach ($suppliers as $key => $supplier)
                                <option value="{{ $key }}" @if(isset($supplier) && $supplier == $minorPlant->printer) selected @endif>{{ $supplier }}</option>
                            @endforeach
                        </select>
                    </td>
                </tr>
            </tbody>
        </table>  
        <div class="block2-btn-labourcolumns mt-4">
            <div class="fields_col">
                <label for="">NOTES</label>
                <textarea class="form-control" readonly id="notes" rows="3" placeholder="NOTES">{{isset($minorPlant->notes) && $minorPlant->notes ? $minorPlant->notes : ''}}</textarea>
            </div>
        </div>
        <div class="fields_buttons d-flex align-items-center gap-2">
            <a class="text-uppercase savedraft_btn btn btn-primary d-flex justify-content-center align-items-center" href="{{ route('admin.diary.create',[$date,$user_id,$uid]) }}" style="width: 150px; height: 50px;"> <i class="fa fa-arrow-left text-white"></i> Back</a>
        </div>
</section>
@endsection
@section('flash')
@include('admin.flash_message.message')
@endsection

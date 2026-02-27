@extends('layouts.admin.master.master',['layout'=>'diary'])
@section('title', 'NEO Edit Daily Diary Entry')
@section('content')
<section class="content diary">
<style>
    .visitor {
        border-right: 2px solid #cfcfcf; /* You can customize the border style, color, and width as needed */
        padding: 23px; /* Optional: Add padding to Edit some space between the content and the border */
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
                <h3 class="page-title">Edit Daily Diary Entry</h3>
            </div>
            <div class="float-end">
                <!-- <a class="btn btn-primary" href="{{ route('admin.diary.create',[$date,$user_id,$uid]) }}">Back</a> -->
                <!-- <a href="javascript:history.back()" class="btn btn-primary text-uppercase"><i class="fa-solid fa-arrow-left"></i>Back</a> -->
            </div>
       </div>
    </div>
    <section class="content dailydiaryentry-labour-section-plant">
        <div class="row mb-3">
            <div class="col-md-2">
               <label class="text-uppercase text-color">Daily Diary Date</label>
               <input type="text" class="form-control" name="dairy_date" readonly value="{{ $date }}">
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
        <!-- Default box -->
        <form name="submit-diary" id="submit-diary" method="POST" action="{{ route('admin.diary.minor.plant.update',[$date,$user_id,$uid]) }}" enctype="multipart/form-data">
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
                                <input type="checkbox" name="leg_rammer_1_checkbox" id="leg_rammer_1_checkbox" value="{{$diaryMinorPlants->leg_rammer_1_checkbox}}" @if(isset($diaryMinorPlants->leg_rammer_1_checkbox) && $diaryMinorPlants->leg_rammer_1_checkbox == 1) checked @endif>
                                <label for="leg_rammer_1_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select id="leg_rammer_1_supplier" name="leg_rammer_1_supplier" class="form-select">
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option @if(isset($supplier) && $supplier == $diaryMinorPlants->leg_1_rammer_supplier) selected @endif>{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>QUICK FILL</td>
                        <td>
                            <div class="sub text-center">
                                <input type="checkbox" value="{{$diaryMinorPlants->quick_fill_checkbox}}" name="quick_fill_checkbox" id="quick_fill_checkbox" @if(isset($diaryMinorPlants->quick_fill_checkbox) && $diaryMinorPlants->quick_fill_checkbox == 1) checked @endif>
                                <label for="quick_fill_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select id="quick_fill_supplier" name="quick_fill_supplier" class="form-select">
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}" @if(isset($supplier) && $supplier == $diaryMinorPlants->quick_fill_supplier) selected @endif>{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>LEG RAMMER 2</td>
                        <td>
                            <div class="sub text-center">
                                <input type="checkbox" value="{{$diaryMinorPlants->leg_rammer_2_checkbox}}" name="leg_rammer_2_checkbox" id="leg_rammer_2_checkbox" @if(isset($diaryMinorPlants->leg_rammer_2_checkbox) && $diaryMinorPlants->leg_rammer_2_checkbox == 1) checked @endif>
                                <label for="leg_rammer_2_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select id="leg_rammer_2_supplier" name="leg_rammer_2_supplier" class="form-select">
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}" @if(isset($supplier) && $supplier == $diaryMinorPlants->leg_2_rammer_supplier) selected @endif>{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>VIBE PLATE 1</td>
                        <td>
                            <div class="sub text-center">
                                <input type="checkbox" value="{{$diaryMinorPlants->vibe_plate_1_checkbox}}" name="vibe_plate_1_checkbox" id="vibe_plate_1_checkbox" @if(isset($diaryMinorPlants->vibe_plate_1_checkbox) && $diaryMinorPlants->vibe_plate_1_checkbox == 1) checked @endif>
                                <label for="vibe_plate_1_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select id="vibe_plate_1_supplier" name="vibe_plate_1_supplier" class="form-select">
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}" @if(isset($supplier) && $supplier == $diaryMinorPlants->vibe_plate_1_supplier) selected @endif>{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>DPU</td>
                        <td>
                            <div class="sub text-center">
                                <input type="checkbox" value="{{$diaryMinorPlants->dpu_checkbox}}" name="dpu_checkbox" id="dpu_checkbox" @if(isset($diaryMinorPlants->dpu_checkbox) && $diaryMinorPlants->dpu_checkbox == 1) checked @endif>
                                <label for="dpu_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select id="dpu_supplier" name="dpu_supplier" class="form-select">
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}" @if(isset($supplier) && $supplier == $diaryMinorPlants->dpu_supplier) selected @endif>{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>VIBE PLATE 2</td>
                        <td>
                            <div class="sub text-center">
                                <input type="checkbox" value="{{$diaryMinorPlants->vibe_plate_2_checkbox}}" name="vibe_plate_2_checkbox" id="vibe_plate_2_checkbox" @if(isset($diaryMinorPlants->vibe_plate_2_checkbox) && $diaryMinorPlants->vibe_plate_2_checkbox == 1) checked @endif>
                                <label for="vibe_plate_2_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select id="vibe_plate_2_supplier" name="vibe_plate_2_supplier" class="form-select">
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}" @if(isset($supplier) && $supplier == $diaryMinorPlants->vibe_plate_2_supplier) selected @endif>{{ $supplier }}</option>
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
                                <input type="checkbox" value="{{$diaryMinorPlants->toilet_checkbox}}" name="toilet_checkbox" id="toilet_checkbox" @if(isset($diaryMinorPlants->toilet_checkbox) && $diaryMinorPlants->toilet_checkbox == 1) checked @endif>
                                <label for="toilet_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select id="toilet_supplier" name="toilet_supplier" class="form-select">
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}" @if(isset($supplier) && $supplier == $diaryMinorPlants->site_toilet) selected @endif>{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>SITE OFFICE LARGE</td>
                        <td>
                            <div class="sub text-center">
                                <input type="checkbox" value="{{$diaryMinorPlants->site_office_large_checkbox}}" name="site_office_large_checkbox" id="site_office_large_checkbox" @if(isset($diaryMinorPlants->site_office_large_checkbox) && $diaryMinorPlants->site_office_large_checkbox == 1) checked @endif>
                                <label for="site_office_large_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select id="site_office_large_supplier" name="site_office_large_supplier" class="form-select">
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}" @if(isset($supplier) && $supplier == $diaryMinorPlants->site_office_large) selected @endif>{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>TOILET BLOCK</td>
                        <td>
                            <div class="sub text-center">
                                <input type="checkbox" value="{{$diaryMinorPlants->toilet_block_checkbox}}" name="toilet_block_checkbox" id="toilet_block_checkbox" @if(isset($diaryMinorPlants->toilet_block_checkbox) && $diaryMinorPlants->toilet_block_checkbox == 1) checked @endif>
                                <label for="toilet_block_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select id="toilet_block_supplier" name="toilet_block_supplier" class="form-select">
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}" @if(isset($supplier) && $supplier == $diaryMinorPlants->site_toilet_block) selected @endif>{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>INTERNET</td>
                        <td>
                            <div class="sub text-center">
                                <input type="checkbox" value="{{$diaryMinorPlants->internet_checkbox}}" name="internet_checkbox" id="internet_checkbox" @if(isset($diaryMinorPlants->internet_checkbox) && $diaryMinorPlants->internet_checkbox == 1) checked @endif>
                                <label for="internet_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select id="internet_supplier" name="internet_supplier" class="form-select">
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}" @if(isset($supplier) && $supplier == $diaryMinorPlants->internet) selected @endif>{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>SITE OFFICE SMALL</td>
                        <td>
                            <div class="sub text-center">
                                <input type="checkbox" value="{{$diaryMinorPlants->site_office_small_checkbox}}" id="site_office_small_checkbox" @if(isset($diaryMinorPlants->site_office_small_checkbox) && $diaryMinorPlants->site_office_small_checkbox == 1) checked @endif>
                                <label for="site_office_small_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select id="site_office_small_supplier" name="site_office_small_supplier" class="form-select">
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}" @if(isset($supplier) && $supplier == $diaryMinorPlants->site_office_small) selected @endif>{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>PRINTER</td>
                        <td>
                            <div class="sub text-center">
                                <input type="checkbox" value="{{$diaryMinorPlants->printer_checkbox}}" name="printer_checkbox" id="printer_checkbox" @if(isset($diaryMinorPlants->printer_checkbox) && $diaryMinorPlants->printer_checkbox == 1) checked @endif>
                                <label for="printer_checkbox" class="form-label"> </label>
                            </div>
                        </td>
                        <td>
                            <select id="printer_supplier" name="printer_supplier" class="form-select">
                                <option value="">SELECT</option>
                                @foreach ($suppliers as $key => $supplier)
                                    <option value="{{ $key }}" @if(isset($supplier) && $supplier == $diaryMinorPlants->printer) selected @endif>{{ $supplier }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>  

            <div class="block2-btn-labourcolumns mt-4">
              <div class="fields_col">
                <label for="">NOTES</label>
                 <textarea class="form-control required" name="notes" id="notes" rows="3" placeholder="NOTES">{{$diaryMinorPlants->notes}}</textarea>
              </div>
              <div class="fields_buttons">
                <a class="btn btn-primary back-btn me-2" href="{{ route('admin.diary.create',[$date,$user_id,$uid]) }}"> <i class="fa fa-arrow-left text-white"></i> Back</a>
                 <input type="submit" name="submit" id="submit" class="text-uppercase submit-btn" value="submit all plant minor">
              </div>
            </div> 
        </form>
        <!-- /.card -->
    </section>
@endsection
@section('flash')
@include('admin.flash_message.message')
@endsection

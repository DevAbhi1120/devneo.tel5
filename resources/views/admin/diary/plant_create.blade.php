@extends('layouts.admin.master.master',['layout'=>'diary'])
@section('title', 'NEO Create Daily Diary Entry')
@section('content')
<style>
   .dropify-wrapper { height: 80px !important; }
   .error-field { border: 2px solid red !important; }
   .error-message { color: red; font-size: 12px; margin-top: 2px; }
   .error-message { color: red; font-size: 13px; }
   .error-field { border: 2px solid red; }
   .form-select { background-image: none !important; }
   .date-col-i-i { position: relative; }
   #clear_dry_plant_date {
      position:absolute; right:10px; top:2px;
      cursor:pointer; display:none; font-size:18px; color:#999;
   }
   .select2-container--default { width: 150px !important; }
</style>

<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Create Daily Diary Entry</h3>
      </div>
   </div>
</div>

<section class="content diary">
<div class="row">
   <div class="col-md-3">
      <label class="text-uppercase text-color">Daily Diary Date</label>
      <input type="text" class="form-control" readonly value="{{ date('d-m-Y',strtotime($date)) }}">
   </div>
   <div class="col-md-3">
      <label class="text-uppercase text-color">Day</label>
      <input type="text" class="form-control" readonly value="{{ $day }}">
   </div>
   <div class="col-md-3">
      <label class="text-uppercase text-color">Prepared By</label>
      <input type="text" class="form-control" readonly value="{{ $user->name }}">
   </div>
</div>

@if($count == 0)
<div class="row">
<section class="dailydiaryentry-labour-section-plant mt-4">
<div class="title-labour-entry-page" style="padding:15px 30px;border-radius:10px">
   <h2 class="text-uppercase text-center">DRY PLANT</h2>
</div>

<form action="{{ route('admin.diary.plant.store',[$date,$user_id,$uid]) }}"
      method="post"
      id="plant_diary_add"
      enctype="multipart/form-data">
@csrf

<div class="tableform-maincontainer">
<div class="tableform_block mt-2 table-responsive">

<table class="table" id="labour_plant_table">
<thead class="table-light text-uppercase text-color">
<tr>
   <th>Scan QR</th>
   <th>Supplier</th>
   <th>Asset Id</th>
   <th>Description</th>
   <th>Qty</th>
   <th>Code</th>
   <th>Qty Per Code</th>
   <th></th>
   <th>Plant Prestart</th>
   <th></th>
</tr>
</thead>

<tbody>

{{-- PREFILLED FROM PROJECT PLANTS --}}
@if(isset($projectPlants) && $projectPlants->count())
@foreach($projectPlants as $index => $plant)

<tr class="main-row" data-row-id="{{ $index + 1 }}">
   <td><i class="fa fa-qrcode"></i></td>

   <td>
      <select name="plant[supplier][{{ $index }}]" class="form-select select2" required>
         <option value="">SELECT</option>
         @foreach($suppliers as $supplier)
            <option value="{{ $supplier['id'] }}"
               {{ $plant->belong_to == $supplier['id'] ? 'selected' : '' }}>
               {{ $supplier['name'] }}
            </option>
         @endforeach
      </select>
   </td>

   <td>
      <select name="plant[asset][]" class="form-select asset-select select2" required>
         <option value="">SELECT</option>
         @foreach($assets as $asset)
            <option value="{{ $asset['id'] }}"
               data-description="{{ $asset['asset_name'] ?? '' }}"
               {{ $plant->plant_id == $asset['id'] ? 'selected' : '' }}>
               {{ $asset['asset_code'] }}
            </option>
         @endforeach
      </select>
   </td>

   <td>
      <input type="text"
             name="plant[description][]"
             class="form-control description-input"
             readonly
             value="{{ $plant->plant_name }}">
   </td>

   <td>
      <select name="plant[type][]" class="form-control" required>
         <option value="-1">Select Qty</option>
         <option value="0">0</option>
         <option value="0.25">0.25</option>
         <option value="0.50">0.50</option>
         <option value="0.75">0.75</option>
         <option value="1.00">1.00</option>
      </select>
   </td>

   <td>
      <select name="plant[code][{{ $index }}][]" class="form-select select2" required>
         <option value="">SELECT</option>
         @foreach($labourLeaveCode as $LCode)
            <option value="{{ $LCode['id'] }}">{{ $LCode['code'] }}</option>
         @endforeach
      </select>
   </td>

   <td>
      <select name="plant[qty][{{ $index }}][]" class="form-control" required>
         <option value="-1">Select Qty Per Code</option>
         <option value="0">0</option>
         <option value="0.25">0.25</option>
         <option value="0.50">0.50</option>
         <option value="0.75">0.75</option>
         <option value="1.00">1.00</option>
      </select>
   </td>

   <td style="cursor: pointer;">
      <i class="fa-solid fa-circle-plus add_more_plant_code"
         style="color:green;font-size:20px"></i>
   </td>

   <td>
      <input type="file"
             name="plant[prestart][]"
             accept="application/msword, application/vnd.ms-excel,
                     application/vnd.ms-powerpoint,text/plain,
                     application/pdf, image/*"
             class="form-control"
             required>
   </td>

   {{-- Show delete button for all rows except the first --}}
   @if($index !== 0)
   <td>
      <i class="fa fa-trash-alt delete-plant-row" style="color:red; font-size:18px; cursor:pointer;"></i>
   </td>
   @else
   <td></td>
   @endif
</tr>

@endforeach
@else
{{-- ORIGINAL EMPTY ROW --}}
<tr class="main-row" data-row-id="1">
   <td><i class="fa fa-qrcode"></i> OR ENTER</td>
   <td>
      <select name="plant[supplier][0]" class="form-select select2" required>
         <option value="">SELECT</option>
         @foreach($suppliers as $supplier)
            <option value="{{ $supplier['id'] }}">{{ $supplier['name'] }}</option>
         @endforeach
      </select>
   </td>
   <td>
      <select name="plant[asset][]" class="form-select asset-select select2" required>
         <option value="">SELECT</option>
         @foreach($assets as $asset)
            <option value="{{ $asset['id'] }}" data-description="{{ $asset['asset_name'] ?? '' }}">
               {{ $asset['asset_code'] }}
            </option>
         @endforeach
      </select>
   </td>
   <td>
      <input type="text" name="plant[description][]" class="form-control description-input" readonly>
   </td>
   <td>
      <select name="plant[type][]" class="form-control" required>
         <option value="-1">Select Qty</option>
         <option value="1">1</option>
      </select>
   </td>
   <td>
      <select name="plant[code][0][]" class="form-select select2" required>
         <option value="">SELECT</option>
         @foreach($labourLeaveCode as $LCode)
            <option value="{{ $LCode['id'] }}">{{ $LCode['code'] }}</option>
         @endforeach
      </select>
   </td>
   <td>
      <select name="plant[qty][0][]" class="form-control" required>
         <option value="-1">Select Qty</option>
         <option value="1">1</option>
      </select>
   </td>
   <td><i class="fa-solid fa-circle-plus add_more_plant_code" style="color:green"></i></td>
   <td><input type="file" name="plant[prestart][]" class="form-control" required></td>
   <td></td>{{-- No delete on first row --}}
</tr>
@endif

</tbody>
</table>
</div>

<a href="javascript:void(0)" class="dry_plant_add_row">
   <i class="fa-solid fa-circle-plus add-row-t clone-row" style="color:green;"></i>
</a>
</div>

<div class="block2-btn-labourcolumns mt-4">
   <div class="fields_col">
      <label>NOTES</label>
      <textarea class="form-control" name="notes" rows="3"></textarea>
   </div>
   <div class="fields_buttons">
      <input type="submit" name="save_draft" class="savedraft_btn" value="Save Draft">
      <input type="submit" name="submit" class="submit-btn" value="submit all neo labour">
   </div>
</div>

</form>
</section>
</div>
@endif

<script>
let labourLeaveCode = @json($labourLeaveCode);
let assets = @json($assets);
let suppliers = @json($suppliers);

$(document).ready(function () {

   /**
    * DELETE MAIN ROW
    * Matches the same behaviour as the edit page:
    * – Only rows that are NOT the very first main-row can be deleted.
    * – Uses event delegation so it also works on dynamically cloned rows.
    */
   $(document).on('click', '.delete-plant-row', function () {
      var $mainRow = $(this).closest('tr.main-row');

      // Safety check: never delete the first main row
      if ($('#labour_plant_table tbody tr.main-row').index($mainRow) === 0) {
         return;
      }

      // Also remove any "add more code" sub-rows that belong to this main row
      // (sub-rows sit immediately after the main-row until the next main-row)
      var $next = $mainRow.next();
      while ($next.length && !$next.hasClass('main-row')) {
         var $toRemove = $next;
         $next = $next.next();
         $toRemove.remove();
      }

      $mainRow.remove();
   });

   /**
    * ADD NEW MAIN ROW  (dry_plant_add_row)
    * Clone the first main-row, clear its values, append a delete button,
    * and re-initialise select2 on the new row.
    * No existing logic is changed — only the delete <td> is injected.
    */
   $(document).on('click', '.dry_plant_add_row', function () {
      var $tbody       = $('#labour_plant_table tbody');
      var $firstRow    = $tbody.find('tr.main-row').first();
      var $newRow      = $firstRow.clone(false);           // shallow clone
      var newIndex     = $tbody.find('tr.main-row').length; // 0-based next index

      // ---------- reset field values ----------
      $newRow.find('select').each(function () {
         $(this).val('');
      });
      $newRow.find('input[type="text"], input[type="file"]').val('');
      $newRow.find('.description-input').val('');

      // ---------- update name indexes ----------
      $newRow.find('[name]').each(function () {
         var name = $(this).attr('name');
         // replace [supplier][N] and [code][N] and [qty][N] index patterns
         name = name.replace(/\[supplier\]\[\d+\]/, '[supplier][' + newIndex + ']');
         name = name.replace(/\[code\]\[\d+\]/, '[code][' + newIndex + ']');
         name = name.replace(/\[qty\]\[\d+\]/, '[qty][' + newIndex + ']');
         $(this).attr('name', name);
      });

      // ---------- inject delete button into the last <td> ----------
      var $lastTd = $newRow.find('td').last();
      $lastTd.html('<i class="fa fa-trash-alt delete-plant-row" style="color:red; font-size:18px; cursor:pointer;"></i>');

      $tbody.append($newRow);

      // re-initialise select2 on newly added selects
      $newRow.find('.select2').select2();
   });

});
</script>

</section>
@endsection

@section('flash')
@include('admin.flash_message.message')
@endsection
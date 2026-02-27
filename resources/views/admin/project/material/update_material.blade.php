@extends('layouts.admin.master.master',['layout'=>'project'])

@section('title', 'NEO - Edit Material')

@section('content')

<div class="content-header create material">

   <div class="d-block">

      <div class="float-start pb-2">

         <h3 class="page-title">ADD NEW MATERIALS</h3>

         <div class="d-inline-block align-items-center">

            <nav>

               <ol class="breadcrumb">

                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Add Material</li>

               </ol>

            </nav>

         </div>

      </div>
        <div class="float-end">
            <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
        </div>

   </div>

</div>

<section class="content">

   <div class="row">

      <div class="col-12">

         <div class="box">

            <!-- /.box-header -->
            <form class="material-form" id="material-add" name="material-add"  method="post" action="{{ route('admin.project.material.update',[$projectMaterial->id]) }}" enctype="multipart/form-data" autocomplete="off" >

                @csrf

                <div class="modal-body">

                    <div class="row">
                        <input type="hidden" name="pid" value="{{$pid}}" />
                        <input type="hidden" name="add_material_data" value="add-material-data" />
                        <div class="col-12">

                            <div class="row">

                                <div class="col-md-3">

                                    <div class="form-group">

                                    <label class="category">CATEGORY <span class="danger">*</span></label>

                                    <select name="material_category" id="categorySelect" class="form-select select2">

                                        <option value="">SELECT CATEGORY</option>

                                        @if($product_categories)

                                            @foreach ($product_categories as $category)

                                                <option value="{{ $category['id'] }}" @if($projectMaterial->category_id == $category->id) selected @endif>{{ $category['name'] }}</option>

                                            @endforeach

                                        @endif

                                    </select>

                                    @if ($errors->has('material_category'))

                                    <span class="text-danger error">{{ $errors->first('material_category') }}</span>

                                    @endif

                                    </div>

                                </div>

                                <div class="col-md-3">

                                    <div class="form-group">

                                    <label class="material_item">PRODUCT <span class="danger">*</span></label>
                                    <select name="material_item" class="form-select select2" id="productSelect" required>
                                        <option value="">SELECT</option>
                                        @if($dairyProduct)

                                            @foreach ($dairyProduct as $diaPro)

                                                <option value="{{ $diaPro['id'] }}" @if($projectMaterial->item == $diaPro->id) selected @endif>{{ $diaPro['name'] }}</option>

                                            @endforeach

                                        @endif
                                    </select>
                                    

                                    @if ($errors->has('material_item'))

                                    <span class="text-danger error">{{ $errors->first('material_item') }}</span>

                                    @endif

                                    </div>

                                    <input type="text" name="product_name" id="product_name" class="form-control" placeholder="Type product name" style="display:none">

                                </div>
                                

                                <div class="col-md-3">

                                    <div class="form-group">

                                    <label class="material_supplier">SUPPLIER <span class="danger">*</span></label>

                                    <select name="material_supplier" id="material_supplier" class="form-select select2">

                                        <option value="">SELECT SUPPLIER</option>

                                        @if($suppliers)

                                            @foreach ($suppliers as $supplier)

                                                <option value="{{ $supplier['id'] }}" @if($projectMaterial->supplier == $supplier['id']) selected @endif>{{ $supplier['name'] }}</option>

                                            @endforeach

                                        @endif

                                    </select>

                                    @if ($errors->has('material_supplier'))

                                    <span class="text-danger error">{{ $errors->first('material_supplier') }}</span>

                                    @endif

                                    </div>

                                </div>

                                <div class="col-md-3">

                                    <div class="form-group">

                                    <label class="material_unit">UNIT <span class="danger">*</span></label>

                                    <select name="material_unit" id="material_unit" class="form-select select2">

                                        <option value="">Select UNIT</option>

                                        @if($material_units)

                                            @foreach ($material_units as $unit)

                                                <option value="{{ $unit->id }}" @if($projectMaterial->unit == $unit->id) selected @endif>{{ $unit->name }}</option>

                                            @endforeach

                                        @endif

                                    </select>

                                    @if ($errors->has('material_unit'))

                                    <span class="text-danger error">{{ $errors->first('material_unit') }}</span>

                                    @endif

                                    </div>

                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-4">

                                    <div class="form-group">

                                    <label class="material_rate">RATE <span class="danger">*</span></label>

                                    <input type="text" class="form-control" name="material_rate" id="material_rate" value="{{$projectMaterial->rate}}" placeholder="TYPE..." autocomplete="no" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />

                                    @if ($errors->has('material_rate'))

                                    <span class="text-danger error">{{ $errors->first('material_rate') }}</span>

                                    @endif

                                    </div>

                                </div>

                                <div class="col-md-6 d-flex">

                                    <div class="form-group mt-17">

                                        <label class="material_docket">DOCKETS TO BE PROVIDED BY SUPPLIER? <span class="danger">*</span></label>
                                        <div class="docket_yes">
                                            <input type="checkbox" id="docket_yes" name="is_docket_required" value="1" <?php echo ($projectMaterial->is_docket_required == 1) ? 'checked' : ''; ?> />
                                            <label for="docket_yes" class="form-label">Yes</label>
                                        </div>

                                        <div class="docket_no">

                                            <input type="checkbox" id="docket_no" name="is_docket_required" value="0" <?php echo ($projectMaterial->is_docket_required == 0) ? 'checked' : ''; ?> />

                                            <label for="docket_no" class="form-label">No</label>

                                        </div>

                                        <label id="is_docket_required-error" class="error" for="is_docket_required"></label>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal-footer d-flex">

                    <button type="submit" class="btn btn-primary save-material">Submit</button>

                </div>

            </form>
         </div>

         <!-- /.box -->

      </div>

   </div>

   <!-- /.row -->

</section>

 <script>
    var getProductUrl="{{ route('get-admin-products-withCategory') }}";
</script>

@endsection
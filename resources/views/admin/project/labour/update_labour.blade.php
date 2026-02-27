@extends('layouts.admin.master.master',['layout'=>'project'])

@section('title', 'NEO - Edit Labour')

@section('content')


<div class="content-header create labour">
    <div class="d-flex align-items-center">
        <div class="me-auto">
            <h3 class="page-title">Edit Labour</h3>
            
        </div>
        <div class="mt-3 mt-md-0">
            <button type="button" class="btn btn-primary" onclick="window.history.back();">
                <i class="fa fa-arrow-left text-white"></i> Back
            </button>
        </div>
    </div>
</div>


<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="box p-3">
                <form class="labour-form" id="labour-add1" name="labour-add" method="post" 
                      action="{{ route('admin.project.labour.update', [$projectLabour->id]) }}" 
                      enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <input type="hidden" name="pid" value="{{ $pid }}" />
                            <input type="hidden" name="add_labour_data" value="add-labour-data" />

                            <div class="col-12">
                                <div class="row g-3">
                                    {{-- Name --}}
                                    <div class="col-lg-4 col-md-6 col-12">
                                        <div class="form-group">
                                            <label class="name">NAME <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control findLabour" 
                                                   data-route="{{ route('admin.project.labour.autocomplete') }}" 
                                                   name="name" id="name" placeholder="TYPE..." 
                                                   value="{{ $projectLabour->name }}" autocomplete="off" />
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Region --}}
                                    <div class="col-lg-4 col-md-6 col-12">
                                        <div class="form-group">
                                            <label class="region">REGION <span class="text-danger">*</span></label>
                                            <select name="region" id="region" class="form-select select2">
                                                <option value="">Select Region</option>
                                                @foreach ($project_regions as $region)
                                                    <option value="{{ $region['id'] }}" 
                                                        {{ $projectLabour->region_id == $region->id ? 'selected' : '' }}>
                                                        {{ $region['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input type="text" name="region_name" id="edit_region_name" 
                                                   class="form-control mt-2" placeholder="Type region name" style="display:none">
                                            @error('region')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Employment Type --}}
                                    <div class="col-lg-4 col-md-6 col-12">
                                        <div class="form-group">
                                            <label class="employment_type">EMPLOYMENT TYPE <span class="text-danger">*</span></label>
                                            <select name="employment_type" id="employment_type" class="form-select select2">
                                                <option value="">Select Type</option>
                                                @foreach($employment_types as $type)
                                                    <option value="{{ $type->id }}" 
                                                        {{ $projectLabour->employment_type == $type->id ? 'selected' : '' }}>
                                                        {{ $type->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('employment_type')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Title --}}
                                    <div class="col-lg-4 col-md-6 col-12">
                                        <div class="form-group">
                                            <label class="employer_position">TITLE <span class="text-danger">*</span></label>
                                            <select name="employer_position" id="employer_position" 
                                                    class="form-select select2" readonly>
                                                <option value="">Select Title</option>
                                                @foreach($labour_positions as $position)
                                                    <option value="{{ $position->id }}" 
                                                        {{ $projectLabour->labour_type == $position->id ? 'selected' : '' }}>
                                                        {{ $position->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('employer_position')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Employer --}}
                                    <div class="col-lg-4 col-md-6 col-12">
                                        <div class="form-group">
                                            <label class="employer_supplier">EMPLOYER <span class="text-danger">*</span></label>
                                            <select name="employer_supplier" id="employer_supplier" class="form-select select2">
                                                <option value="">Select Employer</option>
                                                @foreach ($suppliers as $supplier)
                                                    <option value="{{ $supplier['id'] }}" 
                                                        {{ $projectLabour->employer_supplier == $supplier['id'] ? 'selected' : '' }}>
                                                        {{ $supplier['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('employer_supplier')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Rate --}}
                                    <div class="col-lg-4 col-md-6 col-12">
                                        <div class="form-group">
                                            <label class="employer_rate">RATE <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="employer_rate" id="employer_rate" 
                                                   value="{{ $projectLabour->rate }}" autocomplete="off" readonly />
                                            @error('employer_rate')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="modal-footer d-flex justify-content-center justify-content-md-end mt-3">
                        <button type="submit" class="btn btn-primary w-100 w-md-auto">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

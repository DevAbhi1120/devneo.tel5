@extends('layouts.hseq.master.master', ['layout' => 'project'])

@section('title', 'NEO - Material Listing')

@section('content')
<div class="content-header create project">
    <div class="d-block">
        <div class="float-start pb-2">
            <h3 class="page-title">Material Listing</h3>
            <div class="d-inline-block align-items-center">
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('hseq.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                        <li class="breadcrumb-item" aria-current="page"><a href="{{ route('hseq.project.index') }}"><i class="fa fa-file-text"></i> Project List </a></li>
                        <li class="breadcrumb-item active" aria-current="page">Material Listing</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<section>

   <div class="row">

      <div class="col-md-12">

         <h4>MATERIALS</h4>

         {{-- <div class="action-button text-end">

            <a href="{{route('hseq.project.material.create')}}" class="btn btn-primary action-form add-project-material" data-modal="add-project-material-modal"><i class="fa fa-plus"></i> Add New</a>

         </div> --}}

         <table class="table table-striped table-bordered" id="project_materials" data-count="0" data-action="{{ route('hseq.project.material.list') }}" data-attr="edit_material_data">
            <input type="hidden" name="view_type" value="listing_page">
            <thead class="bg-success">

               <tr>

                  <th>PRODUCT</th>

                  <th>CATEGORY</th>

                  <th>SUPPLIER</th>

                  <th>UNIT</th>

                  <th>RATE</th>

                  <th>DOCKETS TO BE PROVIDED BY SUPPLIER?</th>

                  <th>Action</th>

               </tr>

            </thead>

            <tbody></tbody>

         </table>

         

      </div>

   </div>

</section>
@endsection

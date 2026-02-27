@extends('layouts.hseq.master.master', ['layout' => 'project'])

@section('title', 'NEO - Labour Listing')

@section('content')
<div class="content-header create project">
    <div class="d-block">
        <div class="float-start pb-2">
            <h3 class="page-title">Labour Listing</h3>
            <div class="d-inline-block align-items-center">
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('hseq.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                        <li class="breadcrumb-item" aria-current="page"><a href="{{ route('hseq.project.index') }}"><i class="fa fa-file-text"></i> Project List </a></li>
                        <li class="breadcrumb-item active" aria-current="page">Labour Listing</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<section>

    <div class="row">

        <div class="col-md-12">

            <h4>LABOUR</h4>

            {{-- <div class="action-button text-end">

                <a href="javascript:void(0)" class="btn btn-primary action-form add-project-labour" data-modal="add-project-labour-modal"><i class="fa fa-plus"></i> Add New</a>

             </div> --}}

            <table class="table table-striped table-bordered" id="project_labour" data-count="0" data-action="{{ route('hseq.project.labour.list') }}">
                
                <thead class="bg-success">

                    <tr>

                        <th>NAME</th>

                        <th>EMPLOYMENT TYPE</th>

                        <th>TITLE</th>

                        <th>EMPLOYER</th>

                        <th>RATE</th>

                        <th>Region</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody></tbody>

            </table>

            

        </div>

    </div>

</section>
@endsection

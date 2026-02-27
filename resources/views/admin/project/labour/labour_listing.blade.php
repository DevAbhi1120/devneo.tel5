@extends('layouts.admin.master.master', ['layout' => 'project'])

@section('title', 'NEO - Labour Listing')

@section('content')
<style>
    #project_labour thead tr th{
        text-wrap: nowrap;
    }
</style>
<div class="content-header create project">
    <div class="d-flex justify-content-between align-items-start flex-wrap">
        <div>
            <h3 class="page-title">Labour Listing</h3>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">
                            <i class="mdi mdi-home-outline"></i>
                        </a>
                    </li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a href="{{ route('admin.project.index') }}">
                            <i class="fa fa-file-text"></i> Project List
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Labour Listing</li>
                </ol>
            </nav>
        </div>

        <div class="mt-2 mt-md-0">
            <a class="btn btn-primary" href="{{ route('admin.project.labour.export') }}" alt="Checklist Export">
                <i class="fa fa-file-excel"></i> Export Data
            </a>
        </div>
    </div>
</div>

<section>
    <div class="row">
        <div class="col-md-12">
            <!--<div class="row mt-3">-->
            <!--    <div class="col-md-12 d-flex justify-content-end">-->
            <!--        <div class="col-md-2">-->
            <!--            <input type="text" class="form-control" id="labour_search" placeholder="Search">-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</div>-->
            <table class="table table-striped table-bordered" id="project_labour" data-count="0" data-action="{{ route('admin.project.labour.list') }}">
                <thead>
                    <tr>
                        <th>NAME</th>
                        <th>EMPLOYMENT TYPE</th>
                        <th>POSITION</th>
                        <th>EMPLOYER</th>
                        <th>Project Name</th>
                        <th>Region</th>
                        <th>RATE</th>
                        <th>Add to Diary</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</section>
@endsection

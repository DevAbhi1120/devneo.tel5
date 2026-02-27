@extends('layouts.contract.master.master',['layout'=>'subcontractor'])

@section('title', 'NEO - Manage Sub Contractor')

@section('content')

<div class="content-header view subcontractor">

  <div class="d-flex align-items-center">

    <div class="me-auto">

      <h3 class="page-title">Subcontractor Register</h3>

    </div>

    <div class="float-end">

      <a href="{{ route('subcontractor.contract.create') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i> Add Subcontractor </a>
      <a class="btn btn-primary" href="{{ route('subcontractor.contract.export') }}" alt="Checklist Export">
        <i class="fa fa-file-excel"></i> Export Data
      </a>
    </div>

  </div>

</div>

<section class="content subcontractor list">

  <div class="row">

    <div class="col-12">

      <div class="box">

        <div class="box-body">

          <div class="table-responsive mt-3">

            <table id="subcontractor_list_table" class="table table-striped table-bordered display">

              <thead>

                <tr>

                  <th>S.No.</th>

                  <th>Business Name</th>

                  <th>Representative Name</th>

                  <th>Subcontractor Asset Id</th>

                  <th>Type Of Work</th>

                  <th>Dockets Required</th>

                  <th>Action</th>

                </tr>

              </thead>

              <tbody>

               @if($subcontractors->count() > 0)

                 @foreach ($subcontractors as $subcontractor)

                     <tr>

                        <td>{{ $loop->iteration }}</td>

                        @if(isset($subcontractor->business_name) && $subcontractor->business_name == 57)
                          <td>{{ Str::title($subcontractor->business_name_other ?? '')}}</td>
                        @else
                          <td>{{ Str::title($subcontractor->sub_business_name->name ?? '')}}</td>
                        @endif

                        <td>{{ $subcontractor->rep_name }}</td>

                        <td>{{ Str::title($subcontractor->subcontractor_asset_id) }}</td>

                        <td>{{ $subcontractor->sub_work_type->name ?? '' }}</td>

                        {{-- <td>{{ $subcontractor->is_docket }}</td> --}}

                        <td>

                          @if($subcontractor->is_docket == 1)

                              Yes

                          @elseif($subcontractor->is_docket == 0)

                              No

                          @else

                              Invalid Value

                          @endif

                      </td>

                      

                        

                        <td class="action">

                            <a href="{{ route('subcontractor.contract.edit',[$subcontractor->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Edit SubContractor" ><i class="fa fa-pencil"></i></a>

                            <a href="{{ route('subcontractor.contract.view',[$subcontractor->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="View SubContractor"><i class="fa fa-eye"></i></a>

                        </td>

                       

                     </tr>

                 @endforeach

                 @else

                 <tr> <td colspan="9" class="text-center">No SubContractor Found!</td></tr>

               @endif

             

            </table>



            @if($subcontractors->count() > 0)

              {!! $subcontractors->withQueryString()->links('pagination::bootstrap-5') !!}

            @endif

          </div>

        </div>

      </div>

    </div>



    <!-- /.col -->

  </div>

  <!-- /.row -->

</section>

<!-- /.content -->

@endsection



@section('flash')

  @include('contract.flash_message.message')

@endsection
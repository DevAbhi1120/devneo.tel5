@extends('layouts.account_admin.master.master',['layout'=>'receipt'])
@section('title', 'NEO - Invoice Summary')
@section('content')
<!-- Main content -->
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Recepits</h3>
    </div>
  </div>
</div>
<section class="content project list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <div class="row">
               {{-- @include('admin.project.my_project_register_inner_calculation',['nav'=>'invoice','id'=>$project->id]) --}}
               @include('account_admin.cash_flow.my_project_register_nav',['nav'=>'recipits'])
            </div>
            <div class="row">
               <table class="table table-striped table-bordered" id="reciept_summary_list" data-count="" data-action="">
                    <thead>
                        <tr>
                              <th>S.No</th>
                              <th>Date</th>
                              <th>Recipet Type</th>
                              <th>Submitted By</th>
                              <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($receipts->count() > 0)
                        @foreach ($receipts as $receipt)
                            <tr>
                               <td>{{ $loop->iteration }}</td>
                               <td>{{ \Carbon\Carbon::parse($receipt->receipt_date)->format('d-m-Y') }}</td>
                               <td>{{ getReceptType($receipt->recept_type) }}</td>
                               <td>{{ getUserName($receipt->user_id) }}</td>

                               <td>
                                @if($receipt->status == 2)
                                    <span class="approved">APPROVED</span>
                                @elseif ($receipt->status == 1)
                                    <span class="to_approved">TO BE APPROVED</span>
                                @else
                                    <span class="rejected">REJECTED</span>
                                @endif
                               </td>

                            </tr>
                            @endforeach
                            @endif
                    </tbody>
                </table>
                {{-- @if($receipts->count() > 0)
              {!! $receipts->withQueryString()->links('pagination::bootstrap-5') !!}
            @endif --}}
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
  @include('account_admin.flash_message.message')
@endsection

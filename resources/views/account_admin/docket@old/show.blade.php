@extends('layouts.account_admin.master.master',['layout'=>'docket'])

@section('title', 'NEO - View Sub Docket')

@section('content')

<div class="content-header view docket">

   <div class="d-block">

      <div class="float-start pb-2">

         <h3 class="page-title">View Docket</h3>

         <div class="d-inline-block align-items-center">

            <nav>

               <ol class="breadcrumb">

                  <li class="breadcrumb-item"><a href="{{ route('account.admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>

                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('account.admin.docket.index') }}"><i

                     class="fa fa-file-text"></i> Docket List </a></li>

                  <li class="breadcrumb-item active" aria-current="page"></i> View Docket</li>

               </ol>

            </nav>

         </div>

      </div>

   </div>

</div>

<section class="content view">

   @php  

      $job_codes =  getJobNumbers();

      $foundItem =  collect($job_codes)->firstWhere('value', $docket->job_code);

      $code      =  $foundItem->label ?? '';

   @endphp

   <div class="row">

      <div class="col-12">

         <div class="box">

            <!-- /.box-header -->

            <div class="row">

               <div class="box-body">

                  <div class="row">

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="docket_date">Docket Date</label>

                           <p class="info">{{  \Carbon\Carbon::parse($docket->docket_date)->format('d-m-Y')  }}</p>

                        </div>

                     </div>

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="supplier">Supplier</label>

                           <p class="info">{{ $docket->supplier_name->name ?? ''}}</p>

                        </div>

                     </div>

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="job_code">Job Code</label>

                           <p class="info">{{ $code }}</p>

                        </div>

                     </div>

                  </div>

                  <div class="row">

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="sub_contractor">Sub Contractor</label>

                           <p class="info">{{ SubContractorBusinessName($docket->sub_contractor) }}</p>

                        </div>

                     </div>

                     
                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="notes">Notes</label>

                           <p class="info">{{ $docket->notes }}</p>

                        </div>

                     </div>

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="is_invoice">Is Invoice</label>

                           <p class="info">{{ ($docket->is_invoice == 1 ? 'Yes' : 'No') }}</p>

                        </div>

                     </div>


                      @php
                             $fileName = 'docket_file/'.$docket->docket_number.'/'.$docket->docket_file;
                             $document_url = env('APP_URL') . '/storage/app/public/' . $fileName;
                          @endphp
                          @if($docket->docket_file !="")
                           <img src="{{$document_url}}" style="height: 100px; width: 100px;">
                          @endif

                  </div>

                  

                  

               </div>

            </div>

         </div>

         <!-- /.box -->

      </div>

   </div>

   <!-- /.row -->

</section>

@endsection
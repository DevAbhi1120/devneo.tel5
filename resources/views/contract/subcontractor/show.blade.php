@extends('layouts.contract.master.master',['layout'=>'subcontractor'])

@section('title', 'NEO - View Sub Contractor')

@section('content')

<div class="content-header view subcontractor">

   <div class="d-block">

      <div class="float-start pb-2">

         <h3 class="page-title">View Subcontractor</h3>

         <div class="d-inline-block align-items-center">

            <nav>

               <ol class="breadcrumb">

                  <li class="breadcrumb-item"><a href="{{ route('contract.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>

                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('contract.subcontractor.index') }}"><i

                     class="fa fa-file-text"></i> Subcontractor List </a></li>

                  <li class="breadcrumb-item active" aria-current="page"></i> View Subcontractor</li>

               </ol>

            </nav>

         </div>

      </div>

   </div>

</div>

<section class="content view">

   <div class="row">

      <div class="col-12">

         <div class="box">

            <!-- /.box-header -->

            <div class="row">

               <div class="box-body">

                  <div class="row">

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="business_name">Business Name</label>

                           <p>{{ ($subcontractor->sub_business_name->name ?? '') }}</p>

                        </div>

                     </div>

                     @if(!empty($subcontractor->business_name_other))

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="business_name_other">Business Name Other</label>

                           <p>{{ $subcontractor->business_name_other }}</p>

                        </div>

                     </div>

                     @endif

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="rep_name">Representative Name </label>

                           <p>{{ $subcontractor->rep_name }}</p>

                        </div>

                     </div>

                  </div>

                  <div class="row">

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="subcontractor_asset_id">Subcontractor Asset Id</label>

                           <p>{{ $subcontractor->subcontractor_asset_id }}</p>

                        </div>

                     </div>

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="type_works">Type Of Work</label>

                           <p>{{ $subcontractor->sub_work_type->name ?? '' }}</p>

                        </div>

                     </div>

                     @if(!@empty($subcontractor->type_of_work_other))

                        <div class="col-lg-4">

                           <div class="from-groub">

                              <label for="type_of_work_other">Type Of Work Other</label>

                              <p>{{ $subcontractor->type_of_work_other }}</p>

                           </div>

                        </div>

                     @endif

                  </div>

                  <div class="row">

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="is_docket">Is Docket</label>

                           <p>{{ ($subcontractor->is_docket == 1 ? 'Yes' : 'No') }}</p>

                        </div>

                     </div>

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
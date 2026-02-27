@extends('layouts.construction_manager.master.master',['layout'=>'client'])
@section('title', 'NEO - View Client')
@section('content')
<div class="content-header view client">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">View Client</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('construction.manager.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('construction.manager.client.index') }}"><i
                     class="fa fa-file-text"></i> Client List </a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> View Client</li>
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
                           <label for="client_name">Client Name</label>
                           <p>{{ $client->client_name }}</p>
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="from-groub">
                           <label for="client_abn">Client ABN</label>
                           <p>{{ $client->client_abn }}</p>
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="from-groub">
                           <label for="client_phone">Client Phone</label>
                           <p>{{ $client->client_phone }}</p>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-4">
                        <div class="from-groub">
                           <label for="client_representative">Client Representative</label>
                           <p>{{ $client->client_representative }}</p>
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="from-groub">
                           <label for="client_rep_email">Client Rep Email</label>
                           <p>{{ $client->client_rep_email }}</p>
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="from-groub">
                           <label for="client_account_email">Client Account Email</label>
                           <p>{{ $client->client_account_email }}</p>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-4">
                        <div class="from-groub">
                           <label for="client_terms">Client Terms</label>
                           <p>{{ $client->client_terms }}</p>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="from-groub">
                           <label for="client_address">Client Address</label>
                           <p>{{ $client->client_address }}</p>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="from-groub">
                           <label for="internal_note">Client Note</label>
                           <p>{{ strip_tags($client->internal_note ?? '') }}</p>
                        </div>
                     </div>
                  </div>
                  <div class="row client_logo">
                     <div class="col-lg-6">
                        <div class="from-groub">
                           <label for="client_logo">Client Logo</label>
                           <div class="box box-widget widget-user">
                              <div class="widget-user-image">
                                 <img  src="{{ App\Http\Traits\ClientTrait::getLogoUrl($client->client_logo) }}" alt="Client Logo">
                              </div>
                           </div>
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
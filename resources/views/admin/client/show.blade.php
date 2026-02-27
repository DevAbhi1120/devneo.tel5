@extends('layouts.admin.master.master',['layout'=>'client'])

@section('title', 'NEO - View Client')

@section('content')

<div class="content-header view client">

   <div class="d-block">

      <div class="float-start pb-2">

         <h3 class="page-title">View Client</h3>

         <div class="d-inline-block align-items-center">

            <nav>

               <ol class="breadcrumb">

                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>

                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.client.index') }}"><i

                     class="fa fa-file-text"></i> Client List </a></li>

                  <li class="breadcrumb-item active" aria-current="page"></i> View Client</li>

               </ol>

            </nav>

         </div>

      </div>
      <div class="float-end">
			<a class="btn btn-primary" href="{{ route('admin.client.index') }}"> <i class="fa fa-arrow-left text-white"></i> Back</a>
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

                           <label for="client_name" style="text-transform: uppercase">Client Name</label>

                           <p>{{ $client->client_name }}</p>

                        </div>

                     </div>

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="client_abn" style="text-transform: uppercase">ABN</label>

                           <p>{{ $client->client_abn }}</p>

                        </div>

                     </div>

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="client_phone" style="text-transform: uppercase">Phone</label>

                           <p>{{ $client->client_phone }}</p>

                        </div>

                     </div>

                  </div>

                  <div class="row">

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="client_representative" style="text-transform: uppercase">Rep. Name</label>

                           <p>{{ $client->client_representative }}</p>

                        </div>

                     </div>

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="client_rep_email" style="text-transform: uppercase">Rep. Email</label>

                           <p>{{ $client->client_rep_email }}</p>

                        </div>

                     </div>
                     
                     @if(isset($client) && isset($client->client_logo) && $client->client_logo)

                     <div class="col-lg-4">

                        <div class="from-groub">

                           <label for="client_logo" style="text-transform: uppercase">Logo</label>

                           <div class="box box-widget widget-user">

                              <div class="widget-user-image">

                                 <img  src="{{ App\Http\Traits\ClientTrait::getLogoUrl($client->client_logo) }}" alt="Client Logo">

                              </div>

                           </div>

                        </div>

                     </div>
                  @endif
                  </div>

                  <div class="row">

                     <div class="col-lg-6">

                        <div class="from-groub">

                           <label for="client_address" style="text-transform: uppercase">Client Address</label>

                           <p>{{ $client->client_address }}</p>

                        </div>

                     </div>
                     @if(isset($client) && isset($client->internal_note) && $client->internal_note)
                        <div class="col-lg-6">

                           <div class="from-group">

                              <label for="internal_note" style="text-transform: uppercase">Notes</label>

                              {!! $client->internal_note ?? '' !!}

                           </div>

                        </div>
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
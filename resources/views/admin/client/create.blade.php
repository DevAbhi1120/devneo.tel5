@extends('layouts.admin.master.master',['layout'=>'client'])

@section('title', 'NEO - Add Client')

@section('content')

<div class="content-header create client">

   <div class="d-block">

      <div class="float-start pb-2">

         <h3 class="page-title">Add Client</h3>

         <div class="d-inline-block align-items-center">

            <nav>

               <ol class="breadcrumb">

                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>

                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.client.index') }}"><i

                     class="fa fa-file-text"></i> Client List </a></li>

                  <li class="breadcrumb-item active" aria-current="page"></i> Add Client</li>

               </ol>

            </nav>

         </div>

      </div>
      <div class="float-end">
			<a class="btn btn-primary" href="{{ route('admin.client.index') }}"> <i class="fa fa-arrow-left text-white"></i> Back</a>
		</div>

   </div>

</div>

<section class="content">

   <div class="row">

      <div class="col-12">

         <div class="box">

            <!-- /.box-header -->

            <form class="form" name="client-add" method="post" action="{{ route('admin.client.store') }}" enctype="multipart/form-data" autocomplete="off">

               @csrf

               <div class="box-body">

                  <div class="row">

                     <div class="col-9">

                        <div class="row">

                           <div class="col-md-4">

                              <div class="form-group">

                                 <label class="client_name">Client Name <span class="danger">*</span></label>

                                 <input type="text" class="form-control" name="client_name" id="client_name" placeholder="Client Name" value="{{old('client_name')}}" autocomplete="no" />

                                 @if ($errors->has('client_name'))

                                 <span class="text-danger error">{{ $errors->first('client_name') }}</span>

                                 @endif

                              </div>

                           </div>

                           <div class="col-md-4">

                              <div class="form-group">

                                 <label class="client_abn">ABN <span class="danger">*</span></label>

                                 <input type="text" class="form-control" name="client_abn" id="client_abn" maxlength="11" placeholder="ABN" value="{{old('client_abn')}}" autocomplete="no" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />

                                 @if ($errors->has('client_abn'))

                                 <span class="text-danger error">{{ $errors->first('client_abn') }}</span>

                                 @endif

                              </div>

                           </div>

                           <div class="col-md-4">

                              <div class="form-group m-0">

                                 <label class="client_phone">Phone <span class="danger">*</span></label>

                              </div>

                              <div class="input-group">

                                 <span class="input-group-text"><i class="fa-solid fa-0"></i></span>

                                 <input type="text" class="form-control" maxlength="9" name="client_phone" id="client_phone" value="{{old('client_phone')}}"  placeholder="Phone" autocomplete="no" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />

                              </div>   

                              @if ($errors->has('client_phone'))

                                 <span class="text-danger error">{{ $errors->first('client_phone') }}</span>

                              @endif

                           </div>

                        </div>

                        <div class="row">

                           <div class="col-md-4">

                              <div class="form-group">

                                 <label class="client_representative">Rep. Name<span class="danger">*</span></label>

                                 <input type="text" class="form-control" name="client_representative" id="client_representative" value="{{old('client_representative')}}" placeholder="Representative Name" autocomplete="no" />

                                 @if ($errors->has('client_representative'))

                                 <span class="text-danger error">{{ $errors->first('client_representative') }}</span>

                                 @endif

                              </div>

                           </div>

                           <div class="col-md-4">

                              <div class="form-group">

                                 <label class="client_rep_email">Rep. Email <span class="danger">*</span></label>

                                 <input type="email" class="form-control" name="client_rep_email" id="client_rep_email"  value="{{old('client_rep_email')}}"  placeholder="Representative Email" autocomplete="no" />

                                 @if ($errors->has('client_rep_email'))

                                 <span class="text-danger error">{{ $errors->first('client_rep_email') }}</span>

                                 @endif

                              </div>

                           </div>
                           

                        </div>

                    

                        <div class="row">

                           <div class="col-md-12">

                              <div class="form-group">

                                 <label class="client_address">Address <span class="danger">*</span></label>

                                 <textarea name="client_address" class="form-control" rows="3" id="client_address" placeholder="Address">{{old('client_address')}}</textarea>

                                 @if ($errors->has('client_address'))

                                    <span class="text-danger error">{{ $errors->first('client_address') }}</span>

                                 @endif

                              </div>

                           </div>

                        </div>

                        <div class="row">

                           <div class="col-md-12">

                              <div class="form-group">

                                 <label class="internal_note">Notes</label>

                                 <textarea name="internal_note" class="form-control textarea" rows="10" id="internal_note" placeholder="Note">{{old('internal_note') ?? ''}}</textarea>

                                 @if ($errors->has('internal_note'))

                                    <span class="text-danger error">{{ $errors->first('internal_note') }}</span>

                                 @endif

                              </div>

                           </div>

                        </div>

                     </div>

                     <div class="col-3 client_logo">

                        <div class="form-group">

                           <label for="client_logo" class="mb-2">Logo</label>

                           <input type="file" name="client_logo"  id="client_logo" class="form-control" value="" />

                           <label id="client_logo-error" class="error" for="client_logo"></label>

                        </div>

                        @if ($errors->has('client_logo'))

                        <span class="text-danger error">{{ $errors->first('client_logo') }}</span>

                        @endif

                     </div>

                  </div>

               </div>

               <!-- /.box-body -->

               <div class="box-footer">

                  {{-- <button type="submit" class="btn btn-primary">

                  <i class="ti-save-alt"></i> Submit

                  </button> --}}
                  <button type="submit" class="btn btn-primary">Submit</button>

               </div>

            </form>

         </div>

         <!-- /.box -->

      </div>

   </div>

   <!-- /.row -->

</section>

@endsection
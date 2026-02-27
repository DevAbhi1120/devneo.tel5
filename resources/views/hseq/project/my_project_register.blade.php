@extends('layouts.hseq.master.master',['layout'=>'project'])

@section('title', 'NEO - My Project Register')

@section('content')

<!-- Main content -->

<div class="content-header project">

  <div class="d-flex align-items-center">

    <div class="me-auto">

      <h3 class="page-title">My Project Register</h3>

    </div>

    {{-- <div class="float-end">

      <a href="{{ route('hseq.project.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Project Add</a>

    </div> --}}

  </div>

</div>

<section class="content project list my-project-register">

  <div class="row">

    <div class="col-12">

      <div class="box">

        <div class="box-body">

          {{-- {{ dd($project)}} --}}

            <div class="project-sub-heading">

                <h5>{{ $project->project_name }}</h5>

            </div>

            <div class="row">

               <div class="col-lg-4">

                  <div class="form-group">

                     <label for="status" class="bg-primary text-white">

                       @if($project->status == 0)

                         <strong>Active</strong>

                       @endif

                     </label>

                  </div>

               </div>

               <div class="col-lg-4">

                  <div class="form-group d-flex align-items-center">

                    <label for="client_name" class="bg-secondary">

                        Client

                      </label>

                      @if($project->client)

                        <p class="mb-0 ms-3"> {{ $project->client->client_name }} </p>

                      @endif

                  </div>

               </div>

               <div class="col-lg-4">

                  <div class="form-group d-flex align-items-center">

                    <label for="Representative" class="bg-secondary">

                      Representative

                    </label>

                      @if($project->client_representative)

                        <p class="mb-0 ms-3"> {{ $project->client_representative }} </p>

                      @endif

                  </div>

               </div>

            </div>



            <div class="row">



              @include('hseq.project.my_project_register_remaining_calculation',['project'=>$project])



              <div class="col-lg-3">

                <div class="row mt-1">

                    <div class="box">

                       <div class="box-heading quick-link-heading">

                           <h3 class="text-center text-uppercase">

                              Quick Links

                           </h3>

                       </div>

                    </div>

                </div>
                <div class="row quick_link">

                    <div class="form-group text-center">

                        <a class="link-item" href="{{ route('hseq.project.claim.summary',[$project->id]) }}"><i class="fa fa-link"></i></a>

                        <label for="claim-progress-summary">Claim Progress Schedule</label>

                    </div>

                    <div class="form-group text-center">

                      <a class="link-item" href="{{ route('hseq.project.eot.list',[$project->id]) }}"><i class="fa fa-link"></i></a>

                        <label for="eot-register">EOT Register</label>

                    </div>

                    <div class="form-group text-center">

                      <a class="link-item" href="{{ route('hseq.project.variation.list',[$project->id]) }}"><i class="fa fa-link"></i></a>

                        <label for="variation-register">Variation Register</label>

                    </div>

                    <div class="form-group text-center">

                      <a class="link-item" href="{{ route('hseq.project.claim.payment.summary.list',[$project->id]) }}"><i class="fa fa-link"></i></a>

                        <label for="claims-payment-summary">Claim payment summary</label>

                    </div>

                    <div class="form-group text-center">

                      <a class="link-item" href="{{ route('hseq.job.cost.control',[$project->id]) }}"><i class="fa fa-link"></i></a>

                        <label for="claims-payment-summary">Job Cost Control</label>

                    </div>

                    {{-- <div class="form-group text-center">

                      <a class="link-item" href="{{ route('hseq.project.plants.list',[$project->id]) }}"><i class="fa fa-link"></i></a>

                        <label for="claims-payment-summary">Plant Register</label>

                    </div>

                    <div class="form-group text-center">

                      <a class="link-item" href="{{ route('hseq.project.labour.listing') }}"><i class="fa fa-link"></i></a>

                        <label for="claims-payment-summary">Labour Register</label>

                    </div>

                    <div class="form-group text-center">

                      <a class="link-item" href="{{route('hseq.project.material.listing')}}"><i class="fa fa-link"></i></a>

                        <label for="claims-payment-summary">Material Register</label>

                    </div>

                     <div class="form-group text-center">

                      <a class="link-item" href="{{ route('hseq.supplier.list') }}"><i class="fa fa-link"></i></a>

                        <label for="claims-payment-summary">Subcontractor Register</label>

                    </div> --}}

                     {{-- <div class="form-group text-center">

                      <a class="link-item" href="{{ route('hseq.diary.list') }}"><i class="fa fa-link"></i></a>

                        <label for="claims-payment-summary">Manage Daily Dairy</label>

                    </div> --}}

                    <div class="form-group text-center">

                      <a class="link-item" href="{{ route('hseq.document.project.list',[$project->id]) }}"><i class="fa fa-link"></i></a>

                        <label for="claims-payment-summary">Manage Project Documents</label>

                    </div>

                    {{-- <div class="form-group text-center">


                      <a class="link-item" href="{{ route('hseq.project.invoice.summary',[$project->id]) }}"><i class="fa fa-link"></i></a>

                        <label for="claims-payment-summary">Supplier Invoice Summary</label>

                    </div>

                    <div class="form-group text-center">

                      <a class="link-item" href="{{ route('hseq.project.edit',[$project->id]) }}"><i class="fa fa-link"></i></a>

                        <label for="claims-payment-summary">Edit Project Details</label>

                    </div> --}}
                </div>

              </div>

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

  @include('hseq.flash_message.message')

@endsection


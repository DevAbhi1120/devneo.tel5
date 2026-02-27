@extends('layouts.field.master.master',['layout'=>'profile'])

@section('title', 'NEO Profile Dashboard')

@section('content')

<section class="content">

  <div class="row">

    <div class="col-xl-12 col-12">

      <div class="row align-items-start">

        <div class="col-12">

          <div class="box">

            <div class="box-body d-flex px-0">

              <div class="row full_width">

              <div class="col-lg-3 col-md-4 col-sm-6 d-flex align-items-center justify-content-center">

                <a class="btn btn-app btn-success" href="{{ route('leave.list.index') }}">

                  {{-- <span class="badge bg-info">2</span> --}}

                  <i class="fa fa-file-text mt-2 mb-2"></i> <p>Leave Form</p>

                  </a>

              </div>

              <div class="col-lg-3 col-md-4 col-sm-6 d-flex align-items-center justify-content-center">

                <a class="btn btn-app btn-success" href="{{ route('timesheet.list.index') }}">

                  {{-- <span class="badge bg-info">2</span> --}}

                  <i class="fa fa-clock-o mt-2 mb-2"></i> <p>Upload Timesheet</p>

                  </a>

              </div>

              <div class="col-lg-3 col-md-4 col-sm-6 d-flex align-items-center justify-content-center">

                <a class="btn btn-app btn-success" href="{{ route('receipt.user.list') }}">

                  {{-- <span class="badge bg-info">2</span> --}}

                  <i class="fa fa-upload mt-2 mb-2"></i> <p>Upload Receipt</p>

                  </a>

              </div>

             <!--  <div class="col-lg-3 col-md-4 col-sm-6 d-flex align-items-center justify-content-center">

                <a class="btn btn-app btn-success" href="{{ route('photo.user.list') }}">

                

                  <i class="fa fa-camera mt-2 mb-2"></i> <p>Add Photos</p>

                  </a>

              </div> -->

              <div class="col-lg-3 col-md-4 col-sm-6 d-flex align-items-center justify-content-center">

                <a class="btn btn-app btn-success" href="{{ route('document.user.list') }}">

                  {{-- <span class="badge bg-info">2</span> --}}

                  <i class="fa fa-files-o mt-2 mb-2"></i> <p>Add Forms</p>

                  </a>

              </div>

              {{-- <div class="col-lg-3 col-md-4 col-sm-6 d-flex align-items-center justify-content-center">

                <a class="btn btn-app btn-success" href="#">

                  <i class="fa fa-commenting-o mt-2 mb-2"></i> <p>Send Message</p>

                  </a>

              </div> --}}

              </div>

            </div>

          </div>

         

        </div>

      </div>





								

    </div>

    



  </div>

</section>

@endsection
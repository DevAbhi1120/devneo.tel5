@extends('layouts.admin.master.master',['layout'=>'projectReport','type'=>"cashflow"])
@section('title', 'NEO Dashboard')
@section('content')
<section class="content">
  <div class="row">
    <div class="col-xl-12 col-12">
      <div class="box bg-primary-light mb-4">
        <div class="box-body d-flex px-0">
          <div class="flex-grow-1 p-30 flex-grow-1 bg-img dask-bg bg-none-md" style="background-position: right bottom; background-size: auto 100%; background-image: url({{ asset('assets/images/svg-icon/color-svg/custom-1.svg') }})">
            <div class="row">
              <div class="col-12 col-xl-7">
                @auth()
                    <h2>Cashflow Report</strong></h2>
                @endauth
              </div>
              <div class="col-12 col-xl-5">


              </div>
            </div>
          </div>
        </div>
      </div>

    <div class="row text-center">
        <div class="col-12">
            <div class="box">
                <div class="box-body d-flex px-0">
                    <div class="col-lg-2">
                        <a class="btn btn-app btn-success" style="height: 100px; width:200px;" href="{{ route('cashflow.report.invoice.summary') }}">
                            <i class="fa-solid fa-file-invoice-dollar mb-1" style="font-size: 3.5rem !important;"></i>
                            <p>INVOICE REGISTER</p>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a class="btn btn-app btn-success" style="height: 100px; width:200px;" href="{{ route('cashflow.report.reciept.register') }}">
                            <i class="fa-solid fa-file-invoice mb-1" style="font-size: 3.5rem !important;"></i>
                            <p>RECIEPT SUMMARY</p>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a class="btn btn-app btn-success" style="height: 100px; width:200px;" href="{{ route('cashflow.report.direct.debit') }}">
                            <i class="fa-solid fa-layer-group mb-1" style="font-size: 3.5rem !important;"></i>
                             <p>DIRECT DEBIT REGISTER</p>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a class="btn btn-app btn-success" style="height: 100px; width:200px;" href="{{ route('cashflow.report.spend.money') }}">
                            <i class="fa-solid fa-clock mb-1" style="font-size: 3.5rem !important;"></i> <p>SPEND MONEY </p>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a class="btn btn-app btn-success" style="height: 100px; width:200px;" href="{{ route('cashflow.report.receive.money') }}">
                            <i class="fa-solid fa-sitemap mb-1" style="font-size: 3.5rem !important;"></i>
                            <p>RECEIVE MONEY </p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    </div>


  </div>
</section>
@endsection

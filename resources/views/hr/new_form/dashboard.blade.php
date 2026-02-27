@extends('layouts.hr.master.master',['layout'=>'dashboard'])
@section('title', 'NEO Dashboard')
@section('content')
<section class="content">
  <div class="row">
    <div class="col-xl-12 col-12">
      <div class="box bg-primary-light d-none">
        <div class="box-body d-flex px-0">
          <div class="flex-grow-1 p-30 flex-grow-1 bg-img dask-bg bg-none-md" style="background-position: right bottom; background-size: auto 100%; background-image: url({{ asset('assets/images/svg-icon/color-svg/custom-1.svg') }})">
            <div class="row">
              <div class="col-12 col-xl-7">               
                <h2>Welcome back, <strong></strong> {{ Auth::user()->name }}</h2>
              </div>
              <div class="col-12 col-xl-5">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-9">
          <div class="box">
            <div class="box-body d-flex px-0">
              <div class="col-lg-3">
                <a class="btn btn-app btn-success" href="{{ route('hr.contract.adjustment.list') }}">
                  <span class="badge bg-dark">{{ $data['contract_count'] }}</span>                  
                  <i class="fa fa-file-text mb-1"></i> <p>Contract Adjustment</p>
                  </a>
              </div>
              <div class="col-lg-3">
                <a class="btn btn-app btn-success" href="{{ route('hr.disciplinary.notice.list') }}"> 
                  <span class="badge bg-dark">{{ $data['notice_count'] }}</span>                
                  <i class="fa fa-clock-o mb-1"></i> <p>Disciplinary Notice</p>
                  </a>
              </div>
              <div class="col-lg-3">
                <a class="btn btn-app btn-success" href="{{ route('hr.company.induction.list') }}">  
                  <span class="badge bg-dark">{{ $data['induction_count'] }}</span>                
                  <i class="fa-solid fa-receipt mb-1"></i> <p>Company Induction</p>
                  </a>
              </div>
              <!-- <div class="col-lg-3">
                <a class="btn btn-app btn-success" href="#"> 
                  <span class="badge bg-dark">0</span>                 
                  <i class="fa-solid fa-receipt mb-1"></i> <p>Grievance Investigation Form</p>
                  </a>
              </div> -->
            </div>
          </div>
         
        </div>
      </div>										
    </div>
   
    
  </div>
</section>
@endsection
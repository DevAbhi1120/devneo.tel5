@extends('layouts.supervisor.master.master',['layout'=>'diary'])
@section('title', 'NEO Daily Diary Entry')
@section('content')
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Daily Diary Entry</h3>
      </div>
   </div>
</div>
<section class="content diary">

   <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <div class="box-body d-block px-0">
                    
                     <div class="row">
                        <section class="dailydiaryentry-labour-section-hire mt-4">
                              <div class="title-labour-entry-page">
                                 <h2 class="text-uppercase text-center">Labour-HIRE</h2>
                              </div>
                                 <div class="tableform-maincontainer">
                                    <div class="tableform_block mt-2 table-responsive">
                                        <table class="table show" id="labour_table">
                                          <thead class="table-light text-uppercase text-color">
                                            <tr>
                                             <th>Employee</th>
                                             <th>Start</th>
                                             <th>Break</th>
                                             <th>Hours</th>
                                             <th>Code</th>
                                             <th>Hours</th>
                                             <th>Allowances</th>
                                             <th>Supplier</th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                             @if($diarylabours->count() > 0)
                                                @foreach ($diarylabours as $diarylabour)
                                                <tr class="list_form_table">
                                                   <td>
                                                      <p class="info">{{ getHireUserName($diarylabour->employee_id) ?? '' }}</p>
                                                   </td>
                                                   <td>
                                                      <p class="info">{{ $diarylabour->start_time ?? '' }}</p>
                                                   </td>
                                                   <td>
                                                      <p class="info">{{ $diarylabour->break_time }}</p>
                                                   <td>
                                                      <p class="info">{{ $diarylabour->hour }}</p>
                                                   <td>
                                                      <p class="info">{{ getProjectCode($diarylabour->hourcode->first()->code_id) ?? '' }}</p>
                                                   </td>
                                                   <td>
                                                      <p class="info"> {{ $diarylabour->hourcode->first()->hour ?? '' }} </p>
                                                   </td>
                                                   <td>
                                                      @if($diarylabour->allowance == 1) <p class="info">Travel </p>@endif
                                                      @if($diarylabour->allowance == 2) <p class="info">LAFA </p>@endif
                                                      @if($diarylabour->allowance == 3) <p class="info">KM Charge </p>@endif
                                                      @if($diarylabour->allowance == 4) <p class="info">Meal </p>@endif
                                                 </td>
                                                
                                                   <td>
                                                      @if($diarylabour->supplier->count() > 0)
                                                         <p class="info">
                                                            {{ $diarylabour->supplier->name ?? '' }}
                                                         </p>        
                                                      @endif
                                                   </td>
                                                </tr>

                                                   @if($diarylabour->hourcode->count() > 1)
                                                         @php 
                                                               $i = $loop->index;
                                                         @endphp
                                                         @foreach ($diarylabour->hourcode->skip(1)  as $item)
                                                            <tr>
                                                               <td></td>
                                                               <td></td>
                                                               <td></td>
                                                               <td></td>
                                                               <td>
                                                                  <p class="info">{{ getProjectCode($item->code_id) }}</p>
                                                               </td>
                                                               <td>
                                                                  <p class="info">{{ $item->hour }}</p>
                                                               </td>
                                                               <td></td>
                                                               <td></td>
                                                            </tr>
                                                         @endforeach
                                                   @endif
                                        
                                                @endforeach
                                                @else
                                                   <tr>
                                                      <td colspan="7" class="text-center text-uppercase">No record found</td>
                                                   </tr>
                                             @endif
                                              </tbody>
                                          
                                         
                                         </table>
                                    </div><!-- end tableform_block -->						
                                  
                                 </div><!-- end tableform-maincontainer -->
                                 <div class="block2-btn-labourcolumns mt-4">
                                    <div class="fields_col"> 
                                       @if($diarylabours->count() > 0)
                                          @if( $diarylabour->first()->notes )
                                             <p class="info"> {{ $diarylabour->first()->notes ?? '' }}</p> 
                                          @endif
                                       @endif          
                                    </div>
                                 </div>
                           </div>
                           
                        </section>
                        
                     </div>  
                     <div class="row">
                        <div class="form-group d-flex align-items-center justify-content-center">
                           <a class="btn btn-primary back-btn" href="{{ route('supervisor.diary.list') }}">Back</a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
@endsection
@section('flash')
@include('supervisor.flash_message.message')
@endsection
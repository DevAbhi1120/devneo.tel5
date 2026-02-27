<div class="col-lg-9">

   <div class="row">

      @include('admin.project.my_project_register_claim_bar_calculation',['project'=>$project])

      <div class="col-12 project">

          <table class="table project-detail">

            <thead>

              <tr>

                  <th>Date Commenced</th>

                  <th>Date due for Completion</th>

                  <th>Assigned PM</th>

                  <th>Assigned Supervisor</th>

                  <th>Contract Type</th>

                  <th>Contract Number</th>

                  <th>Contract Value</th>

                  <th>Provisional Sum Value</th>

              </tr>

            </thead>

            <tbody>

              <tr>

                 <td>{{ \Carbon\Carbon::parse($project->commencement_date)->format('d/m/Y') ?? ''}}</td>

                 <td>{{ \Carbon\Carbon::parse($project->completion_date)->format('d/m/Y') ?? ''}}</td>

                 <td>{{ getUserName($project->project_manager) }}</td>

                 <td>{{ getUserName($project->supervisor) }}</td>

                 <td>{{ getAttributeName($project->contract_type) }}</td>

                 <td>{{ $project->contract_number }}</td>

                 <td>${{ $project->contract_value }}</td>

                 <td>${{ $project->provisional_sum_total }}</td>

              </tr>

            </tbody>

          </table>

      </div>

      <div class="col-12 action-section">

        <div class="row">

         <div class="col-lg-6">

            <div class="row mt-3">

               <div class="form-group">

                   <a class="plus-btn" href="javascript:void(0)"><i class="fa fa-plus-circle"></i></a>

               </div>

            </div>

            <div class="row mt-2">

              <div class="col-lg-4 d-flex">

                <a class="btn btn-app btn-success" href="{{ route('admin.project.create.invoice.summary',[$project->id]) }}"><p>New Claim Invoice </p> </a>

              </div>

              <div class="col-lg-4 d-flex">

                <a class="btn btn-app btn-success" href="{{ route('admin.diary.add') }}"><p>New Daily Diary </p> </a>

              </div>

              <div class="col-lg-4 d-flex">

                <a class="btn btn-app btn-success" href="{{ route('admin.project.create.claim.progress.schedule',[$project->id]) }}"><p>New Progress Claim</p> </a>

              </div>

            </div>

            <div class="row mt-2">

              <div class="col-lg-4 d-flex">

                <a class="btn btn-app btn-success" href="{{ route('admin.project.variation.create',[$project->id]) }}"><p>New Variation </p> </a>

              </div>

              <div class="col-lg-4 d-flex">

                <a class="btn btn-app btn-success" href="{{ route('admin.project.eot.create',[$project->id]) }}"><p>New EOT </p> </a>

              </div>

              <div class="col-lg-4 d-flex">

               <a class="btn btn-app btn-success" href="{{ route('admin.document.project.list',[$project->id]) }}"><p>Project Document Register</p> </a>

             </div>

             <div class="col-lg-4 d-flex">

               <a class="btn btn-app btn-success" href="{{ route('admin.project.plants.create',[$project->id]) }}"><p>New Plant</p> </a>

             </div>

            <div class="col-lg-4 d-flex">

               <a class="btn btn-app btn-success" href="{{route('admin.project.labour.create',[$project->id])}}"><p>New Labour</p> </a>

             </div>

             <div class="col-lg-4 d-flex">

               <a class="btn btn-app btn-success" href="{{route('admin.project.material.create',[$project->id])}}"><p>New Materials</p> </a>

             </div>

             <div class="col-lg-4 d-flex">

               <a class="btn btn-app btn-success" href="{{ route('subcontractor.admin.create') }}"><p>New Subcontractor</p> </a>

             </div>

              <div class="col-lg-4 d-none">

                <a class="btn btn-app btn-success" href="#"><p>Send Message </p> </a>

              </div>

            </div>



         </div>



        </div>



        {{-- <div class="row">

         <div class="col-lg-12 jcc-summary">

            <div class="row">

                <div class="form-group">

                  <div class="text-left">

                    <h5 class="mb-0 d-inline"><a href="{{route('project.job.cost.control.report',[$project->id])}}" style="color: white">Jcc Summary</a></h5>

                  </div>

                </div>

            </div>

            <div class="row m-0">

                <table class="table jcc-detail" id="jcc_detail">

                    <thead>

                        <tr>

                            <th>Code</th>

                            <th>Description</th>

                            <th>Contract Amount</th>

                            <th>Budget Amount</th>

                            <th>Cost of Date</th>

                            <th>Percentage Complete</th>

                            <th>Current Margin</th>

                            <th>Final Cost</th>

                            <th>Budget Variance</th>

                        </tr>

                    </thead>

                      <tbody>

                         @if(count($job_control_jobs['data']) > 0)

                            @foreach ($job_control_jobs['data'] as $item)

                              <tr>

                                 <td>{{ $item['project_code'] }}</td>

                                 <td>{{ $item['description_of_works'] }}</td>

                                 <td>{{ "$".$item['contract_amount'] }}</td>

                                 <td>{{ "$".$item['budget_amount'] }}</td>

                                 <td>{{ $item['cost_to_date'] }}</td>

                                 <td>{{ $item['percentage_complete'] }}</td>

                                 <td>{{ $item['current_margin'] }}</td>

                                 <td>{{ "$".number_format($item['final_cost'],2) }}</td>

                                 <td>{{ number_format($item['budget_variance'],2) }}</td>

                              </tr>

                            @endforeach

                            <tr>

                               <td colspan="2" class="text-center"><strong>Total</strong></td>

                               <td>

                                  @isset($job_control_jobs['total'])

                                     {{ number_format($job_control_jobs['total']['total_contract_amount'],2) }}

                                  @endisset

                               </td>

                               <td>

                                  @isset($job_control_jobs['total'])

                                     {{ number_format($job_control_jobs['total']['total_budget_amount'],2) }}

                                  @endisset

                               </td>

                               <td>

                                  @isset($job_control_jobs['total'])

                                     {{ number_format($job_control_jobs['total']['total_cost_to_date'],2) }}

                                  @endisset

                               </td>

                               <td></td>

                               <td>

                                  @isset($job_control_jobs['total'])

                                     {{ number_format($job_control_jobs['total']['total_current_margin'],2) }}

                                  @endisset

                               </td>

                               <td>

                                  @isset($job_control_jobs['total'])

                                     {{ number_format($job_control_jobs['total']['total_final_cost'],2) }}

                                  @endisset

                               </td>

                               <td>

                                  @isset($job_control_jobs['total'])

                                     {{ number_format($job_control_jobs['total']['total_budget_variance'],2) }}

                                  @endisset

                               </td>

                            </tr>

                         @else

                            <tr>

                               <td colspan="9">No Record Found</td>

                            </tr>

                         @endif

                      </tbody>

                  </table>

                </div>

         </div>

        </div> --}}

      </div>

   </div>

</div>


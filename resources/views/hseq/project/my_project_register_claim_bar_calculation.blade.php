<div>

   <div class="row">

      <div class="col-lg-9 bg-primary text-white py-3">

         <div class="row">

            <div class="col-lg-2">

               <div class="form-group">

                  <div class="text-center">

                     <h5 class="mb-0">{{ $project->project_number }}</h5>

                  </div>

               </div>

            </div>

            @php  

               $totalAmountClaimed        = 0;

               $remainingDaysToComplete   = DayToCompletionProject($project->id);

               $totalBudget               = ProjectBudget($project->id);

               $budget                    = ProjectBudgetAmount($project->id);

               $currentExpenses           = 0;

               $claim_process            = calculateClaimProgress($totalAmountClaimed,$remainingDaysToComplete,$budget,$currentExpenses);

              

            @endphp

                

            <div class="col-lg-2">

               <div class="form-group">

                  <label for="claimed">@if($claim_process > 0) {{ $claim_process }} % @else 0 %@endif</label>

                  <p class="text-uppercase">Claimed</p>

               </div>

            </div>

            <div class="col-lg-3">

               <div class="form-group">

                  <label for="claimed">{{ DayToCompletionProject($project->id) }}</label>

                  <p class="text-uppercase">Days to completion</p>

               </div>

            </div>

            <div class="col-lg-2">

               <div class="form-group">

                  <label for="claimed">${{ ProjectBudget($project->id) }}</label>

                  <p class="text-uppercase">Budget</p>

               </div>

            </div>

            <div class="col-lg-2">

               <div class="form-group">

                  <label for="claimed">$ {{ CostToDate($project->id) }}</label>

                  <p class="text-uppercase">Cost to date</p>

               </div>

            </div>

         </div>



      </div>

      <div class="col-lg-3 search-section">

        <div class="row">

           <div class="col-12" style="background-color: #799B3E">

              <div class="form-group">

                 {{-- <span class="text-uppercase"><a href="{{route('hseq.project.edit',[$project->id])}}" style="color: white">Pricing Schedule</a></span> --}}
                  {{-- <span class="text-uppercase">
                        <a href="{{route('hseq.project.edit',[$project->id])}}#pricing_schedule" 
                           style="color: white" 
                           id="pricing-schedule-link">
                           Pricing Schedule
                        </a>
                  </span> --}}
                  <span class="text-uppercase">
                     {{-- <a href="{{route('hseq.project.edit',[$project->id,'tab' => 7])}}" 
                        style="color: white" 
                        id="pricing-schedule-link">
                        Pricing Schedule
                     </a> --}}
                     <a href="#" style="color: white" id="pricing-schedule-link">
                        Pricing Schedule
                     </a>
                  </span>

              </div>

           </div>

        </div>

        <div class="row">

           <div class="col-12" style="background-color: #799B3E">

              <div class="form-group">
               
                 {{-- <span class="text-uppercase"><a href="#" style="color: white">Project Codes</a></span> --}}
                  <span class="text-uppercase">
                     {{-- <a href="{{route('hseq.project.edit',[$project->id,'tab' => 9])}}" 
                        style="color: white" 
                        id="pricing-schedule-link">
                        Project Codes
                     </a> --}}
                     <a href="#" style="color: white" id="pricing-schedule-link">
                        Project Codes
                     </a>
                  </span>

              </div>

           </div>

        </div>

     </div>

   </div>

</div>
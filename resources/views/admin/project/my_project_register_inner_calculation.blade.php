<div class="project-claim-summary bg-primary text-white py-3">

   <div class="row">

      <div class="col-lg-2">

         <div class="form-group">

            <div class="text-center">

               <h5 class="mb-0">{{ isset($project) && isset($project->project_number) && $project->project_number ? $project->project_number : '' }}</h5>

            </div>

         </div>

      </div>



         @php  

           $totalAmountClaimed        = 0;

           $remainingDaysToComplete   = DayToCompletionProject(isset($project) && isset($project->id) && $project->id ? $project->id : '');

           $totalBudget               = ProjectBudget(isset($project) && isset($project->id) && $project->id ? $project->id : '');

           $budget                    = ProjectBudgetAmount(isset($project) && isset($project->id) && $project->id ? $project->id : '');

           $currentExpenses           = 0;

           $claim_process             = calculateClaimProgress($totalAmountClaimed,$remainingDaysToComplete,$budget,$currentExpenses);

         @endphp

      <div class="col-lg-2">

         <div class="form-group">

             <label for="claimed">@if($claim_process > 0) {{ $claim_process }} % @else 0 %@endif</label>

             <p class="text-uppercase">Claimed</p>

         </div>

      </div>

      <div class="col-lg-3">

         <div class="form-group">

           <label for="claimed">{{ DayToCompletionProject(isset($project) && isset($project->id) && $project->id ? $project->id : '') }}</label>

            <p class="text-uppercase">Days to completion</p>

         </div>

      </div>

      <div class="col-lg-2">

         <div class="form-group">

           <label for="claimed">${{ ProjectBudget(isset($project) && isset($project->id) && $project->id ? $project->id : '') }}</label>

            <p class="text-uppercase">Budget</p>

         </div>

      </div>

      <div class="col-lg-2">

         <div class="form-group">

           <label for="claimed">$ {{ CostToDate(isset($project) && isset($project->id) && $project->id ? $project->id : '') }}</label>

            <p class="text-uppercase">Cost to date</p>

         </div>

      </div>

   </div>

</div>
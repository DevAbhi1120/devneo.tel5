<div class="project_nav">

   <ul class="nav">
      <li>Jump To:</li>
      <li @if($nav == 'invoice') class='active' @endif>
         @if($nav == 'invoice')
            Invoice Summary
         @else
            <a href="{{ route('construction.manager.project.invoice.summary',[$id]) }}">Invoice Summary</a>
         @endif
      </li>
      <li @if($nav == 'claims_summary') class='active' @endif>
         @if($nav == 'claims_summary')
            Claim Progress Schedule
         @else
            <a href="{{ route('construction.manager.project.claim.summary',[$id]) }}">Claim Progress Schedule</a>
         @endif
       </li>
       <li @if($nav == 'claim_payment_summary') class='active' @endif>
          @if($nav == 'claim_payment_summary')
            Claim Payment Summary
          @else
            <a href="{{ route('construction.manager.project.claim.payment.summary.list',[$id]) }}">Claim Payment Summary</a>
          @endif
       </li>
      <li @if($nav == 'variation_register') class='active' @endif>
         @if($nav == 'variation_register')
            Variations Register
         @else
            <a href="{{route('construction.manager.project.variation.list',[$id])}}">Variations Register</a>
         @endif
      </li>
      <li @if($nav == 'eto_register') class='active' @endif>
         @if($nav == 'eto_register')
            Eot Register
         @else
            <a href="{{route('construction.manager.project.eot.list',[$id])}}">Eot Register</a>
         @endif
      </li>
       <li @if($nav == 'plant_register') class='active' @endif>
         @if($nav == 'plant_register')
            Plant
         @else
            <a href="{{route('construction.manager.project.plants.list',[$id])}}">Plant</a>
         @endif
      </li>
      {{-- <li>Field Docs</li> --}}
   </ul>
</div>

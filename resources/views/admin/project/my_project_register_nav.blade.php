<div class="project_nav">

   <ul class="nav">
      <li>Jump To:</li>
      <!--<li @if($nav == 'invoice') class='active' @endif>-->
      <!--   @if($nav == 'invoice')-->
      <!--      {{-- Invoice Summary --}}-->
      <!--      <a href="{{ route('admin.project.invoice.summary',[$id]) }}">Invoice Summary</a>-->
      <!--   @else-->
      <!--      <a href="{{ route('admin.project.invoice.summary',[$id]) }}">Invoice Summary</a>-->
      <!--   @endif-->
      <!--</li>-->
      <li @if($nav == 'claims_summary') class='active' @endif>
         @if($nav == 'claims_summary')
            {{-- Claim Progress Schedule --}}
            <a href="{{ route('admin.project.claim.summary',[$id]) }}">Claim Progress Schedule</a>
         @else
            <a href="{{ route('admin.project.claim.summary',[$id]) }}">Claim Progress Schedule</a>
         @endif
       </li>
       <li @if($nav == 'invoice') class='active' @endif>
          @if($nav == 'invoice')
            {{-- Claim Payment Summary --}}
            <a href="{{ route('admin.project.invoice.summary',[$id]) }}">Claim Payment Summary</a>
          @else
            <a href="{{ route('admin.project.invoice.summary',[$id]) }}">Claim Payment Summary</a>
          @endif
       </li>
      <li @if($nav == 'variation_register') class='active' @endif>
         @if($nav == 'variation_register')
            {{-- Variation Register --}}
            <a href="{{route('admin.project.variation.list',[$id])}}">Variations Register</a>
         @else
            <a href="{{route('admin.project.variation.list',[$id])}}">Variations Register</a>
         @endif
      </li>
      <li @if($nav == 'eto_register') class='active' @endif>
         @if($nav == 'eto_register')
            {{-- Eot Register --}}
            <a href="{{route('admin.project.eot.list',[$id])}}">Eot Register</a>
         @else
            <a href="{{route('admin.project.eot.list',[$id])}}">Eot Register</a>
         @endif
      </li>
      <li @if($nav == 'plant_register') class='active' @endif>
         @if($nav == 'plant_register')
            {{-- Plant --}}
            <a href="{{route('admin.project.plants.list',[$id])}}">Plant</a>
         @else
            <a href="{{route('admin.project.plants.list',[$id])}}">Plant</a>
         @endif
      </li>
      {{-- <li @if($nav == 'labour_register') class='active' @endif>
         @if($nav == 'labour_register')
            Labour
         @else
            <a href="{{route('admin.project.labour.list',[$id])}}">Labour</a>
         @endif
      </li> --}}
      {{-- <li>Field Docs</li> --}}
   </ul>
</div>

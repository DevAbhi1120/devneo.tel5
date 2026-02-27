<div class="recipet_nav">
    <ul class="nav">
        <li></li>

      <li @if($nav == 'invoice') class='active' @endif>
         @if($nav == 'invoice')
            Invoice Summary
         @else
            <a href="{{ route('construction.manager.invoice.summary') }}">Invoice Summary</a>
         @endif
      </li>


       <li @if($nav == 'recipits') class='active' @endif>
          @if($nav == 'recipits')
             Receipts
          @else
             <a href="{{ route('construction.manager.recipet.summary') }}">RECEPITS</a>
          @endif
        </li>

        <li @if($nav == 'direct_debit') class='active' @endif>
           @if($nav == 'direct_debit')
             Direct Debits
           @else
             <a href="{{route('construction.manager.debit.list')}}">DIRECT DEBITS</a>
           @endif
        </li>


       <li @if($nav == 'spend_money') class='active' @endif>
          @if($nav == 'spend_money')
             Spend Money
          @else
             <a href="{{route('construction.manager.show.spend.money.list')}}">SPEND MONEY</a>
          @endif
       </li>

    </ul>
 </div>

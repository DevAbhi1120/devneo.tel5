<div class="recipet_nav">
    <ul class="nav">
        <li></li>

        <!-- <li @if ($nav == 'invoice') class='active' @endif>
         @if ($nav == 'invoice')
INVOICE SUMMARY
@else
<a href="{{ route('admin.invoice.summary') }}">INVOICE SUMMARY</a>
@endif
      </li> -->

        <li @if ($nav == 'invoice_listing') class='active' @endif>
            @if ($nav == 'invoice_listing')
                INVOICE LISTING
            @else
                <a href="{{ route('admin.invoice.InvoiceListing') }}">INVOICE LISTING</a>
            @endif
        </li>
<!--         <li @if ($nav == 'timesheet') class='active' @endif>
            @if ($nav == 'timesheet')
                Timesheet
            @else
                <a href="{{ route('admin.timesheet.listing') }}">Timesheet</a>
            @endif
        </li> -->
        <li @if ($nav == 'recipits') class='active' @endif>
            @if ($nav == 'recipits')
                RECEIPTS
            @else
                <a href="{{ route('admin.recipet.summary') }}">RECEIPTS</a>
            @endif
        </li>

        <li @if ($nav == 'expenseClaim') class='active' @endif>
            @if ($nav == 'expenseClaim')
                Expense Claim Receipt
            @else
                <a href="{{ route('admin.expense.claim.list') }}">Expense Claim Receipt</a>
            @endif
        </li>

        <li @if ($nav == 'direct_debit') class='active' @endif>
            @if ($nav == 'direct_debit')
                Direct Debits
            @else
                <a href="{{ route('admin.debit.list') }}">DIRECT DEBITS</a>
            @endif
        </li>


        <li @if ($nav == 'spend_money') class='active' @endif>
            @if ($nav == 'spend_money')
                Spend Money
            @else
                <a href="{{ route('admin.show.spend.money.list') }}">SPEND MONEY</a>
            @endif
        </li>

        <li @if ($nav == 'receive_money') class='active' @endif>
            @if ($nav == 'receive_money')
                Receive Money
            @else
                <a href="{{ route('admin.show.receive.money.list') }}">RECEIVE MONEY</a>
            @endif
        </li>

    </ul>
</div>


<script>
    const windowLocation = window.location.href;
    if (windowLocation.includes("invoice/summary/list")) {
        setTimeout(() => {
            window.location.href = "{{ route('admin.invoice.InvoiceListing') }}";
        }, 1);
    }
</script>

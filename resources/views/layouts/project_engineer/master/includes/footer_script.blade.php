<!-- Manager -->
<script src="{{ asset('assets/js/vendors.min.js') }}"></script>
<script src="{{ asset('assets/js/pages/chat-popup.js') }}"></script>
<script src="{{ asset('assets/vendor/icons/feather-icons/feather.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.smartmenus.js') }}"></script>
<script src="{{ asset('assets/js/menus.js') }}"></script>
<script src="{{ asset('assets/js/template.js') }}"></script>
@switch($layout)
	@case('dashboard')
		<script src="{{ asset('assets/vendor/vendor_components/apexcharts-bundle/dist/apexcharts.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/fullcalendar/fullcalendar.js') }}"></script>
		<script src="{{ asset('assets/js/pages/calendar.js') }}"></script>
		<script src="{{ asset('assets/js/pages/dashboard.js') }}"></script>
	@break
	@case('profile')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/profile/profile.js') }}"></script>
	@break
	@case('leave')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/leave/leave.js') }}"></script>
	@break
	@case('timesheet')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/clock-timepicker/jquery-clock-timepicker.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/timesheet/timesheet.js') }}" type="module"></script>
	@break
	@case('field_form')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/field_form/document.js') }}" type="module"></script>
	@break
    @case('projectReport')
        <script src="{{ asset('assets/vendor/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/air-datepicker/assets/air-datepicker.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/bootstrap5-switch/js/bootstrap-switch-button.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_plugins/pace/pace.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-typeahead/src/bootstrap-typeahead.js') }}"></script>
        <script src="https://unpkg.com/moment/moment.js"></script>
        @if($type=='claim_register')
            <script src="{{ asset('assets/js/project_engineer/report/project/claim_register.js') }}" type="module"></script>
        @elseif($type=='invoiceSummary')
            <script src="{{ asset('assets/js/project_engineer/report/project/invoice_summary.js') }}" type="module"></script>
        @elseif($type=='variationRegister')
            <script src="{{ asset('assets/js/project_engineer/report/project/variationRegister.js') }}" type="module"></script>
        @elseif($type=='EotRegister')
            <script src="{{ asset('assets/js/project_engineer/report/project/EotRegister.js') }}" type="module"></script>
        @elseif($type=='plantRegister')
            <script src="{{ asset('assets/js/project_engineer/report/project/plantRegister.js') }}" type="module"></script>
        @elseif($type=='labourRegister')
            <script src="{{ asset('assets/js/project_engineer/report/project/labourRegister.js') }}" type="module"></script>
        @elseif($type=='fieldDocRegister')
            <script src="{{ asset('assets/js/project_engineer/report/project/fieldDocRegister.js') }}" type="module"></script>
        @elseif($type=='claimProgressSchedule')
            <script src="{{ asset('assets/js/project_engineer/report/project/claimProgressSchedule.js') }}" type="module"></script>
        @elseif($type=='jcc')
            <script src="{{ asset('assets/js/project_engineer/report/project/jcc.js') }}" type="module"></script>
        @elseif($type=='projectForecasting')
            <script src="{{ asset('assets/js/project_engineer/report/project/projectForecasting.js') }}" type="module"></script>
        @endif
    @break
    @case('HrReport')
    <script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ asset('assets/js/dataTables.buttons.min.js') }}"></script>
        <script src="{{ asset('assets/js/buttons.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('assets/js/pdfmake.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/apexcharts-bundle/dist/apexcharts.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/fullcalendar/fullcalendar.js') }}"></script>
        <script src="{{ asset('assets/js/pages/calendar.js') }}"></script>
        <script src="{{ asset('assets/js/pages/dashboard.js') }}"></script>
        @switch($type)
            @case('dashboard')
            @break
            @case('officeAsset')
                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
                <script src="{{ asset('assets/js/project_engineer/report/hr/assets.js') }}"></script>
            @break
            @case('leave')
                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
                <script src="{{ asset('assets/js/project_engineer/report/hr/leave.js') }}"></script>
            @break
            @case('employee')
                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
                <script src="{{ asset('assets/js/project_engineer/report/hr/employee.js') }}"></script>
            @break
            @case('timesheet')
            <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
            <script src="{{ asset('assets/js/project_engineer/report/hr/timesheet.js') }}"></script>
        @break
        @endswitch
    @break
	@case('receipt')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/receipt/receipt.js') }}" type="module"></script>
	@break
    @case('user')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/user/user.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/user/user_configuration.js') }}" type="module"></script>
	@break
	@case('diary')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/clock-timepicker/jquery-clock-timepicker.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-typeahead/src/bootstrap-typeahead.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/diary/diary.js') }}" type="module"></script>
	@break
	@case('docket')
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
        <script src="{{ asset('assets/js/project_engineer/docket/docket.js') }}" type="module"></script>
	@break
	@case('document')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/document/document.js') }}" type="module"></script>
	@break
	@case('photo')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropzone/src/min/dropzone.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/photo/photo.js') }}" type="module"></script>
	@break
	@case('subcontractor')
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
        <script src="{{ asset('assets/js/project_engineer/subcontractor/subcontractor.js') }}" type="module"></script>
	@break
    @case('supplier')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/supplier/supplier.js') }}" type="module"></script>
	@break
	@case('client')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="https://cdn.datatables.net/buttons/2.0.1/js/dataTables.buttons.min.js"></script>
	    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
	    <script src="https://cdn.datatables.net/buttons/2.0.1/js/buttons.html5.min.js"></script>
	    <script src="https://cdn.datatables.net/buttons/2.0.1/js/buttons.print.min.js"></script>
    
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/client/client.js') }}" type="module"></script>
	@break
    @case('direct_debit')
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/direct_debit/debit.js') }}" type="module"></script>
	@break
    @case('spend_money')
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/spend_money/spend.js') }}" type="module"></script>
	@break
	@case('asset')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/asset/asset.js') }}" type="module"></script>
	@break
    @case('invoice')
        <script src="{{ asset('assets/vendor/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/air-datepicker/assets/air-datepicker.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/bootstrap5-switch/js/bootstrap-switch-button.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_plugins/pace/pace.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-typeahead/src/bootstrap-typeahead.js') }}"></script>
        <script src="https://unpkg.com/moment/moment.js"></script>
        <script src="{{ asset('assets/js/project_engineer/invoice/invoice.js') }}" type="module"></script>
	@break
    @case('project')
		<script>var siteUrl = "{{ URL::to('/') }}";</script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/air-datepicker/assets/air-datepicker.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/bootstrap5-switch/js/bootstrap-switch-button.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/pace/pace.min.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-typeahead/src/bootstrap-typeahead.js') }}"></script>
		<script src="{{ asset('assets/js/project_engineer/project/project.js') }}" type="module"></script>
	@break
    @case('projectReport')

	@break
    @case('supplierReport')
        <script src="{{ asset('assets/vendor/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/air-datepicker/assets/air-datepicker.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/bootstrap5-switch/js/bootstrap-switch-button.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_plugins/pace/pace.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-typeahead/src/bootstrap-typeahead.js') }}"></script>
        <script src="https://unpkg.com/moment/moment.js"></script>
        <script src="{{ asset('assets/js/project_engineer/report/supplier/supplier.js') }}" type="module"></script>
	@break
    @case('cashflowReport')
        <script src="{{ asset('assets/vendor/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/air-datepicker/assets/air-datepicker.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/bootstrap5-switch/js/bootstrap-switch-button.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_plugins/pace/pace.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-typeahead/src/bootstrap-typeahead.js') }}"></script>
        <script src="https://unpkg.com/moment/moment.js"></script>
            @if($type=='invoice')
                <script src="{{ asset('assets/js/project_engineer/report/cashflow/invoice.js') }}" type="module"></script>
            @elseif($type=='receipt')
                <script src="{{ asset('assets/js/project_engineer/report/cashflow/receipt.js') }}" type="module"></script>
            @elseif($type=='directDebit')
                <script src="{{ asset('assets/js/project_engineer/report/cashflow/direct_debit.js') }}" type="module"></script>
            @elseif($type=='spendMoney')
                <script src="{{ asset('assets/js/project_engineer/report/cashflow/spendMoney.js') }}" type="module"></script>
            @elseif($type=='receiveMoney')
                <script src="{{ asset('assets/js/project_engineer/report/cashflow/spendMoney.js') }}" type="module"></script>
            @endif
    @break
	@default
        <script src="{{ asset('assets/vendor/vendor_components/apexcharts-bundle/dist/apexcharts.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/fullcalendar/fullcalendar.js') }}"></script>
        <script src="{{ asset('assets/js/pages/calendar.js') }}"></script>
        <script src="{{ asset('assets/js/pages/dashboard.js') }}"></script>
@endswitch

<script src="{{ asset('assets/js/vendors.min.js') }}"></script>

<script src="{{ asset('assets/js/pages/chat-popup.js') }}"></script>

<script src="{{ asset('assets/vendor/icons/feather-icons/feather.min.js') }}"></script>

<script src="{{ asset('assets/js/jquery.smartmenus.js') }}"></script>

<script src="{{ asset('assets/js/menus.js') }}"></script>

<script src="{{ asset('assets/js/template.js') }}"></script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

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

		<script src="{{ asset('assets/js/hr/profile/profile.js') }}"></script>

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

		<script src="{{ asset('assets/js/hr/leave/leave.js') }}"></script>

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
		<script src="{{ asset('assets/js/hr/diary/diary.js') }}" type="module"></script>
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

		<script src="{{ asset('assets/js/hr/timesheet/timesheet.js') }}" type="module"></script>

	@break

	@case('orgTest')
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



		<!-- <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js'></script>
		<script src='https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.min.js'></script>
		<script src='https://cdnjs.cloudflare.com/ajax/libs/orgchart/3.1.3/js/jquery.orgchart.min.js'></script>
		<script src='https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.5/jspdf.min.js'></script>	 -->
	@break
	@case('orgStructure')
	   <script src="https://cpwebassets.codepen.io/assets/common/stopExecutionOnTimeout-2c7831bb44f98c1391d6a4ffda0e1fd302503391ca806e7fcc7b9b87197aec26.js"></script>
		  <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js'></script>
		<!-- <script src='https://cdnjs.cloudflare.com/ajax/libs/orgchart/2.1.3/js/jquery.orgchart.min.js'></script> -->
		<script src='https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.min.js'></script>
		<script src='https://cdnjs.cloudflare.com/ajax/libs/orgchart/3.1.3/js/jquery.orgchart.min.js'></script>
		<script src='https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.5/jspdf.min.js'></script>


		<!-- <script src="{{ asset('assets/js/hr/orgStructure/structure1.js') }}" type="module"></script>
		<script src="https://cpwebassets.codepen.io/assets/common/stopExecutionOnTimeout-2c7831bb44f98c1391d6a4ffda0e1fd302503391ca806e7fcc7b9b87197aec26.js"></script> -->
	@break
    @case('report')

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
                <script src="{{ asset('assets/js/hr/report/assets.js') }}"></script>
            @break
            @case('leave')
                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
                <script src="{{ asset('assets/js/hr/report/leave.js') }}"></script>
            @break
            @case('employee')
                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
                <script src="{{ asset('assets/js/hr/report/employee.js') }}"></script>
            @break
            @case('timesheet')
            <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
            <script src="{{ asset('assets/js/hr/report/timesheet.js') }}"></script>
        @break
        @endswitch
    @break

	@case('HrReport')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js')}}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js')}}"></script>
    	<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js')}}"></script>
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
                <script src="{{ asset('assets/js/admin/report/hr/assets.js') }}"></script>
            @break
            @case('leave')
                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
                <script src="{{ asset('assets/js/admin/report/hr/leave.js') }}"></script>
            @break
            @case('employee')
                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
                <script src="{{ asset('assets/js/admin/report/hr/employee.js') }}"></script>
            @break
            @case('timesheet')
            <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
            <script src="{{ asset('assets/js/admin/report/hr/timesheet.js') }}"></script>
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

		<script src="{{ asset('assets/js/hr/receipt/receipt.js') }}" type="module"></script>

	@break

	@case('newForm')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>

		<script src="{{ asset('assets/js/hr/newForm/newForm.js') }}" type="module"></script>
	@break
	@case('officeAsset')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/js/hr/officeAsset/officeAsset.js') }}" type="module"></script>
	@break
	@case('training')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/js/hr/training/training.js') }}" type="module"></script>
	@break


	@case('user')
		<script src="{{ asset('assets/vendor/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ asset('assets/js/hr/user/user.js') }}"></script>
		<script src="{{ asset('assets/js/hr/user/user_configuration.js') }}" type="module"></script>
	@break

	@default

	<script src="{{ asset('assets/vendor/vendor_components/apexcharts-bundle/dist/apexcharts.js') }}"></script>

	<script src="{{ asset('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>

	<script src="{{ asset('assets/vendor/vendor_components/fullcalendar/fullcalendar.js') }}"></script>

	<script src="{{ asset('assets/js/pages/calendar.js') }}"></script>

	<script src="{{ asset('assets/js/pages/dashboard.js') }}"></script>

@endswitch

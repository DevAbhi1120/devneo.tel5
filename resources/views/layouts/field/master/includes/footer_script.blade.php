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

		<script src="{{ asset('assets/js/field/profile/profile.js') }}"></script>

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
		
		<script src="{{ asset('assets/js/field/leave/leave.js') }}"></script>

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

		<script src="{{ asset('assets/js/field/timesheet/timesheet.js') }}" type="module"></script>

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

		<script src="{{ asset('assets/js/field/receipt/receipt.js') }}" type="module"></script>

	@break

	@case('expenseClaim')

	<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>

		<script src="{{ asset('assets/js/field/expenseClaim/receipt.js') }}" type="module"></script>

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

		<script src="{{ asset('assets/js/field/document/document.js') }}" type="module"></script>

	@break

	@case('docket')
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
        <script src="{{ asset('assets/js/field/docket/docket.js') }}" type="module"></script>
	@break

	@case('photo')

		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/dropzone/src/min/dropzone.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>

		<script src="{{ asset('assets/js/field/photo/photo.js') }}" type="module"></script>

	@break

	

	@default

	<script src="{{ asset('assets/vendor/vendor_components/apexcharts-bundle/dist/apexcharts.js') }}"></script>

	<script src="{{ asset('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>

	<script src="{{ asset('assets/vendor/vendor_components/fullcalendar/fullcalendar.js') }}"></script>

	<script src="{{ asset('assets/js/pages/calendar.js') }}"></script>

	<script src="{{ asset('assets/js/pages/dashboard.js') }}"></script>

@endswitch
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

		<script src="{{ asset('assets/js/account/supplier/supplier.js') }}" type="module"></script>

	@break

	@case('docket')
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
        <script src="{{ asset('assets/js/account/docket/docket.js') }}" type="module"></script>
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

		<script src="{{ asset('assets/js/account/asset/asset.js') }}" type="module"></script>

	@break

	@case('payment_rule')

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

		<script src="{{ asset('assets/js/account/payment_rule/payment_rule.js') }}" type="module"></script>

	@break

	@case('diary')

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

		<script src="{{ asset('assets/js/account/diary/diary.js') }}" type="module"></script>

	@break

	@case('invoice')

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

		<script src="{{ asset('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>

		<script src="{{ asset('assets/js/account/invoice/invoice.js') }}" type="module"></script>

	@break

	@case('profile')

		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>

		<script src="{{ asset('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>

		<script src="{{ asset('assets/js/account/profile/profile.js') }}"></script>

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

		<script src="{{ asset('assets/js/account/leave/leave.js') }}"></script>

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

		<script src="{{ asset('assets/js/account/timesheet/timesheet.js') }}" type="module"></script>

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

		<script src="{{ asset('assets/js/account/receipt/receipt.js') }}" type="module"></script>

	@break

	@default

	<script src="{{ asset('assets/vendor/vendor_components/apexcharts-bundle/dist/apexcharts.js') }}"></script>

	<script src="{{ asset('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>

	<script src="{{ asset('assets/vendor/vendor_components/fullcalendar/fullcalendar.js') }}"></script>

	<script src="{{ asset('assets/js/pages/calendar.js') }}"></script>

	<script src="{{ asset('assets/js/pages/dashboard.js') }}"></script>

@endswitch
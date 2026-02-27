{{-- Admin --}}
<script src="{{ assetv('assets/js/vendors.min.js') }}"></script>
<script src="{{ assetv('assets/js/pages/chat-popup.js') }}"></script>
<script src="{{ assetv('assets/vendor/icons/feather-icons/feather.min.js') }}"></script>
<script src="{{ assetv('assets/js/jquery.smartmenus.js') }}"></script>
<script src="{{ assetv('assets/js/menus.js') }}"></script>
<script src="{{ assetv('assets/js/template.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
        $('input.float').on('input', function() {
            alert();
  this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');
});
</script>
@switch($layout)
	@case('dashboard')
		<script src="{{ assetv('assets/vendor/vendor_components/apexcharts-bundle/dist/apexcharts.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/fullcalendar/fullcalendar.js') }}"></script>
		<script src="{{ assetv('assets/js/pages/calendar.js') }}"></script>
		<script src="{{ assetv('assets/js/pages/dashboard.js') }}"></script>
	@break
	@case('profile')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/profile/profile.js') }}"></script>
	@break
	@case('email_template')
		<script src="//cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
		<script src="https://cdn.jsdelivr.net/bootstrap.tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/email_template/email_template.js') }}"></script>
	@break
	@case('role')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/role/role.js') }}"></script>
	@break
	@case('user')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
	    <script src="https://cdn.datatables.net/buttons/2.0.1/js/buttons.html5.min.js"></script>
	    <script src="https://cdn.datatables.net/buttons/2.0.1/js/buttons.print.min.js"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/user/user.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/user/user_configuration.js') }}" type="module"></script>
	@break
	@case('client')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/bootstrap5-switch/js/bootstrap-switch-button.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/client/client.js') }}"></script>
	@break
	@case('checklist')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/bootstrap5-switch/js/bootstrap-switch-button.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/checklist/checklist.js') }}"></script>
	@break
	@case('new-checklist')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/bootstrap5-switch/js/bootstrap-switch-button.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/checklist/new-checklist.js') }}"></script>
	@break
	@case('project')
		<script>var siteUrl = "{{ URL::to('/') }}";</script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/air-datepicker/assets/air-datepicker.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/bootstrap5-switch/js/bootstrap-switch-button.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/pace/pace.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-typeahead/src/bootstrap-typeahead.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/project/project.js') }}" type="module"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.4/xlsx.full.min.js"></script>
	@break
	@case('timesheet')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/clock-timepicker/jquery-clock-timepicker.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/timesheet/timesheet.js') }}" type="module"></script>
	@break
    @case('forecast')
	    <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/air-datepicker/assets/air-datepicker.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/clock-timepicker/jquery-clock-timepicker.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/forecast/forecast.js') }}" type="module"></script>
	@break
	@case('permission')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/permission/permission.js') }}"></script>
	@break
	@case('supplier')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/supplier/supplier.js') }}" type="module"></script>
	@break
	@case('asset')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/asset/asset.js') }}" type="module"></script>
		<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
	@break
	@case('payment_rule')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/payment_rule/payment_rule.js') }}" type="module"></script>
	@break
	@case('product')
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
        <script src="{{ assetv('assets/js/admin/product/product.js') }}" type="module"></script>
	@break
	@case('unit')
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
        <script src="{{ assetv('assets/js/admin/unit/unit.js') }}" type="module"></script>
	@break
	@case('subcontractor')
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
        <script src="{{ assetv('assets/js/admin/subcontractor/subcontractor.js') }}" type="module"></script>
	@break

	@case('docket')
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
        <script src="{{ assetv('assets/js/admin/docket/docket.js') }}" type="module"></script>
	@break

	@case('fueldocket')
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
        <script src="{{ assetv('assets/js/admin/fueldocket/docket.js') }}" type="module"></script>
	@break

    @case('document')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/document/document.js') }}" type="module"></script>
	@break
	@case('photo')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropzone/src/min/dropzone.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/photo/photo.js') }}" type="module"></script>
	@break
	@case('direct_debit')
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/direct_debit/debit.js') }}" type="module"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
	@break
    @case('spend_money')
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/spend_money/spend.js') }}" type="module"></script>
	@break
	@case('diary_product')
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/diaryProduct/diary_product.js') }}" type="module"></script>
	@break
    @case('receive_money')
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
        <script src="{{ assetv('assets/js/admin/receive_money/receive.js') }}" type="module"></script>
    @break
	@case('setting')
		<script src="{{ assetv('assets/js/admin/setting/setting.js') }}"></script>
	@break
	@case('diary')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/clock-timepicker/jquery-clock-timepicker.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-typeahead/src/bootstrap-typeahead.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/diary/diary.js') }}" type="module"></script>
	@break

    @case('receipt')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/air-datepicker/assets/air-datepicker.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/receipt/receipt.js') }}" type="module"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
	@break
	@case('expenseClaim')
	<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/expenseClaim/receipt.js') }}" type="module"></script>
	@break
	@case('leave')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/leave/leave.js') }}"></script>
	@break
    @case('invoice')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/air-datepicker/assets/air-datepicker.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/bootstrap5-switch/js/bootstrap-switch-button.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/pace/pace.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-typeahead/src/bootstrap-typeahead.js') }}"></script>
		<script src="https://unpkg.com/moment/moment.js"></script>
		<script src="{{ assetv('assets/js/admin/invoice/invoice.js') }}" type="module"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
	@break
	@case('invoice_listing')
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/air-datepicker/assets/air-datepicker.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/bootstrap5-switch/js/bootstrap-switch-button.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/pace/pace.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-typeahead/src/bootstrap-typeahead.js') }}"></script>
		<script src="https://unpkg.com/moment/moment.js"></script>
		<script src="{{ assetv('assets/js/admin/invoice/invoice.js') }}" type="module"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/select2/dist/js/select2.full.js') }}"></script>
	@break
    @case('projectReport')
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/air-datepicker/assets/air-datepicker.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/bootstrap5-switch/js/bootstrap-switch-button.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_plugins/pace/pace.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-typeahead/src/bootstrap-typeahead.js') }}"></script>
        <script src="https://unpkg.com/moment/moment.js"></script>
        @if($type=='claim_register')
            <script src="{{ assetv('assets/js/admin/report/project/claim_register.js') }}" type="module"></script>
        @elseif($type=='invoiceSummary')
            <script src="{{ assetv('assets/js/admin/report/project/invoice_summary.js') }}" type="module"></script>
        @elseif($type=='variationRegister')
            <script src="{{ assetv('assets/js/admin/report/project/variationRegister.js') }}" type="module"></script>
        @elseif($type=='EotRegister')
            <script src="{{ assetv('assets/js/admin/report/project/EotRegister.js') }}" type="module"></script>
        @elseif($type=='plantRegister')
            <script src="{{ assetv('assets/js/admin/report/project/plantRegister.js') }}" type="module"></script>
        @elseif($type=='labourRegister')
            <script src="{{ assetv('assets/js/admin/report/project/labourRegister.js') }}" type="module"></script>
        @elseif($type=='fieldDocRegister')
            <script src="{{ assetv('assets/js/admin/report/project/fieldDocRegister.js') }}" type="module"></script>
        @elseif($type=='claimProgressSchedule')
            <script src="{{ assetv('assets/js/admin/report/project/claimProgressSchedule.js') }}" type="module"></script>
        @elseif($type=='jcc')
            <script src="{{ assetv('assets/js/admin/report/project/jcc.js') }}" type="module"></script>
        @elseif($type=='projectForecasting')
            <script src="{{ assetv('assets/js/admin/report/project/projectForecasting.js') }}" type="module"></script>
        @endif
    @break
    @case('supplierReport')
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/air-datepicker/assets/air-datepicker.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/bootstrap5-switch/js/bootstrap-switch-button.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_plugins/pace/pace.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-typeahead/src/bootstrap-typeahead.js') }}"></script>
        <script src="https://unpkg.com/moment/moment.js"></script>
        <script src="{{ assetv('assets/js/admin/report/supplier/supplier.js') }}" type="module"></script>
	@break
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js')}}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js')}}"></script>
    	<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
        {{-- <script src="{{ assetv('assets/js/dataTables.buttons.min.js') }}"></script>
        <script src="{{ assetv('assets/js/buttons.bootstrap4.min.js') }}"></script>
        <script src="{{ assetv('assets/js/pdfmake.min.js') }}"></script> --}}
		<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js')}}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/apexcharts-bundle/dist/apexcharts.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/fullcalendar/fullcalendar.js') }}"></script>
        <script src="{{ assetv('assets/js/pages/calendar.js') }}"></script>
        <script src="{{ assetv('assets/js/pages/dashboard.js') }}"></script>
        @switch($type)
            @case('dashboard')
            @break
            @case('officeAsset')
                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
                <script src="{{ assetv('assets/js/admin/report/hr/assets.js') }}"></script>
            @break
            @case('leave')
                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
                <script src="{{ assetv('assets/js/admin/report/hr/leave.js') }}"></script>
            @break
            @case('employee')
                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
                <script src="{{ assetv('assets/js/admin/report/hr/employee.js') }}"></script>
            @break
            @case('timesheet')
            <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
            <script src="{{ assetv('assets/js/admin/report/hr/timesheet.js') }}"></script>
        @break
        @endswitch
    @break
    @case('cashflowReport')
    <script src="{{ assetv('assets/vendor/vendor_components/jquery-steps-master/build/jquery.steps.js') }}"></script>
    <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
    <script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/additional-methods.min.js') }}"></script>
    <script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
    <script src="{{ assetv('assets/vendor/vendor_components/air-datepicker/assets/air-datepicker.js') }}"></script>
    <script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
    <script src="{{ assetv('assets/vendor/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
    <script src="{{ assetv('assets/vendor/vendor_components/bootstrap5-switch/js/bootstrap-switch-button.min.js') }}"></script>
    <script src="{{ assetv('assets/vendor/vendor_components/sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.js') }}"></script>
    <script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
    <script src="{{ assetv('assets/vendor/vendor_plugins/pace/pace.min.js') }}"></script>
    <script src="{{ assetv('assets/vendor/vendor_plugins/bootstrap-typeahead/src/bootstrap-typeahead.js') }}"></script>
    <script src="https://unpkg.com/moment/moment.js"></script>
        @if($type=='invoice')
            <script src="{{ assetv('assets/js/admin/report/cashflow/invoice.js') }}" type="module"></script>
		@elseif($type=='invoice_listing')
            <script src="{{ assetv('assets/js/admin/report/cashflow/invoice.js') }}" type="module"></script>
        @elseif($type=='receipt')
            <script src="{{ assetv('assets/js/admin/report/cashflow/receipt.js') }}" type="module"></script>
        @elseif($type=='directDebit')
            <script src="{{ assetv('assets/js/admin/report/cashflow/direct_debit.js') }}" type="module"></script>
        @elseif($type=='spendMoney')
            <script src="{{ assetv('assets/js/admin/report/cashflow/spendMoney.js') }}" type="module"></script>
        @elseif($type=='receiveMoney')
            <script src="{{ assetv('assets/js/admin/report/cashflow/receiveMoney.js') }}" type="module"></script>
        @elseif($type=='dashboard')
            <script src="{{ assetv('assets/js/admin/report/cashflow/dashboard.js') }}" type="module"></script>
        @endif
    @break
	@case('HrReport')
		<script src="{{ assetv('assets/vendor/vendor_components/datatable/datatables.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/flatpickr/dist/flatpickr.min.js') }}"></script>
		<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/dropify/dist/js/dropify.min.js') }}"></script>
		<script src="{{ assetv('assets/vendor/vendor_components/jquery-validation-1.17.0/dist/jquery.validate.min.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/assets.js') }}"></script>
		<script src="{{ assetv('assets/js/admin/report/hr/employee.js') }}" type="module"></script>
		@case('timesheet')
			<script src="{{ assetv('assets/js/admin/report/hr/timesheet.js') }}" type="module"></script>
		@break
	@break
	@default
        <script src="{{ assetv('assets/vendor/vendor_components/apexcharts-bundle/dist/apexcharts.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/moment/min/moment.min.js') }}"></script>
        <script src="{{ assetv('assets/vendor/vendor_components/fullcalendar/fullcalendar.js') }}"></script>
        <script src="{{ assetv('assets/js/pages/calendar.js') }}"></script>
        <script src="{{ assetv('assets/js/pages/dashboard.js') }}"></script>
@endswitch

<!-- When user will submitted Leave form then this alert message show on top the leave list page -->
@if (Session::has('success'))
   <script>
         $.toast({
            heading: '',
            text: "{{  Session::get('success') }}",
            position: 'top-right',
            loaderBg: '#ff6849',
            icon: 'success',
            hideAfter: 3500,
            stack: 6,
         });
   </script>
@endif


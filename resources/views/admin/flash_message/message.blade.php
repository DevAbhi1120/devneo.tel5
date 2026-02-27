<!-- After submit ,update ,delete form then toast alert message occur top of the screen-->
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


@if (Session::has('error'))
   <script>
         $.toast({
            heading: '',
            text: "{{  Session::get('error') }}",
            position: 'top-right',
            loaderBg: '#ff1a1a',
            icon: 'error',
            hideAfter: 10000,
            stack: 6,
         });
   </script>
@endif
<!doctype html>
<html lang="en">
<head>
<!-- Basic Page Needs ======================== -->
<meta charset="utf-8">
<meta name="description" content="">
<meta name="author" content="">
<title>Email template</title>
<!-- FAVICON ================================================== -->
<link rel="shortcut icon" href="images/favicon.ico">
<style>
    body{margin: 0; padding:0;background-color: #EEEEEE; }
    .main-table{
        margin: 0px auto;
    }
</style>
</head>
<body>

    <div>
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
        
        <table cellpadding="0" cellspacing="0" style="width:100%;border:0px;background-color: #EEEEEE; font-family: Arial, Helvetica, sans-serif; font-size: 14px; color: #333; line-height:1.6;">
            <tr>
                <td style="padding: 2rem;">
                    <table  cellspacing="0" cellpadding="0" class="main-table" style="width:600px;border:0px;margin: 0px auto;">
                        @include('admin.email_template.email.mailtemplate.include.header')
                        @yield('content')
                        {{-- @include('admin.email_template.email.mailtemplate.include.footer') --}}
                    </table>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
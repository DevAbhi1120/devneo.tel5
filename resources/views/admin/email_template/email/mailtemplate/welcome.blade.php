@extends('admin.email_template.email.layouts.master')
@section('content')
 <!--[ BODY -->
 <tr>
    <td>
        <table  cellspacing="0" cellpadding="0" style="width:100%;background-color: #fff;boader:0px">

            <tr>
                <td width="20"></td>
                <td>
                    <table cellspacing="0" cellpadding="0"  style="width:100%;border:0px">

                        <!--[ COMMON CONTENT AREA -->
                        <tr>
                            <td>
                                <h3 style="font-size: 20px; font-weight: 500;color: #014a81;"> <strong>Hi {first_name} {last_name},</strong></h3>
                                <p><b>Welcome to Neo App</b></p>

                               <p>Thank you for choosing to join our community! We are excited to have you on board.
                                .</p>

                               <p>As promised, here are your login credentials: </p>
                               <p> Login Url: <a href="{{ env('APP_URL') }}">Login</a> </p>
                               <p> Email address: {email} </p>
                               <p> Password: {password}</p>
                              
                            </td>
                        </tr>
                        <!--] -->

                        <tr>
                            <td height="40"></td>
                        </tr>

                       
                        @include('admin.email_template.email.mailtemplate.include.signature')
                        <!--] -->
                    </table>
                </td>
                <td width="20"></td>
            </tr>
            
        </table>
    </td>
</tr>
<!--] -->
@endsection

<?php



namespace App\Http\Controllers\Field;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index(){
        return view('field.dashboard.dashboard');
    }

    public function logout(){
        Session::flush();
        Auth::logout();
        return redirect('/');
    } 
}


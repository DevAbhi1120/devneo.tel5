<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function index(){
        $managers = ['general manager'];
		if(Auth::check())
        {
            $user = Auth::user();
            $user = $user->roles->first();

            // if(Str::lower($user->name) == 'field staff'){
            //     return redirect()->intended('dashboard');
            // }else if(in_array(Str::lower($user->name),$managers)){
            //     return redirect()->intended('manager/dashboard');
            // }else if(Str::lower($user->name) == 'account'){
            //     return redirect()->intended('account/dashboard');
            // }
            // else if(Str::lower($user->name) == 'admin'){
            //     return redirect()->intended('admin/dashboard');
            // }
            // else if(Str::lower($user->name) == 'supervisor'){
            //     return redirect()->intended('supervisor/dashboard');
            // }
            // else if(Str::lower($user->name) == 'leading hand'){
            //     return redirect()->intended('leading-hand/dashboard');
            // }
            // else if(Str::lower($user->name) == 'contract administrator'){
            //     return redirect()->intended('contract/dashboard');
            // }
            // else if(Str::lower($user->name) == 'hseq officer'){
            //     return redirect()->intended('hseq/dashboard');
            // }
            // else if(Str::lower($user->name) == 'human resource manager'){
            //     return redirect()->intended('hr/dashboard');
            // }
            // else if(Str::lower($user->name) == 'account administrator'){
            //     return redirect()->intended('account-admin/dashboard');
            // }
            if(Str::lower($user->name) == 'field staff'){
                return redirect()->intended('dashboard');
            }
            else if(in_array(Str::lower($user->name),$managers)){
                return redirect()->intended('manager/dashboard');
            }
            else if(Str::lower($user->name) == 'account'){
                return redirect()->intended('account/dashboard');
            }
            else if(Str::lower($user->name) == 'construction manager'){
                return redirect()->intended('construction-manager/dashboard');
            }
            else if(Str::lower($user->name) == 'project manager'){
                return redirect()->intended('project-manager/dashboard');
            }
            else if(Str::lower($user->name) == 'project engineer'){
                return redirect()->intended('project-engineer/dashboard');
            }
            else if(Str::lower($user->name) == 'administrator'){
                return redirect()->intended('admin/dashboard');
            }
            else if(Str::lower($user->name) == 'supervisor'){
                return redirect()->intended('supervisor/dashboard');
            }
            else if(Str::lower($user->name) == 'leading hand'){
                return redirect()->intended('leading-hand/dashboard');
            }
            else if(Str::lower($user->name) == 'contract administrator'){
                return redirect()->intended('contract/dashboard');
            }
            else if(Str::lower($user->name) == 'hseq officer'){
                return redirect()->intended('hseq/dashboard');
            }
            else if(Str::lower($user->name) == 'human resource manager'){
                return redirect()->intended('hr/dashboard');
            }
            else if(Str::lower($user->name) == 'account administrator'){
                return redirect()->intended('account-admin/dashboard');
            }
        }
        return view('admin.login.login');
    }
    
    // public function login(Request $request)
    // {
    //     if ($request->isMethod('post')) {
    //         $request->validate([
    //             'user_email' => 'required',
    //             'user_password' => 'required',
    //         ]);

    //         $credentials = $request->only('user_email', 'user_password');
    //         if (Auth::attempt(['email' => $request->user_email,'password' => $request->user_password], false)){
    //             $user = Auth::user();
               
    //             $user = $user->roles->first();
    //             if($request->remember_me===null){
    //                 setcookie('login_email',$request->user_email,100);
    //                 setcookie('login_pass',$request->user_password,100);
    //              } else{
    //                 setcookie('login_email',$request->user_email,time()+60*60*24*100);
    //                 setcookie('login_pass',$request->user_password,time()+60*60*24*100);
    //              }

    //             if(Str::lower($user->name) == 'field staff'){
    //                 return redirect()->intended('dashboard');
    //             }
    //             else if(Str::lower($user->name) == 'construction manager'){
    //                 return redirect()->intended('construction-manager/dashboard');
    //             }
    //             else if(Str::lower($user->name) == 'project manager'){
    //                 return redirect()->intended('project-manager/dashboard');
    //             }
    //             else if(Str::lower($user->name) == 'project engineer'){
    //                 return redirect()->intended('project-engineer/dashboard');
    //             }
    //             else if(Str::lower($user->name) == 'general manager'){
    //                 return redirect()->intended('manager/dashboard');
    //             }
    //             else if(Str::lower($user->name) == 'construction manager'){
    //                 return redirect()->intended('manager/dashboard');
    //             }
    //             else if(Str::lower($user->name) == 'project engineer'){
    //                 return redirect()->intended('manager/dashboard');
    //             }
    //             else if(Str::lower($user->name) == 'account'){
    //                 return redirect()->intended('account/dashboard');
    //             }
    //             else if(Str::lower($user->name) == 'account administrator'){
    //                 return redirect()->intended('account-admin/dashboard');
    //             }
    //             else if(Str::lower($user->name) == 'supervisor'){
    //                 return redirect()->intended('supervisor/dashboard');
    //             }
    //             else if(Str::lower($user->name) == 'leading hand'){
    //                 return redirect()->intended('leading-hand/dashboard');
    //             }
    //             else if(Str::lower($user->name) == 'contract administrator'){
    //                 return redirect()->intended('contract/dashboard');
    //             }
    //             else if(Str::lower($user->name) == 'hseq officer'){
    //                 return redirect()->intended('hseq/dashboard');
    //             }
    //             else if(Str::lower($user->name) == 'human resource manager'){
    //                 return redirect()->intended('hr/dashboard');
    //             }

    //             return redirect()->intended('admin/dashboard');
    //         }

    //         return redirect()->back()->with('errorMsg', 'Login details are not valid');
    //     }else{
    //         return abort(404);
    //     }

    // }

    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'user_email' => 'required|email',
                'user_password' => 'required',
            ]);
            $credentials = $request->only('user_email', 'user_password');
            if (Auth::attempt(['email' => $request->user_email, 'password' => $request->user_password], $request->remember_me))
            {
                $timeout = config('session.lifetime') * 60;
                session(['last_activity' => time()]);
                
                $user = Auth::user();
                $roleName = Str::lower($user->roles->first()->name);
                $cookieDuration = $request->remember_me ? time() + 60 * 60 * 24 * 100 : 100;
                setcookie('login_email', $request->user_email, $cookieDuration, "/", "", false, true);
                setcookie('login_pass', $request->user_password, $cookieDuration, "/", "", false, true);
                $roleRedirects = [
                    'field staff' => 'dashboard',
                    'construction manager' => 'construction-manager/dashboard',
                    'project manager' => 'project-manager/dashboard',
                    'project engineer' => 'project-engineer/dashboard',
                    'general manager' => 'manager/dashboard',
                    'account' => 'account/dashboard',
                    'account administrator' => 'account-admin/dashboard',
                    'supervisor' => 'supervisor/dashboard',
                    'leading hand' => 'leading-hand/dashboard',
                    'contract administrator' => 'contract/dashboard',
                    'hseq officer' => 'hseq/dashboard',
                    'human resource manager' => 'hr/dashboard',
                ];
                if (array_key_exists($roleName, $roleRedirects)) {
                    return redirect()->intended($roleRedirects[$roleName]);
                }
                return redirect()->intended('admin/dashboard');
            }
            return redirect()->back()->with('errorMsg', 'Login details are not valid');
        }
        return abort(404);
    }

}

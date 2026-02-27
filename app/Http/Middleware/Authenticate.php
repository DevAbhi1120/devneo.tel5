<?php



namespace App\Http\Middleware;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;
class Authenticate extends Middleware
{
    /**

     * Get the path the user should be redirected to when they are not authenticated.

     *

     * @param  \Illuminate\Http\Request  $request

     * @return string|null

     */

    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) 
        {
            return url('/');
        }
    }

    public function handle($request, Closure $next, ...$guards)
    {
        $timeout = config('session.lifetime') * 60; 

        if (session()->has('last_activity') && (time() - session('last_activity') > $timeout)) {
            Auth::logout();
            session()->flush();
            
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Session expired due to inactivity.'], 401);
            }
            return redirect('/login')->with('errorMsg', 'Session expired due to inactivity.');
        }

        // Update the last activity timestamp
        session(['last_activity' => time()]);

        return parent::handle($request, $next, ...$guards);
    }

    protected function unauthenticated($request, array $guards) {

        if ($request->is('api/*')) {

            return response()->json(['message' => 'Unable to login.'], 401);

        }

        

        return parent::unauthenticated($request, $guards);

    }

    

    

    

}
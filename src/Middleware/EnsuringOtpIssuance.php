<?php

namespace Abolaradev\Otp\Middleware;

use Abolaradev\Otp\Facades\Otp;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class EnsuringOtpIssuance
{
    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @param  Closure  $next
     * @return Response
     */
    public function handle(Request $request, Closure $next ,string $purpose): Response
    {
        $recipient = Session::get('otp');

        if($recipient == null){
            abort(404);
        }

        $cacheKey = Otp::generateTokenKey($recipient , $purpose);

        if(Cache::has($cacheKey) == false ){
            abort(404);
        }
        
        return $next($request);
    }
}

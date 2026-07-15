<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NoCacheHeaders
{
    /**
     * Ushbu middleware sahifani har qanday brauzer, proksi yoki server darajasidagi
     * keshlashdan (LiteSpeed, Nginx, CDN va h.k.) butunlay chiqarib tashlaydi.
     * Natijada foydalanuvchi har doim bazadagi eng so'nggi holatni ko'radi.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }
}

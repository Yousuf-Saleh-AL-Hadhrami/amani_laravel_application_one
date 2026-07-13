<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
   public function handle(Request $request, Closure $next): Response
{
    // تغيير القيمة إلى 10 ليدخل الطلب داخل الشرط
    $x = 10; 

    if ($x == 10) {
        // 1. يطبع هذا السطر قبل الانتقال للراوت
        // dump("Step 3 => Before Route (Inside Middleware)");

        // 2. يمرر الطلب للراوت (هنا سيتم طباعة Step 4 داخل الراوت)
        $response = $next($request);

        // 3. يطبع هذا السطر بعد العودة من الراوت
        // dump("Step 5 => Middleware");

        return $response;
    }

    return abort(404);
}

}

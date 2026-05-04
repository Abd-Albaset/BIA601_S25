<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = array_keys(config('app.supported_locales'));
        $defaultLocale = config('app.locale');

        $locale = $request->route('locale');

        if ($locale) {

            if (in_array($locale, $supportedLocales)) {
                App::setLocale($locale);

            } else {
                $segments = $request->segments();

                $segments[0] = $defaultLocale;

                return Redirect::to(implode('/', $segments), 301); //(SEO Friendly)
            }
        } else {
            return Redirect::to('/en/products');
        }
        return $next($request);
    }
}

<?php

namespace Modules\CmsFrontend\Http\Middleware;

use App\Services\LocaleManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The /{locale}/... routes are registered for every configured language (config/locales.php), but a theme-only language
 * (`locales.theme_only`, e.g. Chinese for bandean-v2) is offered only while its theme is the public one. On any other
 * theme its addresses answer 404 instead of rendering the Vietnamese page under a /zh/ address.
 */
class EnsureLocaleOffered
{
    public function handle(Request $request, Closure $next, string $locale): Response
    {
        abort_unless(app(LocaleManager::class)->isSupported($locale), 404);

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED = ['tk', 'ru', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $requested = null;

        if ($request->query('lang') && in_array($request->query('lang'), self::SUPPORTED, true)) {
            $requested = $request->query('lang');
            if ($request->hasSession()) $request->session()->put('locale', $requested);
        }

        if ($request->hasSession() && $request->session()->has('locale')) {
            $requested = $request->session()->get('locale');
        }
        if (! $requested && $request->user()) {
            $requested = $request->user()->settings()->where('key', 'locale')->value('value');
        }

        if (! $requested && $request->is('api/*')) {
            $headerValue = $request->header('X-Locale') ?: $request->header('Accept-Language');
            $header = strtolower(substr(trim(explode(',', (string) $headerValue)[0]), 0, 2));
            $requested = in_array($header, self::SUPPORTED, true) ? $header : null;
        }

        $locale = in_array($requested, self::SUPPORTED, true) ? $requested : 'tk';
        App::setLocale($locale);

        $response = $next($request);

        // Compatibility translation for existing Blade templates that still contain literal Turkmen labels.
        if ($locale !== 'tk' && str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            $content = $response->getContent();
            if (is_string($content)) {
                $dictionary = trans('blade');
                if (is_array($dictionary)) {
                    $map = array_filter($dictionary, fn ($value) => is_string($value) && $value !== '');
                    $content = preg_replace_callback('/>([^<>]+)</u', function ($matches) use ($map) {
                        $text = $matches[1];
                        $trimmed = trim(html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                        if (! isset($map[$trimmed])) return $matches[0];
                        $leading = substr($text, 0, strlen($text) - strlen(ltrim($text)));
                        $trailing = substr($text, strlen(rtrim($text)));
                        return '>' . $leading . e($map[$trimmed]) . $trailing . '<';
                    }, $content) ?? $content;
                    $content = preg_replace_callback('/\b(placeholder|title|aria-label|alt)="([^"]*)"/u', function ($matches) use ($map) {
                        $value = html_entity_decode($matches[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        return isset($map[$value]) ? $matches[1] . '="' . e($map[$value]) . '"' : $matches[0];
                    }, $content) ?? $content;
                    $response->setContent($content);
                }
            }
        }

        if ($locale !== 'tk' && str_contains((string) $response->headers->get('Content-Type'), 'application/json')) {
            $payload = json_decode((string) $response->getContent(), true);
            if (is_array($payload)) {
                $dictionary = trans('blade');
                $translateMessages = function (&$value, $key = null) use (&$translateMessages, $dictionary): void {
                    if (is_array($value)) {
                        foreach ($value as $childKey => &$child) $translateMessages($child, (string) $childKey);
                        return;
                    }
                    if (is_string($value) && in_array($key, ['message', 'error', 'detail'], true) && isset($dictionary[$value])) {
                        $value = $dictionary[$value];
                    }
                };
                $translateMessages($payload);
                $response->setContent(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            }
        }

        return $response;
    }
}

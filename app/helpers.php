<?php

use App\Models\Setting;

/** A value from the admin settings, e.g. setting('site.name'). */
/** The "Call now" number while the admin panel has none. */
const CALL_NUMBER = '980-2025849';

function setting(string $key, mixed $default = null): mixed
{
    [$group, $path] = explode('.', $key, 2);

    return data_get(Setting::group($group), $path) ?? $default;
}

/** The address of a file saved by the admin panel. */
function media(?string $path): ?string
{
    return $path ? asset($path) : null;
}

/** A click-to-chat link with the message already written. */
function whatsapp(string $message = ''): string
{
    return 'https://wa.me/'.preg_replace('/\D/', '', (string) setting('site.whatsapp')).($message ? '?text='.rawurlencode($message) : '');
}

/** A Google map to show on the page: the point in the office's map link, or else its address. */
function map_embed(array $office): string
{
    $point = preg_match('~(?:!3d|[?&]q(?:uery)?=)(-?\d+\.\d+)(?:!4d|,|%2C)(-?\d+\.\d+)~i', (string) ($office['map'] ?? ''), $match) ? "$match[1],$match[2]" : $office['address'];

    return 'https://maps.google.com/maps?'.http_build_query(['q' => $point, 'z' => 16, 'output' => 'embed']);
}

/** Links typed in the admin panel: only site paths, web pages, phone and email links. */
function safe_link(?string $url): string
{
    return preg_match('~^(/(?![/\\\\])|#|https?://|tel:|mailto:)~i', (string) $url) ? $url : '/';
}

@php
    $analyticsSettings = app(\App\Services\SettingsService::class);
    $rawGaId = trim((string) $analyticsSettings->get('google_analytics_id', ''));
    $rawFbId = trim((string) $analyticsSettings->get('facebook_pixel_id', ''));
    $googleAnalyticsId = preg_match('/^([GU]A|GTM|AW)-[A-Za-z0-9-]+$/i', $rawGaId) ? $rawGaId : '';
    $facebookPixelId = preg_match('/^\d{5,30}$/', $rawFbId) ? $rawFbId : '';
@endphp

@if($googleAnalyticsId !== '')
    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($googleAnalyticsId) }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', @json($googleAnalyticsId));
    </script>
@endif

@if($facebookPixelId !== '')
    <!-- Facebook Pixel -->
    <script>
        !function (f, b, e, v, n, t, s) {
            if (f.fbq) return; n = f.fbq = function () {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
            n.queue = []; t = b.createElement(e); t.async = !0;
            t.src = v; s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', @json($facebookPixelId));
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id={{ urlencode($facebookPixelId) }}&amp;ev=PageView&amp;noscript=1" /></noscript>
@endif

{{-- Google AdSense ad unit. It takes no space until Google delivers an ad (see .ad-space in app.css). --}}
@if(config('services.adsense.enabled', false))
    <div class="ad-space">
        <ins class="adsbygoogle"
             style="display:block"
             data-ad-client="{{ config('services.adsense.client_id') }}"
             data-ad-slot="{{ $slot ?? config('services.adsense.slots.auto') }}"
             data-ad-format="auto"
             data-full-width-responsive="true"></ins>
        <script>
            (adsbygoogle = window.adsbygoogle || []).push({});
        </script>
    </div>
@endif

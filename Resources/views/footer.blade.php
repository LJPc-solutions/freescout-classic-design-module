{{-- The footer of layouts/app.blade.php in FreeScout 1.8.254, for the folder pages of a mailbox. --}}
<div class="footer" id="classic-design-footer">
    @if (!\Eventy::filter('footer.text', ''))
        &copy; 2018-{{ date('Y') }} <a href="{{ config('app.freescout_url') }}" target="blank">{{ \Config::get('app.name') }}</a> &mdash; {{ __('Free open source help desk & shared mailbox') }}
    @else
        {!! \Eventy::filter('footer.text', '') !!}
    @endif
    @if (Auth::user() && Auth::user()->isAdmin())
        <br/>
        <a href="{{ route('system') }}">{{ config('app.version') }}</a>
    @endif
</div>
{{-- Should a later FreeScout version show its own footer here again, this one goes. --}}
<script{!! \Helper::cspNonceAttr() !!}>(function () { var footer = document.getElementById('classic-design-footer'), app = document.getElementById('app'); if (!footer || !app) { return; } if (app.querySelector(':scope > .footer')) { footer.parentNode.removeChild(footer); } else { app.appendChild(footer); } })();</script>

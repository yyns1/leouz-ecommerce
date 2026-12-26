<tr>
    <td class="header">
        <a href="{{ $url }}" style="display: inline-block;">
            {{-- LOGO AYARI --}}
            @if(isset($settings) && $settings->header_logo)
                 {{-- Admin panelinden yüklenen logo varsa --}}
                 <img src="{{ asset($settings->header_logo) }}" class="logo" alt="LE OUZ" style="height: 60px; width: auto;">
            @else
                 {{-- MANUEL YOL (Senin klasöründeki logo) --}}
                 {{-- Dosya adın logo.png değilse burayı değiştir! --}}
                 <img src="{{ asset('img/core-img/Logo.png') }}" class="logo" alt="LE OUZ" style="height: 60px; width: auto;">
            @endif
        </a>
    </td>
</tr>
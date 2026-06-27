@php
    $orgName    = config('org.name');
    $orgSubtitle= config('org.subtitle');
    $orgAddress = config('org.address');
    $orgContact = config('org.contact');
    $canRenderImage = extension_loaded('gd');

    $logoFiles = [
        // Prioritas nama baru
        public_path('logo-IKSPI.png'),
        public_path('images/logo-IKSPI.png'),
        public_path('img/logo-IKSPI.png'),
        public_path('assets/logo-IKSPI.png'),
        // Nama lama yang sudah ada
        public_path('logo.png'),
        public_path('images/logo.png'),
        public_path('img/logo.png'),
        public_path('assets/logo.png'),
    ];
    $logoSrc = null;
    if ($canRenderImage) {
        foreach ($logoFiles as $f) {
            if (is_file($f)) {
                $type = pathinfo($f, PATHINFO_EXTENSION);
                $data = @file_get_contents($f);
                if ($data !== false) {
                    $logoSrc = 'data:image/'.($type ?: 'png').';base64,'.base64_encode($data);
                    break;
                }
            }
        }
    }
@endphp

<table style="width:100%; border-collapse:collapse; margin-bottom:10px;">
    <tr>
        <td style="width:92px; text-align:center; vertical-align:top; padding-top:2px;">
            @if($logoSrc && $canRenderImage)
                <img src="{{ $logoSrc }}" alt="Logo" style="width:74px; height:74px; object-fit:contain;">
            @else
                <div style="width:74px; height:74px; display:inline-block;"></div>
            @endif
        </td>
        <td style="text-align:center; vertical-align:top; padding:0 8px;">
            <div style="font-size:18px; font-weight:700; text-transform:uppercase; letter-spacing:0.6px; line-height:1.2;">
                {{ $orgName }}
            </div>
            @if(!empty($orgSubtitle))
                <div style="margin-top:2px; font-size:11.5px; font-weight:600; letter-spacing:0.2px;">
                    {{ $orgSubtitle }}
                </div>
            @endif
            @if(!empty($orgAddress))
                <div style="margin-top:5px; font-size:10.5px; line-height:1.4;">
                    {{ $orgAddress }}
                </div>
            @endif
            @if(!empty($orgContact))
                <div style="margin-top:2px; font-size:10.5px; line-height:1.4;">
                    {{ $orgContact }}
                </div>
            @endif
        </td>
        <td style="width:132px; vertical-align:top; text-align:right;">
            <div style="display:inline-block; min-width:118px; border:1px solid #cfd4dc; border-radius:4px; padding:6px 8px; text-align:left;">
                <div style="font-size:8.5px; text-transform:uppercase; letter-spacing:0.4px; color:#6b7280;">Dokumen</div>
                <div style="font-size:10px; font-weight:600; margin-top:1px;">Laporan Resmi</div>
                <div style="margin-top:4px; font-size:8.5px; text-transform:uppercase; letter-spacing:0.4px; color:#6b7280;">Tanggal Cetak</div>
                <div style="font-size:9.5px; font-weight:600; margin-top:1px;">{{ now()->format('d-m-Y H:i') }}</div>
            </div>
        </td>
    </tr>
</table>

<div style="border-top:2px solid #111827;"></div>
<div style="margin-top:3px; border-top:1px solid #9ca3af;"></div>

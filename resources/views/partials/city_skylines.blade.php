{{-- Soft muted skyline silhouettes — capitol dome vs metro skylines --}}
@php $skyline = $skyline ?? 'metro-ca'; @endphp

@if($skyline === 'capitol')
{{-- Classic capitol dome (Capital Town) --}}
<svg class="ms-city-skyline" viewBox="0 0 400 130" preserveAspectRatio="xMidYMax meet" focusable="false">
    {{-- side buildings --}}
    <rect x="0" y="88" width="42" height="42" fill="currentColor"/>
    <rect x="36" y="72" width="28" height="58" fill="currentColor"/>
    <rect x="58" y="80" width="34" height="50" fill="currentColor"/>
    <rect x="308" y="80" width="34" height="50" fill="currentColor"/>
    <rect x="336" y="72" width="28" height="58" fill="currentColor"/>
    <rect x="358" y="88" width="42" height="42" fill="currentColor"/>
    {{-- wings --}}
    <rect x="88" y="78" width="52" height="52" fill="currentColor"/>
    <rect x="260" y="78" width="52" height="52" fill="currentColor"/>
    {{-- main block --}}
    <rect x="130" y="70" width="140" height="60" fill="currentColor"/>
    {{-- colonnade top --}}
    <rect x="148" y="58" width="104" height="14" fill="currentColor"/>
    <rect x="156" y="48" width="88" height="12" fill="currentColor"/>
    {{-- dome --}}
    <path fill="currentColor" d="M170 48c0-28 18-42 30-42s30 14 30 42H170z"/>
    <rect x="194" y="8" width="12" height="14" fill="currentColor"/>
    <circle cx="200" cy="6" r="5" fill="currentColor"/>
</svg>

@elseif($skyline === 'metro-ny')
{{-- NYC skyline --}}
<svg class="ms-city-skyline" viewBox="0 0 400 130" preserveAspectRatio="xMidYMax meet" focusable="false">
    <rect x="0" y="95" width="28" height="35" fill="currentColor"/>
    <rect x="24" y="78" width="32" height="52" fill="currentColor"/>
    <rect x="52" y="88" width="26" height="42" fill="currentColor"/>
    <rect x="74" y="60" width="36" height="70" fill="currentColor"/>
    <rect x="106" y="72" width="24" height="58" fill="currentColor"/>
    {{-- Empire State --}}
    <rect x="128" y="28" width="30" height="102" fill="currentColor"/>
    <rect x="134" y="16" width="18" height="14" fill="currentColor"/>
    <rect x="140" y="4" width="6" height="14" fill="currentColor"/>
    <rect x="156" y="70" width="28" height="60" fill="currentColor"/>
    <rect x="180" y="55" width="40" height="75" fill="currentColor"/>
    <rect x="216" y="80" width="22" height="50" fill="currentColor"/>
    {{-- Freedom Tower --}}
    <rect x="236" y="18" width="34" height="112" fill="currentColor"/>
    <rect x="246" y="8" width="14" height="12" fill="currentColor"/>
    <rect x="268" y="62" width="30" height="68" fill="currentColor"/>
    <rect x="294" y="48" width="38" height="82" fill="currentColor"/>
    <rect x="328" y="75" width="26" height="55" fill="currentColor"/>
    <rect x="350" y="88" width="50" height="42" fill="currentColor"/>
</svg>

@elseif($skyline === 'metro-il')
{{-- Chicago: Willis + Hancock --}}
<svg class="ms-city-skyline" viewBox="0 0 400 130" preserveAspectRatio="xMidYMax meet" focusable="false">
    <rect x="0" y="92" width="30" height="38" fill="currentColor"/>
    <rect x="26" y="70" width="34" height="60" fill="currentColor"/>
    <rect x="56" y="82" width="28" height="48" fill="currentColor"/>
    {{-- Hancock-ish --}}
    <rect x="82" y="22" width="36" height="108" fill="currentColor"/>
    <polygon points="82,22 100,8 118,22" fill="currentColor"/>
    <rect x="116" y="58" width="28" height="72" fill="currentColor"/>
    <rect x="140" y="68" width="24" height="62" fill="currentColor"/>
    {{-- Willis Tower --}}
    <rect x="162" y="10" width="42" height="120" fill="currentColor"/>
    <rect x="170" y="2" width="10" height="10" fill="currentColor"/>
    <rect x="184" y="2" width="10" height="10" fill="currentColor"/>
    <rect x="202" y="48" width="32" height="82" fill="currentColor"/>
    <rect x="230" y="64" width="26" height="66" fill="currentColor"/>
    <rect x="252" y="36" width="40" height="94" fill="currentColor"/>
    <rect x="288" y="72" width="28" height="58" fill="currentColor"/>
    <rect x="312" y="54" width="36" height="76" fill="currentColor"/>
    <rect x="344" y="84" width="56" height="46" fill="currentColor"/>
</svg>

@elseif($skyline === 'metro-fl')
{{-- Miami coastal towers + palm --}}
<svg class="ms-city-skyline" viewBox="0 0 400 130" preserveAspectRatio="xMidYMax meet" focusable="false">
    <rect x="0" y="98" width="36" height="32" fill="currentColor"/>
    <rect x="30" y="78" width="30" height="52" fill="currentColor"/>
    <rect x="56" y="58" width="34" height="72" fill="currentColor"/>
    <rect x="86" y="70" width="26" height="60" fill="currentColor"/>
    <rect x="108" y="42" width="40" height="88" fill="currentColor"/>
    <rect x="144" y="62" width="28" height="68" fill="currentColor"/>
    <rect x="168" y="50" width="36" height="80" fill="currentColor"/>
    <rect x="200" y="68" width="24" height="62" fill="currentColor"/>
    <rect x="220" y="38" width="44" height="92" fill="currentColor"/>
    <rect x="260" y="56" width="30" height="74" fill="currentColor"/>
    <rect x="286" y="74" width="28" height="56" fill="currentColor"/>
    {{-- palm --}}
    <rect x="338" y="70" width="5" height="60" fill="currentColor"/>
    <path fill="currentColor" d="M340.5 72c-18-6-28-20-26-28 10 6 20 8 26 8 0-12 6-24 16-30-2 10 2 20 10 26-10 0-18 10-18 24h-8z"/>
    <rect x="352" y="90" width="48" height="40" fill="currentColor"/>
</svg>

@elseif($skyline === 'metro-tx')
{{-- Texas metro stepped towers --}}
<svg class="ms-city-skyline" viewBox="0 0 400 130" preserveAspectRatio="xMidYMax meet" focusable="false">
    <rect x="0" y="95" width="32" height="35" fill="currentColor"/>
    <rect x="28" y="78" width="30" height="52" fill="currentColor"/>
    <rect x="54" y="55" width="38" height="75" fill="currentColor"/>
    <rect x="88" y="68" width="26" height="62" fill="currentColor"/>
    <rect x="110" y="32" width="44" height="98" fill="currentColor"/>
    <rect x="120" y="20" width="24" height="14" fill="currentColor"/>
    <rect x="150" y="58" width="30" height="72" fill="currentColor"/>
    <rect x="176" y="44" width="48" height="86" fill="currentColor"/>
    <rect x="220" y="66" width="28" height="64" fill="currentColor"/>
    <rect x="244" y="28" width="40" height="102" fill="currentColor"/>
    <rect x="254" y="16" width="20" height="14" fill="currentColor"/>
    <rect x="280" y="52" width="34" height="78" fill="currentColor"/>
    <rect x="310" y="70" width="28" height="60" fill="currentColor"/>
    <rect x="334" y="84" width="66" height="46" fill="currentColor"/>
</svg>

@else
{{-- CA / default metro --}}
<svg class="ms-city-skyline" viewBox="0 0 400 130" preserveAspectRatio="xMidYMax meet" focusable="false">
    <rect x="0" y="96" width="34" height="34" fill="currentColor"/>
    <rect x="30" y="80" width="28" height="50" fill="currentColor"/>
    <rect x="54" y="64" width="36" height="66" fill="currentColor"/>
    <rect x="86" y="74" width="24" height="56" fill="currentColor"/>
    <rect x="106" y="40" width="42" height="90" fill="currentColor"/>
    <rect x="144" y="56" width="30" height="74" fill="currentColor"/>
    <rect x="170" y="48" width="38" height="82" fill="currentColor"/>
    <rect x="204" y="68" width="26" height="62" fill="currentColor"/>
    <rect x="226" y="34" width="46" height="96" fill="currentColor"/>
    <rect x="268" y="58" width="32" height="72" fill="currentColor"/>
    <rect x="296" y="72" width="28" height="58" fill="currentColor"/>
    <rect x="320" y="50" width="40" height="80" fill="currentColor"/>
    <rect x="356" y="88" width="44" height="42" fill="currentColor"/>
</svg>
@endif

@php
    $code = strtolower($code ?? 'default');
@endphp

<div class="sm-landmark-bg" aria-hidden="true">
@if($code === 'ca')
    {{-- California: Scenic Golden Gate Bridge + San Francisco Bay Hills --}}
    <svg viewBox="0 0 1440 480" preserveAspectRatio="xMidYMax slice" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="caHeroSky" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#EBF4FD"/>
                <stop offset="55%" stop-color="#DFEEFB"/>
                <stop offset="100%" stop-color="#FDE9DC"/>
            </linearGradient>
        </defs>
        <rect width="1440" height="480" fill="url(#caHeroSky)"/>
        <circle cx="840" cy="215" r="115" fill="#F26B3A" fill-opacity="0.16"/>
        <circle cx="840" cy="215" r="68" fill="#F26B3A" fill-opacity="0.24"/>
        {{-- Layered Bay Hills --}}
        <path d="M0 370 Q240 275 520 330 T1060 290 T1440 335 L1440 480 L0 480 Z" fill="#C2D8EE" opacity="0.88"/>
        <path d="M0 402 Q320 345 680 385 T1260 360 L1440 375 L1440 480 L0 480 Z" fill="#9BBCE0" opacity="0.9"/>
        {{-- Golden Gate Cables (Positioned cleanly across center-right) --}}
        <path d="M360 364 Q540 315 645 155 Q845 335 1045 155 Q1165 305 1380 364" stroke="#E25828" stroke-width="5" fill="none"/>
        <g stroke="#E25828" stroke-width="1.6" stroke-opacity="0.48">
            <line x1="695" y1="210" x2="695" y2="362"/><line x1="745" y1="252" x2="745" y2="362"/>
            <line x1="795" y1="278" x2="795" y2="362"/><line x1="845" y1="286" x2="845" y2="362"/>
            <line x1="895" y1="278" x2="895" y2="362"/><line x1="945" y1="252" x2="945" y2="362"/>
            <line x1="995" y1="210" x2="995" y2="362"/>
        </g>
        {{-- Iconic Golden Gate Towers --}}
        <g fill="#F26B3A">
            <rect x="632" y="142" width="10" height="278" rx="2"/>
            <rect x="654" y="142" width="10" height="278" rx="2"/>
            <rect x="632" y="176" width="32" height="9"/>
            <rect x="632" y="232" width="32" height="9"/>
            <rect x="632" y="288" width="32" height="9"/>
            <rect x="1032" y="142" width="10" height="278" rx="2"/>
            <rect x="1054" y="142" width="10" height="278" rx="2"/>
            <rect x="1032" y="176" width="32" height="9"/>
            <rect x="1032" y="232" width="32" height="9"/>
            <rect x="1032" y="288" width="32" height="9"/>
        </g>
        <rect x="300" y="356" width="1140" height="12" rx="3" fill="#D85A2D"/>
        <rect x="0" y="420" width="1440" height="60" fill="#1A4175" fill-opacity="0.82"/>
        <g stroke="#FFFFFF" stroke-width="2" stroke-opacity="0.32" stroke-linecap="round">
            <line x1="680" y1="444" x2="820" y2="444"/><line x1="920" y1="458" x2="1080" y2="458"/>
        </g>
    </svg>
@elseif($code === 'fl')
    {{-- Florida: Scenic Miami Beach Skyline + Coastal Palm Trees + Sunset --}}
    <svg viewBox="0 0 1440 480" preserveAspectRatio="xMidYMax slice" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="flHeroSky" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#EBF4FD"/>
                <stop offset="55%" stop-color="#E1EFFB"/>
                <stop offset="100%" stop-color="#FFEAD9"/>
            </linearGradient>
        </defs>
        <rect width="1440" height="480" fill="url(#flHeroSky)"/>
        <circle cx="835" cy="245" r="125" fill="#F26B3A" fill-opacity="0.18"/>
        <circle cx="835" cy="245" r="74" fill="#F26B3A" fill-opacity="0.28"/>
        <g fill="#1A4175">
            <rect x="540" y="255" width="52" height="165" rx="4" fill-opacity="0.68"/>
            <rect x="604" y="192" width="60" height="228" rx="4" fill-opacity="0.82"/>
            <polygon points="634,154 664,192 604,192" fill="#F26B3A"/>
            <rect x="676" y="228" width="48" height="192" rx="4" fill-opacity="0.72"/>
            <rect x="736" y="172" width="66" height="248" rx="4" fill-opacity="0.88"/>
            <rect x="814" y="216" width="56" height="204" rx="4" fill-opacity="0.76"/>
            <rect x="882" y="185" width="60" height="235" rx="4" fill-opacity="0.84"/>
            <rect x="954" y="242" width="52" height="178" rx="4" fill-opacity="0.68"/>
        </g>
        {{-- Coastal Palm Trees --}}
        <g fill="#0F2B4C" opacity="0.88">
            <path d="M510 426 Q526 322 556 232 L566 236 Q542 325 528 426 Z"/>
            <path d="M561 234 Q515 205 470 228 Q516 218 561 240 Z"/>
            <path d="M561 234 Q530 184 494 180 Q532 204 563 236 Z"/>
            <path d="M561 234 Q594 186 636 198 Q596 208 561 238 Z"/>
            <path d="M1260 426 Q1242 326 1214 242 L1204 246 Q1228 328 1242 426 Z"/>
            <path d="M1209 244 Q1160 218 1118 240 Q1164 230 1209 250 Z"/>
            <path d="M1209 244 Q1182 194 1146 190 Q1184 214 1211 246 Z"/>
            <path d="M1209 244 Q1246 198 1288 210 Q1248 220 1209 248 Z"/>
        </g>
        <rect x="0" y="420" width="1440" height="60" fill="#1A4175" fill-opacity="0.85"/>
        <path d="M0 434 Q140 420 280 434 T560 434 T840 434 T1120 434 T1440 434" stroke="#FFB08F" stroke-width="2.5" stroke-opacity="0.52" fill="none"/>
    </svg>
@elseif($code === 'tx')
    {{-- Texas: State Capitol Dome + Austin Skyline --}}
    <svg viewBox="0 0 1440 480" preserveAspectRatio="xMidYMax slice" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="txHeroSky" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#EBF4FD"/>
                <stop offset="100%" stop-color="#FDE9DC"/>
            </linearGradient>
        </defs>
        <rect width="1440" height="480" fill="url(#txHeroSky)"/>
        <circle cx="820" cy="230" r="120" fill="#F26B3A" fill-opacity="0.18"/>
        <path d="M0 375 Q300 315 620 355 T1220 328 L1440 352 L1440 480 L0 480 Z" fill="#C2D8EE" opacity="0.85"/>
        <g fill="#1A4175">
            <rect x="520" y="242" width="54" height="178" rx="4" fill-opacity="0.72"/>
            <rect x="588" y="198" width="62" height="222" rx="4" fill-opacity="0.82"/>
            <rect x="680" y="290" width="280" height="130" rx="4"/>
            <rect x="748" y="238" width="144" height="54"/>
            <path d="M768 238 C768 164 872 164 872 238 Z" fill="#F26B3A"/>
            <rect x="808" y="140" width="24" height="32" rx="3" fill="#D85A2D"/>
            <line x1="820" y1="112" x2="820" y2="142" stroke="#0F2B4C" stroke-width="3"/>
            <rect x="984" y="210" width="60" height="210" rx="4" fill-opacity="0.82"/>
            <rect x="1058" y="248" width="54" height="172" rx="4" fill-opacity="0.72"/>
        </g>
        <rect x="0" y="420" width="1440" height="60" fill="#0F2B4C" fill-opacity="0.86"/>
    </svg>
@elseif($code === 'ny')
    {{-- New York: Empire State + Manhattan & Brooklyn Bridge --}}
    <svg viewBox="0 0 1440 480" preserveAspectRatio="xMidYMax slice" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="nyHeroSky" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#EBF4FD"/>
                <stop offset="100%" stop-color="#FDE9DC"/>
            </linearGradient>
        </defs>
        <rect width="1440" height="480" fill="url(#nyHeroSky)"/>
        <circle cx="890" cy="215" r="115" fill="#F26B3A" fill-opacity="0.18"/>
        <g fill="#1A4175">
            <rect x="460" y="240" width="52" height="180" fill-opacity="0.7"/>
            <rect x="526" y="190" width="60" height="230" fill-opacity="0.82"/>
            <rect x="615" y="185" width="66" height="235"/>
            <rect x="628" y="152" width="40" height="35"/>
            <rect x="639" y="128" width="18" height="26"/>
            <line x1="648" y1="92" x2="648" y2="128" stroke="#F26B3A" stroke-width="3"/>
            <rect x="696" y="226" width="54" height="194" fill-opacity="0.76"/>
            <rect x="764" y="176" width="64" height="244" fill-opacity="0.86"/>
        </g>
        <path d="M720 368 Q880 310 970 202 Q1115 322 1260 202 Q1340 290 1440 338" stroke="#F26B3A" stroke-width="4" fill="none"/>
        <g fill="#0F2B4C">
            <rect x="954" y="196" width="34" height="224" rx="3"/>
            <rect x="1244" y="196" width="34" height="224" rx="3"/>
        </g>
        <rect x="680" y="362" width="760" height="10" fill="#F26B3A"/>
        <rect x="0" y="420" width="1440" height="60" fill="#0F2B4C" fill-opacity="0.86"/>
    </svg>
@elseif($code === 'il')
    {{-- Illinois: Chicago Willis Tower + Lakefront Skyline --}}
    <svg viewBox="0 0 1440 480" preserveAspectRatio="xMidYMax slice" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect width="1440" height="480" fill="#EBF4FD"/>
        <circle cx="850" cy="225" r="115" fill="#F26B3A" fill-opacity="0.18"/>
        <g fill="#1A4175">
            <rect x="520" y="238" width="58" height="182" fill-opacity="0.74"/>
            <rect x="592" y="192" width="62" height="228" fill-opacity="0.82"/>
            <rect x="672" y="156" width="78" height="264" fill="#0F2B4C"/>
            <rect x="686" y="132" width="50" height="26" fill="#0F2B4C"/>
            <line x1="700" y1="86" x2="700" y2="132" stroke="#F26B3A" stroke-width="3"/>
            <line x1="722" y1="86" x2="722" y2="132" stroke="#F26B3A" stroke-width="3"/>
            <rect x="768" y="218" width="62" height="202" fill-opacity="0.8"/>
            <polygon points="848,420 864,174 914,174 930,420" fill="#0F2B4C" fill-opacity="0.88"/>
            <rect x="948" y="232" width="58" height="188" fill-opacity="0.74"/>
        </g>
        <rect x="0" y="420" width="1440" height="60" fill="#0F2B4C" fill-opacity="0.86"/>
    </svg>
@else
    {{-- Default Scenic Statewide Skyline + Rolling Hills + Route Arc --}}
    <svg viewBox="0 0 1440 480" preserveAspectRatio="xMidYMax slice" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="defHeroSky" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#EBF4FD"/>
                <stop offset="100%" stop-color="#FDE9DC"/>
            </linearGradient>
        </defs>
        <rect width="1440" height="480" fill="url(#defHeroSky)"/>
        <circle cx="860" cy="225" r="115" fill="#F26B3A" fill-opacity="0.18"/>
        <path d="M0 368 Q280 288 600 342 T1200 308 L1440 340 L1440 480 L0 480 Z" fill="#C2D8EE" opacity="0.88"/>
        <g fill="#1A4175">
            <rect x="560" y="246" width="54" height="174" rx="4" fill-opacity="0.72"/>
            <rect x="628" y="198" width="62" height="222" rx="4" fill-opacity="0.84"/>
            <rect x="704" y="226" width="52" height="194" rx="4" fill-opacity="0.76"/>
            <rect x="770" y="176" width="68" height="244" rx="4"/>
            <rect x="852" y="220" width="56" height="200" rx="4" fill-opacity="0.8"/>
        </g>
        <path d="M420 388 Q740 300 1060 352 T1390 326" stroke="#F26B3A" stroke-width="3" stroke-dasharray="8 8" fill="none"/>
        <rect x="0" y="420" width="1440" height="60" fill="#0F2B4C" fill-opacity="0.86"/>
    </svg>
@endif
</div>

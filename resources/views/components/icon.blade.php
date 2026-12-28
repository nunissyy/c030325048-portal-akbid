@props(['name', 'class' => 'w-5 h-5'])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('health_and_safety')
            <path d="M12 3 5 6v5c0 4.5 2.9 8.1 7 10 4.1-1.9 7-5.5 7-10V6l-7-3Z" />
            <path d="M12 8v6M9 11h6" />
            @break
        @case('location_on')
            <path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z" />
            <circle cx="12" cy="10" r="2.5" />
            @break
        @case('verified')
            <path d="m12 3 2.2 2.1 3 .4.4 3L20 12l-2.4 3.5-.4 3-3 .4L12 21l-2.2-2.1-3-.4-.4-3L4 12l2.4-3.5.4-3 3-.4L12 3Z" />
            <path d="m9 12 2 2 4-4" />
            @break
        @case('call')
            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2Z" />
            @break
        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <path d="m3 7 9 6 9-6" />
            @break
        @case('schedule')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3 2" />
            @break
        @case('arrow_forward')
            <path d="M5 12h14M13 6l6 6-6 6" />
            @break
        @case('arrow_back')
            <path d="M19 12H5M11 18l-6-6 6-6" />
            @break
        @case('chevron_right')
            <path d="m9 6 6 6-6 6" />
            @break
        @case('chevron_left')
            <path d="m15 6-6 6 6 6" />
            @break
        @case('search')
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-3.5-3.5" />
            @break
        @case('menu')
            <path d="M4 7h16M4 12h16M4 17h16" />
            @break
        @case('close')
            <path d="M6 6l12 12M18 6 6 18" />
            @break
        @case('pregnant_woman')
            <circle cx="12" cy="5" r="2" />
            <path d="M10 9v5h3l2 5h-2l-1.5-3H9v4H7V9h3Z" />
            @break
        @case('clinical_notes')
            <path d="M8 4h8v3H8z" />
            <path d="M7 5H5v16h14V5h-2" />
            <path d="M9 11h6M9 15h6M9 19h4" />
            @break
        @case('school')
            <path d="m3 9 9-5 9 5-9 5-9-5Z" />
            <path d="M7 11.5V16c1.4 1.3 3 2 5 2s3.6-.7 5-2v-4.5" />
            <path d="M21 9v5" />
            @break
        @case('check')
            <path d="m5 12 4.5 4.5L19 7" />
            @break
        @case('users')
            <circle cx="9" cy="8" r="3" />
            <path d="M3 20a6 6 0 0 1 12 0" />
            <path d="M16 5.5a3 3 0 0 1 0 5.5M17 14a5 5 0 0 1 4 5" />
            @break
        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="2" />
            <path d="M8 3v4M16 3v4M3 10h18" />
            @break
        @case('heart')
            <path d="M20.8 5.6a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.7a5 5 0 1 0-7.1 7.1L12 21l8.8-8.3a5 5 0 0 0 0-7.1Z" />
            @break
        @case('info')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 11v6M12 7.5v.5" />
            @break
        @case('target')
            <circle cx="12" cy="12" r="9" />
            <circle cx="12" cy="12" r="5" />
            <circle cx="12" cy="12" r="1" />
            @break
        @case('dashboard')
            <rect x="3" y="3" width="7" height="9" rx="1.5" />
            <rect x="14" y="3" width="7" height="5" rx="1.5" />
            <rect x="14" y="12" width="7" height="9" rx="1.5" />
            <rect x="3" y="16" width="7" height="5" rx="1.5" />
            @break
        @case('newspaper')
            <path d="M4 5h13a2 2 0 0 1 2 2v12H6a2 2 0 0 1-2-2V5Z" />
            <path d="M19 9h1a1 1 0 0 1 1 1v7a2 2 0 0 1-2 2" />
            <path d="M8 9h7M8 13h7M8 17h4" />
            @break
        @case('campaign')
            <path d="m3 11 15-7v16l-15-7v-2Z" />
            <path d="M8 13v5a2 2 0 0 0 4 0v-3" />
            @break
        @case('volunteer_activism')
            <path d="M12 8.5c-1-1.6-3.6-2.4-5.4-.8-1.6 1.5-1.6 4 .1 5.5L12 18l5.3-4.8c1.7-1.5 1.7-4 .1-5.5-1.8-1.6-4.4-.8-5.4.8Z" />
            <path d="M8 21h8" />
            @break
        @case('open_in_new')
            <path d="M14 4h6v6M20 4l-9 9" />
            <path d="M18 14v4a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4" />
            @break
        @case('logout')
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
            <path d="m16 17 5-5-5-5M21 12H9" />
            @break
        @case('login')
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
            <path d="m10 17 5-5-5-5M15 12H3" />
            @break
        @case('lock')
            <rect x="4" y="10" width="16" height="11" rx="2" />
            <path d="M8 10V7a4 4 0 0 1 8 0v3" />
            @break
        @case('visibility')
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
            <circle cx="12" cy="12" r="3" />
            @break
        @case('visibility_off')
            <path d="m3 3 18 18" />
            <path d="M10.6 5.2A10.6 10.6 0 0 1 12 5c6.5 0 10 7 10 7a16.6 16.6 0 0 1-3.1 4.3M6.2 6.2A16.7 16.7 0 0 0 2 12s3.5 7 10 7c1.6 0 3-.4 4.3-1" />
            <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" />
            @break
        @case('add')
            <path d="M12 5v14M5 12h14" />
            @break
        @default
            <circle cx="12" cy="12" r="9" />
            <path d="M12 8v5M12 16h.01" />
    @endswitch
</svg>

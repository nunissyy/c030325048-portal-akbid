<footer class="bg-primary text-on-primary">
    <div class="mx-auto max-w-6xl px-4 pb-6 pt-10 sm:px-6 sm:pb-gutter-lg sm:pt-gutter-xl lg:px-8">
        <div class="grid grid-cols-1 gap-y-gutter-lg pb-gutter-lg md:grid-cols-12 md:gap-x-gutter-xl">
            {{-- Kolom 1: Identitas Kampus --}}
            <div class="flex min-w-0 flex-col gap-3.5 md:col-span-5">
                <div class="flex items-center gap-2">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-tertiary text-on-tertiary">
                        <x-icon name="health_and_safety" class="w-5 h-5" />
                    </span>
                    <div class="flex flex-col">
                        <span class="font-label text-label-sm uppercase tracking-wider text-on-primary">Akademi Kebidanan</span>
                        <span class="font-headline text-title-lg leading-tight text-on-primary">Cendekia Medika</span>
                    </div>
                </div>

                <div class="flex max-w-sm items-start gap-2.5 pt-0.5">
                    <x-icon name="location_on" class="mt-0.5 w-5 h-5 shrink-0 text-tertiary" />
                    <p class="font-body text-body-sm leading-relaxed text-on-primary">
                        Jl. Brigjen H. Hasan Basri No. 48, Banjarmasin Utara, Kota Banjarmasin, Kalimantan Selatan 70123
                    </p>
                </div>

                <div class="flex items-start gap-2.5">
                    <x-icon name="verified" class="mt-0.5 w-5 h-5 shrink-0 text-tertiary" />
                    <p class="inline-block rounded-md border border-tertiary/40 bg-primary-hover px-2.5 py-1 font-label text-label-sm text-on-primary">
                        Terakreditasi Baik Sekali • SK LAM-PTKes No. 0412/2025
                    </p>
                </div>
            </div>

            {{-- Kolom 2: Tautan Sistem Informasi --}}
            <div class="flex min-w-0 flex-col gap-3.5 md:col-span-3">
                <div class="flex flex-col gap-1.5">
                    <h3 class="font-title text-title-md text-on-primary">Layanan Akademik</h3>
                    <span class="h-0.5 w-8 rounded-full bg-tertiary" aria-hidden="true"></span>
                </div>
                <ul class="flex flex-col gap-2">
                    @forelse ($tautanAkademik as $tautan)
                        <li>
                            <a href="{{ filled($tautan->url) ? $tautan->url : '#' }}"
                               class="font-body text-body-sm text-on-primary underline-offset-4 transition-all duration-150 hover:underline hover:decoration-tertiary">
                                {{ $tautan->label }}
                            </a>
                        </li>
                    @empty
                        <li class="font-body text-body-sm text-on-primary/80">Belum ada tautan akademik.</li>
                    @endforelse

                    @foreach ($tautanLain as $tautan)
                        <li>
                            <a href="{{ filled($tautan->url) ? $tautan->url : '#' }}"
                               class="font-body text-body-sm text-on-primary underline-offset-4 transition-all duration-150 hover:underline hover:decoration-tertiary">
                                {{ $tautan->label }}
                            </a>
                        </li>
                    @endforeach

                    <li>
                        <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
                           class="font-body text-body-sm text-on-primary underline-offset-4 transition-all duration-150 hover:underline hover:decoration-tertiary">
                            Portal Admin
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Kolom 3: Hubungi Kami --}}
            <div class="flex min-w-0 flex-col gap-3.5 md:col-span-4">
                <div class="flex flex-col gap-1.5">
                    <h3 class="font-title text-title-md text-on-primary">Hubungi Kami</h3>
                    <span class="h-0.5 w-8 rounded-full bg-tertiary" aria-hidden="true"></span>
                </div>

                <div class="flex flex-col gap-2">
                    <div class="flex items-center gap-2.5">
                        <x-icon name="call" class="w-5 h-5 shrink-0 text-tertiary" />
                        <p class="font-body text-body-sm text-on-primary tabular-nums">(0511) 3304-812</p>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <x-icon name="mail" class="w-5 h-5 shrink-0 text-tertiary" />
                        <p class="min-w-0 break-all font-body text-body-sm text-on-primary">info@cendekiamedika.ac.id</p>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <x-icon name="schedule" class="w-5 h-5 shrink-0 text-tertiary" />
                        <p class="font-body text-body-sm text-on-primary">Senin–Jumat, 08.00–16.00 WITA</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <a href="{{ optional($tautanSosial->get('Instagram'))->url ?: '#' }}" aria-label="Instagram Akbid Cendekia Medika" class="flex h-9 w-9 items-center justify-center rounded-md border border-on-primary/20 bg-on-primary/10 text-on-primary transition-all duration-150 hover:-translate-y-0.5 hover:border-tertiary hover:bg-tertiary hover:text-on-tertiary">
                        <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.8A3.95 3.95 0 0 0 3.8 7.75v8.5a3.95 3.95 0 0 0 3.95 3.95h8.5a3.95 3.95 0 0 0 3.95-3.95v-8.5a3.95 3.95 0 0 0-3.95-3.95h-8.5ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 1.8a3.2 3.2 0 1 0 0 6.4 3.2 3.2 0 0 0 0-6.4Zm5.25-2.15a1.15 1.15 0 1 1 0 2.3 1.15 1.15 0 0 1 0-2.3Z"/></svg>
                    </a>
                    <a href="{{ optional($tautanSosial->get('Facebook'))->url ?: '#' }}" aria-label="Facebook Akbid Cendekia Medika" class="flex h-9 w-9 items-center justify-center rounded-md border border-on-primary/20 bg-on-primary/10 text-on-primary transition-all duration-150 hover:-translate-y-0.5 hover:border-tertiary hover:bg-tertiary hover:text-on-tertiary">
                        <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 22v-8h2.7l.4-3.1h-3.1V8.9c0-.9.25-1.5 1.54-1.5h1.64V4.62c-.28-.04-1.26-.12-2.4-.12-2.38 0-4 1.45-4 4.12v2.28H7.6V14h2.68v8h3.22Z"/></svg>
                    </a>
                    <a href="{{ optional($tautanSosial->get('YouTube'))->url ?: '#' }}" aria-label="YouTube Akbid Cendekia Medika" class="flex h-9 w-9 items-center justify-center rounded-md border border-on-primary/20 bg-on-primary/10 text-on-primary transition-all duration-150 hover:-translate-y-0.5 hover:border-tertiary hover:bg-tertiary hover:text-on-tertiary">
                        <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.95C17.93 4.78 12 4.78 12 4.78s-5.93 0-7.64.46A2.75 2.75 0 0 0 2.42 7.2 28.6 28.6 0 0 0 1.96 12a28.6 28.6 0 0 0 .46 4.81 2.75 2.75 0 0 0 1.94 1.95c1.71.46 7.64.46 7.64.46s5.93 0 7.64-.46a2.75 2.75 0 0 0 1.94-1.95A28.6 28.6 0 0 0 22.04 12a28.6 28.6 0 0 0-.46-4.81ZM9.98 15.02V8.98L15.22 12l-5.24 3.02Z"/></svg>
                    </a>
                    <a href="{{ optional($tautanSosial->get('WhatsApp Layanan PMB'))->url ?: '#' }}" aria-label="WhatsApp Layanan PMB" class="flex h-9 w-9 items-center justify-center rounded-md border border-on-primary/20 bg-on-primary/10 text-on-primary transition-all duration-150 hover:-translate-y-0.5 hover:border-tertiary hover:bg-tertiary hover:text-on-tertiary">
                        <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2a9.94 9.94 0 0 0-8.48 15.16L2 22l4.98-1.52A9.94 9.94 0 1 0 12.04 2Zm5.8 14.08c-.25.7-1.44 1.34-2 1.42-.52.08-1.18.12-1.9-.12-.44-.14-1-.33-1.72-.64-3.03-1.31-5-4.38-5.15-4.58-.15-.2-1.23-1.64-1.23-3.13 0-1.49.78-2.22 1.06-2.52.28-.3.6-.38.8-.38h.58c.19 0 .44-.07.68.52.25.6.85 2.08.92 2.23.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.54-.15.15-.3.31-.13.61.18.3.78 1.29 1.68 2.09 1.15 1.03 2.13 1.35 2.43 1.5.3.15.48.13.65-.08.18-.2.75-.87.95-1.17.2-.3.4-.25.68-.15.28.1 1.76.83 2.06.98.3.15.5.22.58.35.07.12.07.72-.18 1.42Z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-2 border-t border-on-primary/20 pt-gutter-md sm:flex-row sm:items-center sm:justify-between">
            <p class="font-body text-body-sm text-on-primary">
                © 2026 Akademi Kebidanan Cendekia Medika. Seluruh hak cipta dilindungi.
            </p>
            <p class="font-label text-label-sm text-on-primary/80">Proyek UAS, data contoh</p>
        </div>
    </div>
</footer>

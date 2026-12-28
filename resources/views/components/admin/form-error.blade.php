@if ($errors->any())
    <div role="alert" class="rounded-md border border-error/40 bg-error/5 px-4 py-3">
        <p class="font-label text-label-md text-error">Periksa kembali isian formulir:</p>
        <ul class="mt-1 list-inside list-disc font-body text-body-sm text-error">
            @foreach ($errors->all() as $galat)
                <li>{{ $galat }}</li>
            @endforeach
        </ul>
    </div>
@endif

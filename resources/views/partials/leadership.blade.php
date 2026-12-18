@php
$leaderPhotos = [
'Udoh Roudotul Jannah' => 'Pas_Foto_1.png',
'Jazi Munjazi' => 'pas_foto_4.png',
'Siti Nani Nurbaeti' => 'Pas_Foto_2.png',
'Farrahnugraha Makkuraga' => 'Pas_Foto_3.png',
'Asaduddin Abdullah' => 'pas_foto_5.png',
];
@endphp

<section class="leadership section-space">
    <div class="section-shell">
        <p class="eyebrow text-center">
            {{ __('The people behind the insight') }}
        </p>
        <h2 class="section-title text-center">
            {{ __('LEADERSHIP') }}
        </h2>
        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3 mt-14">
            @foreach($shared['leaders'] as $leader)
            <article class="leader-card">
                <img
                    class="leader-monogram object-cover object-top"
                    src="{{ asset('images/' . $leaderPhotos[$leader[0]]) }}"
                    alt="{{ $leader[0] }}"
                    width="65"
                    height="65"
                    loading="lazy">
                <h3>{{ $leader[0] }}</h3>
                <p class="leader-role">{{ __($leader[1]) }}</p>
                <p>{{ __($leader[2]) }}</p>
                <p class="mt-4">{{ __($leader[3]) }}</p>
            </article>
            @endforeach
        </div>
    </div>
</section>
# {{ $announcement->title }}
<br>

Halo {{ $user->name }}, Anda menerima pengumuman baru dari pelatih. Berikut adalah rinciannya:

@component('mail::panel')
    {!! nl2br(e($announcement->content)) !!}
@endcomponent

Waktu Publikasi: {{ optional($announcement->published_at)->format('d M Y H:i') ?? '-' }}

<br>
Terima kasih,
<br>
{{ config('app.name') }}
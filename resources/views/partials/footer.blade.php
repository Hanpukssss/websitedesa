@php
    $footer = $footer ?? ($content['footer'] ?? []);
@endphp

<footer id="kontak">
    <div class="footer-container">
        <div class="footer-left footer-left-row">
            <img src="{{ asset('assets/Images/logo Kediri.png') }}" alt="Logo Desa Pesing" class="footer-logo" loading="lazy">
            <div class="footer-text">
                <h3>{{ $footer['title'] ?? 'Pemerintah Desa Pesing' }}</h3>
                <p>{{ $footer['address'] ?? 'Jl. Semeru, Wonorenggo, Pesing, Kec. Purwoasri, Kabupaten Kediri, Jawa Timur 64154.' }}</p>
            </div>
        </div>
        <div class="footer-middle">
            <h3>Hubungi Kami</h3>
            <p class="footer-contact-item"><span class="icon">&#128222;</span> {{ $footer['phone'] ?? '082150208664' }}</p>
            <p class="footer-contact-item"><span class="icon">&#128231;</span> {{ $footer['email'] ?? 'Pesing' }}</p>
            <div class="social-icons">
                @foreach (($footer['social_links'] ?? []) as $social)
                    <a href="{{ $social['url'] ?? '#' }}" aria-label="{{ $social['label'] ?? 'Sosial media' }}" target="_blank" rel="noopener">
                        {{ $social['icon'] ?? ($social['label'] ?? 'SM') }}
                    </a>
                @endforeach
            </div>
        </div>
        <div class="footer-middle">
            <h3>Nomor Telepon Penting</h3>
            @foreach (($footer['important_numbers'] ?? []) as $number)
                @php
                    $number = is_array($number) ? $number : ['label' => $number, 'url' => '#'];
                @endphp
                <a href="{{ $number['url'] ?? '#' }}" class="footer-link" target="_blank" rel="noopener">{{ $number['label'] ?? 'Kontak penting' }}</a>
            @endforeach
        </div>
        <div class="footer-right">
            <h3>Jelajahi</h3>
            @foreach (($footer['links'] ?? []) as $link)
                <a href="{{ $link['url'] ?? '#' }}" class="footer-link">{{ $link['label'] ?? 'Link' }}</a>
            @endforeach
        </div>
    </div>
    <p class="footer-bottom">{{ $footer['copyright'] ?? '© 2025 Powered by PMM Universitas Muhammadiyah Malang' }}</p>
</footer>

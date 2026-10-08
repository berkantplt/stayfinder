@extends('layouts.app')
@section('title', 'Kayıt Ol — turXtur')

@section('content')
{{-- Tam ekran fotoğraf zemini (partials.auth-background) bu sayfada BİLEREK yok:
     fotoğraf kartın sol panelinde, sayfa zemini sade kalıyor.
     Giriş / şifre sayfaları eski zeminde — onlar ayrı karar.

     Bu sayfa YALNIZ bireysel (gezgin) kaydıdır. Acenta başvurusu ayrı sayfada
     (/acenta-kayit, auth/agency-register) — eskiden ikisi aynı formda
     Bireysel/Acenta anahtarıyla duruyordu, 2026-10-08'de ayrıldı.
     Ortak kart stili: auth/_kayit-stil. --}}

<div class="container kayit-sayfa">
    <div class="kayit-kart">
        <aside class="kayit-gorsel">
            <div class="kayit-gorsel__ic">
                <span class="kayit-gorsel__cizgi"></span>
                <h2>Yeni rotalar,<br>yeni hikâyeler.</h2>
                <p>Bir sonraki seyahatin burada başlasın.</p>
                <ul>
                    <li>
                        <span class="kayit-tik" aria-hidden="true">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                        Turları karşılaştır
                    </li>
                    <li>
                        <span class="kayit-tik" aria-hidden="true">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                        Favorilerini sakla
                    </li>
                </ul>
            </div>

            {{-- İnce neon şerit: fotoğraf paneli ile formun birleştiği dikey ek
                 yerinde durur; 980px altında yatay hale gelir (bkz. _kayit-stil). --}}
            <span class="kayit-neon" aria-hidden="true"></span>
        </aside>

        <div class="kayit-form">
            <h1 id="register-title">Hesabını oluştur</h1>
            <p class="kayit-form__alt">Ücretsiz katıl, sana uyan turları keşfet.</p>

            @include('partials.form-errors', ['style' => 'margin-bottom:22px;'])

            <form method="POST" action="{{ route('register.post') }}" id="register-form">
                @csrf
                {{-- Bağlam (giriş sayfasıyla aynı): kayıt sonrası aynı tura dönüş + bekleyen favori --}}
                <input type="hidden" name="next" value="{{ \App\Support\LoginReturn::safePath(request('next')) }}">
                <input type="hidden" name="favori" value="{{ ctype_digit((string) request('favori')) ? request('favori') : '' }}">

                <div class="kayit-alan">
                    <label for="name">Ad Soyad</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Adınız ve soyadınız">
                </div>

                <div class="kayit-alan">
                    <label for="email">E-posta</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="ornek@eposta.com">
                </div>

                <div class="kayit-ikili">
                    <div class="kayit-alan kayit-sifre">
                        <label for="password">Şifre</label>
                        <input type="password" id="password" name="password" required autocomplete="new-password" placeholder="En az 8 karakter">
                        <button type="button" class="kayit-goz" data-sifre-hedef="password" aria-label="Şifreyi göster" aria-pressed="false">
                            @include('partials.icon-eye')
                        </button>
                    </div>

                    <div class="kayit-alan kayit-sifre">
                        <label for="password_confirmation">Şifre tekrar</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Şifreyi tekrar yazın">
                        <button type="button" class="kayit-goz" data-sifre-hedef="password_confirmation" aria-label="Şifre tekrarını göster" aria-pressed="false">
                            @include('partials.icon-eye')
                        </button>
                    </div>
                </div>

                <button type="submit" class="kayit-gonder">
                    <span>Ücretsiz hesap oluştur</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h13M13 6l6 6-6 6"/></svg>
                </button>
            </form>

            {{-- Sosyal kayıt yalnız bireysel hesap içindir; acenta sayfasında yok. --}}
            @include('partials.social-auth-buttons', ['mode' => 'register'])

            <div class="kayit-giris">
                Zaten hesabın var mı? <a href="{{ route('login', array_filter(['next' => \App\Support\LoginReturn::safePath(request('next')), 'favori' => ctype_digit((string) request('favori')) ? request('favori') : null])) }}">Giriş yap</a>
            </div>
            <div class="kayit-giris kayit-giris--ikincil">
                Acenta mısınız? <a href="{{ route('agency.register') }}">Acenta başvurusu yapın</a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
    @include('auth._kayit-stil')
@endsection

{{-- Şifre göz düğmeleri layouts/app.blade.php'deki ortak [data-sifre-hedef] dinleyicisinde;
     bu sayfanın kendi JS'i yok (hesap türü anahtarı kalktı). --}}

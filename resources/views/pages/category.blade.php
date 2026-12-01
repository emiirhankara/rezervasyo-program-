@extends('anatema')

@section('title', $category['title'] . ' Rezervasyonu | ENTUR')

@section('content')
<style>
    .category-main { width: min(1180px, calc(100% - 48px)); margin: 0 auto; padding: 50px 0 80px; }
    .category-heading { max-width: 720px; margin-bottom: 32px; }
    .category-cinematic { position:relative; min-height:380px; margin:0 0 34px; overflow:hidden; border-radius:8px; background:#16372f; color:#fff; display:flex; align-items:flex-end; animation:rise .65s ease both; }
    .category-cinematic video { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; opacity:.72; }
    .category-cinematic-shade { position:absolute; inset:0; background:linear-gradient(90deg,rgb(10 38 31 / 86%),rgb(10 38 31 / 18%) 78%),linear-gradient(0deg,rgb(10 38 31 / 35%),transparent 55%); }
    .category-cinematic-copy { position:relative; z-index:2; max-width:660px; padding:48px 52px 44px; }.category-cinematic-copy .eyebrow{color:#d8eee5}.category-cinematic-copy h1{margin:12px 0 10px;font:800 43px/1.12 'Manrope',sans-serif}.category-cinematic-copy p{max-width560px;margin:0;color:rgb(255 255 255 / 82%);line-height:1.7}
    .category-heading h1 { margin: 14px 0 10px; font: 800 38px/1.2 'Manrope', sans-serif; color: var(--ink); }
    .category-heading p { margin: 0; color: var(--muted); font-size: 15px; line-height: 1.7; }
    
    .offer-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; margin-bottom: 50px; }
    .offer-card { border: 1px solid var(--line); border-radius: 12px; overflow: hidden; background: #fff; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05); transition: transform 0.2s, box-shadow 0.2s; display: flex; flex-direction: column; }
    .offer-card:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.08); }
    .offer-card img { width: 100%; height: 210px; display: block; object-fit: cover; }
    .offer-content { padding: 20px; display: flex; flex-direction: column; flex: 1; }
    .offer-location { color: var(--green); font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
    .offer-content h2 { margin: 8px 0; font: 700 18px 'Manrope', sans-serif; color: var(--ink); }
    .offer-content p { margin: 0; color: var(--muted); font-size: 13px; line-height: 1.6; flex: 1; }
    .offer-bottom { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--line); }
    .offer-price { color: var(--green-dark); font-size: 14px; font-weight: 800; font-family: 'Manrope', sans-serif; }
    .offer-select { display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; border-radius: 6px; background: var(--mint); color: var(--green-dark); font-size: 12px; font-weight: 700; transition: background 0.15s; }
    .offer-select:hover { background: #d1fae5; }

    /* Reservation Booking Section */
    .reservation-section { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 40px; align-items: start; padding-top: 40px; border-top: 2px solid var(--line); }
    .section-title { font: 800 26px 'Manrope', sans-serif; color: var(--ink); margin-bottom: 6px; }
    .section-subtitle { color: var(--muted); font-size: 14px; margin-bottom: 24px; line-height: 1.5; }
    
    .form-status { margin: 0 0 20px; padding: 14px 18px; border-radius: 8px; font-size: 13px; line-height: 1.5; }
    .form-status.success { background: var(--mint); border: 1px solid #a7f3d0; color: var(--green-dark); }
    .form-status.error { background: #fee2e2; border: 1px solid #fecaca; color: #b91c1c; }

    /* Locked Guest Access Card */
    .locked-guest-box {
        background: #f8fafc;
        border: 2px dashed #cbd5e1;
        border-radius: 14px;
        padding: 40px 30px;
        text-align: center;
        margin-bottom: 30px;
    }
    .locked-icon { font-size: 38px; margin-bottom: 12px; }
    .locked-guest-box h3 { font: 700 20px 'Manrope', sans-serif; margin-bottom: 8px; color: var(--ink); }
    .locked-guest-box p { color: var(--muted); font-size: 14px; max-width: 500px; margin: 0 auto 22px; line-height: 1.6; }
    .locked-actions { display: flex; gap: 12px; justify-content: center; }
    .btn-login-prompt { padding: 10px 22px; border-radius: 8px; background: var(--green); color: #fff; font-weight: 700; font-size: 14px; }
    .btn-login-prompt:hover { background: var(--green-dark); }
    .btn-register-prompt { padding: 10px 22px; border-radius: 8px; border: 1px solid var(--line); background: #fff; color: var(--ink); font-weight: 700; font-size: 14px; }
    .btn-register-prompt:hover { background: #f1f5f9; }

    /* Booking Form Fields */
    .booking-form { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
    .booking-field { display: flex; flex-direction: column; gap: 7px; }
    .booking-field.full { grid-column: 1 / -1; }
    .booking-field label { color: #334155; font-size: 13px; font-weight: 600; }
    .booking-field input, .booking-field select, .booking-field textarea { width: 100%; min-height: 46px; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; background: #fff; transition: border-color 0.15s, box-shadow 0.15s; }
    .booking-field input:focus, .booking-field select:focus, .booking-field textarea:focus { border-color: var(--green); box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15); }
    .booking-field textarea { min-height: 80px; resize: vertical; }

    /* Payment Tabs Section */
    .payment-options-wrap { grid-column: 1 / -1; margin-top: 10px; padding: 22px; border: 1px solid #e2e8f0; border-radius: 12px; background: #fafbfc; }
    .payment-tabs-header { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 18px; }
    .pay-tab-btn { padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; background: #fff; text-align: center; font-weight: 700; font-size: 13px; cursor: pointer; transition: all 0.15s; display: flex; align-items: center; justify-content: center; gap: 8px; }
    .pay-tab-btn.active { border-color: var(--green); background: var(--mint); color: var(--green-dark); box-shadow: 0 0 0 2px rgba(13, 148, 136, 0.1); }
    
    .pay-pane { display: none; }
    .pay-pane.active { display: block; animation: fadeIn 0.2s; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: translateY(0); } }

    /* Credit Card Mockup & Inputs */
    .card-inputs-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 14px; }
    .card-preview-box { background: linear-gradient(135deg, #1e293b, #0f172a); border-radius: 12px; padding: 20px; color: #fff; margin-bottom: 16px; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15); position: relative; }
    .card-chip { width: 36px; height: 26px; background: linear-gradient(135deg, #fbbf24, #d97706); border-radius: 5px; margin-bottom: 14px; }
    .card-mock-number { font-family: monospace; font-size: 17px; letter-spacing: 2px; margin-bottom: 14px; color: #f8fafc; }
    .card-mock-bottom { display: flex; justify-content: space-between; font-size: 11px; color: #94a3b8; text-transform: uppercase; }

    /* Bank Transfer Box */
    .bank-info-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 14px; font-size: 13px; line-height: 1.6; }
    .bank-info-row { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #f1f5f9; }
    .bank-info-row:last-child { border-bottom: 0; }
    .bank-info-label { color: var(--muted); }
    .bank-info-val { font-weight: 700; color: var(--ink); }

    /* Aside Summary */
    .booking-aside { position: sticky; top: 24px; padding: 24px; border: 1px solid var(--line); border-radius: 12px; background: #fff; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05); }
    .aside-heading { font: 700 17px 'Manrope', sans-serif; margin-bottom: 14px; padding-bottom: 12px; border-bottom: 1px solid var(--line); }
    .aside-row { display: flex; justify-content: space-between; font-size: 13px; color: var(--muted); margin-bottom: 10px; }
    .aside-row strong { color: var(--ink); }
    .aside-total { display: flex; justify-content: space-between; margin-top: 14px; padding-top: 14px; border-top: 2px dashed var(--line); font-size: 16px; font-weight: 800; font-family: 'Manrope', sans-serif; }
    .aside-total strong { color: var(--green-dark); font-size: 22px; }

    .btn-submit-booking { width: 100%; min-height: 50px; border: 0; border-radius: 8px; background: var(--green); color: #fff; font-family: 'Manrope', sans-serif; font-size: 15px; font-weight: 700; cursor: pointer; margin-top: 18px; transition: background 0.15s, transform 0.15s; display: flex; align-items: center; justify-content: center; gap: 8px; }
    .btn-submit-booking:hover { background: var(--green-dark); transform: translateY(-1px); }

    @media (max-width: 900px) {
        .category-cinematic { min-height:340px } .category-cinematic-copy { padding:34px 28px } .category-cinematic-copy h1 { font-size:34px }

        .offer-grid { grid-template-columns: 1fr 1fr; }
        .reservation-section { grid-template-columns: 1fr; }
        .booking-aside { position: static; }
    }
    @media (max-width: 600px) {
        .offer-grid { grid-template-columns: 1fr; }
        .booking-form { grid-template-columns: 1fr; }
        .payment-tabs-header { grid-template-columns: 1fr; }
        .card-inputs-grid { grid-template-columns: 1fr; }
    }
</style>

<main class="category-main">
    @php
        $categoryVideos = [
            'oteller' => 'https://videos.pexels.com/video-files/3571264/3571264-hd_1920_1080_30fps.mp4',
            'etkinlikler' => 'https://videos.pexels.com/video-files/3125427/3125427-hd_1920_1080_25fps.mp4',
            'kiralik-villalar' => 'https://videos.pexels.com/video-files/3015510/3015510-hd_1920_1080_24fps.mp4',
            'yat-ve-tekne-turu' => 'https://videos.pexels.com/video-files/3571264/3571264-hd_1920_1080_30fps.mp4',
            'diger' => 'https://videos.pexels.com/video-files/3125427/3125427-hd_1920_1080_25fps.mp4',
        ];
        $categoryPosters = [
            'oteller' => 'photo-1566073771259-6a8506099945',
            'etkinlikler' => 'photo-1506157786151-b8491531f063',
            'kiralik-villalar' => 'photo-1600607687920-4e2a09cf159d',
            'yat-ve-tekne-turu' => 'photo-1507525428034-b723cf961d3e',
            'diger' => 'photo-1470770841072-f978cf4d019e',
        ];
    @endphp
    <section class="category-cinematic">
        <video autoplay muted loop playsinline poster="https://images.unsplash.com/{{ $categoryPosters[$categoryKey] ?? $categoryPosters['diger'] }}?auto=format&fit=crop&w=1600&q=85">
            <source src="{{ $categoryVideos[$categoryKey] ?? $categoryVideos['diger'] }}" type="video/mp4">
        </video>
        <div class="category-cinematic-shade"></div>
        <div class="category-cinematic-copy">
            <span class="eyebrow">{{ $category['eyebrow'] }}</span>
            <h1>{{ $category['title'] }} Seçenekleri</h1>
            <p>{{ $category['description'] }} Beğendiğiniz seçeneği belirleyin ve anında rezervasyon planınızı oluşturun.</p>
        </div>
    </section>

    <!-- Listings Grid -->
    <section class="offer-grid" aria-label="{{ $category['title'] }} seçenekleri">
        @forelse ($category['items'] as $item)
            @php($imageUrl = !empty($item['image_url']) ? $item['image_url'] : (!empty($item['image']) ? 'https://images.unsplash.com/'.$item['image'].'?auto=format&fit=crop&w=900&q=80' : 'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=900&q=80'))
            <article class="offer-card">
                <img src="{{ $imageUrl }}" alt="{{ $item['name'] }} - {{ $item['location'] }}" loading="lazy">
                <div class="offer-content">
                    <span class="offer-location">📍 {{ $item['location'] }}</span>
                    <h2>{{ $item['name'] }}</h2>
                    <p>{{ $item['description'] }}</p>
                    <div class="offer-bottom">
                        <span class="offer-price">{{ $item['price'] }}</span>
                        <a class="offer-select" href="{{ route('reservations.checkout', ['category' => $categoryKey, 'secim' => $item['slug']]) }}">
                            Seç & Rezerve Et →
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div style="grid-column: 1 / -1; padding: 40px; text-align: center; background: #f8fafc; border-radius: 12px; color: var(--muted)">
                Bu kategoride henüz yayınlanmış seçenek bulunmuyor.
            </div>
        @endforelse
    </section>

    </main>

@endsection

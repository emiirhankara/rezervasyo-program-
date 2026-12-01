@extends('anatema')

@section('title', 'Ödeme | ENTUR')

@section('content')
<style>
    .checkout-page { width:min(1120px,calc(100% - 48px)); margin:0 auto; padding:42px 0 74px }
    .checkout-header { margin-bottom:28px }.checkout-header h1{margin:0 0 8px;font:700 32px 'Manrope',sans-serif}.checkout-header p{margin:0;color:var(--muted)}
    .checkout-grid{display:grid;grid-template-columns:minmax(0,1.55fr) 380px;gap:28px;align-items:start}.checkout-card{border:1px solid #dce4e8;border-radius:12px;background:#fff;padding:28px}.checkout-card h2{margin:0 0 20px;font:700 20px 'Manrope',sans-serif}
    .pay-tabs{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:20px}.pay-tab{min-height:48px;border:1px solid #dce4e8;border-radius8px;background:#fff;font-weight:700;cursor:pointer}.pay-tab.active{border:2px solid var(--green);background:var(--mint);color:var(--green-dark)}
    .pay-pane{display:none}.pay-pane.active{display:block}.card-preview{border-radius:12px;padding:22px;margin-bottom:18px;background:linear-gradient(135deg,#1e293b,#0f172a);color:#fff}.card-preview .number{font:700 18px monospace;letter-spacing:2px;margin:28px 0}.card-preview .meta{display:flex;justify-content:space-between;font-size:11px;color:#cbd5e1}
    .checkout-fields{display:grid;grid-template-columns:1fr 1fr;gap:14px}.checkout-field{display:flex;flex-direction:column;gap:7px}.checkout-field.full{grid-column:1/-1}.checkout-field label{font-size:13px;font-weight:700}.checkout-field input{min-height:46px;border:1px solid #cbd5e1;border-radius8px;padding:10px 14px;background:#fff}.checkout-field input:focus{border-color:var(--green);outline:3px solid rgba(13,148,136,.12)}
    .bank-box{border:1px solid #dce4e8;border-radius8px;padding:16px;margin-bottom:16px}.bank-row{display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #edf2f4}.bank-row:last-child{border:0}.bank-row span:last-child{font-weight:700;text-align:right}
    .coupon-note{padding:14px;border-radius8px;background:#f1f5f9;font-size:13px;margin-bottom:14px}.summary{position:sticky;top:24px;border:1px solid #dce4e8;border-radius12px;background:#fff;padding:24px}.summary h2{margin:0 0 16px;padding-bottom:14px;border-bottom:1px solid #dce4e8;font:700 18px 'Manrope',sans-serif}.summary-row{display:flex;justify-content:space-between;gap:16px;margin:12px 0;font-size:13px;color:var(--muted)}.summary-row strong{color:var(--ink);text-align:right}.summary-total{display:flex;justify-content:space-between;margin-top:18px;padding-top:18px;border-top:2px dashed #dce4e8;font-weight:800}.summary-total strong{color:var(--green-dark);font-size:24px}.pay-button{width:100%;min-height:52px;margin-top:20px;border:0;border-radius8px;background:var(--green);color:#fff;font-size15px;font-weight800;cursor:pointer}.pay-button:hover{background:var(--green-dark)}.secure{margin-top:12px;font-size11px;color:var(--muted);line-height1.5}.back-link{display:inline-block;margin-bottom:18px;color:var(--green);font-size13px;font-weight700}
    @media(max-width:900px){.checkout-grid{grid-template-columns:1fr}.summary{position:static}.pay-tabs{grid-template-columns:1fr}.checkout-fields{grid-template-columns:1fr}.checkout-field.full{grid-column:auto}}
</style>

<main class="checkout-page">
    <a class="back-link" href="{{ route('categories.show', $categoryKey) }}">← Rezervasyon bilgilerine dön</a>
    <header class="checkout-header"><h1>Rezervasyon & Güvenli Ödeme</h1><p>Ödeme yönteminizi seçin ve rezervasyonunuzu tamamlayın.</p></header>

    @if ($errors->any())<div class="form-status error" role="alert">⚠️ {{ $errors->first() }}</div>@endif

    <div class="checkout-grid">
        <section class="checkout-card">
            <h2>Ödeme Yöntemi</h2>
            <form id="checkoutForm" method="POST" action="{{ route('reservations.complete', $categoryKey) }}">
                @csrf
                <input type="hidden" name="payment_method" id="paymentMethod" value="credit_card">
                <div class="checkout-fields" style="margin-bottom:20px">
                    <div class="checkout-field"><label for="start_date">Başlangıç Tarihi</label><input id="start_date" name="start_date" type="date" min="{{ now()->toDateString() }}" value="{{ $checkout['start_date'] }}" required></div>
                    <div class="checkout-field"><label for="end_date">Bitiş Tarihi</label><input id="end_date" name="end_date" type="date" min="{{ now()->toDateString() }}" value="{{ $checkout['end_date'] }}"></div>
                    <div class="checkout-field"><label for="guests">Misafir / Bilet Adedi</label><input id="guests" name="guests" type="number" min="1" max="20" value="{{ $checkout['guests'] }}" required></div>
                    <div class="checkout-field"><label for="phone">Telefon Numarası</label><input id="phone" name="phone" type="tel" value="{{ $checkout['phone'] }}" required></div>
                    <div class="checkout-field full"><label for="message">Özel İstek veya Not</label><input id="message" name="message" value="{{ $checkout['message'] }}" placeholder="İsteğe bağlı"></div>
                </div>
                <h3 style="margin:0 0 14px;font-size16px">Ödeme Yöntemi</h3>
                <div class="pay-tabs" role="tablist">
                    <button type="button" class="pay-tab active" data-method="credit_card">💳 Kredi / Banka Kartı</button>
                    <button type="button" class="pay-tab" data-method="bank_transfer">🏦 Havale / EFT</button>
                    <button type="button" class="pay-tab" data-method="coupon">🎟️ Kupon</button>
                </div>

                <div class="pay-pane active" data-pane="credit_card">
                    <div class="card-preview"><div>ENTUR PAY</div><div class="number" id="previewNumber">•••• •••• •••• ••••</div><div class="meta"><span id="previewHolder">{{ strtoupper(auth()->user()->name) }}</span><span id="previewExpiry">12/28</span></div></div>
                    <div class="checkout-fields">
                        <div class="checkout-field full"><label for="card_holder">Kart Üzerindeki İsim</label><input id="card_holder" name="card_holder" value="{{ old('card_holder', auth()->user()->name) }}" required></div>
                        <div class="checkout-field full"><label for="card_number">Kart Numarası</label><input id="card_number" name="card_number" maxlength="19" value="{{ old('card_number') }}" placeholder="0000 0000 0000 0000" required oninput="formatCard(this)"></div>
                        <div class="checkout-field"><label for="card_expiry">Son Kullanma Tarihi</label><input id="card_expiry" name="card_expiry" maxlength="5" value="{{ old('card_expiry') }}" placeholder="AA/YY" required oninput="formatExpiry(this)"></div>
                        <div class="checkout-field"><label for="card_cvv">CVV</label><input id="card_cvv" name="card_cvv" maxlength="4" type="password" value="{{ old('card_cvv') }}" placeholder="•••" required></div>
                    </div>
                </div>

                <div class="pay-pane" data-pane="bank_transfer">
                    <div class="bank-box"><div class="bank-row"><span>Banka</span><span>T.C. Ziraat Bankası</span></div><div class="bank-row"><span>Alıcı</span><span>ENTUR Turizm & Rezervasyon A.Ş.</span></div><div class="bank-row"><span>IBAN</span><span>TR56 0006 2000 0001 2345 6789 01</span></div><div class="bank-row"><span>Açıklama</span><span>{{ auth()->user()->name }} - Rezervasyon</span></div></div>
                    <div class="checkout-fields"><div class="checkout-field"><label for="sender_name">Gönderen Adı Soyadı</label><input id="sender_name" name="sender_name" value="{{ old('sender_name', auth()->user()->name) }}"></div><div class="checkout-field"><label for="transfer_reference">Dekont / İşlem No</label><input id="transfer_reference" name="transfer_reference" value="{{ old('transfer_reference') }}"></div></div>
                </div>

                <div class="pay-pane" data-pane="coupon">
                    <div class="coupon-note">Tam değerde kuponunuz varsa rezervasyonunuzu ücretsiz tamamlayabilirsiniz.</div>
                    <div class="checkout-field"><label for="coupon_code">Kupon Kodu</label><input id="coupon_code" name="coupon_code" value="{{ old('coupon_code') }}" placeholder="Örn: UCRETSIZ" style="text-transform:uppercase"></div>
                </div>

                <button class="pay-button" id="payButton" type="submit">Kartla Öde & Rezervasyonu Kesinleştir</button>
            </form>
        </section>

        <aside class="summary">
            <h2>Sipariş Özeti</h2>
            <div class="summary-row"><span>Kategori</span><strong>{{ $categoryTitle }}</strong></div>
            <div class="summary-row"><span>Seçim</span><strong>{{ $item['name'] }}</strong></div>
            @if (! empty($item['location']))<div class="summary-row"><span>Konum</span><strong>{{ $item['location'] }}</strong></div>@endif
            <div class="summary-row"><span>Tarih</span><strong>{{ \Carbon\Carbon::parse($checkout['start_date'])->format('d.m.Y') }}{{ $checkout['end_date'] ? ' – '.\Carbon\Carbon::parse($checkout['end_date'])->format('d.m.Y') : '' }}</strong></div>
            <div class="summary-row"><span>Misafir / Bilet</span><strong>{{ $checkout['guests'] }} Kişi</strong></div>
            <div class="summary-total"><span>Toplam Tutar</span><strong>₺{{ number_format($subtotal, 2, ',', '.') }}</strong></div>
            <div class="secure">🔒 Ödeme bilgileri güvenli olarak işlenir ve kart bilgilerinizin tamamı saklanmaz.</div>
        </aside>
    </div>
</main>
<script>
const tabs=document.querySelectorAll('.pay-tab'), panes=document.querySelectorAll('.pay-pane'), payment=document.getElementById('paymentMethod'), button=document.getElementById('payButton');
tabs.forEach(tab=>tab.addEventListener('click',()=>{const method=tab.dataset.method;payment.value=method;tabs.forEach(t=>t.classList.toggle('active',t===tab));panes.forEach(p=>p.classList.toggle('active',p.dataset.pane===method));document.querySelectorAll('.pay-pane input').forEach(i=>i.required=false);if(method==='credit_card'){document.getElementById('card_holder').required=true;document.getElementById('card_number').required=true;document.getElementById('card_expiry').required=true;document.getElementById('card_cvv').required=true;}button.textContent=method==='credit_card'?'Kartla Öde & Rezervasyonu Kesinleştir':method==='bank_transfer'?'Havale Bildirimi & Rezervasyon Oluştur':'Kuponla Rezervasyonu Onayla';}));
function formatCard(input){let v=input.value.replace(/\D/g,'').slice(0,16);input.value=v.match(/.{1,4}/g)?.join(' ')||v;document.getElementById('previewNumber').textContent=input.value||'•••• •••• •••• ••••';}function formatExpiry(input){let v=input.value.replace(/\D/g,'').slice(0,4);if(v.length>=3)v=v.slice(0,2)+'/'+v.slice(2);input.value=v;document.getElementById('previewExpiry').textContent=v||'12/28';}document.getElementById('card_holder').addEventListener('input',e=>document.getElementById('previewHolder').textContent=e.target.value.toUpperCase()||'AD SOYAD');
</script>
@endsection

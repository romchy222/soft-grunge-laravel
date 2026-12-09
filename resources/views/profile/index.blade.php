@extends('layouts.app')

@section('title', 'Личный кабинет — SOFT GRUNGE')

@section('content')
<section class="sg-shell sg-screen sg-profile-screen">
    <h1>Личный кабинет</h1>

    @if(session('saved'))
        <div class="sg-panel" style="padding:12px 16px;margin-bottom:16px;border-color:#5b7;">{{ session('saved') }}</div>
    @endif

    @if(!$user)
        <div class="sg-panel" style="padding:22px;max-width:460px;display:grid;gap:14px;">
            <h2>Вход по номеру телефона</h2>
            <p class="sg-muted" style="margin:0;">Неавторизованные пользователи также могут свободно пользоваться каталогом, конструктором сетов и оформлять заказы.</p>
            <form class="sg-form" id="sg-otp-request-form" style="padding:0;gap:10px;">
                <label>Телефон<input required name="phone" id="sg-otp-phone" placeholder="+7 777 000 00 00"></label>
                <button class="sg-button sg-wide" type="submit">Получить код</button>
            </form>
            <form class="sg-form" id="sg-otp-verify-form" style="padding:0;gap:10px;display:none;">
                <label>Код подтверждения<input required name="code" id="sg-otp-code" placeholder="4 цифры"></label>
                <button class="sg-button sg-wide" type="submit">Войти</button>
            </form>
            <p id="sg-otp-msg" class="sg-muted" style="margin:0;"></p>
        </div>
    @else
        <div class="sg-profile-hero" style="display:grid;gap:14px;margin-bottom:22px;">
            <div class="sg-panel sg-stat" id="cashback" style="padding:18px;display:grid;gap:6px;">
                <div style="display:flex;align-items:center;gap:8px;">
                    <h2>Бонусный баланс</h2>
                </div>
                <strong>{{ number_format($user->bonus_balance, 0, ',', ' ') }} ₸</strong>
                <small class="sg-muted">
                    Кэшбэк 5% начисляется в МоёмСкладе только на оплату наличными. На списанные бонусы и Kaspi QR/Red/рассрочку кэшбэк не начисляется.
                </small>
            </div>

            <div class="sg-panel" style="padding:18px;">
                <div class="sg-row" style="margin-bottom:10px;">
                    <div>
                        <strong>{{ $user->fullName() }}</strong>
                        <div class="sg-muted" style="font-size:0.86rem;">{{ $user->phone }}</div>
                    </div>
                    <form method="POST" action="{{ route('profile.logout') }}">
                        @csrf
                        <button type="submit" class="sg-button sg-outline" style="min-height:38px;padding:6px 14px;">Выйти</button>
                    </form>
                </div>

                @php($bp = $user->body_params ?? [])
                <form method="POST" action="{{ route('profile.save') }}" class="sg-form" style="padding:0;gap:10px;">
                    @csrf
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <label>Имя<input name="first_name" value="{{ $user->first_name }}"></label>
                        <label>Фамилия<input name="last_name" value="{{ $user->last_name }}"></label>
                    </div>
                    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px;">
                        <label>Рост<input type="number" name="height" value="{{ $bp['height'] ?? '' }}" placeholder="см"></label>
                        <label>Вес<input type="number" name="weight" value="{{ $bp['weight'] ?? '' }}" placeholder="кг"></label>
                        <label>Одежда<input name="clothes_size" value="{{ $bp['clothes_size'] ?? '' }}" placeholder="M/L"></label>
                        <label>Обувь<input name="shoes_size" value="{{ $bp['shoes_size'] ?? '' }}" placeholder="42"></label>
                    </div>
                    <button type="submit" class="sg-button">Сохранить параметры</button>
                </form>
            </div>
        </div>
    @endif

    @if($topCustomers->isNotEmpty())
        <section class="sg-panel" style="padding:18px;margin-top:20px;">
            <h2 style="margin-bottom:10px;">ТОП покупателей</h2>
            <div style="display:grid;gap:8px;">
                @foreach($topCustomers as $idx => $c)
                    <div class="sg-row" style="padding-block:6px;border-bottom:1px solid #2b2c30;">
                        <span>#{{ $idx + 1 }} · {{ $c->publicRankingName() }}</span>
                        <strong>{{ number_format($c->rating_total_spent, 0, ',', ' ') }} ₸</strong>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</section>
@endsection

@push('scripts')
<script>
(() => {
    const reqForm = document.getElementById('sg-otp-request-form');
    const verForm = document.getElementById('sg-otp-verify-form');
    const msg = document.getElementById('sg-otp-msg');
    if (!reqForm || !verForm) return;
    let normalizedPhone = '';

    reqForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const phone = document.getElementById('sg-otp-phone').value;
        const res = await fetch('{{ route('profile.otp.request') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ phone }),
        });
        const data = await res.json();
        if (!res.ok) { msg.textContent = data.error || 'Ошибка'; return; }
        normalizedPhone = data.phone;
        verForm.style.display = 'grid';
        msg.textContent = data.devCode ? `Код (dev): ${data.devCode}` : 'Код отправлен.';
    });

    verForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const code = document.getElementById('sg-otp-code').value;
        const res = await fetch('{{ route('profile.otp.verify') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ phone: normalizedPhone, code }),
        });
        const data = await res.json();
        if (!res.ok) { msg.textContent = data.error || 'Неверный код'; return; }
        location.reload();
    });
})();
</script>
@endpush

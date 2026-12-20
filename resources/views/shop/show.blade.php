@extends('layouts.public')

@section('title', 'Boutique')
@section('heading', 'T-shirt officiel JDJ 27')
@section('subheading', 'Étape 2 sur 3 · Boutique')

@section('content')
    <form id="shop-form" method="POST" action="{{ route('shop.store', $pilgrim) }}" class="space-y-6">
        @csrf

        {{-- Photo du T-shirt (public/images/tshirt.jpg) --}}
        @if (file_exists(public_path('images/tshirt.jpg')))
            <img src="{{ asset('images/tshirt.jpg') }}" alt="T-shirt officiel JDJ 27"
                 class="h-64 w-full rounded-2xl object-cover">
        @else
            <div class="flex h-48 items-center justify-center rounded-2xl bg-sand font-semibold text-ink/70">
                Photo du T-shirt
            </div>
        @endif

        {{-- Taille --}}
        <div>
            <p class="mb-2 font-semibold">Taille</p>
            <div class="grid grid-cols-5 gap-2">
                @foreach ($sizes as $size)
                    <label class="cursor-pointer">
                        <input type="radio" name="size" value="{{ $size }}" class="peer sr-only"
                               @checked(old('size', 'L') === $size)>
                        <span class="flex h-14 items-center justify-center rounded-2xl border border-pine bg-white text-lg font-bold text-pine peer-checked:bg-pine peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-pine/40">
                            {{ $size }}
                        </span>
                    </label>
                @endforeach
            </div>
            @error('size') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- Quantité --}}
        <div class="flex items-center justify-between">
            <span class="font-semibold">Quantité</span>

            <div class="flex items-center gap-3">
                <button id="qty-minus" type="button"
                        class="h-12 w-12 rounded-2xl border border-pine text-2xl font-bold text-pine hover:bg-pine hover:text-white">−</button>
                <span id="qty-display" class="w-6 text-center text-xl font-bold">{{ old('quantity', 1) }}</span>
                <button id="qty-plus" type="button"
                        class="h-12 w-12 rounded-2xl border border-pine text-2xl font-bold text-pine hover:bg-pine hover:text-white">+</button>
            </div>

            <input id="quantity" type="hidden" name="quantity" value="{{ old('quantity', 1) }}">
        </div>
        @error('quantity') <p class="-mt-4 text-sm text-red-600">{{ $message }}</p> @enderror

        {{-- Moyen de paiement --}}
        <div>
            <label for="payment_method" class="mb-1.5 block text-sm font-semibold text-ink/80">Payer avec</label>
            <select id="payment_method" name="payment_method"
                    class="w-full rounded-2xl border border-ink/30 bg-white px-4 py-3.5 font-medium focus:border-pine focus:outline-none focus:ring-2 focus:ring-pine/30">
                @foreach ($methods as $key => $method)
                    <option value="{{ $key }}" @selected(old('payment_method', 'orange_money') === $key)>
                        {{ $method['label'] }}
                    </option>
                @endforeach
            </select>
            @error('payment_method') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- Total --}}
        <div class="flex items-center justify-between">
            <span class="font-display text-xl font-bold">Total</span>
            <span id="total-display" class="font-display text-lg font-bold text-pine">
                {{ number_format($price * (int) old('quantity', 1), 0, ',', ' ') }} FCFA
            </span>
        </div>

        <button id="shop-btn" type="submit"
                class="w-full rounded-2xl bg-pine px-4 py-4 text-lg font-semibold text-white hover:bg-pine-dark disabled:opacity-60">
            Payer maintenant
        </button>
    </form>

    <a href="{{ route('card.show', $pilgrim) }}"
       class="mt-5 block text-center text-sm font-semibold text-pine underline">
        Passer, je ne commande pas de T-shirt
    </a>

    <script>
        const unitPrice = {{ $price }};
        const qtyInput = document.getElementById('quantity');
        const qtyDisplay = document.getElementById('qty-display');
        const totalDisplay = document.getElementById('total-display');

        function formatFcfa(n) {
            return new Intl.NumberFormat('fr-FR').format(n).replace(/[\u202f\u00a0]/g, ' ') + ' FCFA';
        }

        function setQty(value) {
            const qty = Math.min(10, Math.max(1, value));
            qtyInput.value = qty;
            qtyDisplay.textContent = qty;
            totalDisplay.textContent = formatFcfa(unitPrice * qty);
        }

        document.getElementById('qty-minus').addEventListener('click', () => setQty(parseInt(qtyInput.value, 10) - 1));
        document.getElementById('qty-plus').addEventListener('click', () => setQty(parseInt(qtyInput.value, 10) + 1));

        document.getElementById('shop-form').addEventListener('submit', () => {
            const btn = document.getElementById('shop-btn');
            btn.disabled = true;
            btn.textContent = 'Envoi en cours...';
        });
    </script>
@endsection
@extends('layouts.public')

@section('title', 'Inscription')
@section('heading', 'Inscription JDJ 27')
@section('subheading', 'Étape 1 sur 3 · Mes informations')

@section('content')
    @php
        $input = 'w-full rounded-2xl border border-ink/30 bg-white px-4 py-3.5 font-medium focus:border-pine focus:outline-none focus:ring-2 focus:ring-pine/30';
        $label = 'mb-1.5 block text-sm font-semibold text-ink/80';
    @endphp

    <form id="registration-form" method="POST" action="{{ route('registration.store') }}"
          enctype="multipart/form-data" class="space-y-5" novalidate>
        @csrf

        <div>
            <label for="nom" class="{{ $label }}">Nom</label>
            <input id="nom" type="text" name="nom" value="{{ old('nom') }}" autocomplete="family-name"
                   class="{{ $input }} uppercase">
            @error('nom') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="prenom" class="{{ $label }}">Prénom</label>
            <input id="prenom" type="text" name="prenom" value="{{ old('prenom') }}" autocomplete="given-name"
                   class="{{ $input }}">
            @error('prenom') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="date_naissance" class="{{ $label }}">Date de naissance</label>
            <input id="date_naissance" type="date" name="date_naissance" value="{{ old('date_naissance') }}"
                   max="{{ now()->subDay()->toDateString() }}" class="{{ $input }}">
            @error('date_naissance') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="telephone" class="{{ $label }}">Téléphone (WhatsApp)</label>
            <input id="telephone" type="tel" inputmode="tel" name="telephone" value="{{ old('telephone') }}"
                   placeholder="+225 07 00 00 00 00" autocomplete="tel" class="{{ $input }}">
            @error('telephone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="doyenne_id" class="{{ $label }}">Doyenné</label>
            <select id="doyenne_id" name="doyenne_id" class="{{ $input }}">
                <option value="">Choisir mon doyenné</option>
                @foreach ($tree as $doyenne)
                    <option value="{{ $doyenne['id'] }}" @selected(old('doyenne_id') == $doyenne['id'])>
                        {{ $doyenne['name'] }}
                    </option>
                @endforeach
            </select>
            @error('doyenne_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="paroisse_id" class="{{ $label }}">Paroisse ou groupe</label>
            <select id="paroisse_id" name="paroisse_id" class="{{ $input }}" disabled>
                <option value="">Choisir ma paroisse ou mon groupe</option>
            </select>
            @error('paroisse_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="maladie_allergie" class="{{ $label }}">Maladie ou allergie particulière</label>
            <input id="maladie_allergie" type="text" name="maladie_allergie" value="{{ old('maladie_allergie') }}"
                   placeholder="Ex. asthme, allergie... ou Aucune" class="{{ $input }}">
            @error('maladie_allergie') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label id="photo-box" for="photo"
                   class="flex min-h-28 cursor-pointer items-center justify-center overflow-hidden rounded-2xl bg-sand px-4 text-center font-semibold text-ink/80 hover:bg-sand/80">
                <span id="photo-label">Ajouter ma photo (pour la carte)</span>
                <img id="photo-preview" alt="Aperçu de la photo" class="hidden h-44 w-full object-cover">
            </label>
            <input id="photo" type="file" name="photo" accept="image/*" class="sr-only">
            @error('photo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <hr class="border-sand">

        <h2 class="font-display text-xl font-bold">Paiement de l'inscription</h2>

        <div>
            <label for="payment_method" class="{{ $label }}">Payer avec</label>
            <select id="payment_method" name="payment_method" class="{{ $input }}">
                @foreach ($methods as $key => $method)
                    <option value="{{ $key }}" @selected(old('payment_method', 'orange_money') === $key)>
                        {{ $method['label'] }}
                    </option>
                @endforeach
            </select>
            @error('payment_method') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-between">
            <span class="font-display text-xl font-bold">Frais d'inscription</span>
            <span class="font-display text-lg font-bold text-pine">{{ number_format($fee, 0, ',', ' ') }} FCFA</span>
        </div>

        <button id="submit-btn" type="submit"
                class="w-full rounded-2xl bg-pine px-4 py-4 text-lg font-semibold text-white hover:bg-pine-dark disabled:opacity-60">
            Continuer
        </button>
    </form>

    <script>
        const tree = @json($tree);
        const oldParoisse = @json(old('paroisse_id'));

        const doyenneSelect = document.getElementById('doyenne_id');
        const paroisseSelect = document.getElementById('paroisse_id');

        function fillParoisses(doyenneId, selected = null) {
            paroisseSelect.innerHTML = '';
            paroisseSelect.add(new Option('Choisir ma paroisse ou mon groupe', ''));

            const doyenne = tree.find(d => String(d.id) === String(doyenneId));
            paroisseSelect.disabled = !doyenne;

            if (!doyenne) return;

            doyenne.paroisses.forEach(p => {
                paroisseSelect.add(new Option(p.name, p.id, false, String(p.id) === String(selected)));
            });
        }

        doyenneSelect.addEventListener('change', e => fillParoisses(e.target.value));
        fillParoisses(doyenneSelect.value, oldParoisse);

        // --- Photo : aperçu + compression avant envoi ---
        const photoInput = document.getElementById('photo');
        const photoLabel = document.getElementById('photo-label');
        const photoPreview = document.getElementById('photo-preview');

        function showPreview(file) {
            photoPreview.src = URL.createObjectURL(file);
            photoPreview.classList.remove('hidden');
            photoLabel.classList.add('hidden');
        }

        function resizeImage(file, maxSize, quality) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                const url = URL.createObjectURL(file);

                img.onload = () => {
                    URL.revokeObjectURL(url);
                    const ratio = Math.min(1, maxSize / Math.max(img.width, img.height));
                    const canvas = document.createElement('canvas');
                    canvas.width = Math.round(img.width * ratio);
                    canvas.height = Math.round(img.height * ratio);
                    canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                    canvas.toBlob(blob => {
                        blob ? resolve(new File([blob], 'photo.jpg', { type: 'image/jpeg' })) : reject();
                    }, 'image/jpeg', quality);
                };

                img.onerror = reject;
                img.src = url;
            });
        }

        photoInput.addEventListener('change', async () => {
            const file = photoInput.files[0];
            if (!file) return;

            try {
                const resized = await resizeImage(file, 900, 0.85);
                const transfer = new DataTransfer();
                transfer.items.add(resized);
                photoInput.files = transfer.files;
                showPreview(resized);
            } catch (e) {
                showPreview(file);
            }
        });

        // --- Évite le double envoi ---
        document.getElementById('registration-form').addEventListener('submit', () => {
            const btn = document.getElementById('submit-btn');
            btn.disabled = true;
            btn.textContent = 'Envoi en cours...';
        });
    </script>
@endsection
<!DOCTYPE html>
<html lang="sq">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ __('Raporto një problem në komunitetin tënd me CivicPulse.') }}">
        <title>{{ __('Raporto një problem — CivicPulse') }}</title>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous">

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-[#f6f7f2] font-sans text-[#172a27] antialiased">
        <header class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-6 lg:px-10">
            <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight text-[#173c35]">CivicPulse</a>
            <nav class="flex items-center gap-5 text-sm font-medium text-[#52635d]" aria-label="{{ __('Navigimi kryesor') }}">
                <a class="transition hover:text-[#17483d]" href="{{ route('reports.index') }}">{{ __('Raportimet') }}</a>
                <a class="transition hover:text-[#17483d]" href="{{ route('home') }}">{{ __('Faqja kryesore') }}</a>
            </nav>
        </header>

        <main class="mx-auto max-w-3xl px-6 pb-20 pt-8 lg:px-10">
            <a href="{{ route('reports.index') }}" class="text-sm font-semibold text-[#4c8069] hover:text-[#17483d]">← {{ __('Kthehu te raportimet') }}</a>
            <div class="mt-6 rounded-[2rem] border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-10">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">{{ __('Raportim qytetar') }}</p>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35] sm:text-4xl">{{ __('Ndihmo ta bëjmë qytetin më të mirë.') }}</h1>
                <p class="mt-4 leading-7 text-[#66756e]">{{ __('Përshkruaj problemin dhe vendndodhjen. Raportimi do të jetë i dukshëm për komunitetin.') }}</p>

                <form method="POST" action="{{ route('reports.store') }}" class="mt-8 space-y-6">
                    @csrf

                    <div>
                        <label for="category" class="mb-2 block text-sm font-semibold text-[#35564a]">{{ __('Kategoria') }}</label>
                        <select id="category" name="category" required class="w-full rounded-xl border border-[#d6dfd7] bg-white px-4 py-3 text-[#243d34] outline-none transition focus:border-[#6c9b7b] focus:ring-2 focus:ring-[#6c9b7b]/20">
                            <option value="">{{ __('Zgjidh kategorinë') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->value }}" @selected(old('category') === $category->value)>{{ $category->label() }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="title" class="mb-2 block text-sm font-semibold text-[#35564a]">{{ __('Titulli') }}</label>
                        <input id="title" name="title" type="text" value="{{ old('title') }}" maxlength="180" required class="w-full rounded-xl border border-[#d6dfd7] bg-white px-4 py-3 text-[#243d34] outline-none transition placeholder:text-[#97a39c] focus:border-[#6c9b7b] focus:ring-2 focus:ring-[#6c9b7b]/20" placeholder="{{ __('Për shembull: Ndriçimi i rrugës nuk punon') }}">
                        @error('title')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="mb-2 block text-sm font-semibold text-[#35564a]">{{ __('Përshkrimi') }}</label>
                        <textarea id="description" name="description" rows="5" minlength="20" maxlength="5000" required class="w-full rounded-xl border border-[#d6dfd7] bg-white px-4 py-3 text-[#243d34] outline-none transition placeholder:text-[#97a39c] focus:border-[#6c9b7b] focus:ring-2 focus:ring-[#6c9b7b]/20" placeholder="{{ __('Çfarë ndodhi dhe si ndikon te komuniteti?') }}">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="address" class="mb-2 block text-sm font-semibold text-[#35564a]">{{ __('Vendndodhja') }}</label>
                        <input id="address" name="address" type="text" value="{{ old('address') }}" maxlength="255" required class="w-full rounded-xl border border-[#d6dfd7] bg-white px-4 py-3 text-[#243d34] outline-none transition placeholder:text-[#97a39c] focus:border-[#6c9b7b] focus:ring-2 focus:ring-[#6c9b7b]/20" placeholder="{{ __('Adresa, lagjja ose një pikë e njohur') }}">
                        @error('address')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <fieldset>
                        <legend class="text-sm font-semibold text-[#35564a]">{{ __('Vendndodhja në hartë (opsionale)') }}</legend>
                        <p class="mt-1 text-sm leading-6 text-[#718078]">{{ __('Kliko në hartë për ta shënuar rastin. Mund ta tërheqësh shenjuesin për ta rregulluar pikën.') }}</p>
                        <p class="mt-2 text-xs leading-5 text-[#718078]">{{ __('Koordinatat do të shfaqen në hartën publike të raportimit.') }}</p>
                        <div class="mt-4 flex flex-wrap items-center gap-4">
                            <button id="use-current-location" type="button" class="rounded-full border border-[#d6dfd7] px-4 py-2.5 text-sm font-semibold text-[#35564a] transition hover:bg-[#f3f6f1] focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">{{ __('Përdor vendndodhjen time') }}</button>
                            <p id="report-map-status" role="status" aria-live="polite" class="text-sm text-[#52635d]">{{ __('Kliko në hartë ose vendos koordinatat më poshtë.') }}</p>
                        </div>
                        <div id="report-map" role="region" aria-label="{{ __('Harta për zgjedhjen e vendndodhjes së rastit') }}" class="z-0 mt-4 overflow-hidden rounded-2xl border border-[#d6dfd7]" style="height: 24rem"></div>
                        <div class="mt-3 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="latitude" class="mb-2 block text-sm text-[#52635d]">{{ __('Gjerësia gjeografike') }}</label>
                                <input id="latitude" name="latitude" type="number" step="any" min="-90" max="90" value="{{ old('latitude') }}" class="w-full rounded-xl border border-[#d6dfd7] bg-white px-4 py-3 text-[#243d34] outline-none transition focus:border-[#6c9b7b] focus:ring-2 focus:ring-[#6c9b7b]/20">
                                @error('latitude')
                                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="longitude" class="mb-2 block text-sm text-[#52635d]">{{ __('Gjatësia gjeografike') }}</label>
                                <input id="longitude" name="longitude" type="number" step="any" min="-180" max="180" value="{{ old('longitude') }}" class="w-full rounded-xl border border-[#d6dfd7] bg-white px-4 py-3 text-[#243d34] outline-none transition focus:border-[#6c9b7b] focus:ring-2 focus:ring-[#6c9b7b]/20">
                                @error('longitude')
                                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </fieldset>

                    <div class="flex flex-col-reverse gap-3 border-t border-[#e8ece6] pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('reports.index') }}" class="rounded-full px-5 py-3 text-center text-sm font-semibold text-[#52635d] transition hover:bg-[#f3f6f1]">{{ __('Anulo') }}</a>
                        <button type="submit" class="rounded-full bg-[#17483d] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#10392f] focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">{{ __('Dërgo raportimin') }}</button>
                    </div>
                </form>
            </div>
        </main>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="anonymous"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const mapElement = document.getElementById('report-map');
                const latitudeInput = document.getElementById('latitude');
                const longitudeInput = document.getElementById('longitude');
                const status = document.getElementById('report-map-status');
                const locationButton = document.getElementById('use-current-location');

                if (!window.L) {
                    status.textContent = 'Harta nuk u ngarkua. Mund t’i shkruash koordinatat manualisht.';
                    locationButton.disabled = true;

                    return;
                }

                const leaflet = window.L;
                const map = leaflet.map(mapElement).setView([42.6, 20.9], 8);
                let marker = null;
                let tileErrorShown = false;

                const tileLayer = leaflet.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                }).addTo(map);

                tileLayer.on('tileerror', () => {
                    if (!tileErrorShown) {
                        status.textContent = 'Hartat bazë nuk u ngarkuan. Mund ta vendosësh pikën në hartë ose t’i shkruash koordinatat manualisht.';
                        tileErrorShown = true;
                    }
                });

                const areCoordinatesValid = (latitude, longitude) => (
                    Number.isFinite(latitude)
                    && Number.isFinite(longitude)
                    && latitude >= -90
                    && latitude <= 90
                    && longitude >= -180
                    && longitude <= 180
                );

                const setStatusForCoordinates = (latitude, longitude) => {
                    status.textContent = `Pika u vendos: ${latitude.toFixed(6)}, ${longitude.toFixed(6)}.`;
                };

                const placeMarker = (latitude, longitude) => {
                    const position = [latitude, longitude];

                    if (marker === null) {
                        marker = leaflet.marker(position, { draggable: true }).addTo(map);
                        marker.on('dragend', () => {
                            const markerPosition = marker.getLatLng();
                            latitudeInput.value = markerPosition.lat.toFixed(7);
                            longitudeInput.value = markerPosition.lng.toFixed(7);
                            setStatusForCoordinates(markerPosition.lat, markerPosition.lng);
                        });
                    } else {
                        marker.setLatLng(position);
                    }

                    map.setView(position, 16);
                    setStatusForCoordinates(latitude, longitude);
                };

                const setCoordinates = (latitude, longitude) => {
                    latitudeInput.value = latitude.toFixed(7);
                    longitudeInput.value = longitude.toFixed(7);
                    placeMarker(latitude, longitude);
                };

                map.on('click', (event) => {
                    setCoordinates(event.latlng.lat, event.latlng.lng);
                });

                const updateMarkerFromInputs = () => {
                    const latitudeValue = latitudeInput.value.trim();
                    const longitudeValue = longitudeInput.value.trim();

                    if (latitudeValue === '' && longitudeValue === '') {
                        if (marker !== null) {
                            map.removeLayer(marker);
                            marker = null;
                        }

                        status.textContent = 'Kliko në hartë ose vendos koordinatat më poshtë.';

                        return;
                    }

                    const latitude = Number(latitudeValue);
                    const longitude = Number(longitudeValue);

                    if (latitudeValue === '' || longitudeValue === '') {
                        status.textContent = 'Plotëso të dy koordinatat ose kliko në hartë.';

                        return;
                    }

                    if (!areCoordinatesValid(latitude, longitude)) {
                        status.textContent = 'Koordinatat duhet të jenë brenda kufijve gjeografikë.';

                        return;
                    }

                    placeMarker(latitude, longitude);
                };

                latitudeInput.addEventListener('change', updateMarkerFromInputs);
                longitudeInput.addEventListener('change', updateMarkerFromInputs);

                if (latitudeInput.value !== '' && longitudeInput.value !== '') {
                    updateMarkerFromInputs();
                }

                locationButton.addEventListener('click', () => {
                    if (!navigator.geolocation) {
                        status.textContent = 'Shfletuesi nuk e mbështet gjetjen automatike të vendndodhjes.';

                        return;
                    }

                    status.textContent = 'Duke kërkuar vendndodhjen...';
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            setCoordinates(position.coords.latitude, position.coords.longitude);
                        },
                        (error) => {
                            const messages = {
                                1: 'Qasja te vendndodhja u refuzua. Mund ta zgjedhësh pikën në hartë.',
                                2: 'Vendndodhja nuk mund të përcaktohet. Mund ta zgjedhësh pikën në hartë.',
                                3: 'Kërkimi i vendndodhjes zgjati shumë. Provo përsëri ose zgjidhe pikën në hartë.',
                            };

                            status.textContent = messages[error.code] ?? 'Vendndodhja nuk mund të përcaktohet. Mund ta zgjedhësh pikën në hartë.';
                        },
                        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 },
                    );
                });
            });
        </script>
    </body>
</html>

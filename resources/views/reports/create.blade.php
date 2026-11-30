<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ __('reports.page.create_meta') }}">
        <title>{{ __('reports.page.create_title') }}</title>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous">

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-[#f6f7f2] font-sans text-[#172a27] antialiased">
        <x-global-feedback />

        <x-public-navigation />

        <main class="cp-page-enter mx-auto max-w-3xl px-6 pb-28 pt-8 xl:px-10 xl:pb-20">
            <a href="{{ route('reports.index') }}" class="text-sm font-semibold text-[#4c8069] hover:text-[#17483d]">← {{ __('reports.page.back_to_reports') }}</a>
            <div class="cp-tilt mt-6 rounded-[2rem] border border-[#e1e7df] bg-white p-6 shadow-sm sm:p-10">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#6c9b7b]">{{ __('reports.form.citizen_label') }}</p>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-[#173c35] sm:text-4xl">{{ __('reports.form.create_heading') }}</h1>
                <p class="mt-4 leading-7 text-[#66756e]">{{ __('reports.form.create_intro') }}</p>

                <form method="POST" action="{{ route('reports.store') }}" class="mt-8 space-y-6">
                    @csrf

                    <div>
                        <label for="category" class="mb-2 block text-sm font-semibold text-[#35564a]">{{ __('reports.form.category') }}</label>
                        <select id="category" name="category" required class="w-full rounded-xl border border-[#d6dfd7] bg-white px-4 py-3 text-[#243d34] outline-none transition focus:border-[#6c9b7b] focus:ring-2 focus:ring-[#6c9b7b]/20">
                            <option value="">{{ __('reports.form.select_category') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->value }}" @selected(old('category') === $category->value)>{{ $category->label() }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="title" class="mb-2 block text-sm font-semibold text-[#35564a]">{{ __('reports.form.title') }}</label>
                        <input id="title" name="title" type="text" value="{{ old('title') }}" maxlength="180" required class="w-full rounded-xl border border-[#d6dfd7] bg-white px-4 py-3 text-[#243d34] outline-none transition placeholder:text-[#97a39c] focus:border-[#6c9b7b] focus:ring-2 focus:ring-[#6c9b7b]/20" placeholder="{{ __('reports.form.title_placeholder') }}">
                        @error('title')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="mb-2 block text-sm font-semibold text-[#35564a]">{{ __('reports.form.description') }}</label>
                        <textarea id="description" name="description" rows="5" minlength="20" maxlength="5000" required class="w-full rounded-xl border border-[#d6dfd7] bg-white px-4 py-3 text-[#243d34] outline-none transition placeholder:text-[#97a39c] focus:border-[#6c9b7b] focus:ring-2 focus:ring-[#6c9b7b]/20" placeholder="{{ __('reports.form.description_placeholder') }}">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="address" class="mb-2 block text-sm font-semibold text-[#35564a]">{{ __('reports.form.address') }}</label>
                        <input id="address" name="address" type="text" value="{{ old('address') }}" maxlength="255" required class="w-full rounded-xl border border-[#d6dfd7] bg-white px-4 py-3 text-[#243d34] outline-none transition placeholder:text-[#97a39c] focus:border-[#6c9b7b] focus:ring-2 focus:ring-[#6c9b7b]/20" placeholder="{{ __('reports.form.address_placeholder') }}">
                        @error('address')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="municipality_id" class="mb-2 block text-sm font-semibold text-[#35564a]">{{ __('reports.form.municipality') }}</label>
                        <select id="municipality_id" name="municipality_id" class="w-full rounded-xl border border-[#d6dfd7] bg-white px-4 py-3 text-[#243d34] outline-none transition focus:border-[#6c9b7b] focus:ring-2 focus:ring-[#6c9b7b]/20">
                            <option value="">{{ __('reports.form.municipality_optional') }}</option>
                            @foreach ($municipalities as $municipality)
                                <option value="{{ $municipality->id }}" @selected((string) old('municipality_id') === (string) $municipality->id)>{{ $municipality->localizedName() }}</option>
                            @endforeach
                        </select>
                        @error('municipality_id')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <fieldset>
                        <legend class="text-sm font-semibold text-[#35564a]">{{ __('reports.form.map_optional') }}</legend>
                        <p class="mt-1 text-sm leading-6 text-[#718078]">{{ __('reports.form.map_help') }}</p>
                        <p class="mt-2 text-xs leading-5 text-[#718078]">{{ __('reports.form.map_public_note') }}</p>
                        <div class="mt-4 flex flex-wrap items-center gap-4">
                            <button id="use-current-location" type="button" class="rounded-full border border-[#d6dfd7] px-4 py-2.5 text-sm font-semibold text-[#35564a] transition hover:bg-[#f3f6f1] focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">{{ __('reports.form.use_current_location') }}</button>
                            <p id="report-map-status" role="status" aria-live="polite" class="text-sm text-[#52635d]">{{ __('reports.form.map_status_default') }}</p>
                        </div>
                        <div id="report-map" role="region" aria-label="{{ __('reports.form.map_accessible_label') }}" class="z-0 mt-4 overflow-hidden rounded-2xl border border-[#d6dfd7]" style="height: 24rem"></div>
                        <div class="mt-3 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="latitude" class="mb-2 block text-sm text-[#52635d]">{{ __('reports.form.latitude') }}</label>
                                <input id="latitude" name="latitude" type="number" step="any" min="-90" max="90" value="{{ old('latitude') }}" class="w-full rounded-xl border border-[#d6dfd7] bg-white px-4 py-3 text-[#243d34] outline-none transition focus:border-[#6c9b7b] focus:ring-2 focus:ring-[#6c9b7b]/20">
                                @error('latitude')
                                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="longitude" class="mb-2 block text-sm text-[#52635d]">{{ __('reports.form.longitude') }}</label>
                                <input id="longitude" name="longitude" type="number" step="any" min="-180" max="180" value="{{ old('longitude') }}" class="w-full rounded-xl border border-[#d6dfd7] bg-white px-4 py-3 text-[#243d34] outline-none transition focus:border-[#6c9b7b] focus:ring-2 focus:ring-[#6c9b7b]/20">
                                @error('longitude')
                                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </fieldset>

                    <div class="flex flex-col-reverse gap-3 border-t border-[#e8ece6] pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('reports.index') }}" class="rounded-full px-5 py-3 text-center text-sm font-semibold text-[#52635d] transition hover:bg-[#f3f6f1]">{{ __('reports.form.cancel') }}</a>
                        <button type="submit" class="rounded-full bg-[#17483d] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#10392f] focus:outline-none focus:ring-2 focus:ring-[#4c8069] focus:ring-offset-2">{{ __('reports.form.submit') }}</button>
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
                const mapMessages = @js(__('reports.map'));

                if (!window.L) {
                    status.textContent = mapMessages.map_unavailable;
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
                        status.textContent = mapMessages.tiles_unavailable;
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
                    status.textContent = mapMessages.point_set
                        .replace(':latitude', latitude.toFixed(6))
                        .replace(':longitude', longitude.toFixed(6));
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

                        status.textContent = mapMessages.click_or_enter;

                        return;
                    }

                    const latitude = Number(latitudeValue);
                    const longitude = Number(longitudeValue);

                    if (latitudeValue === '' || longitudeValue === '') {
                        status.textContent = mapMessages.both_coordinates;

                        return;
                    }

                    if (!areCoordinatesValid(latitude, longitude)) {
                        status.textContent = mapMessages.coordinates_out_of_bounds;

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
                        status.textContent = mapMessages.geolocation_unsupported;

                        return;
                    }

                    status.textContent = mapMessages.finding_location;
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            setCoordinates(position.coords.latitude, position.coords.longitude);
                        },
                        (error) => {
                            const messages = {
                                1: mapMessages.location_denied,
                                2: mapMessages.location_unavailable,
                                3: mapMessages.location_timeout,
                            };

                            status.textContent = messages[error.code] ?? mapMessages.location_unknown;
                        },
                        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 },
                    );
                });
            });
        </script>
        <x-site-footer />
        <x-mobile-navigation-dock />
    </body>
</html>

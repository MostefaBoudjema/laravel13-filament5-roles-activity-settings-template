@php
    $apiKey = config('services.google_maps.api_key');
    $latField = $latField ?? 'location_lat';
    $lngField = $lngField ?? 'location_lng';
    $defaultLat = $defaultLat ?? 36.9000;
    $defaultLng = $defaultLng ?? 7.7667;
    $defaultZoom = $defaultZoom ?? 13;
@endphp

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    @if (blank($apiKey))
        <div class="rounded-lg border border-warning-300 bg-warning-50 p-4 text-sm text-warning-800 dark:border-warning-700 dark:bg-warning-950/50 dark:text-warning-200">
            <strong>Google Maps API key is missing.</strong>
            Add <code>GOOGLE_MAPS_API_KEY=your_key</code> to your <code>api/.env</code> file to enable the interactive map picker.
        </div>
    @else
        <div
            x-data="{
                lat: $wire.entangle('data.{{ $latField }}'),
                lng: $wire.entangle('data.{{ $lngField }}'),
                map: null,
                marker: null,
                init() {
                    this.loadGoogleMaps().then(() => this.initMap());
                },
                loadGoogleMaps() {
                    if (window.google && window.google.maps) {
                        return Promise.resolve();
                    }
                    if (!window.__googleMapsPromise) {
                        window.__googleMapsPromise = new Promise((resolve, reject) => {
                            const script = document.createElement('script');
                            script.src = 'https://maps.googleapis.com/maps/api/js?key={{ urlencode($apiKey) }}&libraries=places';
                            script.async = true;
                            script.defer = true;
                            script.onload = resolve;
                            script.onerror = reject;
                            document.head.appendChild(script);
                        });
                    }
                    return window.__googleMapsPromise;
                },
                initMap() {
                    const hasCoords = this.lat !== null && this.lat !== '' && this.lng !== null && this.lng !== '';
                    const center = {
                        lat: hasCoords ? parseFloat(this.lat) : {{ $defaultLat }},
                        lng: hasCoords ? parseFloat(this.lng) : {{ $defaultLng }},
                    };

                    this.map = new google.maps.Map(this.$refs.map, {
                        center,
                        zoom: hasCoords ? 15 : {{ $defaultZoom }},
                        mapTypeControl: true,
                        streetViewControl: false,
                    });

                    this.marker = new google.maps.Marker({
                        position: center,
                        map: this.map,
                        draggable: true,
                        visible: hasCoords,
                    });

                    this.map.addListener('click', (event) => {
                        this.setPosition(event.latLng.lat(), event.latLng.lng());
                    });

                    this.marker.addListener('dragend', (event) => {
                        this.setPosition(event.latLng.lat(), event.latLng.lng());
                    });

                    if (google.maps.places && this.$refs.search) {
                        const autocomplete = new google.maps.places.Autocomplete(this.$refs.search);
                        autocomplete.bindTo('bounds', this.map);
                        autocomplete.addListener('place_changed', () => {
                            const place = autocomplete.getPlace();
                            if (!place.geometry || !place.geometry.location) {
                                return;
                            }
                            this.map.setCenter(place.geometry.location);
                            this.map.setZoom(16);
                            this.setPosition(
                                place.geometry.location.lat(),
                                place.geometry.location.lng()
                            );
                        });
                    }

                    this.$watch('lat', () => this.syncMarkerFromInputs());
                    this.$watch('lng', () => this.syncMarkerFromInputs());
                },
                setPosition(lat, lng) {
                    const roundedLat = Number(lat.toFixed(6));
                    const roundedLng = Number(lng.toFixed(6));
                    this.lat = roundedLat;
                    this.lng = roundedLng;
                    const pos = { lat: roundedLat, lng: roundedLng };
                    this.marker.setPosition(pos);
                    this.marker.setVisible(true);
                },
                syncMarkerFromInputs() {
                    if (!this.map || !this.marker) {
                        return;
                    }
                    const lat = parseFloat(this.lat);
                    const lng = parseFloat(this.lng);
                    if (Number.isFinite(lat) && Number.isFinite(lng)) {
                        const pos = { lat, lng };
                        this.marker.setPosition(pos);
                        this.marker.setVisible(true);
                        this.map.panTo(pos);
                    }
                },
            }"
            wire:ignore
            class="space-y-2"
        >
            <input
                x-ref="search"
                type="text"
                placeholder="Rechercher une adresse ou un lieu..."
                class="fi-input block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-950 shadow-sm focus:border-primary-500 focus:ring-1 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white"
            />

            <div
                x-ref="map"
                class="w-full rounded-lg border border-gray-300 dark:border-white/10"
                style="height: 360px;"
            ></div>

            <p class="text-xs text-gray-500 dark:text-gray-400">
                Cliquez sur la carte ou déplacez le marqueur pour définir la latitude et la longitude.
            </p>
        </div>
    @endif
</x-dynamic-component>

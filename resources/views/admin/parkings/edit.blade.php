@extends('layouts.admin')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Modifier Parking</h2>

        <a href="{{ route('admin.parkings.index') }}"
           class="btn btn-secondary">
            Retour
        </a>
    </div>

    {{-- Messages d'erreur --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form
                action="{{ route('admin.parkings.update', $parking->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf
                @method('PUT')

                {{-- Nom --}}
                <div class="mb-3">
                    <label class="form-label">Nom du parking</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $parking->name) }}"
                        required
                    >
                </div>

                {{-- Adresse --}}
                <div class="mb-3">
                    <label class="form-label">Adresse</label>
                    <input
                        type="text"
                        name="address"
                        class="form-control"
                        value="{{ old('address', $parking->address) }}"
                        required
                    >
                </div>

                {{-- Ville --}}
                <div class="mb-3">
                    <label class="form-label">Ville</label>
                    <input
                        type="text"
                        name="city"
                        class="form-control"
                        value="{{ old('city', $parking->city) }}"
                        required
                    >
                </div>

                {{-- Coordonnées GPS --}}
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Latitude</label>
                        <input
                            type="number"
                            step="any"
                            name="latitude"
                            class="form-control"
                            value="{{ old('latitude', $parking->latitude) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Longitude</label>
                        <input
                            type="number"
                            step="any"
                            name="longitude"
                            class="form-control"
                            value="{{ old('longitude', $parking->longitude) }}"
                            required
                        >
                    </div>

                </div>

                {{-- Places et prix --}}
                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Total Places</label>
                        <input
                            type="number"
                            name="total_places"
                            class="form-control"
                            value="{{ old('total_places', $parking->total_places) }}"
                            min="1"
                            required
                        >
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Places Disponibles</label>
                        <input
                            type="number"
                            name="available_places"
                            class="form-control"
                            value="{{ old('available_places', $parking->available_places) }}"
                            min="0"
                            required
                        >
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Prix / Heure (DH)</label>
                        <input
                            type="number"
                            name="price_per_hour"
                            class="form-control"
                            value="{{ old('price_per_hour', $parking->price_per_hour) }}"
                            min="0"
                            required
                        >
                    </div>

                </div>

                <hr>

                {{-- Image actuelle --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Image actuelle
                    </label>

                    @if ($parking->image)
                        <div class="mb-3">
                            <img
                                src="{{ asset('storage/' . $parking->image) }}"
                                alt="Image du parking"
                                class="rounded shadow-sm"
                                style="width: 200px; height: 130px; object-fit: cover;"
                            >
                        </div>
                    @else
                        <p class="text-muted">
                            Aucune image enregistrée.
                        </p>
                    @endif
                </div>

                {{-- Nouvelle image --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">
                        Changer l'image du parking
                    </label>

                    <input
                        type="file"
                        name="image"
                        id="image"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <small class="text-muted">
                        Laissez vide pour conserver l'image actuelle.
                        Formats : JPG, PNG, WEBP. Maximum : 2 Mo.
                    </small>

                    {{-- Prévisualisation --}}
                    <div class="mt-3">
                        <img
                            id="preview"
                            src=""
                            alt="Aperçu de la nouvelle image"
                            class="rounded shadow-sm"
                            style="width: 200px; height: 130px; object-fit: cover; display: none;"
                        >
                    </div>
                </div>

                {{-- Boutons --}}
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        Enregistrer les modifications
                    </button>

                    <a
                        href="{{ route('admin.parkings.index') }}"
                        class="btn btn-secondary"
                    >
                        Annuler
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

{{-- JavaScript : aperçu de l'image --}}
<script>
    const imageInput = document.getElementById('image');
    const preview = document.getElementById('preview');

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.src = '';
            preview.style.display = 'none';
        }

    });
</script>

@endsection
@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('pools.index') }}" class="text-blue-600 hover:text-blue-800">← Retour</a>
        <h1 class="text-3xl font-bold text-gray-900 mt-2">Créer un nouveau pool</h1>
    </div>

    <form action="{{ route('pools.store') }}" method="POST" class="bg-white rounded-lg shadow p-8">
        @csrf

        {{-- Type --}}
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Type de pool *</label>
            <select id="type" name="type" required class="w-full px-4 py-2 border rounded-lg">
                <option value="">-- Choisir --</option>
                <option value="principal">Pool principal</option>
                <option value="sous-pool">Sous-pool</option>
                <option value="section">Section</option>
            </select>
        </div>

        {{-- Nom du pool principal --}}
        <div class="mb-6" id="principal_name_wrapper" style="display:none;">
            <label class="block text-sm font-medium text-gray-700 mb-2">Nom du pool principal *</label>
            <input type="text" id="principal_name" name="principal_name"
                class="w-full px-4 py-2 border rounded-lg">
        </div>

        {{-- Choix du pool principal existant --}}
        <div class="mb-6" id="principal_id_wrapper" style="display:none;">
            <label class="block text-sm font-medium text-gray-700 mb-2">Pool principal *</label>
            <select id="principal_id" name="principal_id" class="w-full px-4 py-2 border rounded-lg">
                <option value="">-- Choisir --</option>
                @foreach ($poolsPrincipaux as $p)
                    <option value="{{ $p->id }}">{{ $p->nom }}</option>
                @endforeach
            </select>
        </div>

        {{-- Numéro --}}
        <div class="mb-6" id="numero_wrapper" style="display:none;">
            <label class="block text-sm font-medium text-gray-700 mb-2">Numéro *</label>
            <input type="number" id="numero" name="numero" min="1" max="99"
                class="w-full px-4 py-2 border rounded-lg">
        </div>

        {{-- Sous-numéro --}}
        <div class="mb-6" id="sous_numero_wrapper" style="display:none;">
            <label class="block text-sm font-medium text-gray-700 mb-2">Sous-numéro *</label>
            <input type="number" id="sous_numero" name="sous_numero" min="1" max="99"
                class="w-full px-4 py-2 border rounded-lg">
        </div>

        {{-- Responsable --}}
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Responsable du pool</label>
            <select id="responsable_id" name="responsable_id" class="w-full px-4 py-2 border rounded-lg">
                <option value="">-- Aucun --</option>
                @foreach ($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->role_label }})</option>
                @endforeach
            </select>
        </div>

        {{-- Prévisualisation --}}
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Nom généré :</label>
            <p id="preview_nom" class="text-lg font-semibold text-blue-700">—</p>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Créer le pool
            </button>
            <a href="{{ route('pools.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                Annuler
            </a>
        </div>
    </form>
</div>

{{-- JS --}}
<script>
const typeSelect = document.getElementById('type');
const principalName = document.getElementById('principal_name');
const principalId = document.getElementById('principal_id');
const numero = document.getElementById('numero');
const sousNumero = document.getElementById('sous_numero');
const preview = document.getElementById('preview_nom');

function updatePreview() {
    const type = typeSelect.value;
    const name = principalName.value.trim();
    const parentLabel = principalId.options[principalId.selectedIndex]?.text || '';
    const num = numero.value;
    const sub = sousNumero.value;

    let final = '—';

    if (type === 'principal' && name) final = name;
    if (type === 'sous-pool' && parentLabel && num) final = `${parentLabel} ${num}`;
    if (type === 'section' && parentLabel && num && sub) final = `${parentLabel} ${num}-${sub}`;

    preview.textContent = final;
}

function fetchNextNumber() {
    const type = typeSelect.value;
    const name = principalName.value;
    const parent = principalId.value;

    fetch(`/pools/next-number?type=${type}&principal_name=${name}&principal_id=${parent}`)
        .then(r => r.json())
        .then(data => {
            if (type === 'principal') numero.value = data.next;
            if (type === 'sous-pool') numero.value = data.next;
            if (type === 'section') sousNumero.value = data.next;
            updatePreview();
        });
}

typeSelect.addEventListener('change', () => {
    const t = typeSelect.value;

    document.getElementById('principal_name_wrapper').style.display = t === 'principal' ? 'block' : 'none';
    document.getElementById('principal_id_wrapper').style.display = t !== 'principal' ? 'block' : 'none';
    document.getElementById('numero_wrapper').style.display = ['sous-pool','principal','section'].includes(t) ? 'block' : 'none';
    document.getElementById('sous_numero_wrapper').style.display = t === 'section' ? 'block' : 'none';

    fetchNextNumber();
});

[principalName, principalId, numero, sousNumero].forEach(el => {
    el.addEventListener('input', () => { fetchNextNumber(); });
    el.addEventListener('change', () => { fetchNextNumber(); });
});
</script>
@endsection

@extends('layouts.app')

@section('content')
    <div x-data="{
        search: '',
        filterNom: '',
        service: '{{ request('service') }}',
        role: '{{ request('role') }}',
        sortField: 'nom',
        sortDirection: 'asc',

        matches(employee) {
            const s = this.search.toLowerCase();
            const fn = this.filterNom.toLowerCase();

            const textMatch =
                employee.nom.toLowerCase().includes(s) ||
                employee.prenom.toLowerCase().includes(s) ||
                employee.service.toLowerCase().includes(s) ||
                employee.role.toLowerCase().includes(s);

            const nomMatch = employee.nom.toLowerCase().includes(fn);
            const serviceMatch = this.service === '' || employee.service === this.service;
            const roleMatch = this.role === '' || employee.role === this.role;

            return textMatch && nomMatch && serviceMatch && roleMatch;
        },

        sortBy(field) {
            if (this.sortField === field) {
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortField = field;
                this.sortDirection = 'asc';
            }
        },

        sorted(employees) {
            return [...employees].sort((a, b) => {
                let fa = a[this.sortField].toLowerCase();
                let fb = b[this.sortField].toLowerCase();

                if (fa < fb) return this.sortDirection === 'asc' ? -1 : 1;
                if (fa > fb) return this.sortDirection === 'asc' ? 1 : -1;
                return 0;
            });
        }
    }">
        <div class="space-y-8">

            <!-- SEARCH + FILTERS -->
            <form method="GET" class="flex flex-wrap gap-4 mb-6">

                <!-- Search global -->
                <input type="text" x-model="search" placeholder="Recherche globale..." class="p-2 border rounded w-64">

                <!-- Filter: Nom -->
                <input type="text" x-model="filterNom" placeholder="Filtrer par nom..." class="p-2 border rounded w-64">

                <!-- Filter: Service -->
                <select name="service" class="p-2 border rounded">
                    <option value="">Tous les services</option>
                    <option value="IT" {{ request('service') == 'IT' ? 'selected' : '' }}>IT</option>
                    <option value="RH" {{ request('service') == 'RH' ? 'selected' : '' }}>RH</option>
                    <option value="Finance" {{ request('service') == 'Finance' ? 'selected' : '' }}>Finance</option>
                </select>

                <!-- Filter: Role -->
                <select name="role" class="p-2 border rounded">
                    <option value="">Tous les rôles</option>
                    <option value="Manager" {{ request('role') == 'Manager' ? 'selected' : '' }}>Manager</option>
                    <option value="Employé" {{ request('role') == 'Employé' ? 'selected' : '' }}>Employé</option>
                </select>

                <button class="px-4 py-2 bg-blue-600 text-white rounded">
                    Filtrer
                </button>
            </form>

            <h1 class="text-3xl font-bold text-gray-800">
                {{ __('dashboard.employees_list') }}
            </h1>
            @if (session('toast'))
                <script>
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: "{{ session('toast') }}"
                    }));
                </script>
            @endif


            <div class="bg-white shadow-xl rounded-2xl p-6">

                <!-- Alpine data injection -->
                <script>
                    window.employeesData = @js(
    $employees->map(
        fn($e) => [
            'id' => $e->id,
            'nom' => $e->nom,
            'prenom' => $e->prenom,
            'service' => $e->service,
            'role' => $e->role,
            'photo' => $e->photo,
            'edit_url' => route('employees.edit', $e),
        ],
    ),
);
                </script>

                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-left">

                            <th class="p-3 font-semibold cursor-pointer" @click="sortBy('nom')">
                                Nom
                                <span x-show="sortField === 'nom'">
                                    <span x-show="sortDirection === 'asc'">▲</span>
                                    <span x-show="sortDirection === 'desc'">▼</span>
                                </span>
                            </th>

                            <th class="p-3 font-semibold cursor-pointer" @click="sortBy('prenom')">
                                Prénom
                                <span x-show="sortField === 'prenom'">
                                    <span x-show="sortDirection === 'asc'">▲</span>
                                    <span x-show="sortDirection === 'desc'">▼</span>
                                </span>
                            </th>

                            <th class="p-3 font-semibold cursor-pointer" @click="sortBy('service')">
                                Service
                                <span x-show="sortField === 'service'">
                                    <span x-show="sortDirection === 'asc'">▲</span>
                                    <span x-show="sortDirection === 'desc'">▼</span>
                                </span>
                            </th>

                            <th class="p-3 font-semibold cursor-pointer" @click="sortBy('role')">
                                Rôle
                                <span x-show="sortField === 'role'">
                                    <span x-show="sortDirection === 'asc'">▲</span>
                                    <span x-show="sortDirection === 'desc'">▼</span>
                                </span>
                            </th>

                            <th class="p-3 font-semibold">
                                Actions
                            </th>

                        </tr>
                    </thead>

                    <tbody>
                        <template x-for="employee in sorted(window.employeesData).filter(e => matches(e))"
                            :key="employee.id">

                            <tr x-data="{ removing: false, open: false }" x-ref="row" x-show="!removing" x-transition.duration.700ms
                                x-transition:leave="transform opacity-100"
                                x-transition:leave-start="translate-x-0 translate-y-0 scale-100 opacity-100"
                                x-transition:leave-end="translate-x-40 translate-y-20 scale-0 opacity-0 origin-right"
                                class="border-b hover:bg-gray-100 transition">

                                <!-- PHOTO + NOM -->
                                <td class="p-3 flex items-center gap-3">

                                    <template x-if="employee.photo">
                                        <img :src="'/storage/' + employee.photo"
                                            class="w-10 h-10 rounded-full object-cover">
                                    </template>

                                    <template x-if="!employee.photo">
                                        <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-semibold"
                                            x-text="employee.prenom.substring(0,1).toUpperCase()">
                                        </div>
                                    </template>

                                    <div>
                                        <div class="font-semibold text-gray-800" x-text="employee.nom"></div>
                                        <div class="text-gray-500 text-sm" x-text="employee.prenom"></div>
                                    </div>
                                </td>

                                <!-- PRENOM -->
                                <td class="p-3" x-text="employee.prenom"></td>

                                <!-- SERVICE -->
                                <td class="p-3">
                                    <span class="px-3 py-1 rounded-full text-sm"
                                        :class="{
                                            'bg-blue-100 text-blue-700': employee.service === 'IT',
                                            'bg-pink-100 text-pink-700': employee.service === 'RH',
                                            'bg-green-100 text-green-700': employee.service === 'Finance',
                                            'bg-gray-100 text-gray-700': !['IT', 'RH', 'Finance'].includes(employee
                                                .service)
                                        }"
                                        x-text="employee.service">
                                    </span>
                                </td>

                                <!-- ROLE -->
                                <td class="p-3">
                                    <span class="px-3 py-1 rounded-full text-sm font-medium"
                                        :class="{
                                            'bg-purple-100 text-purple-700': employee.role === 'Manager',
                                            'bg-gray-100 text-gray-700': employee.role === 'Employé',
                                            'bg-gray-200 text-gray-700': !['Manager', 'Employé'].includes(employee.role)
                                        }"
                                        x-text="employee.role">
                                    </span>
                                </td>

                                <!-- ACTIONS -->
                                <td class="p-3">
                                    <div class="flex gap-3">

                                        <!-- Voir -->
                                        <a :href="'/employees/' + employee.id"
                                            class="text-blue-600 hover:text-blue-800 font-medium cursor-pointer">
                                            Voir
                                        </a>

                                        <!-- Modifier -->
                                        <a :href="employee.edit_url"
                                            class="text-yellow-600 hover:text-yellow-800 font-medium cursor-pointer">
                                            Modifier
                                        </a>

                                        <!-- Supprimer (ouvre le modal) -->
                                        <button @click="open = true"
                                            class="text-red-600 hover:text-red-800 font-medium cursor-pointer">
                                            Supprimer
                                        </button>

                                        <!-- MODAL -->
                                        <div x-show="open" x-transition.opacity
                                            class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">

                                            <div x-show="open" x-transition.scale
                                                class="bg-white rounded-xl shadow-2xl p-6 w-96">

                                                <h2 class="text-xl font-bold text-gray-800 mb-4">
                                                    Confirmation
                                                </h2>

                                                <p class="text-gray-600 mb-6">
                                                    Voulez-vous vraiment supprimer ce salarié ?
                                                </p>

                                                <div class="flex justify-end gap-3">

                                                    <!-- Annuler -->
                                                    <button @click="open = false"
                                                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                                                        Annuler
                                                    </button>

                                                    <!-- Confirmer -->
                                                    <form :action="'/employees/' + employee.id" method="POST"
                                                        x-ref="form">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            @click="
                                                                open = false;
                                                                setTimeout(() => {
                                                                    removing = true;
                                                                    window.dispatchEvent(new CustomEvent('aspire'));
                                                                    setTimeout(() => $refs.form.submit(), 700);
                                                                }, 50);
                                                            "
                                                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 cursor-pointer">
                                                            Supprimer
                                                        </button>

                                                    </form>

                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </td>

                            </tr>

                        </template>

                        <!-- Aucun résultat -->
                        <template x-if="sorted(window.employeesData).filter(e => matches(e)).length === 0">
                            <tr>
                                <td colspan="5" class="p-4 text-center text-gray-500">
                                    Aucun salarié trouvé.
                                </td>
                            </tr>
                        </template>
                    </tbody>

                </table>

                {{ $employees->links() }}

            </div>
        </div>
    </div>
@endsection

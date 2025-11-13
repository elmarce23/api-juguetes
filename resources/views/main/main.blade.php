<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel - Juguetes</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>

<body class="bg-gray-100 text-gray-800" x-data="panelData()" x-init="loadData('juguetes')">

    {{-- NAVBAR --}}
    <nav class="bg-blue-600 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <span class="text-2xl font-bold tracking-wide">Panel</span>
                </div>

                <div class="hidden md:flex space-x-8">
                    <button @click="setActive('juguetes')" :class="active === 'juguetes' ? 'bg-blue-800' : ''"
                        class="px-3 py-2 rounded-md hover:bg-blue-700 transition">Juguetes</button>
                    <button @click="setActive('ventas')" :class="active === 'ventas' ? 'bg-blue-800' : ''"
                        class="px-3 py-2 rounded-md hover:bg-blue-700 transition">Ventas</button>
                    <button @click="setActive('pagos')" :class="active === 'pagos' ? 'bg-blue-800' : ''"
                        class="px-3 py-2 rounded-md hover:bg-blue-700 transition">Pagos</button>
                    <button @click="setActive('configuraciones')"
                        :class="active === 'configuraciones' ? 'bg-blue-800' : ''"
                        class="px-3 py-2 rounded-md hover:bg-blue-700 transition">Configuraciones</button>
                </div>

                {{-- MENÚ MÓVIL --}}
                <div class="md:hidden">
                    <button @click="menuOpen = !menuOpen" class="focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- MOBILE MENU --}}
        <div x-show="menuOpen" class="md:hidden bg-blue-700">
            <template x-for="item in ['juguetes', 'ventas', 'pagos', 'configuraciones']" :key="item">
                <button @click="setActive(item); menuOpen=false"
                    class="block px-4 py-2 w-full text-left hover:bg-blue-800 capitalize" x-text="item">
                </button>
            </template>
        </div>
    </nav>

    {{-- CONTENIDO --}}
    <main class="max-w-7xl mx-auto mt-8 p-4 space-y-8">

        {{-- JUGUETES --}}
        <section x-show="active === 'juguetes'" x-transition>
            <div class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-2xl font-semibold mb-4">Listado de Juguetes</h2>
                <template x-if="juguetes.length === 0">
                    <p class="text-gray-500">No hay juguetes disponibles.</p>
                </template>
                <table x-show="juguetes.length" class="min-w-full border text-sm text-left">
                    <thead class="bg-gray-200">
                        <tr>
                            <template x-for="h in juguetesHeaders" :key="h">
                                <th class="py-2 px-4 border" x-text="h"></th>
                            </template>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="row in juguetes" :key="row.id">
                            <tr class="border-b">
                                <template x-for="h in juguetesHeaders" :key="h">
                                    <td class="py-2 px-4 border" x-text="row[h] ?? ''"></td>
                                </template>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- VENTAS --}}
        <section x-show="active === 'ventas'" x-transition>
            <div class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-2xl font-semibold mb-4">Historial de Ventas</h2>
                <template x-if="ventas.length === 0">
                    <p class="text-gray-500">No hay ventas registradas.</p>
                </template>
                <table x-show="ventas.length" class="min-w-full border text-sm text-left">
                    <thead class="bg-gray-200">
                        <tr>
                            <template x-for="h in ventasHeaders" :key="h">
                                <th class="py-2 px-4 border" x-text="h"></th>
                            </template>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="row in ventas" :key="row.id">
                            <tr class="border-b">
                                <template x-for="h in ventasHeaders" :key="h">
                                    <td class="py-2 px-4 border" x-text="row[h] ?? ''"></td>
                                </template>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- PAGOS --}}
        <section x-show="active === 'pagos'" x-transition>
            <div class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-2xl font-semibold mb-4">Pagos Recibidos</h2>
                <template x-if="pagos.length === 0">
                    <p class="text-gray-500">No hay pagos registrados.</p>
                </template>
                <table x-show="pagos.length" class="min-w-full border text-sm text-left">
                    <thead class="bg-gray-200">
                        <tr>
                            <template x-for="h in pagosHeaders" :key="h">
                                <th class="py-2 px-4 border" x-text="h"></th>
                            </template>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="row in pagos" :key="row.id">
                            <tr class="border-b">
                                <template x-for="h in pagosHeaders" :key="h">
                                    <td class="py-2 px-4 border" x-text="row[h] ?? ''"></td>
                                </template>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- CONFIGURACIONES --}}
        <section x-show="active === 'configuraciones'" x-transition>
            <div class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-2xl font-semibold mb-4">Configuraciones del Sistema</h2>
                <p class="text-gray-600 mb-2">Versión: <span class="font-semibold">1.0.0</span></p>
                <p class="text-gray-600 mb-2">Modo: <span class="font-semibold">Producción</span></p>
                <p class="text-gray-600 mb-2">Última actualización: <span class="font-semibold">10/11/2025</span></p>
            </div>
        </section>

    </main>

    {{-- SCRIPT PRINCIPAL --}}
    <script>
        function panelData() {
            return {
                active: 'juguetes',
                menuOpen: false,
                juguetes: [],
                ventas: [],
                pagos: [],
                juguetesHeaders: [],
                ventasHeaders: [],
                pagosHeaders: [],

                async loadData(type) {
                    try {
                        const res = await fetch(`/${type}`);
                        if (!res.ok) throw new Error(`Error ${res.status}`);

                        const json = await res.json();

                        // 🔍 Detectar automáticamente la clave correcta
                        const keyMap = {
                            juguetes: 'productos',
                            ventas: 'ventas',
                            pagos: 'pagos'
                        };

                        const key = keyMap[type];
                        const data = json.data?.[key] || json.data || json;

                        if (!Array.isArray(data)) {
                            console.warn(`Formato inesperado en /api/${type}`, data);
                            return;
                        }

                        if (type === 'juguetes') {
                            this.juguetes = data;
                            this.juguetesHeaders = data.length ? Object.keys(data[0]) : [];
                        } else if (type === 'ventas') {
                            this.ventas = data;
                            this.ventasHeaders = data.length ? Object.keys(data[0]) : [];
                        } else if (type === 'pagos') {
                            this.pagos = data;
                            this.pagosHeaders = data.length ? Object.keys(data[0]) : [];
                        }

                    } catch (error) {
                        console.error(`Error cargando ${type}:`, error);
                    }
                },

                async setActive(type) {
                    this.active = type;
                    await this.loadData(type);
                }
            }
        }
    </script>

</body>

</html>
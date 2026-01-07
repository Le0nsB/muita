<x-layout>
    <x-slot:title>Analyst - Risk Analysis</x-slot:title>

    <div class="max-w-7xl mx-auto p-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <h1 class="text-3xl font-bold mb-6">Risk Analysis</h1>

        <form method="GET" action="/analyst/cases" class="mb-6">
            <div class="flex gap-2">
                <input type="text" name="search" placeholder="Search by case ID" value="{{ $search ?? '' }}" class="flex-1 px-4 py-2 border border-gray-300 rounded">
                <button type="submit" class="bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800">Search</button>
                @if($search)
                    <a href="/analyst/cases" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Clear</a>
                @endif
            </div>
        </form>

        <!-- Pataisi vrb visu tumšāku nākamajā reizē -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">Total</p>
                <p class="text-2xl font-bold">{{ $cases->total() }}</p>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">New</p>
                <p class="text-2xl font-bold text-blue-800">{{ $cases->where('status', 'new')->count() }}</p>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">Screening</p>
                <p class="text-2xl font-bold text-purple-800">{{ $cases->where('status', 'screening')->count() }}</p>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">On Hold</p>
                <p class="text-2xl font-bold text-red-700">{{ $cases->where('status', 'on_hold')->count() }}</p>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">Released</p>
                <p class="text-2xl font-bold text-orange-700">{{ $cases->where('status', 'released')->count() }}</p>
            </div>
        </div>

        <!-- Riska poga priekš visa uzreiz NEAIZTIKT VAIRS -->
        <div class="bg-white p-4 border border-gray-300 rounded mb-6">
            <form method="POST" action="/analyst/risk/all" class="inline">
                @csrf
                <button class="bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800">
                    Run Risk Analysis on All Cases
                </button>
            </form>
        </div>

        <!-- Tabula priekš casiem -->
        <div class="bg-white rounded border border-gray-300 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-blue-900 text-white border-b">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Case ID</th>
                        <th class="px-4 py-3 text-left font-medium">Status</th>
                        <th class="px-4 py-3 text-left font-medium">Risk Level</th>
                        <th class="px-4 py-3 text-left font-medium">Score</th>
                        <th class="px-4 py-3 text-left font-medium">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cases as $case)
                    <tr onclick="toggle('{{ $case->id }}')" class="border-b border-gray-200 hover:bg-gray-50 cursor-pointer
                        @if($case->risk_level === 'low') bg-green-50
                        @elseif($case->risk_level === 'medium') bg-yellow-50
                        @elseif($case->risk_level === 'high') bg-red-50
                        @else bg-white
                        @endif">
                        <td class="px-4 py-3 font-medium">{{ $case->id }}</td>
                        <td class="px-4 py-3 text-xs">
                            <span class="px-2 py-1 rounded
                                @if($case->status === 'new') bg-blue-100 text-blue-800
                                @elseif($case->status === 'screening') bg-yellow-100 text-yellow-800
                                @elseif($case->status === 'in_inspection') bg-orange-100 text-orange-800
                                @elseif($case->status === 'on_hold') bg-red-100 text-red-800
                                @elseif($case->status === 'released') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $case->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if($case->risk_level === 'high')
                                <span class="px-2 py-1 rounded text-xs bg-red-100 text-red-800 font-medium">HIGH</span>
                            @elseif($case->risk_level === 'medium')
                                <span class="px-2 py-1 rounded text-xs bg-yellow-100 text-yellow-800 font-medium">MEDIUM</span>
                            @elseif($case->risk_level === 'low')
                                <span class="px-2 py-1 rounded text-xs bg-green-100 text-green-800 font-medium">LOW</span>
                            @else
                                <span class="text-gray-400 text-xs">Not analyzed</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-mono">{{ $case->risk_score ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="/analyst/risk/{{ $case->id }}" class="inline">
                                @csrf
                                <button onclick="event.stopPropagation()" class="bg-gray-900 opacity-25 text-white text-xs px-3 py-1 rounded hover:bg-blue-700">
                                    Run
                                </button>
                            </form>
                        </td>
                    </tr>

                    <tr id="details-{{ $case->id }}" class="hidden bg-gray-100">
                        <td colspan="5" class="px-4 py-4">
                            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 text-xs">
                                <div>
                                    <p class="text-gray-600 font-medium">Origin</p>
                                    <p class="font-bold">{{ $case->origin_country }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 font-medium">Destination</p>
                                    <p class="font-bold">{{ $case->destination_country }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 font-medium">Vehicle</p>
                                    <p class="font-bold">{{ $case->vehicle_id }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 font-medium">Declarant</p>
                                    <p class="font-bold">{{ $case->declarant_id }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 font-medium">Priority</p>
                                    <p class="font-bold">{{ ucfirst($case->priority) }}</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">No cases found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($cases->hasPages())
        <div class="bg-white p-4 border border-gray-300 border-t-0 flex items-center justify-between flex-wrap gap-4">
            <div class="text-sm text-gray-600">
                {{ $cases->firstItem() }}-{{ $cases->lastItem() }} of {{ $cases->total() }}
            </div>
            <div class="flex gap-1 items-center flex-wrap">
                @if ($cases->onFirstPage())
                    <button disabled class="px-2 py-1 bg-gray-200 text-gray-500 rounded cursor-not-allowed text-sm">←</button>
                @else
                    <a href="{{ $cases->previousPageUrl() }}" class="px-2 py-1 bg-blue-900 text-white rounded hover:bg-blue-800 text-sm">←</a>
                @endif

                <span class="text-sm text-gray-600 px-2">{{ $cases->currentPage() }}/{{ $cases->lastPage() }}</span>

                @if ($cases->hasMorePages())
                    <a href="{{ $cases->nextPageUrl() }}" class="px-2 py-1 bg-blue-900 text-white rounded hover:bg-blue-800 text-sm">→</a>
                @else
                    <button disabled class="px-2 py-1 bg-gray-200 text-gray-500 rounded cursor-not-allowed text-sm">→</button>
                @endif
            </div>
        </div>
        @endif
    </div>

    <script>
        function toggle(id) {
            document.getElementById('details-' + id).classList.toggle('hidden');
        }
    </script>
</x-layout>

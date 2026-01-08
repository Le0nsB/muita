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
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <input type="text" name="search" placeholder="Case ID" value="{{ $search ?? '' }}" class="px-4 py-2 border border-gray-300 rounded">
                <input type="text" name="vehicle" placeholder="Vehicle Plate" value="{{ $vehicleSearch ?? '' }}" class="px-4 py-2 border border-gray-300 rounded">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input type="text" name="company" placeholder="Company/Party ID" value="{{ $company ?? '' }}" class="px-4 py-2 border border-gray-300 rounded">
                <select name="status" class="px-4 py-2 border border-gray-300 rounded">
                    <option value="">All Statuses</option>
                    <option value="new" {{ ($statusFilter ?? '') == 'new' ? 'selected' : '' }}>New</option>
                    <option value="screening" {{ ($statusFilter ?? '') == 'screening' ? 'selected' : '' }}>Screening</option>
                    <option value="in_inspection" {{ ($statusFilter ?? '') == 'in_inspection' ? 'selected' : '' }}>In Inspection</option>
                    <option value="on_hold" {{ ($statusFilter ?? '') == 'on_hold' ? 'selected' : '' }}>On Hold</option>
                    <option value="released" {{ ($statusFilter ?? '') == 'released' ? 'selected' : '' }}>Released</option>
                    <option value="closed" {{ ($statusFilter ?? '') == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800">Search</button>
                    @if($search || $vehicleSearch || $company || $statusFilter)
                        <a href="/analyst/cases" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Clear</a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Pataisi vrb visu tumšāku nākamajā reizē -->
        <div class="grid grid-cols-2 md:grid-cols-7 gap-4 mb-6">
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">Total</p>
                <p class="text-2xl font-bold">{{ $totalCases }}</p>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">New</p>
                <p class="text-2xl font-bold text-blue-800">{{ $newCount }}</p>
                <p class="text-xs text-gray-500">{{ $totalCases > 0 ? number_format(($newCount / $totalCases) * 100, 1) : 0 }}%</p>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">Screening</p>
                <p class="text-2xl font-bold text-purple-700">{{ $screeningCount }}</p>
                <p class="text-xs text-gray-500">{{ $totalCases > 0 ? number_format(($screeningCount / $totalCases) * 100, 1) : 0 }}%</p>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">In Inspection</p>
                <p class="text-2xl font-bold text-yellow-700">{{ $inInspectionCount }}</p>
                <p class="text-xs text-gray-500">{{ $totalCases > 0 ? number_format(($inInspectionCount / $totalCases) * 100, 1) : 0 }}%</p>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">On Hold</p>
                <p class="text-2xl font-bold text-red-700">{{ $onHoldCount }}</p>
                <p class="text-xs text-gray-500">{{ $totalCases > 0 ? number_format(($onHoldCount / $totalCases) * 100, 1) : 0 }}%</p>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">Released</p>
                <p class="text-2xl font-bold text-green-700">{{ $releasedCount }}</p>
                <p class="text-xs text-gray-500">{{ $totalCases > 0 ? number_format(($releasedCount / $totalCases) * 100, 1) : 0 }}%</p>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">Closed</p>
                <p class="text-2xl font-bold text-gray-700">{{ $closedCount }}</p>
                <p class="text-xs text-gray-500">{{ $totalCases > 0 ? number_format(($closedCount / $totalCases) * 100, 1) : 0 }}%</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-white p-4 border border-gray-300 rounded">
                <h2 class="text-sm font-bold mb-3">Risk Level Distribution</h2>
                <div style="height: 250px;">
                    <canvas id="riskChart"></canvas>
                </div>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <h2 class="text-sm font-bold mb-3">Inspector Workload</h2>
                <div style="height: 200px;">
                    <canvas id="inspectorChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Riska poga priekš visa uzreiz NEAIZTIKT VAIRS -->
        <div class="bg-white p-4 border border-gray-300 rounded mb-6 flex gap-2">
            <form method="POST" action="/analyst/risk/all" class="inline">
                @csrf
                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Run Risk Analysis on All Cases
                </button>
            </form>
            <form method="POST" action="/analyst/fix-orphaned" class="inline">
                @csrf
                <button class="bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800">
                    Fix Abondoned Cases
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
                        @if($case->risk_level === 'low') bg-blue-50
                        @elseif($case->risk_level === 'medium') bg-blue-100
                        @elseif($case->risk_level === 'high') bg-blue-200
                        @else bg-white
                        @endif">
                        <td class="px-4 py-3 font-medium">{{ $case->id }}</td>
                        <td class="px-4 py-3 text-xs">
                            <span class="px-2 py-1 
                                @if($case->status === 'new') text-blue-800
                                @elseif($case->status === 'screening') text-yellow-800
                                @elseif($case->status === 'in_inspection') text-orange-800
                                @elseif($case->status === 'on_hold') text-red-800
                                @elseif($case->status === 'released') text-green-800
                                @else text-gray-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $case->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if($case->risk_level === 'high')
                                <span class="px-2 py-1 text-xs text-red-800 font-medium">HIGH</span>
                            @elseif($case->risk_level === 'medium')
                                <span class="px-2 py-1 text-xs text-yellow-800 font-medium">MEDIUM</span>
                            @elseif($case->risk_level === 'low')
                                <span class="px-2 py-1 text-xs text-green-800 font-medium">LOW</span>
                            @else
                                <span class="text-gray-400 text-xs">Not analyzed</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-mono">{{ $case->risk_score ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="/analyst/risk/{{ $case->id }}" class="inline">
                                @csrf
                                <button onclick="event.stopPropagation()" class="bg-gray-900 opacity-50 text-white text-xs px-3 py-1 rounded hover:bg-blue-700">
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

                            @if($case->inspections->count() > 0)
                            <div class="mt-4 pt-4 border-t border-gray-300">
                                <p class="text-sm font-medium mb-2">Current Inspections</p>
                                <div class="space-y-2">
                                    @foreach($case->inspections as $inspection)
                                    <div class="bg-white p-2 rounded border border-gray-200 text-xs">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <span class="font-medium">Type:</span> {{ ucfirst($inspection->type) }} |
                                                <span class="font-medium">Inspector:</span> 
                                                @if($inspection->assignedTo && $inspection->assignedTo->role === 'inspector')
                                                    {{ $inspection->assignedTo->username }}
                                                @else
                                                    <span class="text-gray-400">N/A</span>
                                                @endif
                                            </div>
                                            <div>
                                                @if($inspection->decision)
                                                    <span class="px-2 py-1 rounded
                                                        @if($inspection->decision === 'released') bg-green-100 text-green-800
                                                        @elseif($inspection->decision === 'hold') bg-orange-100 text-orange-800
                                                        @else bg-red-100 text-red-800
                                                        @endif">
                                                        {{ ucfirst($inspection->decision) }}
                                                    </span>
                                                @else
                                                    <span class="px-2 py-1 rounded bg-yellow-100 text-yellow-800">Pending</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <div class="mt-4 pt-4 border-t border-gray-300">
                                <p class="text-sm font-medium mb-2">Create Manual Inspection</p>
                                <form method="POST" action="/analyst/inspection/{{ $case->id }}" class="flex gap-2 items-end">
                                    @csrf
                                    <div>
                                        <label class="block text-xs text-gray-600 mb-1">Type</label>
                                        <select name="type" class="border border-gray-300 rounded px-2 py-1 text-xs" required>
                                            <option value="document">Document</option>
                                            <option value="xray">X-Ray</option>
                                            <option value="physical">Physical</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-600 mb-1">Assign to Inspector</label>
                                        <select name="inspector_id" class="border border-gray-300 rounded px-2 py-1 text-xs" required>
                                            <option value="">Select inspector...</option>
                                            @php
                                                $inspectors = \App\Models\User::where('role', 'inspector')->where('active', true)->get();
                                            @endphp
                                            @foreach($inspectors as $inspector)
                                                <option value="{{ $inspector->id }}">{{ $inspector->username }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-xs">
                                        Create Inspection
                                    </button>
                                </form>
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function toggle(id) {
            document.getElementById('details-' + id).classList.toggle('hidden');
        }

        const riskCtx = document.getElementById('riskChart').getContext('2d');
        new Chart(riskCtx, {
            type: 'doughnut',
            data: {
                labels: ['High Risk', 'Medium Risk', 'Low Risk', 'Not Analyzed'],
                datasets: [{
                    data: [{{ $highRiskCount }}, {{ $mediumRiskCount }}, {{ $lowRiskCount }}, {{ $noRiskCount }}],
                    backgroundColor: ['#dc2626', '#f59e0b', '#10b981', '#6b7280'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });

        const inspectorCtx = document.getElementById('inspectorChart').getContext('2d');
        new Chart(inspectorCtx, {
            type: 'bar',
            data: {
                labels: [
                    @foreach($inspectorStats as $inspector)
                        '{{ $inspector->username }}',
                    @endforeach
                ],
                datasets: [{
                    label: 'Active Inspections',
                    data: [
                        @foreach($inspectorStats as $inspector)
                            {{ $inspector->inspections_count }},
                        @endforeach
                    ],
                    backgroundColor: '#3b82f6',
                    borderColor: '#2563eb',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
</x-layout>

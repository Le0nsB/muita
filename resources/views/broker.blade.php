<x-layout>
    <div class="max-w-7xl mx-auto p-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <h1 class="text-3xl font-bold mb-6">Broker Dashboard</h1>

        <div class="bg-white p-6 rounded border border-gray-200 shadow-sm mb-6">
            <h2 class="text-xl font-bold mb-4">Add New Document</h2>
            <form action="{{ route('broker.document.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label for="case_id" class="block text-sm font-medium mb-1">Case</label>
                    <select name="case_id" id="case_id" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" required>
                        <option value="">Select a case...</option>
                        @foreach($all_cases as $c)
                            <option value="{{ $c->id }}">{{ $c->id }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="filename" class="block text-sm font-medium mb-1">File Name</label>
                    <input type="text" name="filename" id="filename" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" required>
                </div>
                <div>
                    <label for="category" class="block text-sm font-medium mb-1">Category</label>
                    <select name="category" id="category" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" required>
                        <option value="cmr">CMR</option>
                        <option value="coo">COO</option>
                        <option value="invoice">Invoice</option>
                        <option value="packing list">Packing List</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label for="pages" class="block text-sm font-medium mb-1">Pages</label>
                    <input type="number" name="pages" id="pages" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" min="1" required>
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800 w-full">Upload Document</button>
                </div>
            </form>
        </div>

        <!-- Filtrs (kkas isti nebija ar statusa filtrēšanu) -->
        <div class="bg-white p-6 rounded border border-gray-200 shadow-sm mb-6">
            <h2 class="text-xl font-bold mb-4">Filter Cases</h2>
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium mb-1">Search</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" placeholder="Case ID or Vehicle">
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium mb-1">Status</label>
                    <select name="status" id="status" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                        <option value="">All</option>
                        <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                        <option value="screening" {{ request('status') == 'screening' ? 'selected' : '' }}>Screening</option>
                        <option value="in_inspection" {{ request('status') == 'in_inspection' ? 'selected' : '' }}>In Inspection</option>
                        <option value="on_hold" {{ request('status') == 'on_hold' ? 'selected' : '' }}>On Hold</option>
                        <option value="released" {{ request('status') == 'released' ? 'selected' : '' }}>Released</option>
                        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                <div>
                    <label for="priority" class="block text-sm font-medium mb-1">Priority</label>
                    <select name="priority" id="priority" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                        <option value="">All</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800 flex-1">Filter</button>
                    <a href="{{ route('broker.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500 text-center flex-1">Clear</a>
                </div>
            </form>
        </div>

        <!-- Vjg salabot lai rāda jaunos dokumentus -->
        <div class="bg-white rounded border border-gray-200 shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 border-b border-gray-300">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Case ID</th>
                        <th class="px-4 py-3 text-left font-medium">Status</th>
                        <th class="px-4 py-3 text-left font-medium">Priority</th>
                        <th class="px-4 py-3 text-left font-medium">Documents</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cases as $case)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium">{{ $case->id }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded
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
                                <span class="px-2 py-1 text-xs rounded
                                    @if($case->priority === 'high') bg-red-100 text-red-800
                                    @elseif($case->priority === 'medium') bg-yellow-100 text-yellow-800
                                    @else bg-green-100 text-green-800
                                    @endif">
                                    {{ ucfirst($case->priority) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-600">
                                @if($case->documents->count())
                                    <div class="space-y-1">
                                        @foreach($case->documents as $doc)
                                            <div>{{ $doc->filename }}</div>
                                        @endforeach
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">No cases found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($cases->hasPages())
        <div class="bg-white p-4 border border-gray-300 border-t-0 rounded-b flex items-center justify-between flex-wrap gap-4">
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
</x-layout>

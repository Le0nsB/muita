<x-layout>
    <x-slot:title>Audit Logs</x-slot:title>

    <div class="max-w-7xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Audit Logs</h1>

        <form method="GET" action="/admin/audit-logs" class="bg-white p-4 border border-gray-300 rounded mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <select name="model" class="px-4 py-2 border border-gray-300 rounded">
                    <option value="">All Models</option>
                    <option value="User" {{ ($model ?? '') == 'User' ? 'selected' : '' }}>User</option>
                    <option value="CustomsCase" {{ ($model ?? '') == 'CustomsCase' ? 'selected' : '' }}>Customs Case</option>
                    <option value="Inspection" {{ ($model ?? '') == 'Inspection' ? 'selected' : '' }}>Inspection</option>
                </select>
                <select name="action" class="px-4 py-2 border border-gray-300 rounded">
                    <option value="">All Actions</option>
                    <option value="user_created" {{ ($action ?? '') == 'user_created' ? 'selected' : '' }}>User Created</option>
                    <option value="user_updated" {{ ($action ?? '') == 'user_updated' ? 'selected' : '' }}>User Updated</option>
                    <option value="user_deleted" {{ ($action ?? '') == 'user_deleted' ? 'selected' : '' }}>User Deleted</option>
                    <option value="inspection_created" {{ ($action ?? '') == 'inspection_created' ? 'selected' : '' }}>Inspection Created</option>
                    <option value="decision_made" {{ ($action ?? '') == 'decision_made' ? 'selected' : '' }}>Decision Made</option>
                    <option value="status_changed" {{ ($action ?? '') == 'status_changed' ? 'selected' : '' }}>Status Changed</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800">Filter</button>
                    @if($model || $action)
                        <a href="/admin/audit-logs" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Clear</a>
                    @endif
                </div>
            </div>
        </form>

        <div class="bg-white border border-gray-300 rounded overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 border-b border-gray-300">
                    <tr>
                        <th class="px-4 py-3 text-left">Timestamp</th>
                        <th class="px-4 py-3 text-left">User</th>
                        <th class="px-4 py-3 text-left">Action</th>
                        <th class="px-4 py-3 text-left">Model</th>
                        <th class="px-4 py-3 text-left">Model ID</th>
                        <th class="px-4 py-3 text-left">IP Address</th>
                        <th class="px-4 py-3 text-left">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                            <td class="px-4 py-3">{{ $log->user ? $log->user->username : 'System' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    {{ str_contains($log->action, 'created') ? 'bg-green-100 text-green-800' : '' }}
                                    {{ str_contains($log->action, 'updated') || str_contains($log->action, 'changed') ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ str_contains($log->action, 'deleted') ? 'bg-red-100 text-red-800' : '' }}
                                    {{ str_contains($log->action, 'decision') ? 'bg-purple-100 text-purple-800' : '' }}">
                                    {{ ucwords(str_replace('_', ' ', $log->action)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ $log->model }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $log->model_id }}</td>
                            <td class="px-4 py-3 text-xs">{{ $log->ip_address }}</td>
                            <td class="px-4 py-3">
                                @if($log->changes)
                                    <button onclick="toggleDetails('{{ $log->id }}')" class="text-blue-600 hover:underline text-xs">
                                        View
                                    </button>
                                    <div id="details-{{ $log->id }}" class="hidden mt-2 p-2 bg-gray-50 rounded text-xs">
                                        <pre class="whitespace-pre-wrap">{{ json_encode($log->changes, JSON_PRETTY_PRINT) }}</pre>
                                    </div>
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
        <div class="bg-white p-4 border border-gray-300 border-t-0 rounded-b flex items-center justify-between">
            <div class="text-sm text-gray-600">
                {{ $logs->firstItem() }}-{{ $logs->lastItem() }} of {{ $logs->total() }}
            </div>
            <div class="flex gap-1 items-center">
                @if ($logs->onFirstPage())
                    <button disabled class="px-2 py-1 bg-gray-200 text-gray-500 rounded cursor-not-allowed text-sm">←</button>
                @else
                    <a href="{{ $logs->previousPageUrl() }}" class="px-2 py-1 bg-blue-900 text-white rounded hover:bg-blue-800 text-sm">←</a>
                @endif

                <span class="text-sm text-gray-600 px-2">{{ $logs->currentPage() }}/{{ $logs->lastPage() }}</span>

                @if ($logs->hasMorePages())
                    <a href="{{ $logs->nextPageUrl() }}" class="px-2 py-1 bg-blue-900 text-white rounded hover:bg-blue-800 text-sm">→</a>
                @else
                    <button disabled class="px-2 py-1 bg-gray-200 text-gray-500 rounded cursor-not-allowed text-sm">→</button>
                @endif
            </div>
        </div>
        @endif
    </div>

    <script>
        function toggleDetails(id) {
            document.getElementById('details-' + id).classList.toggle('hidden');
        }
    </script>
</x-layout>

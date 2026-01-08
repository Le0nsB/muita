<x-layout>
    <x-slot:title>Admin - User Management</x-slot:title>

    <div class="max-w-7xl mx-auto p-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <h1 class="text-3xl font-bold mb-6">User Management</h1>

      
        <div class="mb-6 flex gap-2">
            <a href="/admin" class="bg-blue-900 text-white px-4 py-2 rounded">Users</a>
            <a href="/admin/audit-logs" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Audit Logs</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-6">
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">Total Users</p>
                <p class="text-2xl font-bold">{{ $totalUsers }}</p>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">Active</p>
                <p class="text-2xl font-bold text-green-700">{{ $activeUsers }}</p>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">Admins</p>
                <p class="text-2xl font-bold text-purple-700">{{ $adminCount }}</p>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">Analysts</p>
                <p class="text-2xl font-bold text-blue-700">{{ $analystCount }}</p>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">Inspectors</p>
                <p class="text-2xl font-bold text-yellow-700">{{ $inspectorCount }}</p>
            </div>
            <div class="bg-white p-4 border border-gray-300 rounded">
                <p class="text-sm text-gray-600">Brokers</p>
                <p class="text-2xl font-bold text-orange-700">{{ $brokerCount }}</p>
            </div>
        </div>

        <form method="GET" action="/admin" class="bg-white p-4 border border-gray-300 rounded mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="search" placeholder="Search by username, name, or ID" value="{{ $search ?? '' }}" class="px-4 py-2 border border-gray-300 rounded">
                <select name="role" class="px-4 py-2 border border-gray-300 rounded">
                    <option value="">All Roles</option>
                    <option value="admin" {{ ($roleFilter ?? '') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="analyst" {{ ($roleFilter ?? '') == 'analyst' ? 'selected' : '' }}>Analyst</option>
                    <option value="inspector" {{ ($roleFilter ?? '') == 'inspector' ? 'selected' : '' }}>Inspector</option>
                    <option value="broker" {{ ($roleFilter ?? '') == 'broker' ? 'selected' : '' }}>Broker</option>
                </select>
                <select name="status" class="px-4 py-2 border border-gray-300 rounded">
                    <option value="">All Status</option>
                    <option value="active" {{ ($statusFilter ?? '') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ ($statusFilter ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800">Search</button>
                    @if($search || $roleFilter || $statusFilter)
                        <a href="/admin" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Clear</a>
                    @endif
                </div>
            </div>
        </form>

        <form method="POST" action="/admin" class="bg-white p-6 rounded border border-gray-300 mb-6">
            <h2 class="text-lg font-bold mb-4">Add New User</h2>
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <input type="text" name="username" placeholder="Username" required
                    class="px-4 py-2 border border-gray-300 rounded" />
                <input type="text" name="full_name" placeholder="Full Name" required
                    class="px-4 py-2 border border-gray-300 rounded" />
                <select name="role" required class="px-4 py-2 border border-gray-300 rounded">
                    <option value="analyst">Analyst</option>
                    <option value="inspector">Inspector</option>
                    <option value="broker">Broker</option>
                    <option value="admin">Admin</option>
                </select>
                <input type="password" name="password" placeholder="Password" required
                    class="px-4 py-2 border border-gray-300 rounded" />
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Create User
                </button>
            </div>
        </form>

        <div class="bg-white border border-gray-300 rounded overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 border-b border-gray-300">
                    <tr>
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Username</th>
                        <th class="px-4 py-3 text-left">Full Name</th>
                        <th class="px-4 py-3 text-left">Role</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $user->id }}</td>
                            <td class="px-4 py-3 font-medium">{{ $user->username }}</td>
                            <td class="px-4 py-3">{{ $user->full_name }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-800' : '' }}
                                    {{ $user->role == 'analyst' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $user->role == 'inspector' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $user->role == 'broker' ? 'bg-orange-100 text-orange-800' : '' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if($user->active)
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-semibold">Active</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-semibold">Inactive</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="/admin/edit/{{ $user->id }}" class="text-blue-600 hover:underline text-xs">Edit</a>
                                    <form method="POST" action="/admin/{{ $user->id }}" class="inline" onsubmit="return confirm('Delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline text-xs">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div> 

        @if($users->hasPages())
        <div class="bg-white p-4 border border-gray-300 border-t-0 rounded-b flex items-center justify-between">
            <div class="text-sm text-gray-600">
                {{ $users->firstItem() }}-{{ $users->lastItem() }} of {{ $users->total() }}
            </div>
            <div class="flex gap-1 items-center">
                @if ($users->onFirstPage())
                    <button disabled class="px-2 py-1 bg-gray-200 text-gray-500 rounded cursor-not-allowed text-sm">←</button>
                @else
                    <a href="{{ $users->previousPageUrl() }}" class="px-2 py-1 bg-blue-900 text-white rounded hover:bg-blue-800 text-sm">←</a>
                @endif

                <span class="text-sm text-gray-600 px-2">{{ $users->currentPage() }}/{{ $users->lastPage() }}</span>

                @if ($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}" class="px-2 py-1 bg-blue-900 text-white rounded hover:bg-blue-800 text-sm">→</a>
                @else
                    <button disabled class="px-2 py-1 bg-gray-200 text-gray-500 rounded cursor-not-allowed text-sm">→</button>
                @endif
            </div>
        </div>
        @endif
    </div>
</x-layout>
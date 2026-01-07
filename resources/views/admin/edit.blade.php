<x-layout>
<x-slot:title>Edit user</x-slot:title>

    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Edit User</h1>

        <div class="bg-white p-6 rounded border border-gray-200 shadow-sm">
            <form method="POST" action="/admin/{{ $user->id }}">
                @csrf 
                @method('PUT')

                <div class="mb-4">
                    <label for="username" class="block text-sm font-medium mb-1">Username</label>
                    <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" />
                </div>

                <div class="mb-4">
                    <label for="full_name" class="block text-sm font-medium mb-1">Full Name</label>
                    <input type="text" name="full_name" id="full_name" value="{{ old('full_name', $user->full_name) }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" />
                </div>

                <div class="mb-4">
                    <label for="role" class="block text-sm font-medium mb-1">Role</label>
                    <select name="role" id="role" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                        <option value="analyst" {{ old('role', $user->role) == 'analyst' ? 'selected' : '' }}>Analyst</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="broker" {{ old('role', $user->role) == 'broker' ? 'selected' : '' }}>Broker</option>
                        <option value="inspector" {{ old('role', $user->role) == 'inspector' ? 'selected' : '' }}>Inspector</option>    
                    </select>
                </div>
                
                <div class="mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="active" id="active" value="1" {{ old('active', $user->active) ? 'checked' : '' }} class="mr-2" />
                        <span class="text-sm font-medium">Active</span>
                    </label>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800">Save Changes</button>
                    <a href="/admin" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Cancel</a>
                </div>
            </form>
        </div>
    </div>

</x-layout>
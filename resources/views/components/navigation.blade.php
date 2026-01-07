<header class="bg-white border-b border-gray-300 shadow-sm">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex justify-between items-center">
            <div class="text-xl font-bold text-gray-900">Muita CRM</div>
            
            @auth
                <div class="flex items-center gap-6">
                    <div class="text-sm text-gray-600">
                        {{ auth()->user()->full_name }} <br>
                        <span class="text-xs text-gray-500">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>

                    @if(auth()->user()->role === 'broker')
                        <a href="/broker" class="text-gray-600 hover:text-gray-900">Dashboard</a>
                    @elseif(auth()->user()->role === 'analyst')
                        <a href="/analyst/cases" class="text-gray-600 hover:text-gray-900">Risk Analysis</a>
                    @elseif(auth()->user()->role === 'inspector')
                        <a href="/inspector" class="text-gray-600 hover:text-gray-900">Inspections</a>
                    @elseif(auth()->user()->role === 'admin')
                        <a href="/admin" class="text-gray-600 hover:text-gray-900">Admin</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-gray-900 text-sm">
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <p class="text-sm text-gray-600">Not logged in</p>
            @endauth
        </div>
    </nav>
</header>

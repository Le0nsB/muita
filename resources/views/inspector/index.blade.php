<x-layout>
    <h1 class="text-2xl font-bold mb-4">Assigned Inspections</h1>

    <table class="w-full bg-white shadow border rounded">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-3 py-2 text-left">Case</th>
                <th class="px-3 py-2 text-left">Inspection Type</th>
                <th class="px-3 py-2 text-left">Risk Flags</th>
                <th class="px-3 py-2 text-left">Route</th>
                <th class="px-3 py-2 text-left">Priority</th>
                <th class="px-3 py-2 text-left">Status</th>
                <th class="px-3 py-2 text-left">Decision</th>
                <th class="px-3 py-2">Action</th>
            </tr>
        </thead>

        <tbody class="divide-y">
            @forelse ($inspections as $ins)
                @if($ins->case)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2">{{ $ins->case->id }}</td>
                    <td class="px-3 py-2">{{ ucfirst($ins->type) }}</td>

                    <td class="px-3 py-2">
                        @if (!empty($ins->case->risk_flags))
                            {{ implode(', ', $ins->case->risk_flags) }}
                        @else
                            -
                        @endif
                    </td>

                    <td class="px-3 py-2">
                        {{ $ins->case->origin_country }} → {{ $ins->case->destination_country }}
                    </td>

                    <td class="px-3 py-2">
                        {{ $ins->case->priority ?? '-' }}
                    </td>

                     <td class="px-3 py-2">
                        {{ $ins->case->status ?? '-' }}
                    </td>

                    <td class="px-3 py-2">
                        {{ $ins->decision ? ucfirst($ins->decision) : 'Pending' }}
                    </td>

                    <td class="px-3 py-2 space-x-1 text-center">
                        @if(!$ins->decision)
                        <form action="/inspector/decision/{{ $ins->id }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <select name="decision" class="border rounded px-2 py-1" required>
                                    <option value="">Select Decision</option>
                                    <option value="released">Release</option>
                                    <option value="hold">Hold</option>
                                    <option value="reject">Reject</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <textarea name="comments" placeholder="Comments" class="border rounded px-2 py-1 w-full" rows="2"></textarea>
                            </div>
                            <div class="mb-2">
                                <textarea name="justifications" placeholder="Justifications" class="border rounded px-2 py-1 w-full" rows="2"></textarea>
                            </div>
                            <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                                Submit Decision
                            </button>
                        </form>
                        @else
                            <span class="text-green-600">Decision: {{ ucfirst($ins->decision) }}</span>
                        @endif
                    </td>
                </tr>
                @endif
            @empty
                <tr>
                    <td class="px-3 py-3 text-center text-gray-600" colspan="8">
                        No assigned inspections 🎉
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layout>

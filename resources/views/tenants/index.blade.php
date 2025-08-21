<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tenants') }}
            <x-btn-link class="ml-4 float-right" href="{{ route('tenants.create') }}">Create Tenant</x-btn-link>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">#</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Name</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Email</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Domain name</th>

                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Created At</th>
                                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tenants as $tenant)
                                    <tr class="border-t">
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $tenant->name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $tenant->email }}</td>

                                        @foreach ($tenant->domains as $domain)
                                            <td class="px-6 py-4 text-sm text-gray-700">{{ $domain->domain }}</td>
                                        @endforeach
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            {{ $tenant->created_at->format('d M, Y') }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            <a href="{{ route('tenants.show', $tenant) }}"
                                                class="text-blue-600 hover:underline">View</a> |
                                            <a href="{{ route('tenants.edit', $tenant) }}"
                                                class="text-green-600 hover:underline">Edit</a> |
                                            <form action="{{ route('tenants.destroy', $tenant) }}" method="POST"
                                                class="inline-block" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-600 hover:underline">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No tenants found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

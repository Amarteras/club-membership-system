<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <!-- Total Members Card -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Total Members</h3>
                            <p class="text-3xl font-bold text-blue-600">{{ \App\Models\User::whereNotNull('membership_id')->count() }}</p>
                        </div>

                        <!-- Total Revenue Card -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Total Revenue</h3>
                            <p class="text-3xl font-bold text-green-600">${{ number_format(\App\Models\Payment::sum('amount'), 2) }}</p>
                        </div>

                        <!-- Active Activities Card -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Active Activities</h3>
                            <p class="text-3xl font-bold text-purple-600">{{ \App\Models\Activity::where('status', 'active')->count() }}</p>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <a href="{{ route('admin.members') }}" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition">
                                <h4 class="font-semibold">Manage Members</h4>
                                <p class="text-sm text-gray-600">View and manage member accounts</p>
                            </a>
                            <a href="{{ route('admin.activities') }}" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition">
                                <h4 class="font-semibold">Manage Activities</h4>
                                <p class="text-sm text-gray-600">Create and manage club activities</p>
                            </a>
                            <a href="{{ route('admin.payments') }}" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition">
                                <h4 class="font-semibold">Payment History</h4>
                                <p class="text-sm text-gray-600">View payment transactions</p>
                            </a>
                            <a href="{{ route('admin.reports') }}" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition">
                                <h4 class="font-semibold">Reports</h4>
                                <p class="text-sm text-gray-600">Generate and view reports</p>
                            </a>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4">Recent Activity</h3>
                        <div class="bg-white rounded-lg shadow overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Activity</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach(\App\Models\Activity::latest()->take(5)->get() as $activity)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $activity->user->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $activity->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $activity->created_at->format('M d, Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout> 
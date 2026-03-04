<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="site-logo-text text-2xl text-[#3b2a1a] mb-6">Candlekeep Admin Dashboard</h1>

        @if(session('success'))
            <div class="mb-4 alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-[#fdf6ec] border border-[#e6d7cc] rounded-xl p-4 shadow-sm">
                <p class="text-xs text-[#5b4632] uppercase tracking-wide mb-1">Total Users</p>
                <p class="text-2xl font-semibold text-[#3b2a1a]">{{ $totalUsers }}</p>
            </div>
            <div class="bg-[#fdf6ec] border border-[#e6d7cc] rounded-xl p-4 shadow-sm">
                <p class="text-xs text-[#5b4632] uppercase tracking-wide mb-1">Total Products</p>
                <p class="text-2xl font-semibold text-[#3b2a1a]">{{ $totalProducts }}</p>
            </div>
            <div class="bg-[#fdf6ec] border border-[#e6d7cc] rounded-xl p-4 shadow-sm">
                <p class="text-xs text-[#5b4632] uppercase tracking-wide mb-1">Total Orders</p>
                <p class="text-2xl font-semibold text-[#3b2a1a]">{{ $totalOrders }}</p>
            </div>
            <div class="bg-[#fdf6ec] border border-[#e6d7cc] rounded-xl p-4 shadow-sm">
                <p class="text-xs text-[#5b4632] uppercase tracking-wide mb-1">Total Revenue</p>
                <p class="text-2xl font-semibold text-[#c9a84c]">${{ number_format($totalRevenue, 2) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-[#fdf6ec] border border-[#e6d7cc] rounded-xl p-4 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-sm font-semibold text-[#3b2a1a]">Monthly Sales</h2>
                </div>
                <canvas id="monthlySalesChart" height="150"></canvas>
            </div>
            <div class="bg-[#fdf6ec] border border-[#e6d7cc] rounded-xl p-4 shadow-sm">
                <h2 class="text-sm font-semibold text-[#3b2a1a] mb-2">Yearly Sales</h2>
                <canvas id="yearlySalesChart" height="150"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-[#fdf6ec] border border-[#e6d7cc] rounded-xl p-4 shadow-sm">
                <h2 class="text-sm font-semibold text-[#3b2a1a] mb-2">Product Revenue Share</h2>
                <canvas id="productShareChart" height="150"></canvas>
            </div>
            <div class="bg-[#fdf6ec] border border-[#e6d7cc] rounded-xl p-4 shadow-sm">
                <h2 class="text-sm font-semibold text-[#3b2a1a] mb-2">Recent Orders</h2>
                <div class="overflow-x-auto">
                    <table class="table text-sm">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->user->name ?? '—' }}</td>
                                <td>${{ number_format($order->total, 2) }}</td>
                                <td>{{ ucfirst($order->status) }}</td>
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const monthlyCtx = document.getElementById('monthlySalesChart').getContext('2d');
            new Chart(monthlyCtx, {
                type: 'bar',
                data: {
                    labels: @json($monthlyLabels),
                    datasets: [{
                        label: 'Sales',
                        backgroundColor: '#c9a84c',
                        borderColor: '#3b2a1a',
                        data: @json($monthlyValues),
                    }],
                },
                options: {responsive: true, scales: {y: {beginAtZero: true}}}
            });

            const yearlyCtx = document.getElementById('yearlySalesChart').getContext('2d');
            new Chart(yearlyCtx, {
                type: 'line',
                data: {
                    labels: @json($yearlyLabels),
                    datasets: [{
                        label: 'Revenue',
                        backgroundColor: '#8b3a2a',
                        borderColor: '#8b3a2a',
                        fill: false,
                        data: @json($yearlyValues),
                    }],
                },
                options: {responsive: true, scales: {y: {beginAtZero: true}}}
            });

            const productCtx = document.getElementById('productShareChart').getContext('2d');
            new Chart(productCtx, {
                type: 'pie',
                data: {
                    labels: @json($productLabels),
                    datasets: [{
                        data: @json($productValues),
                        backgroundColor: ['#c9a84c', '#8b3a2a', '#3b2a1a', '#f5e6c8', '#fdf6ec'],
                    }],
                },
                options: {responsive: true}
            });
        </script>
    @endpush
</x-app-layout>


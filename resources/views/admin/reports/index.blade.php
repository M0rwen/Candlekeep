@extends('admin.layouts.app')

@section('title', 'Sales Reports - Candlekeep Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-earth">Sales Reports</h1>
</div>

<div class="row g-4 mb-4">
    <!-- Yearly/Range Sales Line Chart -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-bottom-0 d-flex justify-content-between align-items-center pt-4">
                <h5 class="mb-0 text-earth fw-bold">Sales Overview</h5>
                
                <form id="date-range-form" class="d-flex gap-2">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light text-muted border-end-0">From</span>
                        <input type="date" id="start_date" name="start_date" class="form-control border-start-0 ps-0" style="width: 130px;">
                    </div>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light text-muted border-end-0">To</span>
                        <input type="date" id="end_date" name="end_date" class="form-control border-start-0 ps-0" style="width: 130px;">
                    </div>
                    <button type="submit" class="btn btn-maroon btn-sm px-3">Filter</button>
                    <button type="button" id="reset-dates" class="btn btn-outline-secondary btn-sm px-3 d-none">Reset Default</button>
                </form>
            </div>
            <div class="card-body">
                <div style="height: 350px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Sales Pie Chart -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-bottom-0 pt-4">
                <h5 class="mb-0 text-earth fw-bold">Top Products by Revenue</h5>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <div style="height: 300px; width: 100%;">
                    <canvas id="productChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Chart instances
    let salesChartInstance = null;
    let productChartInstance = null;
    
    // Theme Colors
    const maroonColor = '#8C5A3C';
    const earthColor = '#4B2E2B';
    const bgColors = [
        '#4B2E2B', '#6e4430', '#8C5A3C', '#a87048', '#C08552',
        '#d4a070', '#e8c4a0', '#6b4c3b', '#9c7060', '#b89080'
    ];

    // Initialize charts
    const ctxSales = document.getElementById('salesChart').getContext('2d');
    const ctxProduct = document.getElementById('productChart').getContext('2d');

    salesChartInstance = new Chart(ctxSales, {
        type: 'line', // Can be dynamically changed to 'bar' for specific date ranges
        data: { labels: [], datasets: [] },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { 
                    callbacks: { 
                        label: function(context) { 
                            return '₱' + context.raw.toLocaleString(undefined, {minimumFractionDigits: 2}); 
                        } 
                    } 
                }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    ticks: { callback: function(value) { return '₱' + value.toLocaleString(); } },
                    grid: { borderDash: [5, 5] }
                },
                x: { grid: { display: false } }
            }
        }
    });

    productChartInstance = new Chart(ctxProduct, {
        type: 'doughnut',
        data: { labels: [], datasets: [] },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 10 } } },
                tooltip: { 
                    callbacks: { 
                        label: function(context) { 
                            return '₱' + context.raw.toLocaleString(undefined, {minimumFractionDigits: 2}); 
                        } 
                    } 
                }
            },
            cutout: '65%'
        }
    });

    // Fetch Date Range Sales Data
    function fetchSalesData(startDate = '', endDate = '') {
        const queryParams = new URLSearchParams();
        if (startDate && endDate) {
            queryParams.append('start_date', startDate);
            queryParams.append('end_date', endDate);
        }

        fetch(`{{ route('admin.reports.sales-data') }}?${queryParams.toString()}`)
            .then(response => response.json())
            .then(data => {
                const isRanged = startDate && endDate;
                
                // Update chart
                salesChartInstance.data = {
                    labels: data.labels,
                    datasets: [{
                        label: 'Total Revenue',
                        data: data.data,
                        backgroundColor: isRanged ? maroonColor : 'rgba(107, 15, 26, 0.1)',
                        borderColor: maroonColor,
                        borderWidth: 2,
                        tension: 0.3,
                        fill: !isRanged
                    }]
                };
                
                // If it's a specific range, change to bar chart. If yearly default, use line chart.
                salesChartInstance.config.type = isRanged ? 'bar' : 'line';
                salesChartInstance.update();
                
                // Toggle reset button visibility
                document.getElementById('reset-dates').classList.toggle('d-none', !isRanged);
            });
    }

    // Fetch Product Distribution Data
    function fetchProductData() {
        fetch(`{{ route('admin.reports.product-data') }}`)
            .then(response => response.json())
            .then(data => {
                productChartInstance.data = {
                    labels: data.labels,
                    datasets: [{
                        data: data.data,
                        backgroundColor: bgColors,
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                };
                productChartInstance.update();
            });
    }

    // Event Listeners
    document.getElementById('date-range-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const start = document.getElementById('start_date').value;
        const end = document.getElementById('end_date').value;
        
        if(start && end) {
            fetchSalesData(start, end);
        } else {
            alert('Please select both a start and end date.');
        }
    });

    document.getElementById('reset-dates').addEventListener('click', function() {
        document.getElementById('start_date').value = '';
        document.getElementById('end_date').value = '';
        fetchSalesData();
    });

    // Initial Load
    fetchSalesData();
    fetchProductData();
});
</script>
@endpush

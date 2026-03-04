<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="site-logo-text text-2xl text-[#3b2a1a]">Manage Books</h1>
            <div class="flex gap-3">
                <form action="{{ route('admin.products.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
                    @csrf
                    <label class="text-sm text-[#fdf6ec] bg-[#3b2a1a] px-3 py-1.5 rounded-full border border-[#c9a84c] cursor-pointer hover:bg-[#4b3826]">
                        <span>Import Excel</span>
                        <input type="file" name="file" class="hidden" onchange="this.form.submit()">
                    </label>
                </form>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                    + New Book
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-4 alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-[#fdf6ec] border border-[#e6d7cc] rounded-xl p-4 shadow-sm">
            <table id="products-table" class="min-w-full text-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cover</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.tailwindcss.min.css">
    @endpush

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.8/js/dataTables.tailwindcss.min.js"></script>
        <script>
            $(function () {
                $('#products-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '{{ route('admin.products.index') }}',
                    columns: [
                        { data: 'id', name: 'id' },
                        { data: 'cover', name: 'cover', orderable: false, searchable: false },
                        { data: 'title', name: 'title' },
                        { data: 'author', name: 'author' },
                        { data: 'category', name: 'category.name', orderable: false },
                        { data: 'price', name: 'price' },
                        { data: 'stock', name: 'stock' },
                        { data: 'status', name: 'status', orderable: false },
                        { data: 'actions', name: 'actions', orderable: false, searchable: false },
                    ],
                    order: [[0, 'desc']],
                    language: {
                        emptyTable: 'No books found in Candlekeep yet.'
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>


@component('admin.layout', ['title' => 'Edit Product — Hulu Mart Admin', 'heading' => 'Edit Product'])
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-brand-green hover:text-brand-dark">
            &larr; Back to Products
        </a>

        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="mt-4 rounded-3xl border border-brand-border bg-white p-6 shadow-card sm:p-8">
            @csrf
            @method('PUT')
            @include('admin.products._form', ['product' => $product, 'categories' => $categories])

            <div class="mt-8 flex items-center justify-end gap-3 border-t border-brand-border pt-5">
                <a href="{{ route('admin.products.index') }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">Update Product</button>
            </div>
        </form>
    </div>
@endcomponent

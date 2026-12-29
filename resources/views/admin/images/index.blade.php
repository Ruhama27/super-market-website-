@component('admin.layout', ['title' => 'Site Images — Hulu Mart Admin', 'heading' => 'Site Images'])
    <p class="text-sm text-brand-muted">
        Update the homepage hero photo, About page photos, and gallery images. Category card photos can be updated under
        <a href="{{ route('admin.categories.index') }}" class="font-semibold text-brand-green hover:underline">Categories</a>.
    </p>

    <div class="mt-8 space-y-10">
        @foreach ($groupedImages as $group => $items)
            <section>
                <h2 class="mb-4 text-xs font-bold uppercase tracking-wider text-brand-green">{{ $group }}</h2>

                <div class="grid gap-6 md:grid-cols-2">
                    @foreach ($items as $siteImage)
                        <form
                            method="POST"
                            action="{{ route('admin.images.update', $siteImage) }}"
                            enctype="multipart/form-data"
                            class="flex flex-col overflow-hidden rounded-2xl border border-brand-border bg-white shadow-card"
                        >
                            @csrf
                            @method('PUT')

                            <div class="relative aspect-[16/10] w-full overflow-hidden bg-brand-light">
                                <img
                                    src="{{ $siteImage->url() }}"
                                    alt="{{ $siteImage->alt_text ?: $siteImage->label }}"
                                    class="h-full w-full object-cover"
                                >
                                <span class="absolute right-3 top-3 rounded-full px-2.5 py-1 text-xs font-bold shadow-sm {{ $siteImage->image_path ? 'bg-brand-green text-white' : 'bg-white/95 text-brand-black' }}">
                                    {{ $siteImage->image_path ? 'Custom Upload' : 'Default' }}
                                </span>
                            </div>

                            <div class="flex flex-1 flex-col gap-4 p-5">
                                <div>
                                    <h3 class="text-base font-extrabold text-brand-black">{{ $siteImage->label }}</h3>
                                    <p class="text-xs text-brand-muted">Key: {{ $siteImage->key }}</p>
                                </div>

                                <div>
                                    <label for="image-{{ $siteImage->id }}" class="block text-xs font-semibold text-brand-black">Upload New Image</label>
                                    <input
                                        id="image-{{ $siteImage->id }}"
                                        name="image"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="mt-1 block w-full rounded-xl border border-gray-300 bg-white p-1.5 text-xs text-brand-muted file:mr-3 file:rounded-lg file:border-0 file:bg-brand-soft file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-brand-dark hover:file:bg-brand-green hover:file:text-white"
                                    >
                                    <p class="mt-1 text-[11px] text-brand-muted">JPG, PNG, or WebP up to 4 MB.</p>
                                </div>

                                <div>
                                    <label for="alt-{{ $siteImage->id }}" class="block text-xs font-semibold text-brand-black">Image Description (Alt Text)</label>
                                    <input
                                        id="alt-{{ $siteImage->id }}"
                                        name="alt_text"
                                        type="text"
                                        value="{{ $siteImage->alt_text }}"
                                        class="mt-1 block w-full rounded-xl border-gray-300 text-xs focus:border-brand-green focus:ring-brand-green"
                                    >
                                </div>

                                @if ($siteImage->image_path)
                                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-red-700">
                                        <input type="checkbox" name="reset_to_default" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-600">
                                        <span>Reset to default photo</span>
                                    </label>
                                @endif

                                <div class="mt-auto pt-1">
                                    <button type="submit" class="btn-primary w-full py-2.5 text-xs">
                                        Save Changes
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
@endcomponent

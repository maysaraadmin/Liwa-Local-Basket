@php
    $range = $product->priceRange();
    $activeVariants = $product->variants->where('is_active', true);
    $inWishlist = in_array($product->id, session('wishlist', []), true);
    $stockColors = [
        'available' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200',
        'limited' => 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200',
        'sold_out' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    ];
@endphp

<article class="flex flex-col overflow-hidden rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
    <div class="relative flex aspect-[4/3] items-center justify-center bg-stone-100 text-stone-400 dark:bg-stone-800">
        @if ($product->image_path)
            <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name_en }}" class="h-full w-full object-cover">
        @else
            <span class="text-sm">{{ __('messages.product') }}</span>
        @endif
        <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="absolute end-2 top-2">
            @csrf
            <button type="submit" aria-label="{{ __('messages.wishlist') }}"
                    class="rounded-full bg-white/90 px-2 py-1 text-lg leading-none shadow dark:bg-stone-900/90 {{ $inWishlist ? 'text-red-500' : 'text-stone-400' }}">
                {{ $inWishlist ? '♥' : '♡' }}
            </button>
        </form>
    </div>
    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-start justify-between gap-2">
            <h3 class="font-semibold">{{ $product->name_en }}</h3>
            <span class="whitespace-nowrap rounded-full px-2 py-0.5 text-xs font-medium {{ $stockColors[$product->stock_status] ?? '' }}">
                {{ __('messages.'.$product->stock_status) }}
            </span>
        </div>
        <p class="mt-1 text-sm text-stone-500">{{ $product->unit }}</p>
        <div class="mt-2 font-semibold">
            @if ($range['has_range'])
                AED {{ number_format($range['min'], 2) }}–{{ number_format($range['max'], 2) }}
            @else
                AED {{ number_format($range['min'], 2) }}
            @endif
        </div>

        <form method="POST" action="{{ route('basket.add') }}" class="mt-auto flex flex-col gap-2 pt-3">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            @if ($activeVariants->isNotEmpty())
                <select name="variant_id" class="w-full rounded-lg border border-stone-300 bg-white px-2 py-1 text-sm dark:border-stone-700 dark:bg-stone-900">
                    @foreach ($activeVariants as $variant)
                        <option value="{{ $variant->id }}" @disabled($variant->isSoldOut())>
                            {{ $variant->displayName() }} — AED {{ number_format((float) $variant->price_aed, 2) }}
                        </option>
                    @endforeach
                </select>
            @endif
            <div class="flex items-center justify-between gap-2">
                <input type="number" name="quantity" value="1" min="1" aria-label="{{ __('messages.quantity') }}"
                       class="w-20 rounded-lg border border-stone-300 bg-white px-2 py-1 text-sm dark:border-stone-700 dark:bg-stone-900">
                <button type="submit" @disabled($product->isSoldOut())
                        class="rounded-lg bg-emerald-600 px-3 py-1 text-sm font-medium text-white hover:bg-emerald-700 disabled:cursor-not-allowed disabled:bg-stone-300 disabled:text-stone-500">
                    {{ __('messages.add_to_basket') }}
                </button>
            </div>
        </form>
    </div>
</article>
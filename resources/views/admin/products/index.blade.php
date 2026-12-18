@extends('layouts.admin')

@section('title', 'Products')

@section('content')
    <div class="admin-list-page">
        <header class="admin-list-hero">
            <div class="admin-list-hero-row">
                <div>
                    <p class="admin-list-kicker">Catalog</p>
                    <h2 class="admin-list-title">Products</h2>
                    <p class="admin-list-lede">Everything in the shop, in euros. Add a piece or open one to edit it.</p>
                </div>
                <div class="admin-list-hero-actions">
                    <a href="{{ route('admin.products.export', request()->query()) }}" class="btn btn-secondary">Export CSV</a>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Add product</a>
                </div>
            </div>
            <div class="admin-list-meta">
                <span class="admin-list-chip">{{ number_format($productCount) }} products</span>
                <span class="admin-list-chip">{{ number_format($disabledCount) }} disabled</span>
                <span class="admin-list-chip">{{ number_format($outOfStockCount) }} out of stock</span>
                <span class="admin-list-chip">{{ number_format($noSkuCount) }} without SKU</span>
                <span class="admin-list-chip">{{ number_format($noGtinCount) }} without GTIN</span>
                <span class="admin-list-chip">{{ number_format($noWeightCount) }} without weight</span>
                @if ($photoStats !== null)
                    <span class="admin-list-chip" title="Main photo plus gallery, averaged over the active products. The goal is 5 per product; a product counts for 5 at most toward it">{{ number_format($photoStats['average'], 3) }} photos per product · {{ number_format($photoStats['completion'], 3) }}% of the 5-photo goal</span>
                @endif
                <span class="admin-list-chip" title="Active products marked as having their model photos and infographics; a product sold in variants also counts once all its active variants are ticked"><span><span data-full-photos-count>{{ $fullPhotosStats['count'] }}</span> with full photos · <span data-full-photos-percent>{{ $fullPhotosStats['percent'] }}</span>%</span></span>
                <span class="admin-list-chip" title="Every photo of the active products (cover, gallery and active variants' photos), counted as sharp when its shorter side is at least 1024 px in the stored file">{{ $sharpPhotoStats['sharp'] }} of {{ $sharpPhotoStats['total'] }} images at 1024 px · {{ $sharpPhotoStats['percent'] }}%</span>
                <span class="admin-list-chip" title="The same photos against Google Merchant Center's recommended size: a listing is shown in every format only above 1500 px on the shorter side">{{ $sharpPhotoStats['recommended'] }} of {{ $sharpPhotoStats['total'] }} images at 1500 px · {{ $sharpPhotoStats['recommended_percent'] }}%</span>
                @if ($search !== '' || $categorySlug !== '' || $supplierId !== null || $ai !== '' || $seo !== '' || $fullPhotos !== '' || $variants !== '')
                    <span class="admin-list-chip is-filtered">Filtered</span>
                @endif
            </div>
        </header>

        @php
            $listQuery = fn (array $overrides = []) => array_filter([
                'tab' => $overrides['tab'] ?? $tab,
                'sort' => $overrides['sort'] ?? $sort,
                'search' => array_key_exists('search', $overrides) ? $overrides['search'] : ($search !== '' ? $search : null),
                'category' => array_key_exists('category', $overrides) ? $overrides['category'] : ($categorySlug !== '' ? $categorySlug : null),
                'supplier' => array_key_exists('supplier', $overrides) ? $overrides['supplier'] : $supplierId,
                'ai' => array_key_exists('ai', $overrides) ? $overrides['ai'] : ($ai !== '' ? $ai : null),
                'seo' => array_key_exists('seo', $overrides) ? $overrides['seo'] : ($seo !== '' ? $seo : null),
                'photos' => array_key_exists('photos', $overrides) ? $overrides['photos'] : ($fullPhotos !== '' ? $fullPhotos : null),
                'variants' => array_key_exists('variants', $overrides) ? $overrides['variants'] : ($variants !== '' ? $variants : null),
            ]);
            $tabQuery = fn (string $name) => $listQuery(['tab' => $name]);
            $sortLink = function (string $column) use ($sort, $listQuery): array {
                $next = $sort === $column.'-asc' ? $column.'-desc' : $column.'-asc';

                return [
                    'url' => route('admin.products.index', $listQuery(['sort' => $next])),
                    'state' => str_starts_with($sort, $column.'-') ? substr($sort, strlen($column) + 1) : null,
                ];
            };
            $hasFilters = $search !== '' || $categorySlug !== '' || $supplierId !== null || $ai !== '' || $seo !== '' || $fullPhotos !== '' || $variants !== '';
            $activeCategory = $categorySlug !== ''
                ? $categories->firstWhere('slug', $categorySlug)
                : null;
            $activeSupplier = $supplierId !== null
                ? $suppliers->firstWhere('id', $supplierId)
                : null;
        @endphp

        <nav class="admin-tabs admin-tabs--dense" aria-label="Product tabs">
            <a href="{{ route('admin.products.index', $tabQuery('active')) }}" class="{{ $tab === 'active' ? 'active' : '' }}">
                Products <span class="admin-tab-count">{{ number_format($activeCount) }}</span>
            </a>
            <a href="{{ route('admin.products.index', $tabQuery('in-stock')) }}" class="starts-group {{ $tab === 'in-stock' ? 'active' : '' }}">
                In stock <span class="admin-tab-count">{{ number_format($inStockCount) }}</span>
            </a>
            <a href="{{ route('admin.products.index', $tabQuery('restocking')) }}" class="{{ $tab === 'restocking' ? 'active' : '' }}">
                Restocking <span class="admin-tab-count">{{ number_format($restockingCount) }}</span>
            </a>
            <a href="{{ route('admin.products.index', $tabQuery('at-supplier')) }}" class="{{ $tab === 'at-supplier' ? 'active' : '' }}">
                At supplier <span class="admin-tab-count">{{ number_format($atSupplierCount) }}</span>
            </a>
            <a href="{{ route('admin.products.index', $tabQuery('out-of-stock')) }}" class="{{ $tab === 'out-of-stock' ? 'active' : '' }}">
                Out of stock <span class="admin-tab-count">{{ number_format($outOfStockCount) }}</span>
            </a>
            {{-- One word for the whole to-do family instead of « Missing » on
                 every tab; screen readers still hear it on each link. --}}
            <span class="admin-tabs-kicker starts-group" aria-hidden="true">Missing</span>
            <a href="{{ route('admin.products.index', $tabQuery('no-sku')) }}" class="{{ $tab === 'no-sku' ? 'active' : '' }}">
                <span><span class="sr-only">Missing </span>SKU</span> <span class="admin-tab-count">{{ number_format($noSkuCount) }}</span>
            </a>
            <a href="{{ route('admin.products.index', $tabQuery('no-gtin')) }}" class="{{ $tab === 'no-gtin' ? 'active' : '' }}">
                <span><span class="sr-only">Missing </span>GTIN</span> <span class="admin-tab-count">{{ number_format($noGtinCount) }}</span>
            </a>
            <a href="{{ route('admin.products.index', $tabQuery('no-weight')) }}" class="{{ $tab === 'no-weight' ? 'active' : '' }}">
                <span><span class="sr-only">Missing </span>Weight</span> <span class="admin-tab-count">{{ number_format($noWeightCount) }}</span>
            </a>
            <a href="{{ route('admin.products.index', $tabQuery('no-image')) }}" class="{{ $tab === 'no-image' ? 'active' : '' }}">
                One image only <span class="admin-tab-count">{{ number_format($oneImageCount) }}</span>
            </a>
            <a href="{{ route('admin.products.index', $tabQuery('few-images')) }}" class="{{ $tab === 'few-images' ? 'active' : '' }}">
                Less than 5 images <span class="admin-tab-count">{{ number_format($fewImagesCount) }}</span>
            </a>
            <a href="{{ route('admin.products.index', $tabQuery('no-seo')) }}" class="{{ $tab === 'no-seo' ? 'active' : '' }}">
                <span><span class="sr-only">Missing </span>SEO</span> <span class="admin-tab-count">{{ number_format($noSeoCount) }}</span>
            </a>
            <a href="{{ route('admin.products.index', $tabQuery('price-mismatch')) }}" class="starts-group {{ $tab === 'price-mismatch' ? 'active' : '' }}">
                Price mismatch <span class="admin-tab-count">{{ number_format($priceMismatchCount) }}</span>
            </a>
            <a href="{{ route('admin.products.index', $tabQuery('disabled')) }}" class="sits-apart {{ $tab === 'disabled' ? 'active' : '' }}">
                Disabled <span class="admin-tab-count">{{ number_format($disabledCount) }}</span>
            </a>
        </nav>

        <form method="GET" action="{{ route('admin.products.index') }}" class="admin-filter-bar">
            <input type="hidden" name="tab" value="{{ $tab }}">
            @if ($sort !== 'id-desc')
                <input type="hidden" name="sort" value="{{ $sort }}">
            @endif

            <div class="admin-filter-row admin-filter-row--products">
                <div class="admin-filter-field admin-filter-field--search">
                    <label class="admin-field-label" for="product-search">Search</label>
                    <input
                        id="product-search"
                        type="search"
                        name="search"
                        class="form-control admin-toolbar-search"
                        placeholder="Name, slug or SKU…"
                        value="{{ $search }}"
                    >
                </div>
                <div class="admin-filter-field">
                    <label class="admin-field-label" for="product-category">Category</label>
                    <select id="product-category" name="category" class="form-control">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>
                                @if ($category->parent_id)
                                    — {{ $category->name['fr'] ?? $category->localizedName() }}
                                @else
                                    {{ $category->name['fr'] ?? $category->localizedName() }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-filter-field">
                    <label class="admin-field-label" for="product-supplier">Supplier</label>
                    <select id="product-supplier" name="supplier" class="form-control">
                        <option value="">All suppliers</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected($supplierId === $supplier->id)>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-filter-field">
                    <label class="admin-field-label" for="product-ai">AI</label>
                    <select id="product-ai" name="ai" class="form-control">
                        <option value="">All</option>
                        <option value="reviewed" @selected($ai === 'reviewed')>Reviewed</option>
                        <option value="pending" @selected($ai === 'pending')>Not reviewed</option>
                    </select>
                </div>
                <div class="admin-filter-field">
                    <label class="admin-field-label" for="product-seo">SEO</label>
                    <select id="product-seo" name="seo" class="form-control">
                        <option value="">All</option>
                        <option value="ok" @selected($seo === 'ok')>OK</option>
                        <option value="off" @selected($seo === 'off')>Off</option>
                    </select>
                </div>
                <div class="admin-filter-field">
                    <label class="admin-field-label" for="product-full-photos">Full photos</label>
                    <select id="product-full-photos" name="photos" class="form-control">
                        <option value="">All</option>
                        <option value="yes" @selected($fullPhotos === 'yes')>Yes</option>
                        <option value="no" @selected($fullPhotos === 'no')>No</option>
                    </select>
                </div>
                <div class="admin-filter-field">
                    <label class="admin-field-label" for="product-variants">Variants</label>
                    <select id="product-variants" name="variants" class="form-control">
                        <option value="">All</option>
                        <option value="yes" @selected($variants === 'yes')>With variants</option>
                        <option value="no" @selected($variants === 'no')>Without variants</option>
                    </select>
                </div>
                <div class="admin-filter-actions">
                    <button type="submit" class="btn btn-primary">Apply</button>
                    @if ($hasFilters)
                        <a href="{{ route('admin.products.index', $listQuery(['search' => null, 'category' => null, 'supplier' => null, 'ai' => null, 'seo' => null, 'photos' => null, 'variants' => null])) }}" class="btn btn-secondary">Clear</a>
                    @endif
                </div>
            </div>
        </form>

        @if ($hasFilters)
            <div class="admin-filter-chips" aria-label="Active filters">
                @if ($search !== '')
                    <a href="{{ route('admin.products.index', $listQuery(['search' => null])) }}" class="admin-filter-chip">
                        Search · {{ $search }}
                        <span aria-hidden="true">×</span>
                    </a>
                @endif
                @if ($activeCategory)
                    <a href="{{ route('admin.products.index', $listQuery(['category' => null])) }}" class="admin-filter-chip">
                        Category · {{ $activeCategory->name['fr'] ?? $activeCategory->localizedName() }}
                        <span aria-hidden="true">×</span>
                    </a>
                @endif
                @if ($activeSupplier)
                    <a href="{{ route('admin.products.index', $listQuery(['supplier' => null])) }}" class="admin-filter-chip">
                        Supplier · {{ $activeSupplier->name }}
                        <span aria-hidden="true">×</span>
                    </a>
                @endif
                @if ($ai !== '')
                    <a href="{{ route('admin.products.index', $listQuery(['ai' => null])) }}" class="admin-filter-chip">
                        AI · {{ $ai === 'reviewed' ? 'Reviewed' : 'Not reviewed' }}
                        <span aria-hidden="true">×</span>
                    </a>
                @endif
                @if ($seo !== '')
                    <a href="{{ route('admin.products.index', $listQuery(['seo' => null])) }}" class="admin-filter-chip">
                        SEO · {{ $seo === 'ok' ? 'OK' : 'Off' }}
                        <span aria-hidden="true">×</span>
                    </a>
                @endif
                @if ($fullPhotos !== '')
                    <a href="{{ route('admin.products.index', $listQuery(['photos' => null])) }}" class="admin-filter-chip">
                        Full photos · {{ $fullPhotos === 'yes' ? 'Yes' : 'No' }}
                        <span aria-hidden="true">×</span>
                    </a>
                @endif
                @if ($variants !== '')
                    <a href="{{ route('admin.products.index', $listQuery(['variants' => null])) }}" class="admin-filter-chip">
                        Variants · {{ $variants === 'yes' ? 'With variants' : 'Without variants' }}
                        <span aria-hidden="true">×</span>
                    </a>
                @endif
            </div>
        @endif

        @if ($products->isEmpty())
            <div class="empty-state">
                <p>
                    @if ($hasFilters)
                        No products match these filters.
                    @else
                        @switch($tab)
                            @case('disabled')
                                No disabled products.
                                @break
                            @case('in-stock')
                                No products in stock.
                                @break
                            @case('at-supplier')
                                No products waiting on the supplier.
                                @break
                            @case('out-of-stock')
                                No out of stock products.
                                @break
                            @case('no-sku')
                                No products missing a SKU.
                                @break
                            @case('no-gtin')
                                No products missing a GTIN.
                                @break
                            @case('no-weight')
                                No products missing a weight.
                                @break
                            @case('no-image')
                                Every product carries more than one image.
                                @break
                            @case('few-images')
                                No product sits between two and four images.
                                @break
                            @case('no-seo')
                                Every product's SEO lengths sit in their good ranges.
                                @break
                            @case('price-mismatch')
                                Every product with a purchase cost sells at its suggested price.
                                @break
                            @default
                                No products found.
                        @endswitch
                    @endif
                </p>
                @if ($tab === 'active')
                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Add product</a>
                @endif
            </div>
        @else
            <p class="admin-result-count">
                Showing {{ $products->firstItem() }}–{{ $products->lastItem() }}
            </p>

            <div class="admin-table-wrap">
                <table class="admin-table admin-products-table">
                    <thead>
                        <tr>
                            @php
                                $idSort = $sortLink('id');
                                $nameSort = $sortLink('name');
                                $stockSort = $sortLink('stock');
                                $priceSort = $sortLink('price');
                            @endphp
                            <th class="admin-table-id">
                                <a href="{{ $idSort['url'] }}" class="admin-sort-link {{ $idSort['state'] ? 'is-active' : '' }}">
                                    ID
                                    <span class="admin-sort-dir" aria-hidden="true">{{ $idSort['state'] === 'desc' ? '↓' : '↑' }}</span>
                                </a>
                            </th>
                            <th></th>
                            <th>
                                <a href="{{ $nameSort['url'] }}" class="admin-sort-link {{ $nameSort['state'] ? 'is-active' : '' }}">
                                    Name
                                    @if ($nameSort['state'])
                                        <span class="admin-sort-dir" aria-hidden="true">{{ $nameSort['state'] === 'desc' ? '↓' : '↑' }}</span>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="{{ $priceSort['url'] }}" class="admin-sort-link {{ $priceSort['state'] ? 'is-active' : '' }}">
                                    Price
                                    @if ($priceSort['state'])
                                        <span class="admin-sort-dir" aria-hidden="true">{{ $priceSort['state'] === 'desc' ? '↓' : '↑' }}</span>
                                    @endif
                                </a>
                            </th>
                            <th title="Lowest price leaving 200% profit on the average purchase cost, after URSSAF, the Stripe fee and packaging">Suggested</th>
                            <th>
                                <a href="{{ $stockSort['url'] }}" class="admin-sort-link {{ $stockSort['state'] ? 'is-active' : '' }}">
                                    Stock
                                    @if ($stockSort['state'])
                                        <span class="admin-sort-dir" aria-hidden="true">{{ $stockSort['state'] === 'desc' ? '↓' : '↑' }}</span>
                                    @endif
                                </a>
                            </th>
                            <th>Availability</th>
                            <th title="Supplier can still source it — click to toggle">At supplier</th>
                            <th>Variants</th>
                            <th title="Photos on the shop: main photo plus gallery">Photos</th>
                            <th title="Model photos and infographics uploaded: click to toggle">Full photos</th>
                            <th>Weight</th>
                            <th>GTIN</th>
                            <th title="Title 20–60 and meta description 80–160 characters">SEO</th>
                            <th title="Product page reviewed and passed">AI</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td class="admin-table-id"><strong>{{ $product->id }}</strong></td>
                                <td>
                                    <a href="{{ route('admin.products.edit', $product) }}">
                                        <img
                                            class="admin-product-thumb"
                                            src="{{ $product->imageUrl() }}"
                                            alt="{{ $product->name['fr'] ?? $product->localizedName() }}"
                                            loading="lazy"
                                        >
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="admin-table-strong" title="{{ $product->name['fr'] ?? $product->localizedName() }}">
                                        {{ \Illuminate\Support\Str::limit($product->name['fr'] ?? $product->localizedName(), 30) }}
                                    </a>
                                    @if ($product->category)
                                        <span class="admin-table-sub admin-table-category" title="{{ $product->category->name['fr'] ?? $product->category->localizedName() }}">{{ \Illuminate\Support\Str::limit($product->category->name['fr'] ?? $product->category->localizedName(), 30) }}</span>
                                    @endif
                                    @if (filled($product->sku))
                                        <span class="admin-table-sub">{{ $product->sku }}</span>
                                    @endif
                                </td>
                                <td>
                                    {{-- The catalogue price first: it is the figure being
                                         managed. The reduction sits under it, with how deep
                                         it goes, since the amount alone leaves the reader
                                         doing the arithmetic. --}}
                                    <span class="admin-price">{{ $product->formattedOriginalPrice() }}</span>
                                    @if ($product->hasDiscount())
                                        <span class="admin-price-cut">
                                            <span class="admin-price-cut-label">{{ $product->discount->label() }}</span>
                                            <span class="admin-price-cut-value">{{ $product->formattedPrice() }}</span>
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $costCents = $averageCosts[$product->id] ?? null;
                                    @endphp
                                    @if ($costCents !== null)
                                        @php
                                            $suggestedCents = \App\Models\Product::siteSuggestedPriceCents($costCents);
                                            $suggestedProfit = \App\Models\Product::siteNetAfterChargesCents($suggestedCents) - $costCents - \App\Models\NaturabuyListing::PACKAGING_COST_CENTS;
                                            // The price sold at today, discount included: red below the
                                            // suggestion, blue above it, green on it.
                                            $priceGap = $product->effectivePriceCents() <=> $suggestedCents;
                                            [$gapClass, $gapTitle] = match ($priceGap) {
                                                1 => ['is-high', 'The product sells for more than this'],
                                                -1 => ['is-low', 'The product sells for less than this'],
                                                default => ['is-ok', 'The product sells at this price'],
                                            };
                                        @endphp
                                        {{-- A click opens the dialog below to sell at this price, unless it already does. --}}
                                        <button
                                            type="button"
                                            class="admin-order-profit admin-suggested-price {{ $gapClass }}"
                                            title="{{ $gapTitle }}. Average purchase cost {{ format_euros($costCents) }}: a profit of {{ format_euros($suggestedProfit) }} after URSSAF, the Stripe fee and {{ format_euros(\App\Models\NaturabuyListing::PACKAGING_COST_CENTS) }} of packaging"
                                            data-suggested-price="{{ $suggestedCents }}"
                                            data-suggested-price-label="{{ format_euros($suggestedCents) }}"
                                            data-price-url="{{ route('admin.products.price', $product) }}"
                                            data-product-name="{{ $product->localizedName() }}"
                                            data-has-discount="{{ $product->hasDiscount() ? '1' : '0' }}"
                                            @disabled($product->price_cents === $suggestedCents)
                                        >{{ format_euros($suggestedCents) }}</button>
                                    @else
                                        <span title="No purchase received yet">-</span>
                                    @endif
                                </td>
                                <td>{{ $product->quantity }}</td>
                                <td>
                                    @php
                                        $availability = $product->availabilityState();
                                        $availabilityLabel = [
                                            'in_stock' => 'In stock',
                                            'low_stock' => 'Last pieces',
                                            'restocking' => 'Restocking',
                                            'at_supplier' => 'At supplier',
                                            'out_of_stock' => 'Out of stock',
                                        ][$availability];
                                    @endphp
                                    <span class="admin-availability-chip is-{{ str_replace('_', '-', $availability) }}" data-availability-chip>{{ $availabilityLabel }}</span>
                                </td>
                                <td>
                                    {{-- Le drapeau produit ne pilote rien sur un produit à
                                         déclinaisons (chaque taille porte le sien) : un tiret
                                         plutôt qu'un interrupteur qui ne commanderait rien. --}}
                                    @if ($product->variants_count > 0)
                                        —
                                    @elseif ($product->supplier_id === null)
                                        <span
                                            class="supplier-availability-chip is-unavailable"
                                            title="Assign a supplier first"
                                        >No supplier</span>
                                    @else
                                        <form
                                            method="POST"
                                            action="{{ route('admin.products.supplier-availability', $product) }}"
                                            data-supplier-availability
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                class="supplier-availability-chip {{ $product->available_at_supplier ? 'is-on' : 'is-off' }}"
                                                title="Click to {{ $product->available_at_supplier ? 'disable' : 'enable' }} supplier availability"
                                            >{{ $product->available_at_supplier ? 'Yes' : 'No' }}</button>
                                        </form>
                                    @endif
                                </td>
                                <td>
                                    @if ($product->variants_count > 0)
                                        <button
                                            type="button"
                                            class="variant-toggle"
                                            data-variants-toggle
                                            aria-expanded="false"
                                            aria-controls="variant-panel-{{ $product->id }}"
                                        >
                                            {{ $product->variants_count }}
                                            <svg viewBox="0 0 24 24" width="11" height="11" aria-hidden="true">
                                                <path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>@include('admin.marketplaces.partials.shop-image-count', ['count' => $product->shopImageCount()])</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.products.full-photos', $product) }}" data-full-photos>
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="gtin-flag gtin-flag--btn {{ $product->full_photos ? 'is-set' : 'is-missing' }}"
                                            title="{{ $product->full_photos ? 'Model photos and infographics uploaded: click to unmark' : 'Model photos and infographics not uploaded yet: click to mark' }}"
                                        >
                                            {{-- One drawing for both states: admin-full-photos.js swaps its path. --}}
                                            <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
                                                <path d="{{ $product->full_photos ? 'm5 13 4 4L19 7' : 'M6 6l12 12M18 6 6 18' }}" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <span class="sr-only">{{ $product->full_photos ? 'Full photos' : 'Photos missing' }}</span>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    {{-- Le poids décide du prix du port : le chiffre reste quand
                                         il existe. Absent, un tiret se confond avec une colonne
                                         vide — une croix se voit. --}}
                                    @if ($product->weight_grams)
                                        {{ number_format($product->weight_grams) }} g
                                    @else
                                        <span class="gtin-flag is-missing" title="No weight">
                                            <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
                                                <path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                                            </svg>
                                            <span class="sr-only">No weight</span>
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    {{-- Une coche quand il n'y a rien à signaler, le compte quand
                                         il manque quelque chose : le détail ne prend de la place
                                         que là où il en vaut la peine. --}}
                                    @php
                                        $gtinCount = $product->variants_count > 0
                                            ? $product->variants->filter(fn ($variant) => filled($variant->gtin))->count()
                                            : (int) filled($product->gtin);
                                        $gtinTotal = max(1, $product->variants_count);
                                        $gtinComplete = $gtinCount === $gtinTotal;
                                    @endphp
                                    @if ($gtinComplete)
                                        <span class="gtin-flag is-set" title="{{ $product->variants_count > 0 ? 'Every variant has a GTIN' : 'GTIN set' }}">
                                            <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
                                                <path d="m5 13 4 4L19 7" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <span class="sr-only">GTIN set</span>
                                        </span>
                                    @elseif ($product->variants_count > 0)
                                        <span class="gtin-flag {{ $gtinCount === 0 ? 'is-missing' : 'is-partial' }}" title="{{ $gtinCount }} of {{ $gtinTotal }} variants have a GTIN">
                                            {{ $gtinCount }}/{{ $gtinTotal }}
                                        </span>
                                    @else
                                        <span class="gtin-flag is-missing" title="No GTIN">
                                            <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
                                                <path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                                            </svg>
                                            <span class="sr-only">No GTIN</span>
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    {{-- Same pill as GTIN beside it. The tooltip names what
                                         fails, so the cross says what to go fix. --}}
                                    @php
                                        $seoFailures = array_keys(array_filter([
                                            'title outside 20–60' => ! $product->seoTitleOk(),
                                            'meta description outside 80–160' => ! $product->seoDescriptionOk(),
                                        ]));
                                    @endphp
                                    @if ($seoFailures === [])
                                        <span class="gtin-flag is-set" title="Title and meta description sit in their good ranges">
                                            <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
                                                <path d="m5 13 4 4L19 7" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <span class="sr-only">SEO lengths OK</span>
                                        </span>
                                    @else
                                        <span class="gtin-flag is-missing" title="{{ ucfirst(implode(', ', $seoFailures)) }}">
                                            <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
                                                <path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                                            </svg>
                                            <span class="sr-only">SEO lengths off</span>
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    {{-- Même pastille que le GTIN à côté : c'est la même question,
                                         renseigné ou non, et deux dessins pour la même chose se
                                         liraient plus lentement que deux fois le même. --}}
                                    @if ($product->ai_validated)
                                        <span class="gtin-flag is-set" title="Page reviewed and passed">
                                            <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
                                                <path d="m5 13 4 4L19 7" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <span class="sr-only">Reviewed</span>
                                        </span>
                                    @else
                                        <span class="gtin-flag is-missing" title="Page not reviewed yet">
                                            <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
                                                <path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                                            </svg>
                                            <span class="sr-only">Not reviewed</span>
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    {{-- Le même dessin que les pastilles GTIN et AI OK d'à
                                         côté, mais celui-ci se clique : coche = actif,
                                         croix = désactivé. --}}
                                    <form method="POST" action="{{ route('admin.products.status', $product) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="gtin-flag gtin-flag--btn {{ $product->is_active ? 'is-set' : 'is-missing' }}"
                                            title="{{ $product->is_active ? 'Active — click to disable' : 'Disabled — click to activate' }}"
                                        >
                                            @if ($product->is_active)
                                                <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
                                                    <path d="m5 13 4 4L19 7" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                <span class="sr-only">Active</span>
                                            @else
                                                <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
                                                    <path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                                                </svg>
                                                <span class="sr-only">Disabled</span>
                                            @endif
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <div class="admin-table-actions admin-table-actions--slim">
                                        {{-- No Edit button: the thumbnail and the name already open
                                             the form. An eye is enough for the storefront page. --}}
                                        <a
                                            href="{{ localized_route('products.show', ['product' => $product->slug], 'fr') }}"
                                            class="btn btn-sm btn-secondary btn-icon"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            title="View on the storefront"
                                        >
                                            <svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/>
                                                <circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.75"/>
                                            </svg>
                                            <span class="sr-only">View on the storefront</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @if ($product->variants->isNotEmpty())
                                @php
                                    $variantAttributeLabels = $product->variants
                                        ->flatMap(fn ($variant) => collect($variant->attribute_values ?? [])->pluck('label'))
                                        ->filter(fn ($label) => filled($label))
                                        ->unique()
                                        ->values();
                                @endphp
                                <tr class="admin-variant-row" id="variant-panel-{{ $product->id }}" hidden>
                                    <td colspan="17">
                                        <div class="admin-variant-panel">
                                            <table class="admin-variant-table">
                                                <thead>
                                                    <tr>
                                                        <th class="admin-variant-table-media"></th>
                                                        @forelse ($variantAttributeLabels as $attributeLabel)
                                                            <th>{{ $attributeLabel }}</th>
                                                        @empty
                                                            <th>Variant</th>
                                                        @endforelse
                                                        <th>SKU</th>
                                                        <th>GTIN</th>
                                                        <th title="Supplier can still source it: click to toggle">At supplier</th>
                                                        <th title="The variant's own photos, main one included">Photos</th>
                                                        <th title="Model photos and infographics uploaded: click to toggle">Full photos</th>
                                                        <th class="admin-table-num">Price</th>
                                                        <th class="admin-table-num">Stock</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($product->variants as $variant)
                                                        @php
                                                            $variantLabel = $variant->label() !== '' ? $variant->label() : 'Variant';
                                                            $variantValues = collect($variant->attribute_values ?? []);
                                                        @endphp
                                                        <tr @class([
                                                            'is-inactive' => ! $variant->is_active,
                                                            'is-out' => ! $variant->inStock(),
                                                        ])>
                                                            <td class="admin-variant-table-media">
                                                                <a href="{{ route('admin.products.edit', $product) }}">
                                                                    <img
                                                                        class="admin-variant-thumb {{ $variant->image ? '' : 'is-inherited' }}"
                                                                        src="{{ $variant->thumbnailUrl() }}"
                                                                        alt="{{ $variantLabel }}"
                                                                        loading="lazy"
                                                                    >
                                                                </a>
                                                            </td>
                                                            @forelse ($variantAttributeLabels as $attributeLabel)
                                                                @php
                                                                    $attribute = $variantValues->first(
                                                                        fn ($value) => ($value['label'] ?? '') === $attributeLabel
                                                                    );
                                                                @endphp
                                                                <td>{{ filled($attribute['value'] ?? null) ? $attribute['value'] : '—' }}</td>
                                                            @empty
                                                                <td>{{ $variantLabel }}</td>
                                                            @endforelse
                                                            <td><span class="admin-variant-code">{{ $variant->sku ?: '—' }}</span></td>
                                                            <td><span class="admin-variant-code">{{ $variant->gtin ?: '—' }}</span></td>
                                                            <td>
                                                                @if ($variant->supplier_id === null)
                                                                    <span class="supplier-availability-chip is-unavailable" title="Assign a supplier first">No supplier</span>
                                                                @else
                                                                    <form
                                                                        method="POST"
                                                                        action="{{ route('admin.products.variants.supplier-availability', [$product, $variant]) }}"
                                                                        data-supplier-availability
                                                                    >
                                                                        @csrf
                                                                        @method('PATCH')
                                                                        <button
                                                                            type="submit"
                                                                            class="supplier-availability-chip {{ $variant->available_at_supplier ? 'is-on' : 'is-off' }}"
                                                                            title="Click to {{ $variant->available_at_supplier ? 'disable' : 'enable' }} supplier availability"
                                                                        >{{ $variant->available_at_supplier ? 'Yes' : 'No' }}</button>
                                                                    </form>
                                                                @endif
                                                            </td>
                                                            <td>@include('admin.marketplaces.partials.shop-image-count', ['count' => count($variant->photos())])</td>
                                                            <td>
                                                                <form method="POST" action="{{ route('admin.products.variants.full-photos', [$product, $variant]) }}" data-full-photos>
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <button
                                                                        type="submit"
                                                                        class="gtin-flag gtin-flag--btn {{ $variant->full_photos ? 'is-set' : 'is-missing' }}"
                                                                        title="{{ $variant->full_photos ? 'Model photos and infographics uploaded: click to unmark' : 'Model photos and infographics not uploaded yet: click to mark' }}"
                                                                    >
                                                                        <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
                                                                            <path d="{{ $variant->full_photos ? 'm5 13 4 4L19 7' : 'M6 6l12 12M18 6 6 18' }}" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                        </svg>
                                                                        <span class="sr-only">{{ $variant->full_photos ? 'Full photos' : 'Photos missing' }}</span>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                            <td class="admin-table-num">
                                                                <span class="admin-price">{{ $variant->formattedOriginalPrice() }}</span>
                                                                @if ($variant->isDiscounted())
                                                                    <span class="admin-price-cut">
                                                                        <span class="admin-price-cut-label">{{ $product->discount->label() }}</span>
                                                                        {{ $variant->formattedPrice() }}
                                                                    </span>
                                                                @endif
                                                            </td>
                                                            <td class="admin-table-num">
                                                                @if (! $variant->inStock())
                                                                    <span class="admin-stock-chip is-out">Out</span>
                                                                @elseif ($variant->lowStock())
                                                                    <span class="admin-stock-chip is-low">{{ $variant->quantity }} left</span>
                                                                @else
                                                                    {{ $variant->quantity }}
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            @include('admin.partials.pager', ['paginator' => $products])

            {{-- One dialog for every row: the script fills it from the button clicked. --}}
            <dialog id="suggested-price-modal" class="modal" aria-labelledby="suggested-price-title">
                <form method="POST" action="" data-suggested-price-form>
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="price_cents" value="">
                    <p class="modal-kicker" data-suggested-price-product></p>
                    <h3 class="modal-title" id="suggested-price-title">Change the price to <span data-suggested-price-amount></span>?</h3>
                    <p class="modal-body">
                        Current price: <span data-suggested-price-current></span>.
                        <span data-suggested-price-discount hidden>Its discount still applies on top of the new price.</span>
                    </p>
                    <p class="form-error" data-suggested-price-error hidden>The price could not be saved. Try again.</p>
                    <div class="modal-actions">
                        <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                        <button type="submit" class="btn btn-primary">Change price</button>
                    </div>
                </form>
            </dialog>
        @endif
    </div>
@endsection

@push('scripts')
    <script src="{{ versioned_asset('js/admin-supplier-availability.js') }}" defer></script>
    <script src="{{ versioned_asset('js/admin-full-photos.js') }}" defer></script>
    <script src="{{ versioned_asset('js/admin-suggested-price.js') }}" defer></script>
    <script>
        (function () {
            document.querySelectorAll('[data-variants-toggle]').forEach(function (trigger) {
                var panel = document.getElementById(trigger.getAttribute('aria-controls'));

                if (!panel) {
                    return;
                }

                trigger.addEventListener('click', function () {
                    var isOpen = trigger.getAttribute('aria-expanded') === 'true';
                    trigger.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
                    panel.hidden = isOpen;
                });
            });
        })();
    </script>
@endpush

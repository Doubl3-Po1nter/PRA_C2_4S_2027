
<x-layouts.app>
    <a href="{{ route('categories.index') }}">
        {{ __('categories.back_to_categories') }}
    </a>

    <h1>{{ __('categories.names.' . $category->name) }}</h1>
    <h2>{{ __('categories.choose_brand') }}</h2>

    <div class="brands-grid">
        <ul>
            @forelse ($brands as $brand)
                <li>
                    <a href="{{ route('categories.brand', [$category, $brand]) }}">
                        {{ $brand->name }}
                    </a>
                </li>
            @empty
                <li>{{ __('categories.no_brands') }}</li>
            @endforelse
        </ul>
    </div>
</x-layouts.app>

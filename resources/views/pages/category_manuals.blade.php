
<x-layouts.app>
    <a href="{{ route('categories.show', $category) }}">
        {{ __('categories.back_to_category', [
            'category' => __('categories.names.' . $category->name)
        ]) }}
    </a>

    <h1>
        {{ __('categories.names.' . $category->name) }}
        - {{ $brand->name }}
    </h1>

    <h2>{{ __('categories.models') }}</h2>

    <div class="brands-grid">
        <ul>
            @foreach ($manuals as $manual)
                <li>
                    <a href="/{{ $brand->id }}/{{ $brand->getNameUrlEncodedAttribute() }}/{{ $manual->id }}/"
                       target="_blank">
                        {{ $manual->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</x-layouts.app>

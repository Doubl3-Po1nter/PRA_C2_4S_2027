
<x-layouts.app>
    <h1>{{ __('categories.title') }}</h1>

    <div class="brands-grid">
        <ul>
            @forelse ($categories as $category)
                <li>
                    <a href="{{ route('categories.show', $category) }}">
                        {{ __('categories.names.' . $category->name) }}
                    </a>
                </li>
            @empty
                <li>{{ __('categories.no_categories') }}</li>
            @endforelse
        </ul>
    </div>
</x-layouts.app>

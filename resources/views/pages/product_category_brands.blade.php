<x-layouts.app>
    <a href="{{ route('categories.index') }}">
        Terug naar categorieën
    </a>

    <h1>{{ $category->name }}</h1>
    <h2>Kies een merk</h2>

    <div class="brands-grid">
        <ul>
            @forelse ($brands as $brand)
                <li>
                    <a href="{{ route('categories.brand', [$category, $brand]) }}">
                        {{ $brand->name }}
                    </a>
                </li>
            @empty
                <li>Geen merken gevonden.</li>
            @endforelse
        </ul>
    </div>
</x-layouts.app>

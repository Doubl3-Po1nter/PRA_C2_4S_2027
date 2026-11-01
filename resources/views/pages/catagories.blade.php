<x-layouts.app>
    <h1>Productcategorieën</h1>

    <div class="brands-grid">
        <ul>
            @forelse ($categories as $category)
                <li>
                    <a href="{{ route('categories.show', $category) }}">
                        {{ $category->name }}
                    </a>
                </li>
            @empty
                <li>Geen categorieën gevonden.</li>
            @endforelse
        </ul>
    </div>
</x-layouts.app>

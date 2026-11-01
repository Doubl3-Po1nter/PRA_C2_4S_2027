
<x-layouts.app>
    <a href="{{ route('categories.show', $category) }}">
        Terug naar {{ $category->name }}
    </a>

    <h1>{{ $category->name }} - {{ $brand->name }}</h1>

    <h2>Modellen</h2>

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

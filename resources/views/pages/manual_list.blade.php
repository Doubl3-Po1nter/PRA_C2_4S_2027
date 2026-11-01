<x-layouts.app>

    <x-slot:head>
        <meta name="robots" content="index, nofollow">
    </x-slot:head>

    <x-slot:breadcrumb>
        <li><a href="/{{ $brand->id }}/{{ $brand->getNameUrlEncodedAttribute() }}/"
                alt="Manuals for '{{ $brand->name }}'" title="Manuals for '{{ $brand->name }}'">{{ $brand->name }}</a>
        </li>
    </x-slot:breadcrumb>


    <h1>{{ $brand->name }}</h1>

    @if ($brand->description)
        <p>{{ $brand->description }}</p>
    @endif

    <p>{{ __('introduction_texts.type_list', ['brand' => $brand->name]) }}</p>

    <section class="top-manuals">
        <h2>Top 5 meest bekeken handleidingen van {{ $brand->name }}</h2>

        <ol>
            @forelse ($topManuals as $manual)
                <li>
                    <a href="/{{ $brand->id }}/{{ $brand->getNameUrlEncodedAttribute() }}/{{ $manual->id }}/"
                        target="_blank">
                        {{ $manual->name }}
                    </a>

                    ({{ $manual->view_count }} keer bekeken)
                </li>
            @empty
                <li>Geen handleidingen gevonden.</li>
            @endforelse
        </ol>
    </section>



    @foreach ($manuals as $manual)
        @if ($manual->locally_available)
            <a href="/{{ $brand->id }}/{{ $brand->getNameUrlEncodedAttribute() }}/{{ $manual->id }}/"
                alt="{{ $manual->name }}" title="{{ $manual->name }}">{{ $manual->name }}</a>
            ({{ $manual->filesize_human_readable }})
        @else
            <a class="button"
                href="/{{ $brand->id }}/{{ $brand->getNameUrlEncodedAttribute() }}/{{ $manual->id }}/"
                target="_blank">
                {{ $manual->name }}
            </a>
        @endif

        <br />
    @endforeach

</x-layouts.app>

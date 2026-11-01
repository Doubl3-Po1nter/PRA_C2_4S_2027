<x-layouts.app :name="$footerName" :age="$age" :course="$course">

    <x-slot:introduction_text>
        <p><img src="img/afbl_logo.png" align="right" width="100"
                height="100">{{ __('introduction_texts.homepage_line_1') }}</p>
        <p>{{ __('introduction_texts.homepage_line_2') }}</p>
        <p>{{ __('introduction_texts.homepage_line_3') }}</p>
    </x-slot:introduction_text>



    <h1>
        <x-slot:title>
            {{ __('misc.all_brands') }}
        </x-slot:title>
    </h1>


    <?php
        $letters = range('A', 'Z');

        $availableLetters = $brands->map(fn($brand) => strtoupper(substr($brand->name, 0, 1)))->unique()->all();

        $chunk_size = max(1, ceil(count($brands) / 3));
        $seenLetters = [];
    ?>

    <nav class="alphabet-nav">
        @foreach ($letters as $letter)
            @if (in_array($letter, $availableLetters))
                <a href="#letter-{{ $letter }}">{{ $letter }}</a>
            @else
                <span>{{ $letter }}</span>
            @endif
        @endforeach
    </nav>

    <section class="top-manuals">
        <h2>{{ __('misc.top_10') }}</h2>

        <ol>
            @forelse ($topManuals as $manual)
                <li>
                    <a href="/{{ $manual->brand_id }}/{{ $manual->brand->getNameUrlEncodedAttribute() }}/{{ $manual->id }}/"
                        target="_blank">
                        {{ $manual->name }}
                    </a>

                    {{ __('misc.views', ['count' => $manual->view_count]) }}
                </li>
            @empty
                <li>Er zijn nog geen handleidingen.</li>
            @endforelse
        </ol>
    </section>

    <div class="container brands-grid">
        <div class="row-body">
            @foreach ($brands->chunk($chunk_size) as $chunk)
                <div class="col-md-4">
                    @foreach ($chunk->groupBy(fn($brand) => strtoupper(substr($brand->name, 0, 1))) as $letter => $letterBrands)
                        <?php
                            $firstOccurrence = !in_array($letter, $seenLetters);
                            $seenLetters[] = $letter;
                        ?>

                        <h2 @if ($firstOccurrence) id="letter-{{ $letter }}" @endif>
                            {{ $letter }}
                        </h2>

                        <ul>
                            @foreach ($letterBrands as $brand)
                                <li>
                                    <a href="/{{ $brand->id }}/{{ $brand->getNameUrlEncodedAttribute() }}/">
                                        {{ $brand->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

</x-layouts.app>

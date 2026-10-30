<x-layouts.app :name="$footerName" :age="$age" :course="$course">

    <x-slot:introduction_text>
        <p><img src="img/afbl_logo.png" align="right" width="100"
                height="100">{{ __('introduction_texts.homepage_line_1') }}</p>
        <p>{{ __('introduction_texts.homepage_line_2') }}</p>
        <p>{{ __('introduction_texts.homepage_line_3') }}</p>
    </x-slot:introduction_text>

    <section class="top-manuals">
        <h2>Top 10 meest bekeken handleidingen</h2>

        <ol>
            @forelse ($topManuals as $manual)
                <li>
                    <a href="/{{ $manual->brand_id }}/{{ $manual->brand->getNameUrlEncodedAttribute() }}/{{ $manual->id }}/"
                        target="_blank">
                        {{ $manual->name }}
                    </a>

                    ({{ $manual->view_count }} keer bekeken)
                </li>
            @empty
                <li>Er zijn nog geen handleidingen.</li>
            @endforelse
        </ol>
    </section>

    <h1>
        <x-slot:title>
            {{ __('misc.all_brands') }}
        </x-slot:title>
    </h1>

    <?php
    $size = count($brands);
    $columns = 3;
    $chunk_size = ceil($size / $columns);
    ?>

    <div class="containe brands-grid">
        <!-- Example row of columns -->
        <div class="row-body">

            @foreach ($brands->chunk($chunk_size) as $chunk)
                <div class="col-md-4">

                    <ul>
                        @foreach ($chunk as $brand)
                            <?php
                            $current_first_letter = strtoupper(substr($brand->name, 0, 1));

                            if (!isset($header_first_letter) || (isset($header_first_letter) && $current_first_letter != $header_first_letter)) {
                                echo '</ul>
                                                        						<h2>' .
                                    $current_first_letter .
                                    '</h2>
                                                        						<ul>';
                            }
                            $header_first_letter = $current_first_letter;
                            ?>

                            <li>
                                <a
                                    href="/{{ $brand->id }}/{{ $brand->getNameUrlEncodedAttribute() }}/">{{ $brand->name }}</a>
                            </li>
                        @endforeach
                    </ul>

                </div>
                <?php
                unset($header_first_letter);
                ?>
            @endforeach

        </div>

    </div>
</x-layouts.app>

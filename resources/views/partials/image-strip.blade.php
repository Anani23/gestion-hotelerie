@php
    $photosBandeau = [
        ['src' => 'images/home/hero-plage-lome.jpg', 'alt' => 'Plage de Lomé', 'caption' => 'La plage de Lomé, à deux pas de l\'hôtel'],
        ['src' => 'images/home/cuisine-plat.jpg', 'alt' => 'Plat togolais', 'caption' => 'Cuisine togolaise servie au restaurant'],
        ['src' => 'images/home/lac-togo.jpg', 'alt' => 'Lac Togo', 'caption' => 'Excursion au Lac Togo'],
        ['src' => 'images/home/cathedrale-lome.jpg', 'alt' => 'Cathédrale de Lomé', 'caption' => 'Grand Marché et Cathédrale du Sacré-Cœur'],
        ['src' => 'images/home/confort-chambre.jpg', 'alt' => 'Chambre confortable', 'caption' => 'Le confort de nos chambres'],
    ];
    $photosBandeau = array_merge($photosBandeau, $photosBandeau);
@endphp
<div class="image-strip">
    <div class="image-strip-track">
        @foreach ($photosBandeau as $photo)
            <div class="image-strip-item">
                <img src="{{ asset($photo['src']) }}" alt="{{ $photo['alt'] }}" loading="lazy">
                <div class="image-strip-caption">{{ $photo['caption'] }}</div>
            </div>
        @endforeach
    </div>
</div>

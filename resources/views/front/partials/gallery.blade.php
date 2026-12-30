{{-- Photo slider. $images = [path, …] or [[path, caption], …], $alt; optional $heading, $perView, $autoplay, $loop, $captions --}}
@include('front.partials.slider', [
    'items' => collect($images)->map(fn ($image) => is_array($image) ? ['image' => $image[0], 'title' => $image[1] ?? null] : ['image' => $image, 'title' => null])->all(),
    'heading' => $heading ?? null,
    'perView' => $perView ?? 3,
    'autoplay' => $autoplay ?? 0,
    'loop' => $loop ?? false,
    'captions' => $captions ?? true,
    'alt' => $alt ?? null,
])

<section class="relative overflow-hidden bg-[#07113d] pt-28 text-white">
    <img src="{{ isset($image) && str_starts_with($image, 'storage/') ? asset($image) : asset('images/mireka/' . ($image ?? 'hero.jpg')) }}" alt="{{ $title }}" class="absolute inset-0 h-full w-full object-cover opacity-28">
    <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(7,17,61,0.98),rgba(7,17,61,0.78),rgba(7,17,61,0.42))]"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-20 lg:px-6">
        <div class="max-w-4xl reveal">
            <p class="inline-flex border-l-4 border-[#f39a1e] bg-white/10 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-white">{{ $eyebrow }}</p>
            <h1 class="mt-6 text-4xl font-black leading-[1.02] sm:text-6xl">{{ $title }}</h1>
            <p class="mt-6 max-w-3xl text-base leading-8 text-white/78 sm:text-lg">{{ $subtitle }}</p>
        </div>
    </div>
</section>

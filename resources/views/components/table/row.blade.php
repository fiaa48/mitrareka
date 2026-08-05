<tr {{ $attributes->merge(['class' => 'border-b border-[#f5f5f5] transition-colors hover:bg-[#fafafa]/50 data-[state=selected]:bg-[#fafafa] bg-white']) }}>
    {{ $slot }}
</tr>

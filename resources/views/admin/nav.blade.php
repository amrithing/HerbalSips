<div class="flex flex-wrap gap-2 mb-8 border-b border-sage-border pb-4 text-[14px]">
    @foreach([['/admin','Dashboard'],['/admin/products','Products'],['/admin/categories','Categories'],['/admin/orders','Orders'],['/admin/users','Users']] as [$href, $label])
        <a href="{{ $href }}" class="px-4 py-2 rounded-[4px] transition-colors {{ request()->is(ltrim($href, '/')) ? 'bg-forest text-white' : 'bg-white border border-sage-border text-ink hover:border-forest' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

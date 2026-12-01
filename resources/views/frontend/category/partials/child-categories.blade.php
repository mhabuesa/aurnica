<div class="category-children mb-5" aria-label="Browse subcategories">
    @foreach ($children as $child)
        @php
            $childImage = !empty($child->logo) ? $child->logo : ($child->preview_image ?? null);
        @endphp
        <a href="{{ route($routeName, $child->slug) }}" class="category-child-tile">
            <span class="category-child-tile__image">
                @if ($childImage)
                    <img src="{{ asset($childImage) }}" alt="" loading="lazy">
                @else
                    <span class="category-child-tile__placeholder" aria-hidden="true">
                        {{ \Illuminate\Support\Str::substr($child->name, 0, 1) }}
                    </span>
                @endif
            </span>
            <span class="category-child-tile__name">{{ $child->name }}</span>
        </a>
    @endforeach
</div>

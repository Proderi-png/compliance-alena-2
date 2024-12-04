@unless($breadcrumbs->isEmpty())
    <ul class="hidden gap-4 items-center font-bold text-sm lg:flex">
        @foreach ($breadcrumbs as $breadcrumb)
            @if (!is_null($breadcrumb->url) && !$loop->last)
                <li><a href="{{ $breadcrumb->url }}">{{ $breadcrumb->title }}</a></li>
                <li class="h-6 border-r border-gray-300 -skew-x-12"></li>
            @else
                <li>{{ $breadcrumb->title }}</li>
            @endif
        @endforeach
    </ul>

    {{-- <div class="text-sm breadcrumbs py-0">
        <ul>
            @foreach ($breadcrumbs as $breadcrumb)
                @if (!is_null($breadcrumb->url) && !$loop->last)
                    <li><a href="{{ $breadcrumb->url }}">{{ $breadcrumb->title }}</a></li>
                @else
                    <li>{{ $breadcrumb->title }}</li>
                @endif
            @endforeach
        </ul>
    </div> --}}
@endunless

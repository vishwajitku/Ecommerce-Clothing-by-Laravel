
 <nav aria-label="Page navigation">
        <ul class="pagination">
@if ($paginator->hasPages())

            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                    <a class="page-link page-link-prev" >
                           <span aria-hidden="true"><i class="icon-long-arrow-left"></i>Prev</span>
                    </a>                    
                </li>
            @else
                <li class="page-item">
                    <a class="page-link page-link-prev"  href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">
                             <span aria-hidden="true"><i class="icon-long-arrow-left"></i>Prev</span>

                    </a>
                </li>
            @endif

          
             {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="disabled page-item"  aria-current="page" aria-disabled="true">
                        <a class="page-link">{{ $element }}</a></li>
                    </li>    
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active page-item" aria-current="page">
                                <a class="page-link"> {{ $page }}</a>
                            </li>
                        @else
                            <li class="page-item" aria-current="page">
                                <a  class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach








            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link page-link-next" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">
                                 Next <span aria-hidden="true"><i class="icon-long-arrow-right"></i></span>

                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                    <a class="page-link page-link-next"  aria-label="Next">
                        <span aria-hidden="true"><i class="icon-long-arrow-right"></i></span>
                     </a>                        
                </li>
            @endif












@endif

</ul>
</nav>

            
            
            
            
            
            
            
            
            
            
            
            
            
            
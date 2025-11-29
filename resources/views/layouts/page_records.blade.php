@if (count($module) > 0)
    <div class="btn-group">
        <button type="button" class="btn btn-label-secondary dropdown-toggle mt-3 p-2 my-1" data-bs-toggle="dropdown"
            aria-expanded="false">
            {{ session('pagination_value') ?? config('constants.pagination_value') }}
        </button>
        <ul class="dropdown-menu" style="">
            <li>
                <a class="dropdown-item" href="{{ route('adminSetRecords', 20) }}">
                    20
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('adminSetRecords', 50) }}">
                    50
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('adminSetRecords', 100) }}">
                    100
                </a>
            </li>
        </ul>
    </div>
@endif

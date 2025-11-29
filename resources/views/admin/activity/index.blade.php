@extends('layouts.main')
@section('content')
    <div class="table-responsive">
        <table class="table table-hover table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>{{ __('Module Name') }}</th>
                    <th>{{ __('Event') }}</th>
                    <th>{{ __('Changed By') }}</th>
                    <th>{{ __('Created At') }}</th>
                    <th>{{ __('Updates') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($activities as $activity)
                    <tr>
                        <td>{{ $loop->iteration + ($activities->currentPage() - 1) * $activities->perPage() }}</td>
                        <td>
                            @php
                                $logColor = match (strtolower($activity->log_name)) {
                                    'customer' => 'info', // light blue
                                    'order' => 'warning', // yellow
                                    'admin' => 'secondary', // gray
                                    'product' => 'success', // green
                                    default => 'dark', // fallback
                                };
                            @endphp
                            <span class="badge bg-{{ $logColor }}">{{ strtoupper($activity->log_name) }}</span>
                        </td>


                        <td>
                            @php
                                $eventColor = match ($activity->description) {
                                    'created' => 'success',
                                    'updated' => 'primary',
                                    'deleted' => 'danger',
                                    default => 'secondary',
                                };
                            @endphp
                            <span class="badge bg-{{ $eventColor }}">{{ ucfirst($activity->description) }}</span>
                        </td>
                        <td>{{ $activity->causer->name ?? '-' }}</td>
                        <td>{{ $activity->created_at ? formatDateTime($activity->created_at) : '-' }}</td>
                        <td>
                            @can('activity-view')
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                    data-bs-target="#infoModal{{ $activity->id }}">
                                    {{ __('Details') }}
                                </button>
                            @endcan

                            <!-- modal -->
                            <div class="modal fade" id="infoModal{{ $activity->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">{{ __('Activity Details') }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="accordion" id="accordion{{ $activity->id }}">
                                                @if (count($activity->properties) > 0)
                                                    @foreach ($activity->properties['attributes'] as $key => $newValue)
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header"
                                                                id="heading{{ $activity->id }}{{ $key }}">
                                                                <button class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse{{ $activity->id }}{{ $key }}">
                                                                    {{ getFieldDisplayName($key) }}
                                                                </button>
                                                            </h2>
                                                            <div id="collapse{{ $activity->id }}{{ $key }}"
                                                                class="accordion-collapse collapse"
                                                                data-bs-parent="#accordion{{ $activity->id }}">
                                                                <div class="accordion-body">
                                                                    <strong>Old:</strong>
                                                                    {{ $activity->properties['old'][$key] ?? '-' }}<br>
                                                                    <strong>New:</strong> {{ $newValue ?? '-' }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <p class="text-center text-muted">{{ __('No updates available') }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary"
                                                data-bs-dismiss="modal">{{ __('Close') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="alert alert-warning mb-0">{{ __('No records found') }}</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-between">
        @include('layouts.page_records', ['module' => $activities])
        {{ $activities->appends($_REQUEST)->links() }}
    </div>
    <!-- / Content -->
@endsection

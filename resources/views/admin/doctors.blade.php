@extends('layouts.admin')

@section('title', 'Doctor Registrations')
@section('page-title', 'Doctor Registrations')

@section('content')

    {{-- ── Page Header ── --}}
    <div class="page-header">
        <div class="page-title-group">
            <h4>Doctor Registrations</h4>
            <p>Manage all registered doctors in the system</p>
        </div>
        <a href="{{ route('admin.doctors.export') }}{{ request('search') ? '?search='.request('search') : '' }}"
           class="btn-add btn-export">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>

    {{-- ── Success Alert ── --}}
    @if(session('success'))
        <div class="alert-success-bar">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- ── Live Search Bar ── --}}
    <div class="filter-bar">
        <div class="search-wrap">
            <i class="fas fa-search search-icon"></i>
            <input type="text"
                   id="liveSearch"
                   value="{{ request('search') }}"
                   class="filter-input"
                   placeholder="Search by doctor name, phone, email, city..."
                   autocomplete="off">
            <span class="search-spinner" id="searchSpinner"></span>
        </div>
    </div>

    {{-- ════════════════════════════════════════
         DESKTOP TABLE (≥ 768px)
    ════════════════════════════════════════ --}}
    <div class="glass-card desktop-view">
        <div class="table-wrap">
            <table class="doc-table">
                <thead>
                <tr>
                    <th>SR NO.</th>
                    <th>Unique No.</th>
                    <th>Doctor Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Team Code</th>
                    <th>Zone</th>
                    <th>HCP Segment</th>
                    <th>Qualification</th>
                    <th>Reg. State</th>
                    <th>Reg. No.</th>
                    <th>City</th>
                    <th>Created</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @forelse($doctors as $index => $doctor)
                    <tr>
                        <td class="serial-cell">{{ $doctors->firstItem() + $index }}</td>

                        <td><span class="badge-mono">{{ $doctor->unique_number ?? '—' }}</span></td>

                        <td>
                            <div class="doc-name-cell">
                                <span class="doc-name-text">{{ $doctor->doctor_name ?? '—' }}</span>
                            </div>
                        </td>

                        <td><span class="badge-mono emp">{{ $doctor->doctor_phone ?? '—' }}</span></td>
                        <td class="text-muted-sm" style="font-size:0.78rem;">{{ $doctor->doctor_email ?? '—' }}</td>
                        <td><span class="badge-mono">{{ $doctor->team_code ?? '—' }}</span></td>
                        <td class="text-muted-sm">{{ $doctor->activity_zone ?? '—' }}</td>
                        <td>{{ $doctor->hcp_segment ?? '—' }}</td>
                        <td style="font-weight:500;">{{ $doctor->doctor_qualification ?? '—' }}</td>
                        <td class="text-muted-sm">{{ $doctor->registration_state ?? '—' }}</td>
                        <td><span class="badge-mono">{{ $doctor->registration_number ?? '—' }}</span></td>
                        <td class="text-muted-sm">{{ $doctor->city ?? '—' }}</td>

                        <td class="text-muted-sm" style="font-size:0.75rem; white-space:nowrap;">
                            {{ $doctor->created_at->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
                        </td>

                        <td>
                            <div class="action-btns">
                                <form action="{{ route('admin.doctors.destroy', $doctor->id) }}"
                                      method="POST"
                                      class="delete-form">
                                    @csrf
                                    <button type="button"
                                            class="act-btn del btn-delete"
                                            data-name="{{ $doctor->doctor_name }}"
                                            title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="14">
                            <div class="empty-state">
                                <i class="fas fa-user-md"></i>
                                <h5>No records found</h5>
                                <p>No doctors have been registered yet.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($doctors->hasPages())
            <div class="pagination-wrap">
                <div class="page-info">
                    Showing {{ $doctors->firstItem() }}–{{ $doctors->lastItem() }} of {{ $doctors->total() }}
                </div>
                <div class="custom-pagination">
                    @if($doctors->onFirstPage())
                        <span class="page-btn" style="opacity:0.4;cursor:not-allowed;"><i class="fas fa-chevron-left"></i></span>
                    @else
                        <a href="{{ $doctors->previousPageUrl() }}" class="page-btn"><i class="fas fa-chevron-left"></i></a>
                    @endif
                    @foreach($doctors->getUrlRange(1, $doctors->lastPage()) as $page => $url)
                        <a href="{{ $url }}" class="page-btn {{ $page == $doctors->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                    @endforeach
                    @if($doctors->hasMorePages())
                        <a href="{{ $doctors->nextPageUrl() }}" class="page-btn"><i class="fas fa-chevron-right"></i></a>
                    @else
                        <span class="page-btn" style="opacity:0.4;cursor:not-allowed;"><i class="fas fa-chevron-right"></i></span>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- ════════════════════════════════════════
         MOBILE CARDS (< 768px)
    ════════════════════════════════════════ --}}
    <div class="mobile-view">

        @forelse($doctors as $index => $doctor)
            @php
                $colors = ['c1','c2','c3','c4','c5'];
                $c      = $colors[$index % 5];
            @endphp

            <div class="m-card" style="animation-delay:{{ $index * 0.04 }}s;">

                {{-- Card Header --}}
                <div class="m-card-header">
                    <div class="m-card-av {{ $c }}">{{ strtoupper(substr($doctor->doctor_name, 0, 1)) }}</div>
                    <div class="m-card-title">
                        <div class="m-card-name">{{ $doctor->doctor_name }}</div>
                        <div class="m-card-sub">{{ $doctor->doctor_phone ?? '—' }}</div>
                    </div>
                    <span class="m-card-serial-badge">#{{ $doctors->firstItem() + $index }}</span>
                </div>

                {{-- MR Info --}}
                <div class="m-section-label employee">
                    <i class="fas fa-id-card"></i> Registration Info
                </div>
                <div class="m-card-body">
                    <div class="m-fields-grid">

                        <div class="m-field">
                            <div class="m-field-label"><i class="fas fa-hashtag"></i> Unique Number</div>
                            <div class="m-field-value mono-emp">{{ $doctor->unique_number ?? '—' }}</div>
                        </div>

                        <div class="m-field">
                            <div class="m-field-label"><i class="fas fa-users"></i> Team Code</div>
                            <div class="m-field-value">{{ $doctor->team_code ?? '—' }}</div>
                        </div>

                        <div class="m-field">
                            <div class="m-field-label"><i class="fas fa-map-marker-alt"></i> Activity Zone</div>
                            <div class="m-field-value">{{ $doctor->activity_zone ?? '—' }}</div>
                        </div>

                        <div class="m-field">
                            <div class="m-field-label"><i class="fas fa-tag"></i> HCP Segment</div>
                            <div class="m-field-value">{{ $doctor->hcp_segment ?? '—' }}</div>
                        </div>

                        <div class="m-field">
                            <div class="m-field-label"><i class="fas fa-envelope"></i> Email</div>
                            <div class="m-field-value" style="font-size:0.78rem; word-break:break-all;">{{ $doctor->doctor_email ?? '—' }}</div>
                        </div>

                        <div class="m-field">
                            <div class="m-field-label"><i class="fas fa-graduation-cap"></i> Qualification</div>
                            <div class="m-field-value">{{ $doctor->doctor_qualification ?? '—' }}</div>
                        </div>

                        <div class="m-field">
                            <div class="m-field-label"><i class="fas fa-file-medical"></i> Reg. State</div>
                            <div class="m-field-value">{{ $doctor->registration_state ?? '—' }}</div>
                        </div>

                        <div class="m-field">
                            <div class="m-field-label"><i class="fas fa-id-badge"></i> Reg. Number</div>
                            <div class="m-field-value">{{ $doctor->registration_number ?? '—' }}</div>
                        </div>

                        <div class="m-field">
                            <div class="m-field-label"><i class="fas fa-city"></i> City</div>
                            <div class="m-field-value">{{ $doctor->city ?? '—' }}</div>
                        </div>

                    </div>
                </div>

                {{-- Footer --}}
                <div class="m-card-footer">
                    <div class="m-card-date">
                        <i class="fas fa-calendar me-1"></i>
                        {{ $doctor->created_at->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
                    </div>
                    <form action="{{ route('admin.doctors.destroy', $doctor->id) }}"
                          method="POST"
                          class="delete-form">
                        @csrf
                        <button type="button"
                                class="btn-del-mobile btn-delete"
                                data-name="{{ $doctor->doctor_name }}">
                            <i class="fas fa-trash-alt"></i> Delete
                        </button>
                    </form>
                </div>

            </div>

        @empty
            <div class="glass-card">
                <div class="empty-state">
                    <i class="fas fa-user-md"></i>
                    <h5>No records found</h5>
                    <p>No doctors have been registered yet.</p>
                </div>
            </div>
        @endforelse

        @if($doctors->hasPages())
            <div class="pagination-wrap" style="border:none; padding:4px 0 16px;">
                <div class="page-info">
                    {{ $doctors->firstItem() }}–{{ $doctors->lastItem() }} of {{ $doctors->total() }}
                </div>
                <div class="custom-pagination">
                    @if($doctors->onFirstPage())
                        <span class="page-btn" style="opacity:0.4;cursor:not-allowed;"><i class="fas fa-chevron-left"></i></span>
                    @else
                        <a href="{{ $doctors->previousPageUrl() }}" class="page-btn"><i class="fas fa-chevron-left"></i></a>
                    @endif
                    @foreach($doctors->getUrlRange(1, $doctors->lastPage()) as $page => $url)
                        <a href="{{ $url }}" class="page-btn {{ $page == $doctors->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                    @endforeach
                    @if($doctors->hasMorePages())
                        <a href="{{ $doctors->nextPageUrl() }}" class="page-btn"><i class="fas fa-chevron-right"></i></a>
                    @else
                        <span class="page-btn" style="opacity:0.4;cursor:not-allowed;"><i class="fas fa-chevron-right"></i></span>
                    @endif
                </div>
            </div>
        @endif

    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // ══════════════════════════════════════
        // SWEET ALERT DELETE CONFIRM
        // ══════════════════════════════════════
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.btn-delete');
            if (!btn) return;
            e.preventDefault();

            const form       = btn.closest('.delete-form');
            const doctorName = btn.getAttribute('data-name') || 'this Doctor';

            Swal.fire({
                title: 'Delete Doctor?',
                html: `Are you sure you want to delete <strong>${doctorName}</strong>?<br><small style="color:#aaa;">This action cannot be undone.</small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-trash-alt"></i> Yes, Delete',
                cancelButtonText:  '<i class="fas fa-times"></i> Cancel',
                confirmButtonColor: '#e74a3b',
                cancelButtonColor:  '#4e73df',
                background: '#1a2035',
                color: '#e8eaf6',
                iconColor: '#f6c23e',
                customClass: {
                    popup:         'swal-custom-popup',
                    title:         'swal-custom-title',
                    confirmButton: 'swal-confirm-btn',
                    cancelButton:  'swal-cancel-btn',
                },
                reverseButtons: true,
                focusCancel: true,
            }).then(function (result) {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        background: '#1a2035',
                        color: '#e8eaf6',
                        didOpen: function () { Swal.showLoading(); }
                    });
                    form.submit();
                }
            });
        });

        // ══════════════════════════════════════
        // SUCCESS TOAST
        // ══════════════════════════════════════
        @if(session('success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            background: '#1a2035',
            color: '#1cc88a',
            iconColor: '#1cc88a',
        });
        @endif

        // ══════════════════════════════════════
        // LIVE SEARCH
        // ══════════════════════════════════════
        (function () {
            const input   = document.getElementById('liveSearch');
            const spinner = document.getElementById('searchSpinner');
            if (!input) return;
            let timer = null;
            input.addEventListener('keyup', function () {
                clearTimeout(timer);
                const query = this.value.trim();
                spinner.style.display = 'block';
                timer = setTimeout(function () {
                    const baseUrl = '{{ route('admin.doctors.index') }}';
                    const url = query.length > 0
                        ? baseUrl + '?search=' + encodeURIComponent(query)
                        : baseUrl;
                    window.location.href = url;
                }, 400);
            });
        })();
    </script>
@endpush

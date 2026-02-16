<!DOCTYPE html>
<html>
<head>
    <title>Shipment List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #eef2f7, #f8fafc);
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            border-radius: 16px;
            border: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .table thead {
            background-color: #111827;
            color: #fff;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f5f9;
            transition: 0.2s ease-in-out;
        }

        .badge-status {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 500;
        }

        .search-box input {
            border-radius: 10px;
            padding-left: 14px;
        }

        .search-btn {
            border-radius: 10px;
        }

        .empty-state {
            padding: 40px 0;
        }

        .pagination {
            gap: 8px;
        }

        .page-item .page-link {
            border: none;
            color: #374151;
            background-color: #ffffff;
            padding: 8px 14px;
            border-radius: 10px;
            font-weight: 500;
            box-shadow: 0 3px 8px rgba(0,0,0,0.05);
            transition: all 0.25s ease;
        }

        .page-item .page-link:hover {
            background-color: #111827;
            color: #ffffff;
            transform: translateY(-2px);
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: #fff;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
        }

        .page-item.disabled .page-link {
            background-color: #f1f5f9;
            color: #9ca3af;
            box-shadow: none;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-1">📦 Shipment List</h3>
                    <small class="text-muted">
                        Total Shipments: {{ $shipments->total() }}
                    </small>
                </div>
            </div>

            <form method="GET" action="{{ route('shipments.index') }}" class="row g-2 mb-4 search-box">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control" placeholder="Search by Tracking Number..." value="{{ request('search') }}">
                </div>

                <div class="col-md-2 d-grid">
                    <button class="btn btn-dark search-btn">
                        🔍 Search
                    </button>
                </div>

                @if(request('search'))
                <div class="col-md-1 d-grid">
                    <a href="{{ route('shipments.index') }}" class="btn btn-outline-secondary search-btn">
                        ✕
                    </a>
                </div>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Tracking</th>
                            <th>Receiver</th>
                            <th>Destination</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($shipments as $shipment)
                            <tr>
                                <td class="fw-semibold text-primary">{{ $shipment->tracking_number }}</td>
                                <td>{{ $shipment->receiver_name }}</td>
                                <td>{{ $shipment->receiver_address }}</td>
                                <td>
                                    @php
                                        $status_class = match($shipment->status){
                                            'Pending' => 'bg-warning text-dark',
                                            'In Transit' => 'bg-info text-dark',
                                            'Delivered' => 'bg-success',
                                            default => 'bg-secondary'
                                        };
                                    @endphp

                                    <span class="badge {{ $status_class }} badge-status">
                                        {{ $shipment->status }}
                                    </span>
                                </td>

                                <td>
                                    {{ $shipment->created_at->format('d M Y') }}
                                    <br>
                                    <small class="text-muted">
                                        {{ $shipment->created_at->format('h:i A') }}
                                    </small>
                                </td>

                                <td>
                                    <a href="{{ route('shipments.show', $shipment->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    <div class="empty-state text-muted">
                                        <h5>No shipments found</h5>
                                        <p class="mb-0">Try adjusting your search or add new shipments.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4 d-flex justify-content-center">
                {{ $shipments->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
</body>
</html>

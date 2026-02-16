<!DOCTYPE html>
<html>
<head>
    <title>Shipment Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa, #e4ecf7);
        }

        .main-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .tracking-header {
            background: linear-gradient(90deg, #0d6efd, #3a8bff);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 20px;
        }

        .badge-status {
            font-size: 14px;
            padding: 8px 15px;
            border-radius: 50px;
        }

        .info-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            height: 100%;
        }

        .timeline {
            position: relative;
            padding-left: 40px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 18px;
            top: 0;
            width: 4px;
            height: 100%;
            background: #0d6efd;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 25px;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -26px;
            top: 5px;
            width: 15px;
            height: 15px;
            background: #fff;
            border: 4px solid #0d6efd;
            border-radius: 50%;
        }

        .timeline-content {
            background: #ffffff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .btn-back {
            border-radius: 50px;
            padding: 8px 20px;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="card main-card">
        <div class="tracking-header d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1">Tracking #{{ $shipment->tracking_number }}</h4>
                <small>Shipment Status Overview</small>
            </div>
            <span class="badge bg-light text-dark badge-status">
                {{ $shipment->status }}
            </span>
        </div>

        <div class="card-body p-4">
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <div class="info-box">
                        <h6 class="fw-bold text-primary">Sender Information</h6>
                        <p class="mb-1"><strong>{{ $shipment->sender_name }}</strong></p>
                        <small>{{ $shipment->sender_address }}</small>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="info-box">
                        <h6 class="fw-bold text-success">Receiver Information</h6>
                        <p class="mb-1"><strong>{{ $shipment->receiver_name }}</strong></p>
                        <small>{{ $shipment->receiver_address }}</small>
                    </div>
                </div>
            </div>

            <h5 class="mb-4">Shipment Timeline</h5>
            <div class="timeline">
                @foreach($shipment->statusLogs as $log)
                    <div class="timeline-item">
                        <div class="timeline-content">
                            <h6 class="fw-bold mb-1">{{ $log->status }}</h6>
                            <p class="mb-1 text-muted">{{ $log->location }}</p>
                            <small class="text-secondary">
                                {{ $log->created_at->format('d M Y, h:i A') }}
                            </small>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-end mt-4">
                <a href="{{ route('shipments.index') }}" class="btn btn-outline-primary btn-back">
                    ← Back to Shipments
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>

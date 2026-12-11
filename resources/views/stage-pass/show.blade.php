<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stage Pass - {{ $student->name }} | {{ $siteName }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f0fdfa 0%, #eef2ff 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #1e293b;
        }

        .pass-card {
            max-width: 720px;
            margin: 24px auto;
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.1);
        }

        .pass-banner {
            background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
            color: #ffffff;
            padding: 20px 24px;
        }

        .student-avatar {
            width: 88px;
            height: 104px;
            object-fit: cover;
            border-radius: 10px;
            border: 3px solid #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            background: #e2e8f0;
        }

        .avatar-placeholder {
            width: 88px;
            height: 104px;
            border-radius: 10px;
            border: 3px solid #ffffff;
            background: #0f172a;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .chest-pill {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .info-grid {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 16px;
        }

        .info-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 600;
        }

        .info-value {
            font-size: 0.95rem;
            font-weight: 600;
            color: #0f172a;
        }

        .program-item {
            border: 1px solid #e2e8f0;
            border-left: 4px solid #0d9488;
            border-radius: 10px;
            padding: 12px 14px;
            background: #ffffff;
        }
    </style>
</head>

<body>
    <div class="container px-3 py-3">
        <div class="card pass-card">
            <div class="pass-banner">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                    <div>
                        <div class="small text-uppercase opacity-75 fw-semibold">{{ $siteName }}</div>
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-id-badge me-2"></i>Official Stage Participant Pass
                        </h5>
                    </div>
                    <span class="badge bg-light text-teal fw-semibold px-3 py-2" style="color: #0f766e;">
                        <i class="fas fa-check-circle me-1"></i>Verified
                    </span>
                </div>

                <div class="d-flex align-items-center gap-3">
                    @if($student->profile_photo)
                        <img src="{{ asset('storage/' . $student->profile_photo) }}" alt="{{ $student->name }}"
                            class="student-avatar">
                    @else
                        <div class="avatar-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                    @endif
                    <div>
                        <div class="chest-pill mb-2">
                            Chest No: {{ $student->chest_no ?? 'N/A' }}
                        </div>
                        <h4 class="fw-bold mb-1 text-uppercase">{{ $student->name }}</h4>
                        <div class="small opacity-90">
                            Reg No: #{{ $student->id }} &bull; {{ $student->category?->name ?? 'General' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-4">
                {{-- Student Details --}}
                <div class="info-grid mb-4">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="info-label">Chest No (UID)</div>
                            <div class="info-value">{{ $student->chest_no ?? 'N/A' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Section</div>
                            <div class="info-value">{{ $student->category?->name ?? 'N/A' }}</div>
                        </div>
                        <div class="col-12">
                            <div class="info-label">Institution</div>
                            <div class="info-value">
                                @if($student->institution)
                                    {{ $student->institution->code ? $student->institution->code . ' - ' : '' }}{{ $student->institution->name }}
                                    @if($student->institution->stream?->name)
                                        <span class="text-muted fw-normal">({{ $student->institution->stream->name }})</span>
                                    @endif
                                @else
                                    N/A
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Stage Programs --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="fas fa-microphone-lines text-success me-2"></i>Registered Stage Programs
                    </h6>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                        {{ $stageParticipations->count() }} Program{{ $stageParticipations->count() === 1 ? '' : 's' }}
                    </span>
                </div>

                @if($stageParticipations->isNotEmpty())
                    <div class="d-flex flex-column gap-2">
                        @foreach($stageParticipations as $participation)
                            @php
                                $event = $participation->event;
                                $venues = $event?->venues?->pluck('name')->filter()->join(', ');
                            @endphp
                            <div class="program-item">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                    <div>
                                        <div class="fw-bold text-dark">
                                            {{ $loop->iteration }}. {{ $event?->name ?? 'Unknown Event' }}
                                        </div>
                                        <div class="small text-muted mt-1 d-flex flex-wrap gap-3">
                                            @if($event?->date)
                                                <span>
                                                    <i class="far fa-calendar me-1"></i>{{ $event->date->format('d M Y') }}
                                                </span>
                                            @endif
                                            @if($event?->time)
                                                <span>
                                                    <i class="far fa-clock me-1"></i>{{ $event->time }}
                                                </span>
                                            @endif
                                            @if($venues)
                                                <span>
                                                    <i class="fas fa-location-dot me-1"></i>{{ $venues }}
                                                </span>
                                            @endif
                                            @if($participation->slot?->slot_no)
                                                <span class="text-primary fw-semibold">
                                                    <i class="fas fa-hashtag me-1"></i>Slot: {{ $participation->slot->slot_no }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    @if($participation->status)
                                        <span class="badge bg-light text-dark border text-capitalize">
                                            {{ str_replace('_', ' ', $participation->status) }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-circle-info me-2"></i>No active stage programs registered for this student.
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>

</html>

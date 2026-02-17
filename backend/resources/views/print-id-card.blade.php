<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Press ID Card - {{ $user->name }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');

        body {
            margin: 0;
            padding: 0;
            background-color: #f3f4f6;
            font-family: 'Roboto', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .id-card-container {
            width: 3.375in; /* Standard ID card width */
            height: 2.125in; /* Standard ID card height */
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            border-radius: 10px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            color: white;
            display: flex;
            padding: 15px;
            box-sizing: border-box;
        }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 4rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.1);
            pointer-events: none;
            z-index: 0;
        }

        .content {
            z-index: 10;
            display: flex;
            width: 100%;
            gap: 15px;
        }

        .photo-area {
            flex: 0 0 90px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .photo {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            border: 2px solid white;
            object-fit: cover;
            background-color: #e5e7eb;
        }

        .details-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .header {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
            margin-bottom: 5px;
        }

        .name {
            font-size: 1.1rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 2px;
        }

        .designation {
            font-size: 0.8rem;
            font-weight: 500;
            color: #bfdbfe;
            margin-bottom: 10px;
        }

        .meta {
            font-size: 0.65rem;
            line-height: 1.4;
            opacity: 0.9;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
        }

        .qr-code {
            position: absolute;
            bottom: 15px;
            right: 15px;
            width: 50px;
            height: 50px;
            background: white;
            padding: 2px;
            border-radius: 4px;
        }
        
        @media print {
            body {
                background: none;
                height: auto;
                display: block;
            }
            .id-card-container {
                box-shadow: none;
                page-break-inside: avoid;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="id-card-container">
        <div class="watermark">PRESS</div>
        <div class="content">
            <div class="photo-area">
                <img src="{{ $user->avatar ? asset('storage/'.$user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=random' }}" alt="Photo" class="photo">
                <div style="font-size: 0.6rem; margin-top: 5px; font-weight: bold;">ID: {{ $user->id_number ?? 'N/A' }}</div>
            </div>
            <div class="details-area">
                <div class="header">{{ config('app.name', 'E-Paper') }}</div>
                <div class="name">{{ $user->name }}</div>
                <div class="designation">{{ $user->designation ?? 'Reporter' }}</div>
                
                <div class="meta">
                    <div class="meta-row">
                        <span><strong>Blood Group:</strong> {{ $user->blood_group ?? 'N/A' }}</span>
                    </div>
                    <div class="meta-row">
                        <span><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</span>
                    </div>
                    <div class="meta-row" style="margin-top: 5px;">
                        <span><strong>Valid From:</strong> {{ $user->joined_at ? $user->joined_at->format('M Y') : now()->format('M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- Placeholder QR Code -->
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ url('/') }}" class="qr-code" alt="QR">
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>

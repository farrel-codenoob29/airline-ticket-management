<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket {{ $booking->booking_code }}</title>
    <style>
        @page {
            margin: 0;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
            margin: 0;
            padding: 40px;
        }

        .ticket-container {
            max-width: 850px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            position: relative;
        }

        /* Modern Blue Header */
        .header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            /* Admin Blue Theme */
            color: white;
            padding: 24px 40px;
            display: table;
            width: 100%;
            box-sizing: border-box;
            border-bottom: 4px solid #bfdbfe;
        }

        .header-left {
            display: table-cell;
            vertical-align: middle;
        }

        .header-right {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
        }

        .airline-name {
            font-size: 28px;
            font-weight: 800;
            /* Extra bold */
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .doc-type {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 4px;
            opacity: 0.9;
        }

        .booking-code-box {
            background: rgba(255, 255, 255, 0.15);
            padding: 8px 16px;
            border-radius: 8px;
            display: inline-block;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .booking-code-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
            display: block;
            margin-bottom: 2px;
        }

        .booking-code {
            font-size: 22px;
            font-weight: bold;
            font-family: 'Courier New', monospace;
            letter-spacing: 1px;
        }

        /* Body Content */
        .ticket-body {
            display: table;
            width: 100%;
            background: white;
        }

        .main-section {
            display: table-cell;
            width: 70%;
            padding: 40px;
            vertical-align: top;
            border-right: 2px dashed #9ca3af;
            position: relative;
        }

        .side-section {
            display: table-cell;
            width: 30%;
            padding: 30px;
            vertical-align: top;
            background-color: #f9fafb;
            text-align: center;
        }

        /* Cutout circles for realism */
        .cutout-top {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 20px;
            height: 20px;
            background: #f3f4f6;
            border-radius: 50%;
            z-index: 10;
        }

        .cutout-bottom {
            position: absolute;
            bottom: -10px;
            right: -10px;
            width: 20px;
            height: 20px;
            background: #f3f4f6;
            border-radius: 50%;
            z-index: 10;
        }


        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }

        .info-col {
            display: table-cell;
            width: 33.33%;
            vertical-align: top;
        }

        .label {
            font-size: 10px;
            text-transform: uppercase;
            color: #6b7280;
            margin-bottom: 5px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .value {
            font-size: 16px;
            font-weight: bold;
            color: #111827;
        }

        .value-highlight {
            color: #1e40af;
            /* Blue highlight */
        }

        /* Flight Route Large */
        .route-display {
            display: table;
            width: 100%;
            margin-top: 20px;
            padding: 20px;
            background: #eff6ff;
            border-radius: 12px;
            border: 1px solid #dbeafe;
        }

        .route-col {
            display: table-cell;
            vertical-align: middle;
            width: 40%;
        }

        .route-col.center {
            width: 20%;
            text-align: center;
        }

        .route-col.right {
            text-align: right;
        }

        .airport-code-lg {
            font-size: 42px;
            font-weight: 900;
            color: #1e3a8a;
            line-height: 1;
        }

        .city-lg {
            font-size: 13px;
            color: #4b5563;
            font-weight: 500;
            margin-top: 4px;
        }

        .time-lg {
            font-size: 24px;
            font-weight: 700;
            color: #111827;
            margin-top: 8px;
        }

        .flight-icon {
            font-size: 20px;
            color: #3b82f6;
            margin-bottom: 5px;
        }

        .duration {
            font-size: 11px;
            color: #6b7280;
            background: white;
            padding: 2px 8px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
        }

        /* Side / Boarding Pass Stub */
        .qr-placeholder {
            margin: 20px auto;
            width: 120px;
            height: 120px;
            background: white;
            padding: 10px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .qr-img {
            width: 100%;
            height: 100%;
        }

        .side-info-row {
            text-align: left;
            margin-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 8px;
        }

        .side-label {
            font-size: 9px;
            color: #9ca3af;
            text-transform: uppercase;
        }

        .side-value {
            font-size: 13px;
            font-weight: bold;
            color: #374151;
        }

        /* Footer */
        .footer {
            padding: 15px 40px;
            background: #1e3a8a;
            color: white;
            font-size: 10px;
            text-align: center;
            border-top: 1px solid #1e40af;
        }
    </style>
</head>

<body>

    <div class="ticket-container">
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <div class="airline-name">{{ $booking->flight->airline->name }}</div>
                <div class="doc-type">Electronic Ticket / E-Boarding Pass</div>
            </div>
            <div class="header-right">
                <div class="booking-code-box">
                    <span class="booking-code-label">Booking Reference</span>
                    <span class="booking-code">{{ $booking->booking_code }}</span>
                </div>
            </div>
        </div>

        <!-- Body -->
        <div class="ticket-body">
            <!-- Main Section -->
            <div class="main-section">

                <!-- Cutouts for perforated effect -->
                <div class="cutout-top"></div>
                <div class="cutout-bottom"></div>

                <div class="info-grid">
                    <div class="info-col">
                        <div class="label">Passenger Name</div>
                        <div class="value">{{ strtoupper($booking->passenger_name) }}</div>
                    </div>
                    <div class="info-col">
                        <div class="label">Flight Date</div>
                        <div class="value">
                            {{ \Carbon\Carbon::parse($booking->flight->departure_time)->translatedFormat('d M Y') }}
                        </div>
                    </div>
                    <div class="info-col">
                        <div class="label">Class</div>
                        <div class="value value-highlight">{{ ucfirst(str_replace('_', ' ', $booking->ticket_class)) }}
                        </div>
                    </div>
                </div>

                <div class="route-display">
                    <div class="route-col">
                        <div class="airport-code-lg">{{ $booking->flight->fromAirport->code }}</div>
                        <div class="city-lg">{{ $booking->flight->fromAirport->city }}</div>
                        <div class="time-lg">
                            {{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('H:i') }}</div>
                    </div>
                    <div class="route-col center">
                        <div class="flight-icon">✈</div>
                        @php
                            $start = \Carbon\Carbon::parse($booking->flight->departure_time);
                            $end = \Carbon\Carbon::parse($booking->flight->arrival_time);
                            $diff = $start->diff($end);
                        @endphp
                        <div class="duration">{{ $diff->h }}h {{ $diff->i }}m</div>
                        <div style="font-size: 10px; margin-top: 4px; color: #9ca3af;">
                            {{ $booking->flight->flight_code }}</div>
                    </div>
                    <div class="route-col right">
                        <div class="airport-code-lg">{{ $booking->flight->toAirport->code }}</div>
                        <div class="city-lg">{{ $booking->flight->toAirport->city }}</div>
                        <div class="time-lg">{{ \Carbon\Carbon::parse($booking->flight->arrival_time)->format('H:i') }}
                        </div>
                    </div>
                </div>

                <div class="info-grid" style="margin-top: 30px; margin-bottom: 0;">
                    <div class="info-col">
                        <div class="label">Gate</div>
                        <div class="value">TBA</div>
                    </div>
                    <div class="info-col">
                        <div class="label">Seat</div>
                        <div class="value value-highlight" style="font-size: 24px;">
                            {{ $booking->seat_number ?? 'ANY' }}</div>
                    </div>
                    <div class="info-col">
                        <div class="label">Boarding Time</div>
                        <div class="value">
                            {{ \Carbon\Carbon::parse($booking->flight->departure_time)->subMinutes(30)->format('H:i') }}
                        </div>
                    </div>
                </div>

            </div>

            <!-- Side Section (Stub) -->
            <div class="side-section">
                <div style="font-weight: bold; color: #1e3a8a; margin-bottom: 10px;">BOARDING PASS</div>

                <div class="side-info-row">
                    <div class="side-label">Passenger</div>
                    <div class="side-value">{{ \Illuminate\Support\Str::limit($booking->passenger_name, 15) }}</div>
                </div>

                <div class="side-info-row">
                    <div class="side-label">Flight</div>
                    <div class="side-value">{{ $booking->flight->flight_code }}</div>
                </div>

                <div class="side-info-row">
                    <div class="side-label">Date</div>
                    <div class="side-value">
                        {{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('d M') }}</div>
                </div>

                <div class="side-info-row" style="border: none;">
                    <div class="side-label">Seat</div>
                    <div class="side-value" style="font-size: 18px; color: #1e40af;">{{ $booking->seat_number ?? '-' }}
                    </div>
                </div>

                <!-- QR Code -->
                <div class="qr-placeholder">
                    @if (isset($qrcode))
                        <img src="data:image/svg+xml;base64,{{ $qrcode }}" class="qr-img" alt="QR Code" />
                    @else
                        <div style="padding-top: 40px; color: #ccc; font-size: 10px;">QR Code</div>
                    @endif
                </div>
                <div style="font-size: 9px; color: #9ca3af;">Scan for Check-in</div>

            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p style="margin: 0;">IMPORTANT: Please be at the boarding gate 30 minutes before departure time. This
                ticket is non-transferable.</p>
        </div>
    </div>

</body>

</html>

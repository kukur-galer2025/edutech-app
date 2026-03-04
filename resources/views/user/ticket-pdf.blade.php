<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket {{ $registration->ticket_code }}</title>
    <style>
        /* Mengatur margin kertas agar muat 1 halaman */
        @page {
            margin: 30px; 
        }
        body { 
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
            color: #1e293b; 
            padding: 0; 
            margin: 0; 
        }
        /* Wrapper utama dengan border warna aksen */
        .ticket-wrapper { 
            width: 100%; 
            border: 2px solid #4f46e5; 
            border-radius: 12px; 
            overflow: hidden; 
        }
        
        /* Header Tiket */
        .header { 
            background-color: #4f46e5; 
            color: white; 
            padding: 15px; 
            text-align: center; 
        }
        .header .logo { 
            font-size: 22px; 
            font-weight: bold; 
            font-style: italic; 
            margin: 0; 
            letter-spacing: 1px; 
        }
        .header .logo span { 
            color: #fcd34d; /* Amber accent */
        }
        
        /* Konten Utama */
        .content { 
            padding: 20px 30px; 
            background-color: #ffffff; 
        }
        .event-title { 
            font-size: 20px; 
            font-weight: bold; 
            text-transform: uppercase; 
            color: #0f172a; 
            text-align: center; 
            margin-bottom: 20px; 
        }
        
        /* Kotak Kode Tiket */
        .code-box { 
            background: #f8fafc; 
            border: 2px dashed #94a3b8; 
            border-radius: 8px; 
            padding: 15px; 
            text-align: center; 
            margin-bottom: 20px; 
        }
        .code-label { 
            font-size: 10px; 
            font-weight: bold; 
            color: #64748b; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            margin-bottom: 5px; 
        }
        .code-value { 
            font-size: 26px; 
            font-weight: bold; 
            color: #4f46e5; 
            letter-spacing: 5px; 
            margin: 0; 
            font-family: 'Courier New', Courier, monospace; 
        }
        
        /* Tabel Informasi menggunakan Table murni agar stabil di PDF */
        .info-table { 
            width: 100%; 
            border-collapse: collapse; 
        }
        .info-table td { 
            padding: 8px 0; 
            border-bottom: 1px solid #f1f5f9; 
        }
        .info-table td.label { 
            font-size: 11px; 
            font-weight: bold; 
            color: #64748b; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
            width: 35%; 
        }
        .info-table td.value { 
            font-size: 13px; 
            font-weight: bold; 
            color: #0f172a; 
            text-align: right; 
        }
        
        /* Badge Premium/General */
        .tier-badge { 
            display: inline-block; 
            padding: 4px 10px; 
            border-radius: 4px; 
            font-size: 10px; 
            font-weight: bold; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
        }
        .tier-badge.premium { 
            background-color: #f59e0b; 
            color: #ffffff; 
        }
        .tier-badge.free { 
            background-color: #e2e8f0; 
            color: #475569; 
        }
        
        /* Footer Tiket */
        .footer { 
            background-color: #f8fafc; 
            border-top: 1px dashed #cbd5e1; 
            padding: 12px; 
            text-align: center; 
            font-size: 9px; 
            color: #64748b; 
        }
    </style>
</head>
<body>
    <div class="ticket-wrapper">
        
        <div class="header">
            <p class="logo">EDUTECH<span>.</span></p>
        </div>

        <div class="content">
            <div class="event-title">{{ $registration->event->title }}</div>

            <div class="code-box">
                <div class="code-label">Booking Code / Ticket ID</div>
                <p class="code-value">{{ $registration->ticket_code }}</p>
            </div>

            <table class="info-table">
                <tr>
                    <td class="label">Nama Peserta</td>
                    <td class="value">{{ $registration->user->name }}</td>
                </tr>
                <tr>
                    <td class="label">Waktu Pelaksanaan</td>
                    <td class="value">{{ \Carbon\Carbon::parse($registration->event->start_time)->translatedFormat('l, d M Y - H:i') }} WIB</td>
                </tr>
                <tr>
                    <td class="label">Lokasi / Platform</td>
                    <td class="value">{{ $registration->event->venue }}</td>
                </tr>
                <tr>
                    <td class="label" style="border-bottom: none;">Tipe Tiket</td>
                    <td class="value" style="border-bottom: none;">
                        <span class="tier-badge {{ $registration->tier == 'premium' ? 'premium' : 'free' }}">
                            {{ strtoupper($registration->tier) }} PASS
                        </span>
                    </td>
                </tr>
            </table>
        </div>

        <div class="footer">
            Harap simpan e-ticket ini. Tiket ini adalah bukti sah pendaftaran Anda.<br>
            Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB
        </div>

    </div>
</body>
</html>
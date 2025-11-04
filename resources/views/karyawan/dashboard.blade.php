<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Karyawan</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f6f9;
        }

        .navbar {
            background: #1f2937;
            color: #fff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .navbar-title {
            font-size: 20px;
            font-weight: bold;
        }

        .logout-btn {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            background: #ef4444;
            border-radius: 6px;
        }

        .container {
            margin: 25px auto;
            width: 90%;
            max-width: 1000px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2, h3 {
            margin-top: 0;
            color: #111827;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            color: white;
        }

        .available { background: #10b981; }
        .on-field { background: #f59e0b; }
        .off { background: #ef4444; }

        .button {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-right: 10px;
            margin-top: 10px;
        }

        .check-in { background: #3b82f6; color: white; }
        .check-out { background: #6366f1; color: white; }
        .update-btn { background: #374151; color: white; }

        select {
            padding: 10px;
            width: 200px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
        }

        .project-box {
            padding: 10px 15px;
            border-radius: 8px;
            background: #e5e7eb;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="navbar-title">Dashboard Karyawan</div>
        <a href="/karyawan/logout" class="logout-btn">Logout</a>
    </div>

    <div class="container">

        <!-- CARD INFO -->
        <div class="card">
            <h2>Halo, {{ \App\Models\Karyawan::find(session('karyawan_id'))->nama }}</h2>

            <p>Status Anda Saat Ini:</p>

            @php
                $status = \App\Models\Karyawan::find(session('karyawan_id'))->status;
            @endphp

            <span class="status-badge 
                {{ $status == 'available' ? 'available' : '' }}
                {{ $status == 'on_field' ? 'on-field' : '' }}
                {{ $status == 'off' ? 'off' : '' }}">
                {{ strtoupper($status) }}
            </span>
        </div>

        <!-- CARD ABSENSI -->
        <div class="card">
            <h3>Absensi Hari Ini</h3>

            @if(session('success'))
                <p style="color:green">{{ session('success') }}</p>
            @endif

            @if(session('error'))
                <p style="color:red">{{ session('error') }}</p>
            @endif

            <form method="POST" action="/karyawan/checkin">
                @csrf
                <button class="button check-in">✅ Check-in</button>
            </form>

            <form method="POST" action="/karyawan/checkout">
                @csrf
                <button class="button check-out">⏱ Check-out</button>
            </form>
        </div>

        <!-- CARD STATUS UPDATE -->
        <div class="card">
            <h3>Update Status Kerja</h3>

            <form method="POST" action="/karyawan/status">
                @csrf

                <select name="status">
                    <option value="available">Available (Di Kantor)</option>
                    <option value="on_field">On Field (Lapangan)</option>
                    <option value="off">Off / Libur</option>
                </select>

                <button class="button update-btn">Update Status</button>
            </form>
        </div>

        <!-- CARD PROJECT -->
        <div class="card">
            <h3>Project Anda</h3>

            @php
                $k = \App\Models\Karyawan::with('projects')->find(session('karyawan_id'));
            @endphp

            @if($k->projects->count() == 0)
                <p>Anda belum memiliki project.</p>
            @else
                @foreach($k->projects as $p)
                    <div class="project-box">
                        <strong>{{ $p->nama_project }}</strong>
                        <br>Status: {{ $p->status }}
                    </div>
                @endforeach
            @endif
        </div>

    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f1f5f9;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #1e293b;
            color: white;
            position: fixed;
            padding-top: 20px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 22px;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 16px;
        }

        .sidebar a:hover {
            background: #334155;
        }

        .content {
            margin-left: 260px;
            padding: 25px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        h3 {
            margin: 0 0 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th, td {
            border-bottom: 1px solid #e2e8f0;
            padding: 10px;
            text-align: left;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 13px;
            color: white;
        }

        .available { background: #10b981; }
        .on-field { background: #f59e0b; }
        .off { background: #ef4444; }

        .project-box {
            padding: 12px;
            background: #f8fafc;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .top-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .top-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .top-card h2 {
            margin: 0;
            font-size: 28px;
        }

        .top-card p {
            margin: 5px 0 0 0;
            color: #475569;
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/produk">Produk</a>
        <a href="/admin/layanan">Layanan</a>
        <a href="/admin/berita">Berita</a>
        <a href="/admin/karyawan">Karyawan</a>
        <a href="/admin/projects">Project</a>
        <a href="/admin/pesan">Pesan</a>
<a href="{{ route('admin.logout') }}" 
   onclick="return confirm('Yakin ingin logout?')">
   Logout
</a>


    </div>

    <!-- CONTENT -->
    <div class="content">

        <h1>Dashboard Admin</h1>
        <p>Selamat datang di sistem monitoring NavCom</p>

        @php
            $karyawans = \App\Models\Karyawan::all();
            $projects = \App\Models\Project::all();
            $onField = $karyawans->where("status","on_field")->count();
        @endphp

        <!-- TOP INFO -->
        <div class="top-grid">

            <div class="top-card">
                <h2>{{ $karyawans->count() }}</h2>
                <p>Total Karyawan</p>
            </div>

            <div class="top-card">
                <h2>{{ $onField }}</h2>
                <p>Karyawan On Field</p>
            </div>

            <div class="top-card">
                <h2>{{ $projects->count() }}</h2>
                <p>Project Aktif</p>
            </div>

        </div>

        <!-- STATUS KARYAWAN -->
        <div class="card">
            <h3>Status Karyawan</h3>

            <table>
                <tr>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                </tr>

                @foreach($karyawans as $k)
                <tr>
                    <td>{{ $k->nama }}</td>
                    <td>{{ $k->jabatan }}</td>
                    <td>

                        <span class="badge
                            {{ $k->status == 'available' ? 'available' : '' }}
                            {{ $k->status == 'on_field' ? 'on-field' : '' }}
                            {{ $k->status == 'off' ? 'off' : '' }}
                        ">
                            {{ strtoupper($k->status) }}
                        </span>

                    </td>
                </tr>
                @endforeach
            </table>
        </div>

        <!-- PROJECT LIST -->
        <div class="card">
            <h3>Project Berjalan</h3>

            @foreach($projects as $p)
                <div class="project-box">
                    <strong>{{ $p->nama_project }}</strong>
                    <br>Status: {{ $p->status }}
                </div>
            @endforeach
        </div>

    </div>




</body>
</html>

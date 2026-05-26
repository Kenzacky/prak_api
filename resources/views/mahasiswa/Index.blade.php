<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 30px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2.5em;
        }
        
        .header-controls {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
            align-items: center;
        }
        
        .search-box {
            flex: 1;
            min-width: 250px;
            display: flex;
            gap: 10px;
        }
        
        .search-box input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
            transition: border-color 0.3s;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .search-box button {
            padding: 12px 25px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: background 0.3s;
        }
        
        .search-box button:hover {
            background: #5568d3;
        }
        
        .btn-add {
            padding: 12px 25px;
            background: #48bb78;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 1em;
            transition: background 0.3s;
        }
        
        .btn-add:hover {
            background: #38a169;
        }
        
        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            border-left: 4px solid;
        }
        
        .alert-success {
            background: #c6f6d5;
            border-color: #48bb78;
            color: #22543d;
        }
        
        .alert-error {
            background: #fed7d7;
            border-color: #fc8181;
            color: #742a2a;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        table thead {
            background: #f7fafc;
            border-bottom: 2px solid #e2e8f0;
        }
        
        table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2d3748;
        }
        
        table td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        table tbody tr:hover {
            background: #f7fafc;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9em;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }
        
        .btn-view {
            background: #4299e1;
            color: white;
        }
        
        .btn-view:hover {
            background: #3182ce;
        }
        
        .btn-edit {
            background: #ed8936;
            color: white;
        }
        
        .btn-edit:hover {
            background: #dd6b20;
        }
        
        .btn-delete {
            background: #f56565;
            color: white;
        }
        
        .btn-delete:hover {
            background: #e53e3e;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #718096;
            font-size: 1.1em;
        }
        
        .pagination {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Daftar Mahasiswa</h1>
        
        @if(session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-error">
                ✗ {{ session('error') }}
            </div>
        @endif
        
        <div class="header-controls">
            <form method="GET" action="{{ route('mahasiswa.index') }}" class="search-box">
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Cari berdasarkan nama..." 
                    value="{{ $search }}"
                >
                <button type="submit">🔍 Cari</button>
            </form>
            <a href="{{ route('mahasiswa.create') }}" class="btn-add">➕ Tambah Mahasiswa</a>
        </div>
        
        @if(count($mahasiswa_list) > 0)
            <table>
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Program Studi</th>
                        <th>Angkatan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mahasiswa_list as $mahasiswa)
                        <tr>
                            <td><strong>{{ $mahasiswa['nim'] ?? '-' }}</strong></td>
                            <td>{{ $mahasiswa['nama'] ?? '-' }}</td>
                            <td>{{ $mahasiswa['email'] ?? '-' }}</td>
                            <td>{{ $mahasiswa['program_studi'] ?? '-' }}</td>
                            <td>{{ $mahasiswa['angkatan'] ?? '-' }}</td>
                            <td>
                                <span style="padding: 4px 10px; border-radius: 20px; font-size: 0.9em; 
                                    background: {{ $mahasiswa['status'] === 'Aktif' ? '#c6f6d5' : '#fed7d7' }}; 
                                    color: {{ $mahasiswa['status'] === 'Aktif' ? '#22543d' : '#742a2a' }};">
                                    {{ $mahasiswa['status'] ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('mahasiswa.show', $mahasiswa['nim']) }}" class="btn btn-view">👁️ Lihat</a>
                                    <a href="{{ route('mahasiswa.edit', $mahasiswa['nim']) }}" class="btn btn-edit">✏️ Edit</a>
                                    <form action="{{ route('mahasiswa.destroy', $mahasiswa['nim']) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">🗑️ Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="no-data">
                <p>📭 Tidak ada data mahasiswa</p>
                @if($search)
                    <p>Coba ubah pencarian Anda atau <a href="{{ route('mahasiswa.index') }}" style="color: #667eea;">lihat semua data</a></p>
                @endif
            </div>
        @endif
    </div>
</body>
</html>
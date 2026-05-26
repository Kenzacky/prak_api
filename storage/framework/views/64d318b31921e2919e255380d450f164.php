<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa</title>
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
            max-width: 700px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            text-align: center;
            font-size: 2em;
        }
        
        .subtitle {
            text-align: center;
            color: #718096;
            margin-bottom: 30px;
            font-size: 1.1em;
        }
        
        .detail-section {
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 1.2em;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .detail-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 15px;
        }
        
        .detail-item {
            background: #f7fafc;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }
        
        .detail-label {
            font-size: 0.9em;
            color: #718096;
            font-weight: 600;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .detail-value {
            font-size: 1.1em;
            color: #2d3748;
            font-weight: 500;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9em;
        }
        
        .status-aktif {
            background: #c6f6d5;
            color: #22543d;
        }
        
        .status-cuti {
            background: #bee3f8;
            color: #2c5282;
        }
        
        .status-dropout {
            background: #fed7d7;
            color: #742a2a;
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .btn {
            flex: 1;
            min-width: 150px;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
            display: inline-block;
        }
        
        .btn-edit {
            background: #ed8936;
            color: white;
        }
        
        .btn-edit:hover {
            background: #dd6b20;
        }
        
        .btn-back {
            background: #cbd5e0;
            color: #2d3748;
        }
        
        .btn-back:hover {
            background: #a0aec0;
        }
        
        .btn-delete {
            background: #f56565;
            color: white;
        }
        
        .btn-delete:hover {
            background: #e53e3e;
        }
        
        .full-width {
            grid-column: 1 / -1;
        }
        
        @media (max-width: 600px) {
            .detail-row {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 20px;
            }
            
            h1 {
                font-size: 1.6em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>👤 Detail Mahasiswa</h1>
        <p class="subtitle">NIM: <strong><?php echo e($mahasiswa['nim'] ?? '-'); ?></strong></p>
        
        <div class="detail-section">
            <div class="section-title">Informasi Pribadi</div>
            
            <div class="detail-row">
                <div class="detail-item">
                    <div class="detail-label">Nama Lengkap</div>
                    <div class="detail-value"><?php echo e($mahasiswa['nama'] ?? '-'); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Email</div>
                    <div class="detail-value">
                        <a href="mailto:<?php echo e($mahasiswa['email'] ?? '#'); ?>" style="color: #667eea; text-decoration: none;">
                            <?php echo e($mahasiswa['email'] ?? '-'); ?>

                        </a>
                    </div>
                </div>
            </div>
            
            <div class="detail-row">
                <div class="detail-item">
                    <div class="detail-label">Jenis Kelamin</div>
                    <div class="detail-value"><?php echo e($mahasiswa['jenis_kelamin'] ?? '-'); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Tanggal Lahir</div>
                    <div class="detail-value">
                        <?php if(isset($mahasiswa['tanggal_lahir'])): ?>
                            <?php echo e(\Carbon\Carbon::parse($mahasiswa['tanggal_lahir'])->format('d M Y')); ?>

                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="detail-row">
                <div class="detail-item">
                    <div class="detail-label">Agama</div>
                    <div class="detail-value"><?php echo e($mahasiswa['agama'] ?? '-'); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Alamat</div>
                    <div class="detail-value"><?php echo e($mahasiswa['alamat'] ?? '-'); ?></div>
                </div>
            </div>
        </div>
        
        <div class="detail-section">
            <div class="section-title">Informasi Akademik</div>
            
            <div class="detail-row">
                <div class="detail-item">
                    <div class="detail-label">Program Studi</div>
                    <div class="detail-value"><?php echo e($mahasiswa['program_studi'] ?? '-'); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Angkatan</div>
                    <div class="detail-value"><?php echo e($mahasiswa['angkatan'] ?? '-'); ?></div>
                </div>
            </div>
            
            <div class="detail-row full-width">
                <div class="detail-item">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <?php
                            $status = $mahasiswa['status'] ?? 'Aktif';
                            $badgeClass = match($status) {
                                'Aktif' => 'status-aktif',
                                'Cuti' => 'status-cuti',
                                'Drop Out' => 'status-dropout',
                                default => 'status-aktif'
                            };
                        ?>
                        <span class="status-badge <?php echo e($badgeClass); ?>">
                            <?php echo e($status); ?>

                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if(isset($mahasiswa['created_at'])): ?>
            <div style="text-align: center; color: #a0aec0; font-size: 0.9em; margin-top: 20px;">
                <p>Dibuat pada: <?php echo e(\Carbon\Carbon::parse($mahasiswa['created_at'])->format('d M Y H:i')); ?></p>
                <?php if(isset($mahasiswa['updated_at'])): ?>
                    <p>Diperbarui pada: <?php echo e(\Carbon\Carbon::parse($mahasiswa['updated_at'])->format('d M Y H:i')); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <div class="button-group">
            <a href="<?php echo e(route('mahasiswa.edit', $mahasiswa['nim'])); ?>" class="btn btn-edit">✏️ Edit</a>
            <a href="<?php echo e(route('mahasiswa.index')); ?>" class="btn btn-back">⬅️ Kembali</a>
            <form action="<?php echo e(route('mahasiswa.destroy', $mahasiswa['nim'])); ?>" method="POST" style="flex: 1; min-width: 150px;" onsubmit="return confirm('Yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.');">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn btn-delete" style="width: 100%;">🗑️ Hapus</button>
            </form>
        </div>
    </div>
</body>
</html><?php /**PATH C:\Laporan Tugas Kuliah\SEMESTER 4\Pemrograman API\pemrograman_api\resources\views/mahasiswa/show.blade.php ENDPATH**/ ?>
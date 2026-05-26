<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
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
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2em;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #2d3748;
            font-weight: 600;
            font-size: 0.95em;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 5px;
            font-size: 1em;
            font-family: inherit;
            transition: border-color 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        input[readonly] {
            background: #f7fafc;
            cursor: not-allowed;
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        button, .btn-cancel {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }
        
        button[type="submit"] {
            background: #48bb78;
            color: white;
        }
        
        button[type="submit"]:hover {
            background: #38a169;
        }
        
        .btn-cancel {
            background: #cbd5e0;
            color: #2d3748;
        }
        
        .btn-cancel:hover {
            background: #a0aec0;
        }
        
        .error-message {
            color: #fc8181;
            font-size: 0.9em;
            margin-top: 5px;
            display: none;
        }
        
        .form-group.error input,
        .form-group.error select,
        .form-group.error textarea {
            border-color: #fc8181;
        }
        
        .form-group.error .error-message {
            display: block;
        }
        
        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            background: #fed7d7;
            border-left: 4px solid #fc8181;
            color: #742a2a;
        }
        
        .info-text {
            font-size: 0.85em;
            color: #718096;
            margin-top: 5px;
        }
        
        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Edit Data Mahasiswa</h1>
        
        <?php if($errors->any()): ?>
            <div class="alert">
                <strong>Validasi gagal:</strong>
                <ul style="margin-left: 20px; margin-top: 10px;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form action="<?php echo e(route('mahasiswa.update', $mahasiswa['nim'])); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
            <div class="form-group">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" value="<?php echo e($mahasiswa['nim'] ?? ''); ?>" readonly>
                <div class="info-text">NIM tidak dapat diubah</div>
            </div>
            
            <div class="form-group <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <label for="nama">Nama Lengkap *</label>
                <input type="text" id="nama" name="nama" value="<?php echo e(old('nama', $mahasiswa['nama'] ?? '')); ?>" required>
                <span class="error-message"><?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></span>
            </div>
            
            <div class="form-group <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?php echo e(old('email', $mahasiswa['email'] ?? '')); ?>" required>
                <span class="error-message"><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></span>
            </div>
            
            <div class="form-row">
                <div class="form-group <?php $__errorArgs = ['jenis_kelamin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <label for="jenis_kelamin">Jenis Kelamin *</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" <?php echo e((old('jenis_kelamin', $mahasiswa['jenis_kelamin'] ?? '') === 'Laki-laki') ? 'selected' : ''); ?>>Laki-laki</option>
                        <option value="Perempuan" <?php echo e((old('jenis_kelamin', $mahasiswa['jenis_kelamin'] ?? '') === 'Perempuan') ? 'selected' : ''); ?>>Perempuan</option>
                    </select>
                    <span class="error-message"><?php $__errorArgs = ['jenis_kelamin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></span>
                </div>
                
                <div class="form-group <?php $__errorArgs = ['tanggal_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <label for="tanggal_lahir">Tanggal Lahir *</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo e(old('tanggal_lahir', $mahasiswa['tanggal_lahir'] ?? '')); ?>" required>
                    <span class="error-message"><?php $__errorArgs = ['tanggal_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></span>
                </div>
            </div>
            
            <div class="form-group <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <label for="alamat">Alamat *</label>
                <textarea id="alamat" name="alamat" required><?php echo e(old('alamat', $mahasiswa['alamat'] ?? '')); ?></textarea>
                <span class="error-message"><?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></span>
            </div>
            
            <div class="form-row">
                <div class="form-group <?php $__errorArgs = ['program_studi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <label for="program_studi">Program Studi *</label>
                    <select id="program_studi" name="program_studi" required>
                        <option value="">-- Pilih --</option>
                        <option value="Teknik Informatika" <?php echo e((old('program_studi', $mahasiswa['program_studi'] ?? '') === 'Teknik Informatika') ? 'selected' : ''); ?>>Teknik Informatika</option>
                        <option value="Sistem Informasi" <?php echo e((old('program_studi', $mahasiswa['program_studi'] ?? '') === 'Sistem Informasi') ? 'selected' : ''); ?>>Sistem Informasi</option>
                        <option value="Manajemen Informatika" <?php echo e((old('program_studi', $mahasiswa['program_studi'] ?? '') === 'Manajemen Informatika') ? 'selected' : ''); ?>>Manajemen Informatika</option>
                    </select>
                    <span class="error-message"><?php $__errorArgs = ['program_studi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></span>
                </div>
                
                <div class="form-group <?php $__errorArgs = ['angkatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <label for="angkatan">Angkatan *</label>
                    <input type="number" id="angkatan" name="angkatan" value="<?php echo e(old('angkatan', $mahasiswa['angkatan'] ?? '')); ?>" required min="2000">
                    <span class="error-message"><?php $__errorArgs = ['angkatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></span>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group <?php $__errorArgs = ['agama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <label for="agama">Agama *</label>
                    <select id="agama" name="agama" required>
                        <option value="">-- Pilih --</option>
                        <option value="Islam" <?php echo e((old('agama', $mahasiswa['agama'] ?? '') === 'Islam') ? 'selected' : ''); ?>>Islam</option>
                        <option value="Kristen" <?php echo e((old('agama', $mahasiswa['agama'] ?? '') === 'Kristen') ? 'selected' : ''); ?>>Kristen</option>
                        <option value="Katolik" <?php echo e((old('agama', $mahasiswa['agama'] ?? '') === 'Katolik') ? 'selected' : ''); ?>>Katolik</option>
                        <option value="Hindu" <?php echo e((old('agama', $mahasiswa['agama'] ?? '') === 'Hindu') ? 'selected' : ''); ?>>Hindu</option>
                        <option value="Buddha" <?php echo e((old('agama', $mahasiswa['agama'] ?? '') === 'Buddha') ? 'selected' : ''); ?>>Buddha</option>
                        <option value="Konghucu" <?php echo e((old('agama', $mahasiswa['agama'] ?? '') === 'Konghucu') ? 'selected' : ''); ?>>Konghucu</option>
                    </select>
                    <span class="error-message"><?php $__errorArgs = ['agama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></span>
                </div>
                
                <div class="form-group <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <label for="status">Status *</label>
                    <select id="status" name="status" required>
                        <option value="">-- Pilih --</option>
                        <option value="Aktif" <?php echo e((old('status', $mahasiswa['status'] ?? '') === 'Aktif') ? 'selected' : ''); ?>>Aktif</option>
                        <option value="Cuti" <?php echo e((old('status', $mahasiswa['status'] ?? '') === 'Cuti') ? 'selected' : ''); ?>>Cuti</option>
                        <option value="Drop Out" <?php echo e((old('status', $mahasiswa['status'] ?? '') === 'Drop Out') ? 'selected' : ''); ?>>Drop Out</option>
                    </select>
                    <span class="error-message"><?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></span>
                </div>
            </div>
            
            <div class="button-group">
                <button type="submit">💾 Update</button>
                <a href="<?php echo e(route('mahasiswa.index')); ?>" class="btn-cancel">❌ Batal</a>
            </div>
        </form>
    </div>
</body>
</html><?php /**PATH C:\Laporan Tugas Kuliah\SEMESTER 4\Pemrograman API\pemrograman_api\resources\views/mahasiswa/edit.blade.php ENDPATH**/ ?>
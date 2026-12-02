

<?php $__env->startSection('title', 'Manajemen User'); ?>
<?php $__env->startSection('page_title', 'Manajemen User & Hak Akses'); ?>
<?php $__env->startSection('page_subtitle', 'Kelola akun login pejabat PPK, Bendahara Pengeluaran, dan Administrator SIM-PERJADIN'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6 max-w-7xl">

    
    <?php if($errors->any()): ?>
    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs shadow-xs">
        <div class="font-bold flex items-center gap-2 mb-1.5">
            <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
            <span>Gagal menyimpan data, periksa kembali isian berikut:</span>
        </div>
        <ul class="list-disc list-inside space-y-0.5 text-rose-700 ml-1">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Akun</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1"><?php echo e($stats['total']); ?></p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Administrator</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1"><?php echo e($stats['admin']); ?></p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">PPK / Kepegawaian</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1"><?php echo e($stats['ppk']); ?></p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-user-tie"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Bendahara</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1"><?php echo e($stats['bendahara']); ?></p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-coins"></i>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-3">
        <form method="GET" action="<?php echo e(route('users.index')); ?>" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-1">
            <div class="relative flex-1 max-w-md">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input
                    type="text"
                    name="search"
                    value="<?php echo e(request('search')); ?>"
                    placeholder="Cari nama, NIP, email, atau jabatan..."
                    class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition"
                >
            </div>

            <select name="role" onchange="this.form.submit()" class="px-3.5 py-2 text-xs font-semibold text-slate-700 rounded-xl border border-slate-200 bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                <option value="">Semua Role</option>
                <option value="admin" <?php echo e(request('role') === 'admin' ? 'selected' : ''); ?>>Administrator</option>
                <option value="ppk" <?php echo e(request('role') === 'ppk' ? 'selected' : ''); ?>>PPK / Kepegawaian</option>
                <option value="bendahara" <?php echo e(request('role') === 'bendahara' ? 'selected' : ''); ?>>Bendahara Pengeluaran</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold transition">
                Cari
            </button>

            <?php if(request()->filled('search') || request()->filled('role')): ?>
            <a href="<?php echo e(route('users.index')); ?>" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition text-center">
                Reset
            </a>
            <?php endif; ?>
        </form>

        <button type="button" onclick="openCreateModal()" class="px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-sm shadow-sky-600/20 shrink-0">
            <i class="fa-solid fa-user-plus"></i>
            <span>Tambah User Baru</span>
        </button>
    </div>

    
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-5 py-3.5">NIP (ID Login)</th>
                        <th class="px-5 py-3.5">Jabatan & Unit Kerja</th>
                        <th class="px-5 py-3.5">Role Akses</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-slate-900 text-sky-400 font-bold flex items-center justify-center text-xs shrink-0">
                                    <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                                </div>
                                <div>
                                    <div class="font-bold text-slate-900 flex items-center gap-1.5">
                                        <span><?php echo e($user->name); ?><?php echo e($user->gelar ? ', ' . $user->gelar : ''); ?></span>
                                        <?php if($user->id === auth()->id()): ?>
                                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-sky-100 text-sky-700 font-bold">Anda</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5"><?php echo e($user->email); ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 font-mono text-slate-700 font-semibold">
                            <?php echo e($user->nip ?? '-'); ?>

                        </td>
                        <td class="px-5 py-4">
                            <div class="font-semibold text-slate-800"><?php echo e($user->jabatan ?? '-'); ?></div>
                            <div class="text-[11px] text-slate-500 mt-0.5">
                                <?php echo e($user->unit_kerja ?? 'Kanwil Kemenkum Sulteng'); ?>

                                <?php if($user->golongan): ?>
                                    &bull; Gol. <?php echo e($user->golongan); ?>

                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <?php
                                $badge = match($user->role) {
                                    'admin'     => ['bg-amber-100 text-amber-800 border-amber-200', 'fa-shield-halved', 'Administrator'],
                                    'ppk'       => ['bg-indigo-100 text-indigo-800 border-indigo-200', 'fa-user-tie', 'PPK / Kepegawaian'],
                                    'bendahara' => ['bg-emerald-100 text-emerald-800 border-emerald-200', 'fa-coins', 'Bendahara'],
                                    default     => ['bg-slate-100 text-slate-700 border-slate-200', 'fa-user', strtoupper($user->role)],
                                };
                            ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border <?php echo e($badge[0]); ?>">
                                <i class="fa-solid <?php echo e($badge[1]); ?>"></i>
                                <?php echo e($badge[2]); ?>

                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <button
                                    type="button"
                                    onclick="openEditModal(this)"
                                    data-action="<?php echo e(route('users.update', $user)); ?>"
                                    data-nip="<?php echo e($user->nip); ?>"
                                    data-name="<?php echo e($user->name); ?>"
                                    data-gelar="<?php echo e($user->gelar); ?>"
                                    data-email="<?php echo e($user->email); ?>"
                                    data-jabatan="<?php echo e($user->jabatan); ?>"
                                    data-golongan="<?php echo e($user->golongan); ?>"
                                    data-unit="<?php echo e($user->unit_kerja); ?>"
                                    data-role="<?php echo e($user->role); ?>"
                                    data-self="<?php echo e($user->id === auth()->id() ? '1' : '0'); ?>"
                                    class="px-3 py-1.5 bg-slate-100 hover:bg-sky-100 text-slate-700 hover:text-sky-700 rounded-lg font-bold transition flex items-center gap-1.5"
                                    title="Edit Akun"
                                >
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    <span>Edit</span>
                                </button>

                                <?php if($user->id !== auth()->id()): ?>
                                <button
                                    type="button"
                                    onclick="openDeleteModal('<?php echo e(route('users.destroy', $user)); ?>', '<?php echo e(addslashes($user->name)); ?>')"
                                    class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg font-bold transition flex items-center gap-1.5"
                                    title="Hapus Akun"
                                >
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                                <?php else: ?>
                                <button
                                    type="button"
                                    disabled
                                    class="px-3 py-1.5 bg-slate-50 text-slate-300 rounded-lg cursor-not-allowed"
                                    title="Akun aktif tidak dapat dihapus"
                                >
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center text-slate-400">
                            <i class="fa-solid fa-users-slash text-2xl mb-2 block"></i>
                            <p class="font-semibold text-slate-600">Tidak ada data user ditemukan.</p>
                            <p class="text-[11px] mt-1">Coba ubah kata kunci pencarian atau tambah user baru.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($users->hasPages()): ?>
        <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/50">
            <?php echo e($users->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>


<div id="createUserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900">Tambah Akun Pengguna Baru</h3>
                <p class="text-[11px] text-slate-500">Login sistem menggunakan NIP dan kata sandi.</p>
            </div>
            <button type="button" onclick="closeModal('createUserModal')" class="w-8 h-8 rounded-lg hover:bg-slate-200 text-slate-500 flex items-center justify-center transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="<?php echo e(route('users.store')); ?>" class="p-6 overflow-y-auto space-y-4 text-xs">
            <?php echo csrf_field(); ?>

            
            <?php if($employees->count() > 0): ?>
            <div class="p-3.5 rounded-xl bg-sky-50 border border-sky-200">
                <label class="block text-[11px] font-bold text-sky-900 mb-1.5">
                    <i class="fa-solid fa-wand-magic-sparkles mr-1"></i>
                    Isi Otomatis dari Data Pegawai (Opsional)
                </label>
                <select id="employeeAutofill" onchange="fillFromEmployee(this)" class="w-full px-3 py-2 rounded-lg border border-sky-200 bg-white text-slate-700 text-xs outline-none focus:border-sky-500">
                    <option value="">-- Pilih pegawai untuk mengisi NIP, Nama, Jabatan secara otomatis --</option>
                    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option
                            value="<?php echo e($emp->id); ?>"
                            data-nip="<?php echo e($emp->nip); ?>"
                            data-name="<?php echo e($emp->name); ?>"
                            data-gelar="<?php echo e($emp->gelar); ?>"
                            data-golongan="<?php echo e($emp->golongan); ?>"
                            data-jabatan="<?php echo e($emp->jabatan); ?>"
                            data-unit="<?php echo e($emp->unit_kerja); ?>"
                        >
                            <?php echo e($emp->name); ?><?php echo e($emp->gelar ? ', ' . $emp->gelar : ''); ?> (<?php echo e($emp->nip ?? 'Tanpa NIP'); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">NIP (ID Login) <span class="text-rose-500">*</span></label>
                    <input type="text" id="create_nip" name="nip" value="<?php echo e(old('nip')); ?>" required placeholder="Contoh: 198501012010011001" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Role Hak Akses <span class="text-rose-500">*</span></label>
                    <select name="role" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                        <option value="ppk" <?php echo e(old('role') === 'ppk' ? 'selected' : ''); ?>>PPK / Kepegawaian</option>
                        <option value="bendahara" <?php echo e(old('role') === 'bendahara' ? 'selected' : ''); ?>>Bendahara Pengeluaran</option>
                        <option value="admin" <?php echo e(old('role') === 'admin' ? 'selected' : ''); ?>>Administrator</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" id="create_name" name="name" value="<?php echo e(old('name')); ?>" required placeholder="Nama tanpa gelar" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Gelar</label>
                    <input type="text" id="create_gelar" name="gelar" value="<?php echo e(old('gelar')); ?>" placeholder="Contoh: S.H., M.H." class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" required placeholder="nama@kemenkum.go.id" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Golongan</label>
                    <input type="text" id="create_golongan" name="golongan" value="<?php echo e(old('golongan')); ?>" placeholder="Contoh: III/d atau IV/a" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Jabatan</label>
                    <input type="text" id="create_jabatan" name="jabatan" value="<?php echo e(old('jabatan')); ?>" placeholder="Contoh: Pejabat Pembuat Komitmen" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Unit Kerja</label>
                    <input type="text" id="create_unit" name="unit_kerja" value="<?php echo e(old('unit_kerja', 'Kanwil Kemenkum Sulawesi Tengah')); ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Kata Sandi <span class="text-rose-500">*</span></label>
                    <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Konfirmasi Kata Sandi <span class="text-rose-500">*</span></label>
                    <input type="password" name="password_confirmation" required minlength="6" placeholder="Ulangi kata sandi" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="closeModal('createUserModal')" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan User</span>
                </button>
            </div>
        </form>
    </div>
</div>


<div id="editUserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900">Edit Data & Hak Akses User</h3>
                <p class="text-[11px] text-slate-500">Kosongkan kolom kata sandi jika tidak ingin mengubahnya.</p>
            </div>
            <button type="button" onclick="closeModal('editUserModal')" class="w-8 h-8 rounded-lg hover:bg-slate-200 text-slate-500 flex items-center justify-center transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="editUserForm" method="POST" action="" class="p-6 overflow-y-auto space-y-4 text-xs">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">NIP (ID Login) <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_nip" name="nip" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Role Hak Akses <span class="text-rose-500">*</span></label>
                    <select id="edit_role" name="role" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                        <option value="ppk">PPK / Kepegawaian</option>
                        <option value="bendahara">Bendahara Pengeluaran</option>
                        <option value="admin">Administrator</option>
                    </select>
                    <p id="edit_role_note" class="hidden text-[10px] text-amber-600 mt-1">Role akun yang sedang aktif tidak dapat diubah.</p>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_name" name="name" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Gelar</label>
                    <input type="text" id="edit_gelar" name="gelar" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
                    <input type="email" id="edit_email" name="email" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Golongan</label>
                    <input type="text" id="edit_golongan" name="golongan" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Jabatan</label>
                    <input type="text" id="edit_jabatan" name="jabatan" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Unit Kerja</label>
                    <input type="text" id="edit_unit" name="unit_kerja" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Kata Sandi Baru <span class="text-slate-400 font-normal">(Opsional)</span></label>
                    <input type="password" name="password" minlength="6" placeholder="Biarkan kosong jika tetap" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" minlength="6" placeholder="Ulangi kata sandi baru" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="closeModal('editUserModal')" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-check"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>


<div id="deleteUserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md p-6 text-center">
        <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-xl mx-auto mb-3">
            <i class="fa-solid fa-trash-can"></i>
        </div>
        <h3 class="text-sm font-extrabold text-slate-900">Hapus Akun Pengguna?</h3>
        <p class="text-xs text-slate-500 mt-1.5">
            Akun <strong id="deleteUserName" class="text-slate-800"></strong> akan dihapus secara permanen dan tidak lagi bisa masuk ke sistem.
        </p>

        <form id="deleteUserForm" method="POST" action="" class="mt-6 flex justify-center gap-2.5 text-xs">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="button" onclick="closeModal('deleteUserModal')" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">Batal</button>
            <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold transition">Ya, Hapus Akun</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function openModal(id) {
        const modal = document.getElementById(id);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openCreateModal() {
        openModal('createUserModal');
    }

    function fillFromEmployee(select) {
        const opt = select.options[select.selectedIndex];
        if (!opt || !opt.value) return;

        document.getElementById('create_nip').value = opt.dataset.nip || '';
        document.getElementById('create_name').value = opt.dataset.name || '';
        document.getElementById('create_gelar').value = opt.dataset.gelar || '';
        document.getElementById('create_golongan').value = opt.dataset.golongan || '';
        document.getElementById('create_jabatan').value = opt.dataset.jabatan || '';
        if (opt.dataset.unit) {
            document.getElementById('create_unit').value = opt.dataset.unit;
        }
    }

    function openEditModal(btn) {
        const form = document.getElementById('editUserForm');
        form.action = btn.dataset.action;

        document.getElementById('edit_nip').value = btn.dataset.nip || '';
        document.getElementById('edit_name').value = btn.dataset.name || '';
        document.getElementById('edit_gelar').value = btn.dataset.gelar || '';
        document.getElementById('edit_email').value = btn.dataset.email || '';
        document.getElementById('edit_jabatan').value = btn.dataset.jabatan || '';
        document.getElementById('edit_golongan').value = btn.dataset.golongan || '';
        document.getElementById('edit_unit').value = btn.dataset.unit || '';

        const roleSelect = document.getElementById('edit_role');
        const roleNote = document.getElementById('edit_role_note');
        roleSelect.value = btn.dataset.role || 'ppk';

        if (btn.dataset.self === '1') {
            roleSelect.classList.add('bg-slate-100', 'pointer-events-none');
            roleNote.classList.remove('hidden');
        } else {
            roleSelect.classList.remove('bg-slate-100', 'pointer-events-none');
            roleNote.classList.add('hidden');
        }

        openModal('editUserModal');
    }

    function openDeleteModal(actionUrl, userName) {
        document.getElementById('deleteUserForm').action = actionUrl;
        document.getElementById('deleteUserName').textContent = userName;
        openModal('deleteUserModal');
    }

    // Tutup modal saat klik area backdrop atau tekan ESC
    ['createUserModal', 'editUserModal', 'deleteUserModal'].forEach(id => {
        document.getElementById(id).addEventListener('click', function (e) {
            if (e.target === this) closeModal(id);
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            ['createUserModal', 'editUserModal', 'deleteUserModal'].forEach(closeModal);
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\PROJECT\Website\Laravel\Laravel 12\webperjalanandinas\resources\views/users/index.blade.php ENDPATH**/ ?>
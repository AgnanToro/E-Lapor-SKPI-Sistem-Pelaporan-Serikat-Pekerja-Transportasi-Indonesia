<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Buat Laporan - E-Lapor SPTI' ?></title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#1e40af",
                        secondary: "#dc2626",
                    },
                    borderRadius: {
                        none: "0px",
                        sm: "4px",
                        DEFAULT: "8px",
                        md: "12px",
                        lg: "16px",
                        xl: "20px",
                        "2xl": "24px",
                        "3xl": "32px",
                        full: "9999px",
                        button: "8px",
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-gray-50 min-h-screen">
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-2xl font-['Pacifico'] text-primary">E-Lapor SPTI</h1>
                    </div>
                    <nav class="hidden md:ml-12 md:flex md:space-x-8">
                        <a href="<?= base_url('user/dashboard') ?>" class="text-gray-500 hover:text-primary px-3 py-2 text-sm font-medium">Dashboard</a>
                        <a href="<?= base_url('user/create-report') ?>" class="text-primary px-3 py-2 text-sm font-medium">Buat Laporan</a>
                        <a href="<?= base_url('user/reports') ?>" class="text-gray-500 hover:text-primary px-3 py-2 text-sm font-medium">Riwayat</a>
                        <a href="<?= base_url('user/profile') ?>" class="text-gray-500 hover:text-primary px-3 py-2 text-sm font-medium">Profil</a>
                    </nav>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="text-gray-500 hover:text-primary p-2">
                        <div class="w-6 h-6 flex items-center justify-center">
                            <i class="ri-notification-line"></i>
                        </div>
                    </button>
                    <div class="relative">
                        <button class="flex items-center space-x-3 text-sm focus:outline-none" onclick="toggleDropdown()">
                            <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-medium"><?= strtoupper(substr(session()->get('full_name'), 0, 2)) ?></span>
                            </div>
                            <span class="text-sm font-medium text-gray-900"><?= session()->get('full_name') ?></span>
                            <i class="ri-arrow-down-s-line"></i>
                        </button>
                        <div id="dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10">
                            <a href="<?= base_url('user/profile') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="ri-user-line mr-2"></i>Profil
                            </a>
                            <a href="<?= base_url('auth/logout') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="ri-logout-box-line mr-2"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
<div class="mb-8">
    <h2 class="text-3xl font-bold text-gray-900 mb-2">Buat Laporan Baru</h2>
    <p class="text-gray-600">Silakan lengkapi formulir di bawah ini untuk membuat laporan baru.</p>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        <ul class="text-sm">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li>• <?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="bg-white rounded-lg shadow-sm border p-6">
    <form action="<?= base_url('user/store-report') ?>" method="post" enctype="multipart/form-data" id="report-form">
        <?= csrf_field() ?>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori Laporan</label>
                <select name="category" class="w-full bg-white border border-gray-300 rounded-button py-2 pl-3 pr-10 text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" required>
                    <option value="">Pilih kategori</option>
                    <option value="pelanggaran_upah" <?= old('category') == 'pelanggaran_upah' ? 'selected' : '' ?>>Pelanggaran Upah Minimum</option>
                    <option value="phk_sepihak" <?= old('category') == 'phk_sepihak' ? 'selected' : '' ?>>PHK Sepihak</option>
                    <option value="tidak_ada_jaminan_kesehatan" <?= old('category') == 'tidak_ada_jaminan_kesehatan' ? 'selected' : '' ?>>Tidak Ada Jaminan Kesehatan</option>
                    <option value="tidak_ada_keselamatan_kerja" <?= old('category') == 'tidak_ada_keselamatan_kerja' ? 'selected' : '' ?>>Tidak Ada Keselamatan Kerja</option>
                    <option value="pelecehan_diskriminasi" <?= old('category') == 'pelecehan_diskriminasi' ? 'selected' : '' ?>>Pelecehan atau Diskriminasi</option>
                    <option value="kecelakaan_kerja" <?= old('category') == 'kecelakaan_kerja' ? 'selected' : '' ?>>Kecelakaan di Tempat Kerja</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kejadian</label>
                <input type="date" name="incident_date" value="<?= old('incident_date') ?>" 
                       class="w-full border border-gray-300 rounded-button py-2 px-3 text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" 
                       required max="<?= date('Y-m-d') ?>">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Judul Laporan</label>
            <input type="text" name="title" value="<?= old('title') ?>" 
                   placeholder="Masukkan judul laporan" 
                   class="w-full border border-gray-300 rounded-button py-2 px-3 text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" 
                   required>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi Kejadian</label>
            <input type="text" name="location" value="<?= old('location') ?>" 
                   placeholder="Masukkan lokasi kejadian" 
                   class="w-full border border-gray-300 rounded-button py-2 px-3 text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" 
                   required>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Laporan</label>
            <textarea name="description" rows="5" placeholder="Jelaskan detail kejadian..." maxlength="1000" 
                      class="w-full border border-gray-300 rounded-button py-2 px-3 text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" 
                      required><?= old('description') ?></textarea>
            <div class="mt-1 text-sm text-gray-500 flex justify-end">
                <span id="char-count">0</span>/1000 karakter
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Pendukung</label>
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-button hover:border-primary transition-colors cursor-pointer" id="drop-zone">
                <div class="space-y-1 text-center">
                    <div class="w-12 h-12 mx-auto flex items-center justify-center">
                        <i class="ri-upload-cloud-line text-3xl text-gray-400"></i>
                    </div>
                    <div class="flex text-sm text-gray-600 justify-center">
                        <label for="files" class="relative cursor-pointer bg-white rounded-button font-medium text-primary hover:text-primary focus-within:outline-none">
                            <span>Upload file</span>
                            <input id="files" name="files[]" type="file" class="sr-only" multiple accept="image/*,.pdf,.doc,.docx">
                        </label>
                        <p class="pl-1">atau drag and drop</p>
                    </div>
                    <p class="text-xs text-gray-500">PNG, JPG, PDF, DOC hingga 10MB (maksimal 5 file)</p>
                </div>
            </div>
            <div id="file-preview" class="mt-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 hidden"></div>
        </div>

        <div class="flex justify-end space-x-4">
            <a href="<?= base_url('user/dashboard') ?>" 
               class="py-2 px-4 border border-gray-300 rounded-button text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary whitespace-nowrap">
                Batal
            </a>
            <button type="submit" id="submit-btn"
                    class="py-2 px-4 bg-primary text-white rounded-button hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary whitespace-nowrap">
                Kirim Laporan
            </button>
        </div>
    </form>
</div>

<script>
function toggleDropdown() {
    document.getElementById('dropdown').classList.toggle('hidden');
}

// Close dropdown when clicking outside
window.addEventListener('click', function(e) {
    if (!e.target.closest('button')) {
        document.getElementById('dropdown').classList.add('hidden');
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('report-form');
    const descriptionTextarea = document.querySelector('textarea[name="description"]');
    const charCount = document.getElementById('char-count');
    const fileInput = document.getElementById('files');
    const filePreview = document.getElementById('file-preview');
    const submitBtn = document.getElementById('submit-btn');
    let selectedFiles = new DataTransfer();

    // Character count
    if (descriptionTextarea) {
        function updateCharCount() {
            const count = descriptionTextarea.value.length;
            charCount.textContent = count;
            if (count > 1000) {
                descriptionTextarea.value = descriptionTextarea.value.substring(0, 1000);
                charCount.textContent = 1000;
            }
        }
        
        descriptionTextarea.addEventListener('input', updateCharCount);
        updateCharCount(); // Initial count
    }

    // File upload preview
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            const files = Array.from(this.files);
            updateFilePreview(files);
        });

        // Drag and drop functionality
        const dropZone = fileInput.closest('.border-dashed');
        
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            dropZone.classList.add('border-primary', 'bg-blue-50');
        }

        function unhighlight(e) {
            dropZone.classList.remove('border-primary', 'bg-blue-50');
        }

        dropZone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = Array.from(dt.files);
            
            // Update file input
            const newFiles = new DataTransfer();
            files.forEach(file => newFiles.items.add(file));
            fileInput.files = newFiles.files;
            
            updateFilePreview(files);
        }
    }

    function updateFilePreview(files) {
        filePreview.innerHTML = '';
        
        if (files.length > 0) {
            filePreview.classList.remove('hidden');
            
            files.slice(0, 5).forEach((file, index) => {
                if (file.size > 10 * 1024 * 1024) { // 10MB limit
                    alert(`File ${file.name} terlalu besar. Maksimal 10MB.`);
                    return;
                }
                
                const div = document.createElement('div');
                div.className = 'relative bg-gray-50 p-3 rounded-lg border';
                
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        div.innerHTML = `
                            <img src="${e.target.result}" class="w-full h-24 object-cover rounded mb-2">
                            <p class="text-xs text-gray-600 truncate" title="${file.name}">${file.name}</p>
                            <p class="text-xs text-gray-400">${formatFileSize(file.size)}</p>
                            <button type="button" class="absolute top-1 right-1 w-6 h-6 bg-red-500 text-white rounded-full text-xs hover:bg-red-600" onclick="removeFile(${index})">
                                <i class="ri-close-line"></i>
                            </button>
                        `;
                    };
                    reader.readAsDataURL(file);
                } else {
                    let iconClass = 'ri-file-text-line';
                    if (file.type.includes('pdf')) iconClass = 'ri-file-pdf-line';
                    else if (file.type.includes('word')) iconClass = 'ri-file-word-line';
                    
                    div.innerHTML = `
                        <div class="w-full h-24 bg-gray-100 rounded mb-2 flex items-center justify-center">
                            <i class="${iconClass} text-3xl text-gray-400"></i>
                        </div>
                        <p class="text-xs text-gray-600 truncate" title="${file.name}">${file.name}</p>
                        <p class="text-xs text-gray-400">${formatFileSize(file.size)}</p>
                        <button type="button" class="absolute top-1 right-1 w-6 h-6 bg-red-500 text-white rounded-full text-xs hover:bg-red-600" onclick="removeFile(${index})">
                            <i class="ri-close-line"></i>
                        </button>
                    `;
                }
                
                filePreview.appendChild(div);
            });

            if (files.length > 5) {
                const extraDiv = document.createElement('div');
                extraDiv.className = 'bg-gray-100 p-3 rounded-lg flex items-center justify-center';
                extraDiv.innerHTML = `
                    <p class="text-sm text-gray-600">+${files.length - 5} file lainnya</p>
                `;
                filePreview.appendChild(extraDiv);
            }
        } else {
            filePreview.classList.add('hidden');
        }
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Form submission
    if (form) {
        form.addEventListener('submit', function(e) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <div class="flex items-center">
                    <div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></div>
                    Mengirim...
                </div>
            `;
        });
    }
});

function removeFile(index) {
    const fileInput = document.getElementById('files');
    const dt = new DataTransfer();
    const files = Array.from(fileInput.files);
    
    files.forEach((file, i) => {
        if (i !== index) {
            dt.items.add(file);
        }
    });
    
    fileInput.files = dt.files;
    fileInput.dispatchEvent(new Event('change'));
}
</script>
</body>
</html>

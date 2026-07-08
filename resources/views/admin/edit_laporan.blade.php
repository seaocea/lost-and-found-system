@extends('layouts.admin')

@section('title', 'Edit Laporan')
@section('page_title', 'Edit Laporan #' . $laporan->laporan_id)

@section('content')
<div class="max-w-4xl mx-auto fade-in-up">
    <!-- ====== TOMBOL KEMBALI ====== -->
    <div class="mb-4">
        <a href="{{ url()->previous() }}" class="text-gray-500 hover:text-blue-600 text-sm flex items-center gap-1 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-4">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4">
        {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-4">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="mb-4">
            <h3 class="font-bold text-gray-800 text-lg">Edit Laporan</h3>
            <p class="text-sm text-gray-500">Perbaiki data laporan {{ $laporan->no_laporan ?? '#' . $laporan->laporan_id }}</p>
        </div>

        <form method="POST" action="{{ route('admin.update.laporan', $laporan->laporan_id) }}" enctype="multipart/form-data" id="editForm">
            @csrf

            <input type="hidden" name="old_foto" value="{{ $laporan->foto_barang ?? '' }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Barang <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang', $laporan->nama_barang) }}" 
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                        <select name="kategori_id" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500" required>
                            @foreach($kategori as $kat)
                            <option value="{{ $kat->kategori_id }}" {{ old('kategori_id', $laporan->kategori_id) == $kat->kategori_id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi <span class="text-red-500">*</span></label>
                        <select name="lokasi_id" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500" required>
                            @foreach($lokasi as $lok)
                            <option value="{{ $lok->lokasi_id }}" {{ old('lokasi_id', $laporan->lokasi_id) == $lok->lokasi_id ? 'selected' : '' }}>{{ $lok->nama_lokasi }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kejadian <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_kejadian" value="{{ old('tanggal_kejadian', $laporan->tanggal_kejadian) }}" 
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500" required>
                    </div>
                </div>

                <div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                        <textarea name="deskripsi" rows="5" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500">{{ old('deskripsi', $laporan->deskripsi) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tambah Foto / Video Baru</label>
                        <input type="file" name="foto_barang[]" multiple accept="image/*,video/*" 
                               class="w-full border border-gray-300 rounded-lg p-2 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <div class="mt-2 text-xs text-gray-500 space-y-1">
                            <p>Ukuran maksimal: 10MB per file</p>
                            <p>Durasi video: Maksimal 1 menit (60 detik)</p>
                            <p class="text-blue-600">Upload file baru akan menambah file, tidak menggantikan yang lama.</p>
                        </div>
                        @error('foto_barang.*')
                            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    @php 
                        $files = $laporan->foto_barang ? explode('|', $laporan->foto_barang) : []; 
                        $filesCount = count($files);
                    @endphp
                    @if($filesCount > 0)
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">File Saat Ini ({{ $filesCount }} file)</label>
                        <div class="grid grid-cols-3 gap-2" id="fileGrid">
                            @foreach($files as $index => $file)
                                @php 
                                    $fileExists = Storage::disk('public')->exists($file);
                                    $fileData = addslashes($file);
                                    $fileName = basename($file);
                                @endphp
                                <div class="file-item relative group border border-gray-200 rounded-lg overflow-hidden bg-gray-50" style="aspect-ratio: 4/3;" data-file="{{ $fileData }}" data-filepath="{{ $fileData }}">
                                    @if($fileExists)
                                        @php 
                                            $isVideo = str_contains($file, '.mp4') || str_contains($file, '.mov') || str_contains($file, '.avi') || str_contains($file, '.webm');
                                            $fileUrl = Storage::url($file);
                                        @endphp
                                        @if($isVideo)
                                            <video src="{{ $fileUrl }}" class="w-full h-full object-cover"></video>
                                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                                <div class="w-8 h-8 bg-black/50 rounded-full flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M8 5v14l11-7z"/>
                                                    </svg>
                                                </div>
                                            </div>
                                        @else
                                            <img src="{{ $fileUrl }}" class="w-full h-full object-cover" onerror="this.parentElement.innerHTML='<div class=\'w-full h-full flex items-center justify-center bg-red-50\'><div class=\'text-center\'><svg class=\'w-8 h-8 text-red-400 mx-auto\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z\'/></svg><p class=\'text-xs text-red-500\'>Gambar tidak tersedia</p></div></div>'">
                                        @endif
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-red-50">
                                            <div class="text-center">
                                                <svg class="w-8 h-8 text-red-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                </svg>
                                                <p class="text-xs text-red-500">File tidak ditemukan</p>
                                            </div>
                                        </div>
                                    @endif
                                    <button type="button" onclick="hapusFile(this)" 
                                            class="absolute top-1 right-1 bg-red-600 hover:bg-red-700 text-white rounded-full p-1.5 opacity-0 group-hover:opacity-100 transition-all duration-200 shadow-md z-10">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                    <div class="absolute bottom-0 left-0 right-0 bg-black/50 text-white text-[8px] px-1 py-0.5 truncate">
                                        {{ $fileName }}
                                        @if(!$fileExists)
                                            <span class="text-red-300">(hilang)</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Hover pada file untuk melihat tombol hapus. File yang tidak ditemukan tetap bisa dihapus.</p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="flex gap-3 mt-6 pt-4 border-t">
                <button type="submit" id="submitBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">
                    Update Laporan
                </button>
                <a href="{{ url()->previous() }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-2.5 rounded-lg transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function hapusFile(button) {
        // Ambil elemen parent .file-item
        var item = button.closest('.file-item');
        if (!item) {
            alert('Elemen tidak ditemukan.');
            return;
        }

        // Ambil file path dari data attribute
        var filePath = item.dataset.filepath;
        if (!filePath) {
            alert('File path tidak valid.');
            return;
        }

        // Ambil laporan ID dari URL atau dari atribut data
        var laporanId = '{{ $laporan->laporan_id }}';

        if (!confirm('Yakin ingin menghapus file "' + filePath + '" dari database?')) return;

        item.style.opacity = '0.5';
        item.style.pointerEvents = 'none';

        var formData = new FormData();
        formData.append('file_path', filePath);

        fetch('/admin/hapus-file-laporan/' + laporanId, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(function(response) {
            return response.json();
        })
        .then(function(data) {
            if (data.success) {
                item.remove();
                showToast('File berhasil dihapus', 'success');
                
                // Update old_foto input
                var oldFotoInput = document.querySelector('input[name="old_foto"]');
                if (oldFotoInput) {
                    var currentFiles = oldFotoInput.value.split('|').filter(function(f) {
                        return f !== filePath;
                    });
                    oldFotoInput.value = currentFiles.join('|');
                }
                
                // Update counter
                var remainingFiles = document.querySelectorAll('.file-item').length;
                var label = document.querySelector('.mb-4 label');
                if (label) {
                    label.innerHTML = 'File Saat Ini (' + remainingFiles + ' file)';
                }
                if (remainingFiles === 0) {
                    var grid = document.getElementById('fileGrid');
                    if (grid) {
                        grid.innerHTML = '<div class="col-span-3 text-center text-gray-400 py-4">Tidak ada file</div>';
                    }
                }
            } else {
                alert('Gagal menghapus file: ' + (data.message || 'Terjadi kesalahan'));
                item.style.opacity = '1';
                item.style.pointerEvents = 'auto';
            }
        })
        .catch(function(error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menghapus file. Silakan coba lagi.');
            item.style.opacity = '1';
            item.style.pointerEvents = 'auto';
        });
    }

    function showToast(message, type) {
        var toast = document.createElement('div');
        toast.className = 'fixed bottom-5 right-5 z-50 px-5 py-3 rounded-lg shadow-lg flex items-center gap-2 text-white ' + 
                         (type === 'success' ? 'bg-green-500' : 'bg-red-500');
        toast.innerHTML = `
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                ${type === 'success' 
                    ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>' 
                    : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>'}
            </svg>
            <span>${message}</span>
        `;
        document.body.appendChild(toast);
        setTimeout(function() {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.5s ease';
            setTimeout(function() {
                toast.remove();
            }, 500);
        }, 3000);
    }

    document.getElementById('editForm').addEventListener('submit', function(e) {
        var fileInput = document.querySelector('input[name="foto_barang[]"]');
        var files = fileInput.files;
        var MAX_SIZE = 10 * 1024 * 1024;
        var MAX_DURATION = 60;
        var errors = [];
        var hasVideo = false;
        var processed = 0;
        var totalVideoFiles = 0;

        if (files.length === 0) {
            return true;
        }

        e.preventDefault();

        for (var i = 0; i < files.length; i++) {
            var file = files[i];
            if (file.size > MAX_SIZE) {
                errors.push('File "' + file.name + '" melebihi 10MB (' + (file.size / 1024 / 1024).toFixed(2) + 'MB). Silakan kompres file.');
            }
            if (file.type.startsWith('video/')) {
                totalVideoFiles++;
                hasVideo = true;
            }
        }

        if (errors.length > 0) {
            alert(errors.join('\n'));
            return false;
        }

        if (hasVideo) {
            var videoErrors = [];
            
            for (var i = 0; i < files.length; i++) {
                var file = files[i];
                if (file.type.startsWith('video/')) {
                    var video = document.createElement('video');
                    video.preload = 'metadata';
                    video.name = file.name;
                    
                    video.onloadedmetadata = function() {
                        var duration = video.duration;
                        URL.revokeObjectURL(video.src);
                        processed++;
                        
                        if (duration > MAX_DURATION) {
                            videoErrors.push('Video "' + video.name + '" durasi ' + Math.round(duration) + ' detik (max 60 detik). Silakan potong video.');
                        }
                        
                        if (processed === totalVideoFiles) {
                            if (videoErrors.length > 0) {
                                alert(videoErrors.join('\n'));
                                return false;
                            }
                            document.getElementById('submitBtn').disabled = true;
                            document.getElementById('submitBtn').innerHTML = 'Memproses...';
                            document.getElementById('editForm').submit();
                        }
                    };
                    
                    video.onerror = function() {
                        processed++;
                        if (processed === totalVideoFiles) {
                            if (videoErrors.length > 0) {
                                alert(videoErrors.join('\n'));
                                return false;
                            }
                            document.getElementById('submitBtn').disabled = true;
                            document.getElementById('submitBtn').innerHTML = 'Memproses...';
                            document.getElementById('editForm').submit();
                        }
                    };
                    
                    video.src = URL.createObjectURL(file);
                }
            }
            
            if (totalVideoFiles === 0) {
                document.getElementById('submitBtn').disabled = true;
                document.getElementById('submitBtn').innerHTML = 'Memproses...';
                document.getElementById('editForm').submit();
            }
            
            return false;
        }
        
        document.getElementById('submitBtn').disabled = true;
        document.getElementById('submitBtn').innerHTML = 'Memproses...';
        document.getElementById('editForm').submit();
    });
</script>
@endsection
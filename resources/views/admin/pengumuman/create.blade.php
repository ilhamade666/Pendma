<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengumuman - Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        header {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            color: white;
            padding: 20px 40px;
            margin-bottom: 30px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            font-size: 24px;
            font-weight: 700;
        }

        .back-link {
            display: inline-block;
            color: #1e3a8a;
            text-decoration: none;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .form-section {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #1e3a8a;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input[type="text"],
        input[type="datetime-local"],
        input[type="date"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="datetime-local"]:focus,
        input[type="date"]:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #1e3a8a;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 200px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #1e3a8a;
            color: white;
        }

        .btn-primary:hover {
            background: #1e40af;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #1f2937;
        }

        .btn-secondary:hover {
            background: #d1d5db;
        }

        .error-message {
            color: #dc2626;
            font-size: 12px;
            margin-top: 4px;
        }

        .error-box {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #dc2626;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 8px;
        }

        .checkbox-group input[type="checkbox"] {
            width: auto;
            margin: 0;
        }

        .checkbox-group label {
            margin: 0;
            font-weight: normal;
            color: #333;
        }

        .help-text {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 4px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .form-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('admin.pengumuman.index') }}" class="back-link">← Kembali ke Daftar Pengumuman</a>

        <header>
            <h1>➕ Tambah Pengumuman Baru</h1>
        </header>

        @if ($errors->any())
            <div class="error-box">
                <strong>❌ Ada kesalahan dalam form:</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-section">
            <form action="{{ route('admin.pengumuman.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf

                <div class="form-group">
                    <label for="judul">Judul Pengumuman <span style="color: red;">*</span></label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required>
                    @error('judul')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="isi">Isi Pengumuman <span style="color: red;">*</span></label>
                    <textarea id="isi" name="isi" required>{{ old('isi') }}</textarea>
                    @error('isi')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                    <div class="help-text">Tuliskan pengumuman lengkap di sini</div>
                </div>

                <div class="form-group">
                    <label for="gambar">Gambar Pengumuman (Opsional - Bisa Lebih dari Satu)</label>
                    <input type="file" id="gambar" name="gambar[]" accept="image/*" multiple onchange="previewImages(event)">
                    <div id="imagePreviewContainer" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; margin-top: 15px;"></div>
                    @error('gambar.*')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                    <div class="help-text">Format: JPG, PNG, GIF (Maks 5MB per gambar) - Pilih multiple gambar dengan Ctrl+Click atau Cmd+Click</div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="kategori">Kategori <span style="color: red;">*</span></label>
                        <select id="kategori" name="kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="berita" {{ old('kategori') === 'berita' ? 'selected' : '' }}>Berita</option>
                            <option value="pengumuman" {{ old('kategori') === 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                            <option value="info" {{ old('kategori') === 'info' ? 'selected' : '' }}>Informasi</option>
                        </select>
                        @error('kategori')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="tanggal_mulai">Tanggal & Waktu Mulai <span style="color: red;">*</span></label>
                        <input type="datetime-local" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', now()->format('Y-m-d\TH:i')) }}" required>
                        @error('tanggal_mulai')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="tanggal_selesai">Tanggal & Waktu Selesai (Opsional)</label>
                    <input type="datetime-local" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}">
                    @error('tanggal_selesai')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                    <div class="help-text">Kosongkan jika pengumuman tidak ada batas waktu</div>
                </div>

                <div class="form-group">
                    <div class="checkbox-group">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label for="is_active">Aktifkan pengumuman ini sekarang</label>
                    </div>
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">💾 Simpan Pengumuman</button>
                    <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>

        <script src="https://cdn.ckeditor.com/ckeditor5/40.1.0/classic/ckeditor.js"></script>
        <script>
            function previewImages(event) {
                const files = event.target.files;
                const container = document.getElementById('imagePreviewContainer');
                container.innerHTML = '';
                
                if (files.length > 0) {
                    Array.from(files).forEach((file, index) => {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const div = document.createElement('div');
                            div.style.cssText = 'position: relative; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);';
                            div.innerHTML = `
                                <img src="${e.target.result}" alt="Preview ${index + 1}" style="width: 100%; height: 150px; object-fit: cover; display: block;">
                            `;
                            container.appendChild(div);
                        };
                        reader.readAsDataURL(file);
                    });
                }
            }

            let isiEditor;
            let editorReady = false;

            // Initialize CKEditor when DOM is ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initCKEditor);
            } else {
                initCKEditor();
            }

            function initCKEditor() {
                ClassicEditor
                    .create(document.querySelector('#isi'), {
                        language: 'id',
                        toolbar: ['heading', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo']
                    })
                    .then(editor => {
                        isiEditor = editor;
                        editorReady = true;
                        console.log('CKEditor initialized');
                    })
                    .catch(error => {
                        console.error('CKEditor initialization failed:', error);
                    });
            }

            // Handle form submission
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.querySelector('form');
                if (form) {
                    form.addEventListener('submit', function(e) {
                        console.log('Form submitting...');
                        console.log('Editor ready:', editorReady);
                        
                        // Sync CKEditor content to textarea
                        if (isiEditor && editorReady) {
                            const content = isiEditor.getData();
                            console.log('CKEditor content:', content);
                            document.querySelector('#isi').value = content;
                            
                            // Validate required fields
                            const judul = document.querySelector('#judul').value.trim();
                            const kategori = document.querySelector('#kategori').value.trim();
                            const tanggal_mulai = document.querySelector('#tanggal_mulai').value.trim();
                            
                            if (!judul) {
                                e.preventDefault();
                                alert('Judul Pengumuman harus diisi');
                                return false;
                            }
                            if (!content) {
                                e.preventDefault();
                                alert('Isi Pengumuman harus diisi');
                                return false;
                            }
                            if (!kategori) {
                                e.preventDefault();
                                alert('Kategori harus dipilih');
                                return false;
                            }
                            if (!tanggal_mulai) {
                                e.preventDefault();
                                alert('Tanggal & Waktu Mulai harus diisi');
                                return false;
                            }
                            
                            console.log('All validations passed, submitting...');
                        } else {
                            e.preventDefault();
                            alert('Editor masih loading, tunggu sebentar...');
                            return false;
                        }
                    });
                }
            });
        </script>
    </div>
</body>
</html>

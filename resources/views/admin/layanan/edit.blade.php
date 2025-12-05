<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Layanan - Admin</title>
    <script src="https://cdn.ckeditor.com/ckeditor5/40.1.0/classic/ckeditor.js"></script>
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
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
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
            padding: 25px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1e3a8a;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            font-family: inherit;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="number"]:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #1e3a8a;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 8px;
        }

        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            margin: 0;
            font-weight: 500;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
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
            color: #333;
        }

        .btn-secondary:hover {
            background: #d1d5db;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px 15px;
            }

            header {
                padding: 15px 20px;
            }

            header h1 {
                font-size: 18px;
            }

            .form-actions {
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
        <a href="{{ route('admin.layanan.index') }}" class="back-link">← Kembali ke Daftar Layanan</a>

        <header>
            <h1>✏️ Edit Layanan</h1>
        </header>

        <div class="form-section">
            <form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama">Nama Layanan *</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $layanan->nama) }}" required>
                    @error('nama')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi *</label>
                    <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="persyaratan">Persyaratan</label>
                    <textarea id="persyaratan" name="persyaratan">{{ old('persyaratan', $layanan->persyaratan) }}</textarea>
                    @error('persyaratan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <script>
                    ClassicEditor
                        .create( document.querySelector( '#persyaratan' ), {
                            language: 'id',
                            toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo' ]
                        } )
                        .catch( error => {
                            console.error( error );
                        } );
                </script>

                <div class="form-group">
                    <label for="cara_mengurus">Cara Mengurus</label>
                    <textarea id="cara_mengurus" name="cara_mengurus">{{ old('cara_mengurus', $layanan->cara_mengurus) }}</textarea>
                    @error('cara_mengurus')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <script>
                    ClassicEditor
                        .create( document.querySelector( '#cara_mengurus' ), {
                            language: 'id',
                            toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo' ]
                        } )
                        .catch( error => {
                            console.error( error );
                        } );
                </script>

                <div class="form-group">
                    <label for="biaya">Biaya</label>
                    <textarea id="biaya" name="biaya">{{ old('biaya', $layanan->biaya) }}</textarea>
                    @error('biaya')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="waktu_penyelesaian">Waktu Penyelesaian</label>
                    <input type="text" id="waktu_penyelesaian" name="waktu_penyelesaian" value="{{ old('waktu_penyelesaian', $layanan->waktu_penyelesaian) }}" placeholder="Contoh: 1-3 hari kerja">
                    @error('waktu_penyelesaian')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kontak">Kontak</label>
                    <input type="text" id="kontak" name="kontak" value="{{ old('kontak', $layanan->kontak) }}" placeholder="Nomor telepon atau email">
                    @error('kontak')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $layanan->is_active) ? 'checked' : '' }}>
                        Aktifkan Layanan
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">✓ Update</button>
                    <a href="{{ route('admin.layanan.index') }}" class="btn btn-secondary">✕ Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

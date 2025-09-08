<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Upload Google Drive</title>
    <style>
        body {
            background: #f7f9fb;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #222;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(26,115,232,0.08), 0 1.5px 4px rgba(0,0,0,0.04);
            padding: 32px 28px 24px 28px;
        }
        h1 {
            color: #1a73e8;
            margin-bottom: 18px;
            font-size: 2rem;
            text-align: center;
        }
        .folder-info, .upload-form, .file-list {
            margin-bottom: 24px;
        }
        .folder-selector {
            background: #f1f5ff;
            border-radius: 10px;
            padding: 18px 16px 10px 16px;
            margin-bottom: 20px;
            border: 1px solid #e3e8f0;
        }
        .folder-input-group {
            margin-bottom: 14px;
        }
        .folder-input-group label {
            font-weight: 500;
            display: block;
            margin-bottom: 4px;
        }
        .folder-input-group input[type="text"],
        .folder-input-group select {
            width: 100%;
            padding: 7px 10px;
            border: 1px solid #dadce0;
            border-radius: 6px;
            font-size: 1rem;
            margin-bottom: 3px;
        }
        .folder-help {
            font-size: 0.92em;
            color: #888;
            margin-left: 2px;
        }
        .success {
            background: #e6f4ea;
            color: #137333;
            border-left: 4px solid #34a853;
            padding: 10px 16px;
            border-radius: 6px;
            margin-bottom: 12px;
        }
        .error {
            background: #fce8e6;
            color: #d93025;
            border-left: 4px solid #ea4335;
            padding: 10px 16px;
            border-radius: 6px;
            margin-bottom: 12px;
        }
        .stats {
            display: flex;
            gap: 18px;
            margin-top: 8px;
        }
        .stat-item {
            background: #f1f5ff;
            border-radius: 8px;
            padding: 8px 16px;
            text-align: center;
        }
        .stat-number {
            font-size: 1.3em;
            font-weight: bold;
            color: #1a73e8;
        }
        .stat-label {
            font-size: 0.95em;
            color: #555;
        }
        .upload-form {
            border: 2px dashed #dadce0;
            border-radius: 10px;
            padding: 24px 18px 18px 18px;
            background: #fafbff;
            transition: border-color 0.2s, background 0.2s;
        }
        .upload-form:focus-within {
            border-color: #1a73e8;
            background: #f1f5ff;
        }
        .file-input input[type="file"] {
            display: block;
            margin-bottom: 10px;
        }
        .file-size-limit {
            font-size: 0.95em;
            color: #e37400;
            margin-bottom: 8px;
        }
        .supported-formats {
            background: #f7f9fb;
            border-radius: 8px;
            padding: 10px 12px;
            margin-top: 8px;
            font-size: 0.98em;
        }
        .supported-formats h4 {
            margin: 0 0 6px 0;
            font-size: 1em;
            color: #1a73e8;
        }
        .format-category {
            margin-bottom: 3px;
        }
        .upload-btn {
            background: linear-gradient(90deg, #1a73e8 60%, #4285f4 100%);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 10px 22px;
            font-size: 1.1em;
            font-weight: 500;
            cursor: pointer;
            margin-top: 12px;
            box-shadow: 0 2px 8px rgba(26,115,232,0.08);
            transition: background 0.2s, box-shadow 0.2s;
        }
        .upload-btn:hover {
            background: linear-gradient(90deg, #1765c1 60%, #3367d6 100%);
            box-shadow: 0 4px 16px rgba(26,115,232,0.13);
        }
        .file-list {
            margin-top: 24px;
        }
        .file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f7f9fb;
            border-radius: 7px;
            padding: 10px 14px;
            margin-bottom: 8px;
            border-left: 4px solid #1a73e8;
        }
        .file-info {
            flex: 1;
        }
        .file-name {
            font-weight: 500;
            color: #1a73e8;
        }
        .file-details {
            font-size: 0.97em;
            color: #444;
        }
        .file-status {
            font-size: 1.1em;
            font-weight: bold;
            margin-left: 12px;
        }
        .status-success {
            color: #137333;
        }
        .status-error {
            color: #d93025;
        }
        @media (max-width: 700px) {
            .container {
                max-width: 98vw;
                padding: 10px 2vw;
            }
        }
    </style>
</head>

<body>
     <div class="container">
        <h1>📁 Upload Files to Google Drive</h1>

        <div class="folder-info">
            <h3>🎯 Chọn Folder đích</h3>
            <p>📂 Chọn folder có sẵn hoặc nhập đường link folder Google Drive tùy ý</p>
        </div>

        <div class="folder-selector">
            <h4>📂 Chọn Folder:</h4>

            <div class="folder-input-group">
                <label for="folder_preset">📋 Folder có sẵn:</label>
                <select id="folder_preset" name="folder_preset">
                    @foreach($presetFolders as $folderId => $folderName)
                        <option value="{{ $folderId }}" {{ $folderId == $defaultFolderId ? 'selected' : '' }}>
                            {{ $folderName }}
                        </option>
                    @endforeach
                </select>
                <div class="folder-help">Chọn từ danh sách folder có sẵn</div>
            </div>

            <div class="folder-input-group">
                <label for="folder_custom">🔗 Hoặc nhập đường link folder tùy ý:</label>
                <input type="text"
                       id="folder_custom"
                       name="folder_custom"
                       placeholder="https://drive.google.com/drive/folders/1bP-Xrt-pwefOkdekx20kKYmKG8RGh_7Z?usp=sharing"
                       value="{{ $defaultFolderId }}">
                <div class="folder-help">Dán đường link Google Drive hoặc chỉ nhập Folder ID</div>
            </div>

            <div class="folder-input-group">
                <label for="folder_id">🎯 Folder ID cuối cùng:</label>
                <input type="text"
                       id="folder_id"
                       name="folder_id"
                       readonly
                       value="{{ $defaultFolderId }}"
                       style="background-color: #f8f9fa; font-weight: bold; color: #1a73e8;">
                <div class="folder-help">Folder ID sẽ được sử dụng để upload file</div>
            </div>
        </div>

        @if(session('success'))
            <div class="success">
                ✅ {{ session('success') }}
                @if(session('selected_folder_id'))
                    <br><small>📁 Folder ID: {{ session('selected_folder_id') }}</small>
                @endif
            </div>

            @if(session('total_success') || session('total_error'))
                <div class="stats">
                    @if(session('total_success'))
                        <div class="stat-item">
                            <div class="stat-number">{{ session('total_success') }}</div>
                            <div class="stat-label">Thành công</div>
                        </div>
                    @endif
                    @if(session('total_error'))
                        <div class="stat-item">
                            <div class="stat-number">{{ session('total_error') }}</div>
                            <div class="stat-label">Lỗi</div>
                        </div>
                    @endif
                </div>
            @endif
        @endif

        @if(session('error'))
            <div class="error">
                ❌ {{ session('error') }}
            </div>
        @endif

        <div class="upload-form">
            <form action="{{ url('upload-image') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="final_folder_id" name="folder_id" value="{{ $defaultFolderId }}">

                <div class="file-input">
                    <input type="file"
                           name="files[]"
                           multiple
                           required
                           accept=".jpg,.jpeg,.png,.gif,.bmp,.webp,.svg,.pdf,.doc,.docx,.txt,.xls,.xlsx,.ppt,.pptx,.mp4,.avi,.mov,.wmv,.flv,.webm,.mkv,.3gp,.zip,.rar,.7z,.gz,.tar,.mp3,.wav,.ogg">

                    <div class="file-size-limit">
                        ⚠️ Giới hạn: Tối đa 50MB mỗi file
                    </div>
                    <div class="supported-formats">
                        <h4>🎯 Các định dạng được hỗ trợ:</h4>
                        <div class="format-category">
                            <strong>📸 Hình ảnh:</strong> JPG, PNG, GIF, BMP, WebP, SVG
                        </div>
                        <div class="format-category">
                            <strong>📄 Tài liệu:</strong> PDF, DOC, DOCX, TXT, XLS, XLSX, PPT, PPTX
                        </div>
                        <div class="format-category">
                            <strong>🎥 Video:</strong> MP4, AVI, MOV, WMV, FLV, WebM, MKV, 3GP
                        </div>
                        <div class="format-category">
                            <strong>📦 Nén:</strong> ZIP, RAR, 7Z, GZ, TAR
                        </div>
                        <div class="format-category">
                            <strong>🎵 Âm thanh:</strong> MP3, WAV, OGG
                        </div>
                    </div>
                </div>
                <button type="submit" class="upload-btn">🚀 Upload Files vào Folder</button>
            </form>
        </div>

        @if(session('uploaded_files'))
            <div class="file-list">
                <h3>📋 Chi tiết các file đã upload:</h3>
                @foreach(session('uploaded_files') as $file)
                    <div class="file-item">
                        <div class="file-info">
                            <div class="file-name">📁 {{ $file['name'] }}</div>
                            <div class="file-details">
                                📏 {{ $file['size'] ?? 'N/A' }} •
                                🏷️ {{ strtoupper($file['type'] ?? 'N/A') }} •
                                💬 {{ $file['message'] }}
                                @if($file['status'] == 'success' && isset($file['web_link']))
                                    • <a href="{{ $file['web_link'] }}" target="_blank" style="color: #1a73e8;">🔗 Xem trên Drive</a>
                                @endif
                            </div>
                        </div>
                        <span class="file-status {{ $file['status'] == 'success' ? 'status-success' : 'status-error' }}">
                            {{ $file['status'] == 'success' ? '✅ Thành công' : '❌ Lỗi' }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script>
        // Xử lý chọn folder
        document.getElementById('folder_preset').addEventListener('change', function() {
            const selectedFolderId = this.value;
            document.getElementById('folder_custom').value = selectedFolderId;
            document.getElementById('folder_id').value = selectedFolderId;
            document.getElementById('final_folder_id').value = selectedFolderId;
        });

        document.getElementById('folder_custom').addEventListener('input', function() {
            const input = this.value;
            let folderId = input;

            // Trích xuất folder ID từ URL nếu là đường link
            if (input.includes('drive.google.com')) {
                const match = input.match(/\/folders\/([a-zA-Z0-9_-]+)/);
                if (match) {
                    folderId = match[1];
                }
            }

            // Cập nhật folder ID cuối cùng
            document.getElementById('folder_id').value = folderId;
            document.getElementById('final_folder_id').value = folderId;

            // Cập nhật dropdown preset nếu khớp
            const presetSelect = document.getElementById('folder_preset');
            for (let i = 0; i < presetSelect.options.length; i++) {
                if (presetSelect.options[i].value === folderId) {
                    presetSelect.selectedIndex = i;
                    break;
                }
            }
        });

        // Hiển thị thông tin file khi chọn
        document.querySelector('input[type="file"]').addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            if (files.length > 0) {
                const totalSize = files.reduce((sum, file) => sum + file.size, 0);
                const formatSize = (bytes) => {
                    if (bytes >= 1073741824) return (bytes / 1073741824).toFixed(2) + ' GB';
                    if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
                    if (bytes >= 1024) return (bytes / 1024).toFixed(2) + ' KB';
                    return bytes + ' bytes';
                };

                console.log(`Đã chọn ${files.length} file(s), tổng dung lượng: ${formatSize(totalSize)}`);
            }
        });

        // Drag and drop functionality
        const uploadForm = document.querySelector('.upload-form');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadForm.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadForm.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadForm.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            uploadForm.style.borderColor = '#1a73e8';
            uploadForm.style.background = '#f1f5ff';
        }

        function unhighlight(e) {
            uploadForm.style.borderColor = '#dadce0';
            uploadForm.style.background = '#fafbff';
        }

        uploadForm.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            document.querySelector('input[type="file"]').files = files;
        }
    </script>
</body>

</html>

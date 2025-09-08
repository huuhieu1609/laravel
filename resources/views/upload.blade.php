<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Upload Google Drive</title>
</head>

<body>
    <h2>Upload file lên Google Drive</h2>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
        @if (session('link'))
            <p>Xem ảnh: <a href="{{ session('link') }}" target="_blank">{{ session('link') }}</a></p>
            <img src="{{ session('link') }}" style="max-width:300px; border: 1px solid #ccc;">
        @endif
    @endif

    <form action="{{ route('upload.file') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file" required>
        <button type="submit">Upload</button>
    </form>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

</body>

</html>

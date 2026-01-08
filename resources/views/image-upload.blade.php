<!DOCTYPE html>
<html>
<head>
    <title>Chunked Image Upload</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="card shadow p-4" style="width: 450px;">
        <h4 class="text-center mb-3">Image Upload</h4>

        <input type="file" id="fileInput" class="form-control mb-3" />

        <div class="progress mb-3">
            <div class="progress-bar" id="progressBar" style="width:0%"></div>
        </div>

        <button onclick="startUpload()" class="btn btn-primary w-100">
            Upload Image
        </button>

        <div id="status" class="text-center mt-3 text-muted"></div>
    </div>
</div>

<script>
const chunkSize = 1024 * 1024; // 1MB
let file, uuid, totalChunks;

function startUpload() {
    file = document.getElementById('fileInput').files[0];
    if (!file) return alert('Select an image');

    uuid = crypto.randomUUID();
    totalChunks = Math.ceil(file.size / chunkSize);

    calculateChecksum(file).then(checksum => {
        uploadChunk(0, checksum);
    });
}

function uploadChunk(index, checksum) {
    let start = index * chunkSize;
    let end = Math.min(start + chunkSize, file.size);
    let chunk = file.slice(start, end);

    let formData = new FormData();
    formData.append('chunk', chunk);
    formData.append('chunk_index', index);
    formData.append('total_chunks', totalChunks);
    formData.append('filename', file.name);
    formData.append('uuid', uuid);
    formData.append('checksum', checksum);

    fetch('/upload/chunk', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    }).then(() => {
        document.getElementById('progressBar').style.width =
            Math.round(((index + 1) / totalChunks) * 100) + '%';

        if (index + 1 < totalChunks) {
            uploadChunk(index + 1, checksum);
        } else {
            completeUpload();
        }
    });
}

function completeUpload() {
    fetch('/upload/complete', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ uuid })
    })
    .then(() => {
        document.getElementById('status').innerText = 'Upload completed successfully!';
    });
}

// checksum
async function calculateChecksum(file) {
    const buffer = await file.arrayBuffer();
    const hash = await crypto.subtle.digest('SHA-256', buffer);
    return Array.from(new Uint8Array(hash))
        .map(b => b.toString(16).padStart(2, '0'))
        .join('');
}
</script>

</body>
</html>

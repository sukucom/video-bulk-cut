<?php

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$url = $_POST['url'] ?? '';
$start = $_POST['start'] ?? '';
$end = $_POST['end'] ?? '';
$id = $_POST['id'] ?? '';

if (empty($url) || empty($start) || empty($end) || empty($id)) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit;
}

// Security: Sanitize ID to prevent path traversal
$id = preg_replace('/[^a-zA-Z0-9_\-]/', '', $id);

$input = "temp/input_$id.mp4";
$output = "output/video_$id.mp4";

// Ensure directories exist
if (!is_dir('temp')) mkdir('temp', 0777, true);
if (!is_dir('output')) mkdir('output', 0777, true);

// Skip if already processed
if (file_exists($output)) {
    echo json_encode(['success' => true, 'message' => 'Already processed', 'skipped' => true]);
    exit;
}

// Download video using curl
$curlCmd = "curl -L -s '" . escapeshellarg($url) . "' -o " . escapeshellarg($input);
exec($curlCmd);

if (!file_exists($input) || filesize($input) == 0) {
    echo json_encode(['success' => false, 'message' => 'Download failed']);
    exit;
}

// Calculate duration for trim
// The user wants to "cut and merge", which typically means removing the segment between start and end.
// Logic: Keep [0:start] + Keep [end:EOF]
// Using filter_complex to concat the parts.

$cmd = "ffmpeg -y -i " . escapeshellarg($input) . " -filter_complex " .
       escapeshellarg("[0:v]trim=0:$start,setpts=PTS-STARTPTS[v1];[0:v]trim=start=$end,setpts=PTS-STARTPTS[v2];[0:a]atrim=0:$start,asetpts=PTS-STARTPTS[a1];[0:a]atrim=start=$end,asetpts=PTS-STARTPTS[a2];[v1][a1][v2][a2]concat=n=2:v=1:a=1") .
       " " . escapeshellarg($output) . " 2>&1";

exec($cmd, $ffmpegOutput, $returnCode);

// Cleanup temp file
if (file_exists($input)) {
    unlink($input);
}

if ($returnCode === 0 && file_exists($output)) {
    echo json_encode(['success' => true, 'message' => 'Processed successfully']);
} else {
    $errorMsg = implode("\n", array_slice($ffmpegOutput, -5)); // Last few lines of error
    echo json_encode(['success' => false, 'message' => 'FFmpeg Error: ' . $errorMsg]);
}

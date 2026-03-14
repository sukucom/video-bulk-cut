<?php

$videos = array_map('str_getcsv', file('videos_1.csv'));
array_shift($videos);

$total = count($videos);
$current = 1;

foreach ($videos as $video) {

    $id = $video[6];
    $url = $video[4];

    echo "\nProcessing $current / $total\n";
    echo "Video ID: $id\n";
    echo "URL: $url\n";

    $input = "temp/input_$id.mp4";
    $output = "output/video_$id.mp4";

    // Skip if already processed
    if (file_exists($output)) {
        echo "Already processed. Skipping...\n";
        $current++;
        continue;
    }

    // Download video
    echo "Downloading...\n";
    exec("curl -L '$url' -o $input");

    if (!file_exists($input) || filesize($input) == 0) {
        echo "Download failed for video $id\n";
        $current++;
        continue;
    }

    // Remove 2.4s → 3.0s
    echo "Processing cut (2.4s → 3.0s)...\n";
    $end = 3.592248;
    $duration = 0.6;

    $start = $end - $duration;


    // $cmd = "ffmpeg -y -i $input -filter_complex \"[0:v]trim=0:2.4,setpts=PTS-STARTPTS[v1];[0:v]trim=3.0,setpts=PTS-STARTPTS[v2];[0:a]atrim=0:2.4,asetpts=PTS-STARTPTS[a1];[0:a]atrim=3.0,asetpts=PTS-STARTPTS[a2];[v1][a1][v2][a2]concat=n=2:v=1:a=1\" $output";
    $cmd = "ffmpeg -y -i $input -filter_complex \"[0:v]trim=0:$start,setpts=PTS-STARTPTS[v1];[0:v]trim=$end,setpts=PTS-STARTPTS[v2];[0:a]atrim=0:$start,asetpts=PTS-STARTPTS[a1];[0:a]atrim=$end,asetpts=PTS-STARTPTS[a2];[v1][a1][v2][a2]concat=n=2:v=1:a=1\" $output";

    exec($cmd);

    // Cleanup temp file
    unlink($input);

    echo "Finished video $id\n";

    $current++;
}

echo "\nAll videos processed.\n";
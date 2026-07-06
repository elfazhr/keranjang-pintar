<?php
$logFile = 'C:\\Users\\HP\\.gemini\\antigravity-ide\\brain\\28615dcc-ba93-4591-b277-9be4f55f0f46\\.system_generated\\logs\\transcript.jsonl';
$lines = file($logFile);

$part1 = "";
$part2 = "";
$part3 = "";

foreach ($lines as $line) {
    // Only parse MODEL responses
    if (strpos($line, '"source":"MODEL"') !== false) {
        $data = json_decode($line, true);
        if (isset($data['content'])) {
            // Sometimes view_file output is summarized in the content block as text
            if (strpos($data['content'], '<html lang="id">') !== false) {
                // Not usually here unless agent echoed it
            }
        }
    }
}

// Another way: Just grep for '<html lang="id">' and 'id="uploadArea"' directly in the text
$output = shell_exec('findstr /c:"<html lang=\\"id\\">" ' . escapeshellarg($logFile));
file_put_contents('d:\\Belajar\\Groceries\\grep_output.txt', $output);

// Let's just use regular expressions on the raw text
$content = file_get_contents($logFile);
preg_match_all('/"output":"([^"]*<html lang=\\\\"id\\\\">.*?)"/is', $content, $matches);
if (isset($matches[1][0])) {
    file_put_contents('d:\\Belajar\\Groceries\\part1.txt', stripcslashes($matches[1][0]));
    echo "Found part 1\n";
}

preg_match_all('/"output":"([^"]*id=\\\\"uploadArea\\\\".*?)"/is', $content, $matches2);
if (isset($matches2[1][0])) {
    file_put_contents('d:\\Belajar\\Groceries\\part2.txt', stripcslashes($matches2[1][0]));
    echo "Found part 2\n";
}

preg_match_all('/"output":"([^"]*function handleImageFile.*?)"/is', $content, $matches3);
if (isset($matches3[1][0])) {
    file_put_contents('d:\\Belajar\\Groceries\\part3.txt', stripcslashes($matches3[1][0]));
    echo "Found part 3\n";
}

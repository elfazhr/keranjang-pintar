<?php
$logFile = 'C:\\Users\\HP\\.gemini\\antigravity-ide\\brain\\28615dcc-ba93-4591-b277-9be4f55f0f46\\.system_generated\\logs\\transcript.jsonl';
$lines = file($logFile);
$netflixContent = "";
$gojekContent = "";

foreach ($lines as $line) {
    if (strpos($line, 'restyle_netflix.php') !== false && strpos($line, 'write_to_file') !== false) {
        $data = json_decode($line, true);
        if (isset($data['tool_calls'])) {
            foreach ($data['tool_calls'] as $call) {
                if ($call['name'] === 'write_to_file' && strpos($call['args']['TargetFile'], 'restyle_netflix.php') !== false) {
                    $netflixContent = $call['args']['CodeContent'];
                }
            }
        }
    }
    if (strpos($line, 'restyle_gojek.php') !== false && strpos($line, 'write_to_file') !== false) {
        $data = json_decode($line, true);
        if (isset($data['tool_calls'])) {
            foreach ($data['tool_calls'] as $call) {
                if ($call['name'] === 'write_to_file' && strpos($call['args']['TargetFile'], 'restyle_gojek.php') !== false) {
                    $gojekContent = $call['args']['CodeContent'];
                }
            }
        }
    }
}

if (!empty($netflixContent)) file_put_contents('d:\\Belajar\\Groceries\\restyle_netflix.php', $netflixContent);
if (!empty($gojekContent)) file_put_contents('d:\\Belajar\\Groceries\\restyle_gojek.php', $gojekContent);
echo "Extracted both scripts\n";

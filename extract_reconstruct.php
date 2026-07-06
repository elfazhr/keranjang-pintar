<?php
$logFile = 'C:\\Users\\HP\\.gemini\\antigravity-ide\\brain\\28615dcc-ba93-4591-b277-9be4f55f0f46\\.system_generated\\logs\\transcript.jsonl';
$lines = file($logFile);
$foundContent = "";
foreach ($lines as $line) {
    if (strpos($line, 'reconstruct.php') !== false && strpos($line, 'write_to_file') !== false) {
        $data = json_decode($line, true);
        if (isset($data['tool_calls'])) {
            foreach ($data['tool_calls'] as $call) {
                if ($call['name'] === 'write_to_file' && strpos($call['args']['TargetFile'], 'reconstruct.php') !== false) {
                    $foundContent = $call['args']['CodeContent'];
                    break 2;
                }
            }
        }
    }
}
if (!empty($foundContent)) {
    file_put_contents('d:\\Belajar\\Groceries\\reconstruct.php', $foundContent);
    echo "Found reconstruct.php\n";
}

<?php
$logFile = 'C:\\Users\\HP\\.gemini\\antigravity-ide\\brain\\28615dcc-ba93-4591-b277-9be4f55f0f46\\.system_generated\\logs\\transcript.jsonl';
$lines = file($logFile);
$foundContent = "";
foreach ($lines as $line) {
    if (strpos($line, 'restyle_pastel.php') !== false && strpos($line, 'write_to_file') !== false && strpos($line, 'UI/UX Pro Max Pastel') !== false) {
        $data = json_decode($line, true);
        if (isset($data['tool_calls'])) {
            foreach ($data['tool_calls'] as $call) {
                if ($call['name'] === 'write_to_file' && strpos($call['args']['TargetFile'], 'restyle_pastel.php') !== false) {
                    $foundContent = $call['args']['CodeContent'];
                    break 2;
                }
            }
        }
    }
}
if (!empty($foundContent)) {
    file_put_contents('d:\\Belajar\\Groceries\\extracted_pastel.txt', $foundContent);
    echo "Found pastel backup\n";
}

<?php
// 1. Get the Gojek HTML (which has the header, modals, and JS we want)
$gojekHtml = file_get_contents('d:\\Belajar\\Groceries\\extracted_backup.txt');

// Extract Gojek Header
preg_match('/<header.*?<\/header>/is', $gojekHtml, $headerMatch);
$gojekHeader = $headerMatch[0];

// Extract Gojek Modals (settingsModal, helpModal, and toastContainer)
preg_match('/<!-- ==========================================\s*SETTINGS MODAL.*?<!-- ==========================================\s*JAVASCRIPT LOGIC/is', $gojekHtml, $modalsMatch);
$gojekModals = str_replace('<!-- ==========================================' . "\n" . '         JAVASCRIPT LOGIC', '', $modalsMatch[0]);

// Extract Gojek JS
preg_match('/<script>.*<\/script>\s*<\/body>/is', $gojekHtml, $jsMatch);
$gojekJs = $jsMatch[0];


// 2. Get the Bento Grid HTML (the base we want)
$bentoCode = file_get_contents('d:\\Belajar\\Groceries\\extracted_pastel.txt');
// The bento code is a PHP script that contains the HTML in a Heredoc/Nowdoc.
// We need to parse out the HTML from the script.
preg_match('/\$newHtml = <<<\'HTML\'(.*)HTML;/is', $bentoCode, $bentoMatch);
$bentoHtml = trim($bentoMatch[1]);


// 3. Prepare Tailwind configuration (no preflight so we don't break Bento CSS)
$tailwindConfig = <<<'HTML'
    <!-- Tailwind CSS (with preflight disabled to protect Bento Grid CSS) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            corePlugins: { preflight: false }
        }
    </script>
HTML;
$bentoHtml = str_replace('<!-- Google Fonts: Outfit -->', $tailwindConfig . "\n    <!-- Google Fonts: Outfit -->", $bentoHtml);


// 4. Swap the Bento <nav> with the Gojek <header>
$bentoHtml = preg_replace('/<nav class="glass-nav.*?<\/nav>/is', $gojekHeader, $bentoHtml);


// 5. Replace Bento Modals and JS with Gojek Modals and JS
// Bento modals start at: <!-- MODALS -->
$bentoHtml = preg_replace('/<!-- MODALS -->.*<\/html>/is', $gojekModals . "\n" . $gojekJs . "\n</html>", $bentoHtml);


// 6. Inject the Mobile Nav CSS and Image Click Fix
$fixesCss = <<<'CSS'
    <style>
        /* Fix Upload Area Clickability */
        #uploadArea, #imageArea, .upload-area, #placeholderView, .btn-modern {
            position: relative;
            z-index: 20;
            pointer-events: auto !important;
        }

        /* SAFE MOBILE BOTTOM NAV for Gojek Header */
        @media (max-width: 768px) {
            body { padding-bottom: 90px !important; }
            
            header.glass-nav {
                position: fixed !important;
                top: auto !important;
                bottom: 0 !important;
                left: 0 !important;
                right: 0 !important;
                z-index: 100 !important;
                border-radius: 30px 30px 0 0 !important;
                padding: 12px 16px !important;
                border-bottom: none !important;
                border-top: 1px solid rgba(255, 255, 255, 0.9) !important;
                box-shadow: 0 -10px 40px rgba(197, 173, 237, 0.3) !important;
            }
            
            /* Hide logo on mobile to make room for buttons */
            header.glass-nav > div > a.flex.items-center.gap-3.group {
                display: none !important;
            }
            
            header.glass-nav > div, header.glass-nav .flex.items-center.gap-2.sm\:gap-3 {
                width: 100% !important;
                justify-content: space-evenly !important;
                gap: 8px !important;
            }
            
            header.glass-nav .btn-modern, header.glass-nav a[href="/analytics"] {
                flex: 1 !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: center !important;
                align-items: center !important;
                padding: 8px !important;
                border-radius: 16px !important;
                font-size: 0.65rem !important;
                text-align: center !important;
                gap: 4px !important;
                min-width: 0 !important; /* Allow flex shrinking */
            }
            
            header.glass-nav .btn-modern i, header.glass-nav a[href="/analytics"] i {
                font-size: 1.2rem !important;
            }
            
            /* Force span to show under icon */
            header.glass-nav .btn-modern span, header.glass-nav a[href="/analytics"] span {
                display: block !important;
                margin-left: 0 !important;
                font-weight: 700 !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                width: 100% !important;
            }
        }
    </style>
CSS;
$bentoHtml = str_replace('</head>', $fixesCss . "\n</head>", $bentoHtml);


// 7. Make sure Gojek modals and header have necessary Tailwind CSS reset manually if needed,
// because we disabled preflight. We will add a small reset for buttons.
$resetCss = <<<'CSS'
    <style>
        /* Essential resets for Tailwind components without preflight */
        header button, header a, .modal-glass button {
            border: none;
            outline: none;
            text-decoration: none;
            background-color: transparent;
        }
        .modal-glass input {
            box-sizing: border-box;
        }
        .hidden { display: none !important; }
        .block { display: block !important; }
        @media (min-width: 768px) {
            .md\:inline { display: inline !important; }
        }
    </style>
CSS;
$bentoHtml = str_replace('</head>', $resetCss . "\n</head>", $bentoHtml);


// 8. Fix IDs so the JS works with the Bento Grid HTML
// Gojek JS looks for: imageArea, fileInput, cameraInput, receiptPreview, scanOverlay, btnRemoveImage, btnScan, itemsTableBody, emptyStateRow, totalSpentText, totalItemsText, btnSendToSpreadsheet, targetSheetUrlText
// In Bento Grid:
// <div class="upload-area" id="uploadArea"... -> change to id="imageArea"
$bentoHtml = str_replace('id="uploadArea"', 'id="imageArea"', $bentoHtml);
// The Bento HTML has <input id="fileInput">, <img id="previewImage"> (needs to be receiptPreview)
$bentoHtml = str_replace('id="previewImage"', 'id="receiptPreview"', $bentoHtml);
// <div id="scanAnim"> (needs to be scanOverlay)
$bentoHtml = str_replace('id="scanAnim"', 'id="scanOverlay"', $bentoHtml);
// <button class="upload-btn" onclick="document.getElementById('fileInput').click()"> (we need to make sure triggerFileInput() is called)
$bentoHtml = str_replace('document.getElementById(\'fileInput\').click()', 'triggerFileInput()', $bentoHtml);
$bentoHtml = str_replace('document.getElementById(\'cameraInput\').click()', 'triggerCameraInput()', $bentoHtml);
// <button class="action-btn" disabled>Scan Struk</button> (needs id="btnScan" and onclick="processReceipt()")
$bentoHtml = preg_replace('/<button class="action-btn" disabled>Scan Struk<\/button>/', '<button id="btnScan" class="action-btn" onclick="processReceipt()" disabled>Scan Struk</button>', $bentoHtml);
// <tbody id="tableBody"> (needs to be itemsTableBody)
$bentoHtml = str_replace('id="tableBody"', 'id="itemsTableBody"', $bentoHtml);
// <button class="action-btn" onclick="addNewRow()">Tambah Manual</button> (is fine)
// <button class="action-btn outline" style="flex:1;">Simpan</button> (needs to be btnSendToSpreadsheet and sendToSpreadsheet())
$bentoHtml = preg_replace('/<button class="action-btn outline" style="flex:1;">Simpan<\/button>/', '<button id="btnSendToSpreadsheet" class="action-btn outline" onclick="sendToSpreadsheet()" style="flex:1;" disabled>Kirim ke Spreadsheet</button>', $bentoHtml);

// Add the targetSheetUrlText to Bento somewhere so it doesn't break JS
// Find the Simpan button container and add the info box above it
$sheetInfoBoxHtml = <<<'HTML'
                    <div id="sheetsInfoBox" style="background: rgba(255,255,255,0.6); padding: 12px; border-radius: 12px; display: flex; align-items: center; gap: 12px; margin-bottom: 12px; border: 1px solid rgba(0,0,0,0.05);">
                        <i class="fa-brands fa-google-drive" style="font-size: 1.5rem; color: #3b82f6;"></i>
                        <div>
                            <p style="margin:0; font-weight: 700; font-size: 0.8rem; color: #4a4a4a;">Google Sheets Target</p>
                            <p id="targetSheetUrlText" style="margin:0; font-size: 0.7rem; color: #888; word-break: break-all;">Belum diatur</p>
                        </div>
                    </div>
HTML;
$bentoHtml = preg_replace('/(<div class="flex gap-3 mt-auto">)/', $sheetInfoBoxHtml . "\n$1", $bentoHtml);

// Fix the "Hapus" button id
$bentoHtml = str_replace('id="deleteImgBtn"', 'id="btnRemoveImage"', $bentoHtml);

// 9. Write to file
file_put_contents('d:\\Belajar\\Groceries\\resources\\views\\dashboard.blade.php', $bentoHtml);
echo "MERGE SUCCESSFUL!\n";

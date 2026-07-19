<?php

return [
    // Kosongkan agar Browsershot mendeteksi otomatis (biasanya cukup di server Linux
    // dengan Chromium bawaan Puppeteer). Isi jika perlu menunjuk ke instalasi Chrome
    // tertentu, misalnya saat development di macOS.
    'chrome_path' => env('BROWSERSHOT_CHROME_PATH'),
    'node_binary' => env('BROWSERSHOT_NODE_BINARY'),
];

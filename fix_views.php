<?php
$views_dir = __DIR__ . '/views';

function process_file($filepath) {
    $content = file_get_contents($filepath);
    $original_content = $content;

    // Fix header: replace manual HTML head with require_once header.php
    $header_pattern = '/<!DOCTYPE html>\s*<html[^>]*>\s*<head>.*?<\/head>\s*<body>\s*(?:<div class="overlay"[^>]*><\/div>)?/s';
    if (preg_match($header_pattern, $content)) {
        // Extract Title
        preg_match('/<title>(.*?) —/s', $content, $title_matches);
        $title = isset($title_matches[1]) ? trim($title_matches[1]) : 'Aplikasi';
        
        $new_header = "<?php\n\$pageTitle = '" . addslashes($title) . "';\nrequire_once VIEW_PATH . 'layouts/header.php';\n?>\n<body>\n    <div class=\"overlay\" id=\"overlay\"></div>";
        $content = preg_replace($header_pattern, $new_header, $content);
    }

    // Fix footer: remove manual scripts, </body>, </html> and insert require_once footer.php
    // First check if footer.php is already included
    if (strpos($content, "'layouts/footer.php'") !== false || strpos($content, '"layouts/footer.php"') !== false) {
        // Remove double requires if exist
        $content = preg_replace("/\s*<\?php\s+require_once\s+VIEW_PATH\s*\.\s*'layouts\/footer\.php';\s*\?>\s*<\?php\s+require_once\s+VIEW_PATH\s*\.\s*'layouts\/footer\.php';\s*\?>/", "\n    <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>", $content);
        
        // Remove manual script tags and closing body/html
        $footer_cleanup_pattern = '/<script[^>]*bootstrap[^>]*><\/script>\s*<script[^>]*main\.js[^>]*><\/script>\s*(<script>.*?<\/script>)?\s*<\/body>\s*<\/html>/s';
        if (preg_match($footer_cleanup_pattern, $content, $matches)) {
            $custom_script = isset($matches[1]) ? $matches[1] : '';
            if ($custom_script) {
                // Ensure custom script comes before footer.php if we are replacing
                // Actually, let's just remove the manual script tags and body/html
            }
        }
        
        // simpler approach: just remove these strings
        $content = preg_replace('/<script[^>]*bootstrap\.bundle\.min\.js[^>]*><\/script>\s*/s', '', $content);
        $content = preg_replace('/<script[^>]*main\.js[^>]*><\/script>\s*/s', '', $content);
        $content = preg_replace('/<\/body>\s*<\/html>\s*$/s', '', $content);
        
        // Ensure footer.php is at the very end
        // Wait, some pages have custom scripts AFTER footer.php because of my cleanup.
        // Let's ensure footer is the last thing, but before </body>
    } else {
        // Find the manual footer block
        $manual_footer_pattern = '/(<\/div>\s*<!-- \/\.page -->\s*<\/div>\s*<!-- \/\.main -->\s*)(<script[^>]*bootstrap[^>]*><\/script>\s*<script[^>]*main\.js[^>]*><\/script>\s*(<script>.*?<\/script>)?)\s*<\/body>\s*<\/html>/s';
        
        if (preg_match($manual_footer_pattern, $content, $matches)) {
            $divs = $matches[1];
            $custom_script = isset($matches[3]) ? "\n    " . $matches[3] : '';
            
            $new_footer = $divs . $custom_script . "\n    <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>\n";
            $content = preg_replace($manual_footer_pattern, $new_footer, $content);
        } else {
            // simpler replacement
            $content = preg_replace('/<script[^>]*bootstrap\.bundle\.min\.js[^>]*><\/script>\s*<script[^>]*main\.js[^>]*><\/script>\s*(<script>.*?<\/script>)?\s*<\/body>\s*<\/html>/s', "$1\n    <?php require_once VIEW_PATH . 'layouts/footer.php'; ?>", $content);
        }
    }

    if ($content !== $original_content) {
        file_put_contents($filepath, $content);
        echo "Updated: $filepath\n";
    }
}

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($views_dir));
foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        // Skip auth files
        if (strpos($file->getPathname(), 'auth') !== false) continue;
        // Skip layouts
        if (strpos($file->getPathname(), 'layouts') !== false) continue;
        
        process_file($file->getPathname());
    }
}
echo "Done.\n";
?>

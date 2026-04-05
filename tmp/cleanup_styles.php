<?php
$viewsDir = 'd:/PROJECT/DoAnCongNghePhanMem/QuanLyKhachSan/src/Views';

function cleanFiles($dir) {
    if (!is_dir($dir)) return;
    
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        
        $path = $dir . '/' . $file;
        if (is_dir($path)) {
            cleanFiles($path);
        } elseif (pathinfo($path, PATHINFO_EXTENSION) === 'php') {
            $content = file_get_contents($path);
            
            // Patterns to replace
            $replaces = [
                '#94a3b8' => 'var(--text-muted)',
                '#cbd5e1' => 'var(--text-muted)',
                'background: #0f172a;' => '',
                'background: #1e293b;' => '',
                'color: #fff;' => '',
                'color: #ffffff;' => '',
                'border: 1px solid var(--border-light);' => '',
                'border-color: var(--glass-border);' => '',
                'border-radius: 4px;' => '',
                'border-radius: 0.75rem;' => '',
                'padding: 0.75rem;' => 'padding: 0.75rem;' // Keep this
            ];
            
            // Specifically target common input style strings
            $inputPattern = '/background:\s*#0f172a;\s*border:\s*1px\s*solid\s*var\(--border-light\);\s*border-radius:\s*4px;\s*color:\s*#fff;/';
            $content = preg_replace($inputPattern, '', $content);
            
            $inputPattern2 = '/background:\s*#0f172a;\s*border-radius:\s*0.75rem;\s*color:\s*#fff;\s*border-color:\s*var\(--glass-border\);/';
            $content = preg_replace($inputPattern2, '', $content);
            
            // General replacements
            // We must be careful with color: #fff; as it might be needed for buttons
            // But usually buttons use .btn-premium
            // Let's only replace color: #fff; when it's alongside background: #0f172a or similar
            
            // For simplicity, let's just use specific strings found in grep
            $content = str_replace('background: #0f172a; border: 1px solid var(--border-light); border-radius: 4px; color: #fff;', '', $content);
            $content = str_replace('background: #1e293b;', '', $content);
            $content = str_replace('color: #fff;', 'color: var(--text-primary);', $content);
            $content = str_replace('color: #94a3b8;', 'color: var(--text-muted);', $content);
            
            // Fix double semicolons or trailing spaces
            $content = str_replace('style="width: 100%; padding: 0.75rem;  "', 'style="width: 100%; padding: 0.75rem;"', $content);
            
            file_put_contents($path, $content);
        }
    }
}

cleanFiles($viewsDir);
echo "Cleanup completed.";

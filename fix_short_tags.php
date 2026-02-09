<?php
$dir = 'c:/Users/HARIS_YASEEN/Desktop/hms/public/laboratory/smartlab';
$it = new RecursiveDirectoryIterator($dir);
foreach (new RecursiveIteratorIterator($it) as $file) {
    if ($file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        // Replace <? but NOT <?php
        // Use a lookahead to ensure we don't double replace
        $newContent = preg_replace('/<\?(?!php|=)/', '<?php ', $content);
        if ($newContent !== $content) {
            file_put_contents($file->getPathname(), $newContent);
            echo "Fixed: " . $file->getPathname() . "\n";
        }
    }
}
?>

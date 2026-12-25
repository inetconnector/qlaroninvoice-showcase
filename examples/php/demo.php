<?php
declare(strict_types=1);
/**
 * VrelonInvoice — PHP 8.x FFI Integration Example (Zero Composer Dependencies).
 */
$libPath = getenv('RENDERLABELS_SDK_LIB') ?: './vreloninvoice_ffi.so';
if (!is_file($libPath)) {
    echo "VrelonInvoice PHP FFI Demo — Set RENDERLABELS_SDK_LIB to vreloninvoice_ffi.dll/.so\n";
    exit(0);
}
$ffi = FFI::cdef("const char* vreloninvoice_version(void);", $libPath);
echo "VrelonInvoice Engine Version: " . FFI::string($ffi->vreloninvoice_version()) . "\n";

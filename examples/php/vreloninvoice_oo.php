<?php
// VrelonInvoice PHP 8 FFI OO Wrapper with Properties & Native Events
class VrelonInvoiceSdk {
    public FFI $ffi;
    public $h;
    public int $events = 0;
    public function __construct(string $dllPath) {
        $this->ffi = FFI::cdef("
            const char* vreloninvoice_version(void);
            uint64_t vreloninvoice_builder_new(void);
            int vreloninvoice_builder_close(uint64_t);
            int vreloninvoice_builder_set_property(uint64_t, const char*, const char*);
            int vreloninvoice_builder_set_event_callback(uint64_t, int (*cb)(uint64_t, uint32_t, const char*, void*), void*);
            int vreloninvoice_builder_add_line(uint64_t, const char*, double, double, double);
        ", $dllPath);
        $this->h = $this->ffi->vreloninvoice_builder_new();
        $this->ffi->vreloninvoice_builder_set_event_callback($this->h, function($h, $ev, $ptr, $ud) { $this->events++; return 0; }, null);
    }
    public function version(): string { $v = $this->ffi->vreloninvoice_version(); return is_string($v) ? $v : FFI::string($v); }
    public function setProperty(string $k, string $v): void {
        $this->ffi->vreloninvoice_builder_set_property($this->h, $k, $v);
    }
    public function runDemo(): void {
        $this->setProperty('invoice_number', 'INV-2026-100');
        $this->ffi->vreloninvoice_builder_add_line($this->h, "License", 2.0, 499.0, 19.0);
    }
    public function close(): void {
        if ($this->h) { $this->ffi->vreloninvoice_builder_close($this->h); $this->h = null; }
    }
}
if (PHP_SAPI === 'cli' && realpath($argv[0] ?? '') === __FILE__) {
    $dll = $argv[1] ?? 'C:\\Users\\frede\\Projekte\\VrelonInvoice\\target\\release\\vreloninvoice_ffi.dll';
    $sdk = new VrelonInvoiceSdk($dll);
    $sdk->runDemo();
    assert($sdk->events >= 1, 'Expected native events');
    echo "VrelonInvoice PHP OO FFI PASS (version=" . $sdk->version() . ", events=" . $sdk->events . ")\n";
    $sdk->close();
}

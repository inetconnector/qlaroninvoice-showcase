#include <iostream>
#include <fstream>
#include "vreloninvoice.h"

int main() {
    auto preset = vreloninvoice_preset_json("xrechnung_b2g");
    auto pdf = vreloninvoice_generate_zugferd_pdf(preset.data, preset.len, "de");
    std::ofstream("zugferd_invoice.pdf", std::ios::binary).write(reinterpret_cast<const char*>(pdf.data), static_cast<std::streamsize>(pdf.len));
    std::cout << "VrelonInvoice C++ wrote zugferd_invoice.pdf (" << pdf.len << " bytes)\n";
    vreloninvoice_free_buffer(pdf);
    vreloninvoice_free_buffer(preset);
    return 0;
}

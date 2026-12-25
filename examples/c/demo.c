#include <stdio.h>
#include "vreloninvoice.h"

int main(void) {
    printf("VrelonInvoice Engine v%s\n", vreloninvoice_version());
    printf("IBAN DE89370400440532013000 valid=%d | Leitweg-ID 991-12345-67 valid=%d\n",
           vreloninvoice_validate_iban("DE89370400440532013000"),
           vreloninvoice_validate_leitweg_id("991-12345-67"));

    VrelonInvoiceBuffer preset = vreloninvoice_preset_json("xrechnung_b2g");
    if (preset.data && preset.len > 0) {
        VrelonInvoiceBuffer val = vreloninvoice_validate_json(preset.data, preset.len);
        printf("EN 16931 / XRechnung 3.0 Validation: %.*s\n", (int)val.len, (const char*)val.data);
        VrelonInvoiceBuffer pdf = vreloninvoice_generate_zugferd_pdf(preset.data, preset.len, "de");
        printf("Generated ZUGFeRD 2.x PDF/A-3b: %zu bytes\n", pdf.len);
        VrelonInvoiceBuffer datev = vreloninvoice_export_datev_csv(preset.data, preset.len);
        printf("DATEV CSV bytes: %zu\n", datev.len);
        vreloninvoice_free_buffer(datev);
        vreloninvoice_free_buffer(pdf);
        vreloninvoice_free_buffer(val);
        vreloninvoice_free_buffer(preset);
    }
    return 0;
}

<p align="right">
  <a href="./README.md">🇺🇸 English</a> · <strong>🇩🇪 Deutsch</strong>
</p>

# VrelonInvoice (`v1.0.0`) — Offizielles Public Showcase

[![RenderLabels Suite](https://img.shields.io/badge/RenderLabels-SDK%20Suite-0f766e)](https://renderlabels.com/products/)
[![Version](https://img.shields.io/badge/Version-v1.0.0-0f4c81)](https://renderlabels.com/de/vreloninvoice/)
[![Rust](https://img.shields.io/badge/Core-Pure%20Rust-ea580c)](https://renderlabels.com/de/vreloninvoice/)
[![SBOM](https://img.shields.io/badge/BSI%20TR--03183--2-CycloneDX%201.6-047857)](https://renderlabels.com/sbom/vreloninvoice-1.0.0.cdx.json)
[![License](https://img.shields.io/badge/Demo%20Code-MIT-64748b)](./LICENSE)

> **Zero-Dependency Rust EN 16931, XRechnung 3.0 & ZUGFeRD 2.x / Factur-X Hybrid-PDF/A-3b SDK**
>
> 🌐 **Produktseite (DE):** https://renderlabels.com/de/vreloninvoice/ · 📖 **Handbuch:** https://renderlabels.com/vreloninvoice/manual.html · 🧪 **Live WASM Playground:** https://renderlabels.com/vreloninvoice/#playground

![VrelonInvoice Preview](./samples/previews/preview.svg)

## Überblick & Kernfunktionen

- Generate, parse, validate, convert, and visually render XRechnung 3.0, ZUGFeRD 2.x, and Factur-X
- UN/CEFACT CII D16B and OASIS UBL 2.1 XML generation & cross-conversion
- Hybrid ZUGFeRD PDF/A-3b generation with embedded XML and EPC QR payment code
- Visual HTML invoice viewer and DATEV CSV export

- **Unterstützte Plattformen:** `win-x64, linux-x64, linux-x86, linux-arm64, linux-armhf, wasm32`
- **Sprach-Bindings:** `C, C++, C#/.NET, Go, Python, Node.js/WASM, PHP, Java, Rust`
- **Offline-Lizenzierung:** RFC 8032 Ed25519 (`VRELONINVOICE1.0-1....`) — kein Phone-Home, keine Telemetrie, 100 % Air-Gap-fähig.

## Branchen- & Einsatzszenarien

| Branche / Anwendungsfall | Typischer Produktions-Workflow |
|---|---|
| **Deutsche B2B-E-Rechnungspflicht** | XRechnung 3.0 (CII / UBL 2.1) 100 % offline erzeugen & prüfen |
| **Hybride E-Rechnungen** | ZUGFeRD 2.x / Factur-X PDF/A-3b mit eingebettetem XML (veraPDF-geprüft) |
| **ERP- & Buchhaltungs-SaaS** | Zero-Dependency Rechnungsprüfung direkt in .NET, Python, Go, Java oder PHP |
| **Öffentliche Auftraggeber (B2G)** | Leitweg-ID & KoSIT XRechnung 3.0 Schematron-Konformitätsprüfungen |

## 60-Sekunden-Schnellstart

```bash
# 1. Showcase-Repository klonen
git clone https://github.com/renderlabels/vreloninvoice-showcase.git
cd vreloninvoice-showcase

# 2. Offizielles Multi-Architektur-SDK von renderlabels.com laden
#    https://renderlabels.com/vreloninvoice/vreloninvoice-sdk-1.0.0.zip

# 3. Python-Schnellstart ausführen
python examples/python/quickstart.py

# 4. Branchen-Szenario ausführen
python examples/scenarios/enterprise_scenario.py
```

## Integrationsarchitektur

```mermaid
flowchart LR
  In["Synthetischer Input<br/>samples/inputs/en16931_invoice.json"] --> App["Host-App<br/>Python / C# / Go / Rust / WASM"]
  App --> ABI["Stabile C-ABI / WASM-ABI<br/>VrelonInvoice v1.0.0"]
  ABI --> Out["Deterministischer Output<br/>SVG / PDF / JSON / Validierung"]
```

Siehe [docs/ARCHITECTURE.de.md](./docs/ARCHITECTURE.de.md) für Details.

## Verifizierte Benchmarks (`PRODUCT_REGISTRY.json`)

| Workload | Schnittstelle | p50 | p95 | Durchsatz |
|---|---|---:|---:|---:|
| Validate EN 16931 / XRechnung Invoice | `Python ctypes -> vreloninvoice_ffi.dll` | 56.5 µs | 59.9 µs | **17,488.2 ops/s** |
| Generate CII D16B XML | `Python ctypes -> vreloninvoice_ffi.dll` | 50.5 µs | 52.0 µs | **19,725.4 ops/s** |
| Generate ZUGFeRD PDF/A-3b + EPC QR | `Python ctypes -> vreloninvoice_ffi.dll` | 1182.2 µs | 1220.1 µs | **844.6 ops/s** |

## Standards, Konformität & Transparente Grenzen

| Standard / Spezifikation | Status |
|---|---|
| `EN 16931` | Implemented / Profile Verified |
| `XRechnung 3.0 (KoSIT)` | Implemented / Profile Verified |
| `ZUGFeRD 2.x / Factur-X` | Implemented / Profile Verified |
| `UN/CEFACT CII D16B` | Implemented / Profile Verified |
| `OASIS UBL 2.1` | Implemented / Profile Verified |
| `ISO 19005-3 (PDF/A-3b)` | Implemented / Profile Verified |
| `EPC QR` | Implemented / Profile Verified |

**Transparente Leistungsgrenzen:**
- Technical schema and rule validation engine only; does not replace statutory tax or legal accounting advice (BLK-LEGAL-TAX).
- No macOS .dylib binary shipped.

## Lizenzierung, 14-Tage-Testkey & Offizielle Links

- **Showcase-Code in diesem Repo:** MIT-Lizenz ([LICENSE](./LICENSE))
- **Kommerzielle SDK-Binärdateien & 14-Tage-Testkey:** https://renderlabels.com/pricing.html
- **CycloneDX 1.6 SBOM:** https://renderlabels.com/sbom/vreloninvoice-1.0.0.cdx.json
- **Umbrella Suite Hub (alle 12 SDKs):** https://github.com/renderlabels/renderlabels-suite-showcase

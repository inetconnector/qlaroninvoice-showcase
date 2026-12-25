<p align="right">
  <strong>🇺🇸 English</strong> · <a href="./README.de.md">🇩🇪 Deutsch</a>
</p>

# VrelonInvoice (`v1.0.0`) — Official Public Showcase

[![RenderLabels Suite](https://img.shields.io/badge/RenderLabels-SDK%20Suite-0f766e)](https://renderlabels.com/products/)
[![Version](https://img.shields.io/badge/Version-v1.0.0-0f4c81)](https://renderlabels.com/vreloninvoice/)
[![Rust](https://img.shields.io/badge/Core-Pure%20Rust-ea580c)](https://renderlabels.com/vreloninvoice/)
[![SBOM](https://img.shields.io/badge/BSI%20TR--03183--2-CycloneDX%201.6-047857)](https://renderlabels.com/sbom/vreloninvoice-1.0.0.cdx.json)
[![License](https://img.shields.io/badge/Demo%20Code-MIT-64748b)](./LICENSE)

> **Zero-Dependency Rust EN 16931, XRechnung 3.0 & ZUGFeRD 2.x / Factur-X Hybrid PDF/A-3b SDK**
>
> 🌐 **Product Page:** https://renderlabels.com/vreloninvoice/ · 📖 **Manual:** https://renderlabels.com/vreloninvoice/manual.html · 🧪 **Live WASM Playground:** https://renderlabels.com/vreloninvoice/#playground

![VrelonInvoice Preview](./samples/previews/preview.svg)

## Overview & Core Capabilities

- Generate, parse, validate, convert, and visually render XRechnung 3.0, ZUGFeRD 2.x, and Factur-X
- UN/CEFACT CII D16B and OASIS UBL 2.1 XML generation & cross-conversion
- Hybrid ZUGFeRD PDF/A-3b generation with embedded XML and EPC QR payment code
- Visual HTML invoice viewer and DATEV CSV export

- **Supported Platforms:** `win-x64, linux-x64, linux-x86, linux-arm64, linux-armhf, wasm32`
- **Language Bindings:** `C, C++, C#/.NET, Go, Python, Node.js/WASM, PHP, Java, Rust`
- **Offline Licensing:** RFC 8032 Ed25519 (`VRELONINVOICE1.0-1....`) — zero phone-home, zero telemetry, 100% air-gap ready.

## Industry Use Cases & Enterprise Scenarios

| Industry / Use Case | Typical Production Workflow |
|---|---|
| **German B2B Mandate** | Generate & validate XRechnung 3.0 (CII / UBL 2.1) 100 % offline |
| **Hybrid E-Invoicing** | ZUGFeRD 2.x / Factur-X PDF/A-3b with embedded XML verified via veraPDF |
| **ERP & Accounting SaaS** | Embed zero-dependency invoice validation directly in .NET, Python, Go, Java or PHP |
| **B2G Public Procurement** | Leitweg-ID & KoSIT XRechnung 3.0 Schematron compliance checks |

## 60-Second Quickstart

```bash
# 1. Clone this showcase repository
git clone https://github.com/renderlabels/vreloninvoice-showcase.git
cd vreloninvoice-showcase

# 2. Download the official multi-architecture SDK archive from renderlabels.com
#    https://renderlabels.com/vreloninvoice/vreloninvoice-sdk-1.0.0.zip

# 3. Run the Python quickstart
python examples/python/quickstart.py

# 4. Run the enterprise scenario demo
python examples/scenarios/enterprise_scenario.py
```

## Integration Architecture

```mermaid
flowchart LR
  In["Synthetic Input<br/>samples/inputs/en16931_invoice.json"] --> App["Host Application<br/>Python / C# / Go / Rust / WASM"]
  App --> ABI["Stable C-ABI / WASM-ABI<br/>VrelonInvoice v1.0.0"]
  ABI --> Out["Deterministic Output<br/>SVG / PDF / JSON / Validation"]
```

See [docs/ARCHITECTURE.md](./docs/ARCHITECTURE.md) for integration details.

## Verified Benchmarks (`PRODUCT_REGISTRY.json`)

| Workload | Interface | p50 | p95 | Throughput |
|---|---|---:|---:|---:|
| Validate EN 16931 / XRechnung Invoice | `Python ctypes -> vreloninvoice_ffi.dll` | 56.5 µs | 59.9 µs | **17,488.2 ops/s** |
| Generate CII D16B XML | `Python ctypes -> vreloninvoice_ffi.dll` | 50.5 µs | 52.0 µs | **19,725.4 ops/s** |
| Generate ZUGFeRD PDF/A-3b + EPC QR | `Python ctypes -> vreloninvoice_ffi.dll` | 1182.2 µs | 1220.1 µs | **844.6 ops/s** |

## Standards, Conformance & Scope Boundaries

| Standard / Specification | Status |
|---|---|
| `EN 16931` | Implemented / Profile Verified |
| `XRechnung 3.0 (KoSIT)` | Implemented / Profile Verified |
| `ZUGFeRD 2.x / Factur-X` | Implemented / Profile Verified |
| `UN/CEFACT CII D16B` | Implemented / Profile Verified |
| `OASIS UBL 2.1` | Implemented / Profile Verified |
| `ISO 19005-3 (PDF/A-3b)` | Implemented / Profile Verified |
| `EPC QR` | Implemented / Profile Verified |

**Transparent Scope Boundaries:**
- Technical schema and rule validation engine only; does not replace statutory tax or legal accounting advice (BLK-LEGAL-TAX).
- No macOS .dylib binary shipped.

## Licensing, 14-Day Trial Key & Official Links

- **Showcase Demo Code in this Repo:** MIT License ([LICENSE](./LICENSE))
- **Commercial SDK Binaries & 14-Day Trial Key:** https://renderlabels.com/pricing.html
- **CycloneDX 1.6 SBOM:** https://renderlabels.com/sbom/vreloninvoice-1.0.0.cdx.json
- **Umbrella Suite Hub (All 12 SDKs):** https://github.com/renderlabels/renderlabels-suite-showcase

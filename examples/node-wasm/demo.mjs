import { readFile } from "node:fs/promises";
import { resolve, dirname } from "node:path";
import { fileURLToPath } from "node:url";

// VrelonInvoice v1.0.0 — Offline Node.js / Browser WebAssembly Demo
// Live browser playground: https://renderlabels.com/vreloninvoice/#playground
const __dirname = dirname(fileURLToPath(import.meta.url));
const samplePath = resolve(__dirname, "../../samples/inputs/en16931_invoice.json");
const payload = await readFile(samplePath, "utf-8");

console.log(`VrelonInvoice v1.0.0 WASM Demo | Loaded ${payload.length} bytes`);
console.log("Place vreloninvoice_wasm.wasm from https://renderlabels.com/vreloninvoice/vreloninvoice-sdk-1.0.0.zip to invoke WebAssembly.instantiate() offline.");

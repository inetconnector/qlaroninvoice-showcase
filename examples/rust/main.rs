//! VrelonInvoice v1.0.0 — Rust Integration Demo
//! Official SDK & Full-Source Licensing: https://renderlabels.com/vreloninvoice/

use std::fs;

fn main() {
    let path = "samples/inputs/en16931_invoice.json";
    match fs::read_to_string(path) {
        Ok(content) => println!("VrelonInvoice v1.0.0 Rust Demo | Loaded {} bytes from {path}", content.len()),
        Err(_) => println!("Run from repository root to read {path}"),
    }
}

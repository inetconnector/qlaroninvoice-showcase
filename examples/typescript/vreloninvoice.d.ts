/** VrelonInvoice TypeScript / WASM API Definitions */
export type VrelonInvoiceEventName = "line_adding" | "line_added" | "property_changed" | "before_export" | "after_export";

export interface InvoiceBuilder {
  readonly version: string;
  on(event: VrelonInvoiceEventName, handler: (payload: Record<string, unknown>) => boolean | void): void;
  setProperty(key: string, value: string): void;
  addLine(description: string, qty: number, unitPrice: number, vatPct?: number): void;
  exportJson(): string;
  close(): void;
}

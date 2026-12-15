using System;
using System.IO;
using System.Runtime.InteropServices;

// CleanInvoice v1.0.0 — .NET 8 P/Invoke Integration Example
// Download native library from: https://renderlabels.com/cleaninvoice/cleaninvoice-sdk-1.0.0.zip
class Program
{
    [DllImport("cleaninvoice_ffi", CallingConvention = CallingConvention.Cdecl)]
    private static extern IntPtr cleaninvoice_validate_xml([MarshalAs(UnmanagedType.LPUTF8Str)] string input);

    static void Main()
    {
        string samplePath = Path.Combine("samples", "inputs", "en16931_invoice.json");
        Console.WriteLine("CleanInvoice v1.0.0 (.NET 8 Demo)");
        Console.WriteLine($"Synthetic fixture: {samplePath} (exists={File.Exists(samplePath)})");
        Console.WriteLine("Docs: https://renderlabels.com/cleaninvoice/manual.html");
    }
}

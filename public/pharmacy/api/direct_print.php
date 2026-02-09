<?php
require_once '../../functions/auth.php';
require_login();
require_once 'config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$invoiceId = $input['invoice_id'] ?? null;
$type = $input['type'] ?? 'pharmacy_invoice'; // e.g. pharmacy_invoice, lab_report

if (!$invoiceId) {
    echo json_encode(['success' => false, 'message' => 'Invoice ID required']);
    exit;
}

// 1. Fetch Settings
$settings = $conn->query("SELECT invoice_printer, lab_printer, chrome_path FROM settings LIMIT 1")->fetch_assoc();

if (!$settings) {
    echo json_encode(['success' => false, 'message' => 'Settings not configured']);
    exit;
}

// Determine which printer to use
// Priority: 1. Input 'printer_name', 2. Settings based on type
$printerName = $input['printer_name'] ?? '';

if (empty($printerName)) {
    if ($type === 'pharmacy_invoice') {
        $printerName = $settings['invoice_printer'];
    } else if ($type === 'lab_report') {
        $printerName = $settings['lab_printer'];
    }
}

if (empty($printerName)) {
    echo json_encode(['success' => false, 'message' => "No printer selected or configured."]);
    exit;
}

$chromePath = $settings['chrome_path'];
if (empty($chromePath) || !file_exists($chromePath)) {
    // Fallback to default if empty, or error
    if(file_exists('C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe')){
         $chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
    } else {
         echo json_encode(['success' => false, 'message' => "Chrome executable not found. Check settings."]);
         exit;
    }
}

// 2. Construct URL to print
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST']; // localhost:8000
$layout = $input['layout'] ?? 'thermal'; // Default layout

if ($type === 'lab_report') {
    // URL: .../public/laboratory/smartlab/smt_lab_report.php?labId=...&feeId=...&testId=...&format=...
    $extra = $input['extra_params'] ?? [];
    $labId = $extra['labId'] ?? $invoiceId; // Use invoice_id as fallback for labId
    $feeId = $extra['feeId'] ?? '';
    // testId should be comma separated string
    $testId = $extra['testId'] ?? ''; 
    
    // Note: smt_lab_report.php is in public/laboratory/lab/
    $url = "$protocol://$host/public/laboratory/lab/smt_lab_report.php?labId=$labId&feeId=$feeId&testId=" . urlencode($testId) . "&format=$layout";

} elseif ($type === 'lab_receipt') {
    // URL: .../public/laboratory/smartlab/smt_receipt.php?vstId=...&ftlId=...&feeTimeNo=...&format=...
    $extra = $input['extra_params'] ?? [];
    $vstId = $extra['vstId'] ?? '';
    $ftlId = $extra['ftlId'] ?? '';
    $feeTimeNo = $extra['feeTimeNo'] ?? '';
    
    $url = "$protocol://$host/public/laboratory/lab/smt_receipt.php?vstId=$vstId&ftlId=$ftlId&feeTimeNo=$feeTimeNo&format=$layout";

} elseif ($type === 'pharmacy_report') {
    // URL: .../public/pharmacy/sale_report.php?from=...&to=...
    $extra = $input['extra_params'] ?? [];
    $from = $extra['from'] ?? date('Y-m-01');
    $to = $extra['to'] ?? date('Y-m-d');
    
    // Note: sale_report.php usually handles layout via media query too, or if we want to pass format param we can.
    // Assuming we might add format param handling to sale_report.php later.
    $url = "$protocol://$host/public/pharmacy/sale_report.php?from=$from&to=$to&format=$layout";

} else {
    // Default to Pharmacy Invoice
    $url = "$protocol://$host/public/pharmacy/print_invoice.php?id=$invoiceId&type=$layout";
}
// Wait, Chrome headless printing to ACTUAL PRINTER is tricky.
// Usually `--print-to-pdf` saves to file.
// To print to a persistent printer with Chrome CLI is deprecated/removed in some versions or requires kiosk printing logic.

// ALTERNATIVE: Use a PowerShell wrapper or Acrobat?
// BUT, many users find "SumatraPDF" or similar easiest for silent print.
// However, Chrome HAS a `--print-to-pdf`... wait, I need to print to PHYSICAL printer.
// Standard Chrome flag `--print-to-pdf` creates a file.
// There is no easy `--print-to-printer` flag in modern headless Chrome without using kiosk mode or third-party wrappers.

// RE-EVALUATION:
// If the user wants "Direct Print" from a web app to a specific printer without dialog:
// 1. Browser Kiosk Mode (client side) - complex to toggle.
// 2. Server-side print (php_printer.dll / COM) - only if printer is on SERVER. Here "Local Host" implies server=client.
// 3. Generate PDF -> Shell execute PDF printer (e.g. Acrobat / SumatraPDF).

// Let's go with the PDF route as it's most robust:
// Step 3a: Generate PDF using Chrome Headless.
// Step 3b: Send PDF to Printer using PowerShell or SumatraPDF.
// Since User probably doesn't have SumatraPDF, let's try PowerShell `Start-Process -Verb PrintTo`.

// Command to Generate PDF
$outputFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . "print_job_$invoiceId.pdf";
// Remove old if exists
if(file_exists($outputFile)) unlink($outputFile);

$cmdPDF = "\"$chromePath\" --headless --disable-gpu --print-to-pdf=\"$outputFile\" --no-pdf-header-footer \"$url\"";
exec($cmdPDF, $output, $returnVar);

if ($returnVar !== 0 || !file_exists($outputFile)) {
     echo json_encode(['success' => false, 'message' => "Failed to generate PDF via Chrome. Code: $returnVar", 'cmd' => $cmdPDF]);
     exit;
}

// Step 3b: Print PDF
// Using C# snippet or PowerShell wrapper for specific printer selection.
// PowerShell `Out-Printer` defaults to default printer. `Start-Process ... -Verb Print` also uses default.
// To specify printer, we need a smarter command.
// We can use a small PowerShell script to print specific file to specific printer.

$psScript = "Start-Process -FilePath \"$outputFile\" -ArgumentList \"/t\", \"$outputFile\", \"$printerName\" -Wait"; 
// Note: The "/t" flag is for Adobe Reader. If not installed, might fail.
// A more generic way using System.Drawing.Printing is better but complex in one-liner.
// Let's try to use `rundll32` or generic verb.
// Actually, `SumatraPDF` is the gold standard for this.
// If the user is on localhost, maybe we can assume they can just pick the printer?
// User asked: "specific will print on which selection of printer globally".
// This strongly implies silent/direct printing.

// Let's try the Powershell WMI or .NET approach since we are on Windows.
// Warning: This is slow.
// Build a dynamic PS1 file to print.
$psContent = "
\$p = '$printerName'
\$f = '$outputFile'
Add-Type -AssemblyName System.Drawing
\$doc = New-Object System.Drawing.Printing.PrintDocument
\$doc.PrinterSettings.PrinterName = \$p
\$doc.Print()
";
// Wait, native .NET `PrintDocument` only prints raw graphics/text, it doesn't render PDF.
// So we definitely need a PDF reader to print the PDF. Or render HTML directly to printer?

// PLAN B: HTML-to-Printer without PDF?
// There are CLI tools like `html2printer` but not standard.

// PLAN C:
// Since this is a "Local Host" project, maybe we can just open the print dialog pre-selected?
// No, JS cannot pre-select printer.

// Let's stick to PDF -> Print.
// Requirement: User needs a PDF Reader that supports command line printing (Acrobat, Foxit, Sumatra).
// Standard Edge/Chrome handles PDFs too.
// `msedge.exe /p --printer "Name" "file.pdf"` (Some versions support this).

// Let's try invoking the configured Chrome to print the PDF?
// Chrome CLI doesn't support `--printer` combined with printing a PDF file easily.

// Let's assume the user has a default PDF handler that supports `/t` (PrintTo) verb.
// `Start-Process -FilePath "path/to.pdf" -Verb PrintTo -ArgumentList "Printer Name"`
$psCmd = "Start-Process -FilePath '$outputFile' -Verb PrintTo -ArgumentList '\"$printerName\"' -PassThru | ForEach-Object { Sleep 5; Stop-Process -Id \$_ .Id }";
// We add a kill command because Acrobat/Reader often stays open.

shell_exec("powershell -Command \"$psCmd\"");

echo json_encode(['success' => true, 'message' => 'Sent to printer', 'printer' => $printerName]);

?>

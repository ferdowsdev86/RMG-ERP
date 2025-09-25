<?php

namespace App\Http\Controllers\Commercial\Import\BTB;

use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Style\Cell;
use App\Http\Controllers\Controller;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;

class BTBCertificateExportController extends Controller
{
    public function generateDocx(Request $request)
    {
        switch ($request->bank) {
            case 'others':
                return $this->_otherBankBTBCertificate($request);
            case 'mtb':
                return $this->_mtbBTBCertificate($request);
            case 'brac':
                return $this->_bracBTBCertificate($request);
            case 'dbl':
                return $this->_dblBTBCertificate($request);
        }

        return response()->json(['message' => 'No match on your request', 'status' => 'error'], 400);

    }

    /**
     * Other Bank BTB Certificate Layout
     * 
     * @param \Illuminate\Http\Request $request
     * @return mixed|\Illuminate\Http\JsonResponse|\Symfony\Component\HttpFoundation\StreamedResponse
     */
    private function _otherBankBTBCertificate(Request $request)
    {
        // Validate input
        $request->validate([
            'filename' => 'required|string',
            'data' => 'required|string', // HTML content
        ]);

        // Decode JSON data
        $data = json_decode($request->input('data'), true);
        if (!$data) {
            return response()->json(['error' => 'Invalid JSON data'], 400);
        }

        // Extract file name
        $fileName = $request->input('filename');

        // Create Word document
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $fontSize = 10;

        $section->addTextBreak(2);
        // ✅ Add the heading text (File No / Short Name / Short Code / Year)
        $section->addText(
            $data['file']['file_no'] . "/" . 
            $data['sales_contract'][0]['b_shortname'] . "/" . 
            $data['sales_contract'][0]['short_code'] . "/" . 
            Carbon::now()->format('Y'),
            ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]
        );

        // ✅ Add date below heading
        $section->addText(
            Carbon::now()->format('F d, Y'),
            ['size' => $fontSize, 'lineHeight' => 1]
        );
        $section->addTextBreak();

        // ✅ Add "The Manager" & Bank Details
        $section->addText("The Manager,", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText($data['sales_contract'][0]['bank_name'], ['size' => $fontSize, 'lineHeight' => 1]);
        // $section->addText(strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $data['sales_contract'][0]['bank_address'])), ['size' => $fontSize]); // Strip HTML for safe output

        $table = $section->addTable();

        // ✅ Add Table Header
        $table->addRow();
        $table->addCell(5000)->addText(strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $data['sales_contract'][0]['bank_address'])), ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);
        $table->addCell(4000)->addText(htmlspecialchars(""), ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);

        $section->addTextBreak();
        $section->addText("Subject: BACK TO BACK CERTIFICATE.", ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);
        $section->addTextBreak();

        $section->addText("Dear Sir,", ['size' => $fontSize, 'lineHeight' => 1]);
        // ✅ Add body content dynamically from sales contracts
        $contractText = "We need a certificate on your letterhead for obtaining UD Amendment from BGMEA. This certificate is against Export LC/Sales contract number ";
        foreach ($data['sales_contract'] as $key => $gd) {
            $contractText .= "#" . $gd['lc_contract_no'] . " dated " . $gd['contract_issue_date'] . " Value " . $gd['currency_name'] . $gd['currency_symbol'] . number_format($gd['contract_value'], 2, '.', ',');
            if ($key < count($data['sales_contract']) - 1) {
                $contractText .= ", ";
            }
        }
        $section->addText($contractText, ['size' => $fontSize, 'lineHeight' => 1]);

        // ✅ Add table for BB L/C details
        // $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 50]);

        // $section->addText('Fancy table', $header);

        $fancyTableStyleName = 'Fancy Table';
        $fancyTableStyle = ['borderSize' => 6, 'borderColor' => '000000', 'alignment' => JcTable::CENTER];
        $fancyTableFirstRowStyle = ['borderBottomSize' => 18, 'borderBottomColor' => '0000FF', 'bgColor' => '66BBFF'];
        $fancyTableCellStyle = ['valign' => 'center'];
        $fancyTableCellBtlrStyle = ['valign' => 'center', 'textDirection' => Cell::TEXT_DIR_BTLR];
        $fancyTableFontStyle = ['bold' => true];
        $phpWord->addTableStyle($fancyTableStyleName, $fancyTableStyle, $fancyTableFirstRowStyle);
        $table = $section->addTable($fancyTableStyleName);

        // ✅ Add Table Header
        $table->addRow();
        $table->addCell(600)->addText(htmlspecialchars("S.L"), ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);
        $table->addCell(1600)->addText(htmlspecialchars("BBK No. & Date"), ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);
        $table->addCell(1800)->addText(htmlspecialchars("Previous Value"), ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);
        $table->addCell(1800)->addText(htmlspecialchars("Present Value"), ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);
        $table->addCell(3300)->addText(htmlspecialchars("Beneficiary"), ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);

        // ✅ Add Table Body (Handle Empty Case)
        if (empty($data['btb'])) {
            $table->addRow();
            $table->addCell(10700, ['gridSpan' => 5])->addText(htmlspecialchars("No L/C Found"), ['size' => $fontSize, 'align' => 'center', 'lineHeight' => 1]);
        } else {
            foreach ($data['btb'] as $index => $btb_item) {
                $table->addRow();
                $table->addCell(600)->addText(htmlspecialchars($index + 1), ['size' => $fontSize, 'lineHeight' => 1]);
                $table->addCell(1600)->addText(htmlspecialchars($btb_item['bbk_reference_no'] . "\n" . $btb_item['lc_date']), ['size' => $fontSize, 'lineHeight' => 1]);
                $table->addCell(1800)->addText(
                    htmlspecialchars($btb_item['previous_value'] != 'NA' ? $btb_item['lc_currency'] . " " . $btb_item['currency_symbol'] . " " . number_format($btb_item['previous_value'], 2, '.', ',') : "NA"),
                    ['size' => $fontSize, 'lineHeight' => 1]
                );
                $table->addCell(1800)->addText(htmlspecialchars($btb_item['lc_currency'] . " " . $btb_item['currency_symbol'] . " " . number_format($btb_item['total_amend_amount'], 2, '.', ',')), ['size' => $fontSize, 'lineHeight' => 1]);
                $table->addCell(3300)->addText(htmlspecialchars($btb_item['sup_name']), ['size' => $fontSize, 'lineHeight' => 1]);
            }
        }

        // ✅ Add closing statements
        $section->addText("We shall appreciate if you kindly issue the same at the earliest.", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addTextBreak();
        $section->addText("Thanking you,", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addTextBreak();
        $section->addText("Yours faithfully,", ['size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("For " . $data['unit']['hr_unit_name'], ['size' => $fontSize, 'lineHeight' => 1]);

        // ✅ Add signature
        $section->addTextBreak();
        $section->addText("(Authorized Signature)", ['size' => $fontSize, 'lineHeight' => 1]);

        // Save to a temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFile);

        // Return the file as a download response
        return response()->stream(
            function () use ($tempFile) {
                readfile($tempFile);
                unlink($tempFile);
            },
            200,
            [
                "Content-Type" => "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                "Content-Disposition" => "attachment; filename=\"$fileName\"",
            ]
        );
    }

    /**
     * Metual Trust Bank BTB Certificate
     * 
     * @param \Illuminate\Http\Request $request
     * @return mixed|\Illuminate\Http\JsonResponse|\Symfony\Component\HttpFoundation\StreamedResponse
     */
    private function _mtbBTBCertificate(Request $request)
    {
        // Validate input
        $request->validate([
            'filename' => 'required|string',
            'data' => 'required|string', // HTML content
        ]);

        // Decode JSON data
        $data = json_decode($request->input('data'), true);
        if (!$data) {
            return response()->json(['error' => 'Invalid JSON data'], 400);
        }

        // Extract file name
        $fileName = $request->input('filename');

        // Create Word document
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $fontSize = 10;

        // Reference No and Date
        $section->addTextBreak(2);
        $headerTable = $section->addTable();
        $headerTable->addRow();
        $headerTable->addCell(7000)->addText("REF NO:", ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);
        $headerTable->addCell(3000)->addText("DATE: " . now()->format('F d, Y'), ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);

        $section->addTextBreak(2);

        // Title
        $section->addText("BACK TO BACK CERTIFICATE", ['bold' => true, 'size' => 14, 'underline' => 'single', 'lineHeight' => 1], ['alignment' => 'center']);
        $section->addTextBreak();

        // Certification Text
        $certText = "THIS IS TO CERTIFY THAT WE HAVE OPENED THE FOLLOWING BACK TO BACK L/C AT THE REQUEST OF " . 
                    htmlspecialchars($data['unit']['hr_unit_name']) . ", " . htmlspecialchars($data['unit']['hr_unit_address']) . 
                    " AGAINST LINE OF EXPORT L/C NO:";
        $section->addText($certText, ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);

        foreach ($data['sales_contract'] as $contract) {
            $section->addText(
                htmlspecialchars("#{$contract['lc_contract_no']} dated {$contract['contract_issue_date']} Value {$contract['currency_name']}{$contract['currency_symbol']}".number_format($contract['contract_value'], 2, '.', ',')),
                ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]
            );
        }

        $section->addTextBreak(2);
        $section->addText("DETAILS ARE AS FOLLOWS:-", ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);

        // Table for L/C Details
        $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000', 'width' => 100 * 50]);

        // Table Header
        $table->addRow();
        // $headers = ['BB L/C', 'DATE', 'VALUE IN ' . ($data['btb'][0]['lc_currency'] ?? ''), 'DESCRIPTION OF GOODS', 'NAME OF SUPPLIER'];
        // foreach ($headers as $header) {
            // $table->addCell(2000)->addText($header, ['bold' => true, 'size' => $fontSize]);
            $table->addCell(2000)->addText('BBK NO.', ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);
            $table->addCell(1300)->addText('DATE', ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);
            $table->addCell(1600)->addText('VALUE IN ' . ($data['btb'][0]['lc_currency'] ?? ''), ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1], ['alignment' => Jc::END]);
            $table->addCell(2000)->addText('DESCRIPTION OF GOODS', ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);
            $table->addCell(3000)->addText('NAME OF SUPPLIER', ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);
        // }

        // Table Body
        if (empty($data['btb'])) {
            $table->addRow();
            $table->addCell(10000, ['gridSpan' => 5])->addText("No L/C Found", ['size' => $fontSize, 'alignment' => 'center', 'lineHeight' => 1]);
        } else {
            foreach ($data['btb'] as $btb) {
                $table->addRow();
                $table->addCell(2000)->addText(htmlspecialchars($btb['bbk_reference_no']), ['size' => $fontSize, 'lineHeight' => 1]);
                $table->addCell(1300)->addText(htmlspecialchars($btb['lc_date']), ['size' => $fontSize, 'lineHeight' => 1]);
                $table->addCell(1600)->addText(htmlspecialchars($btb['currency_symbol']) . ' ' . number_format($btb['total_amend_amount'], 2, '.', ','), ['size' => $fontSize, 'lineHeight' => 1], ['alignment' => Jc::END]);
                $table->addCell(2000)->addText(htmlspecialchars($btb['btb_item_name']), ['size' => $fontSize, 'lineHeight' => 1]);
                $table->addCell(3000)->addText(htmlspecialchars($btb['sup_name']), ['size' => $fontSize, 'lineHeight' => 1]);
            }
        }

        // Disclaimer
        $section->addText(
            "(This certificate has been issued at the request of the customer for his/her/their sole use. The responsibility of the bank and its officials is limited to the contents of this certificate only. Any liability, cost, and consequences due to misuse by anyone will be borne by the customer only. The bank will not be held liable in any way.)",
            ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]
        );

        $section->addTextBreak(3);

        // Signature Area
        $signatureTable = $section->addTable(['width' => 100 * 50]);
        $signatureTable->addRow();
        $signatureTable->addCell(3000)->addText("________________________\nAuthorized Signature", ['size' => $fontSize, 'lineHeight' => 1], ['alignment' => 'center']);
        $signatureTable->addCell(4000)->addText("");
        $signatureTable->addCell(3000)->addText("________________________\nAuthorized Signature", ['size' => $fontSize, 'lineHeight' => 1], ['alignment' => 'center']);

        // Save to a temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFile);

        // Return the file as a download response
        return response()->stream(
            function () use ($tempFile) {
                readfile($tempFile);
                unlink($tempFile);
            },
            200,
            [
                "Content-Type" => "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                "Content-Disposition" => "attachment; filename=\"$fileName\"",
            ]
        );
    }

    /**
     * Brac Bank BTB Certificate
     * 
     * @param \Illuminate\Http\Request $request
     * @return mixed|\Illuminate\Http\JsonResponse|\Symfony\Component\HttpFoundation\StreamedResponse
     */
    private function _bracBTBCertificate(Request $request)
    {
        // Validate input
        $request->validate([
            'filename' => 'required|string',
            'data' => 'required|string', // HTML content
        ]);

        // Decode JSON data
        $data = json_decode($request->input('data'), true);
        if (!$data) {
            return response()->json(['error' => 'Invalid JSON data'], 400);
        }

        // Extract file name
        $fileName = $request->input('filename');

        // Create Word document
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $fontSize = 10;

        // Add REF NO and DATE
        $section->addTextBreak(2);
        $section->addText("REF NO:", ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);
        $section->addText("DATE: " . date('F j, Y'), ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);
        $section->addTextBreak(2);

        // Add Centered Heading
        $section->addText("TO WHOM IT MAY CONCERN", ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1], ['alignment' => Jc::CENTER]);
        $section->addTextBreak();

        // Add Certification Text
        $certText = "THIS IS TO CERTIFY THAT WE HAVE OPENED THE FOLLOWING BACK TO BACK L/C AT THE REQUEST OF {$data['unit']['hr_unit_name']}, {$data['unit']['hr_unit_address']} AGAINST LINE OF EXPORT L/C NO:";
        foreach ($data['sales_contract'] as $gd) {
            $certText .= " #{$gd['lc_contract_no']} dated {$gd['contract_issue_date']}, Value {$gd['currency_name']} {$gd['currency_symbol']} ". number_format($gd['contract_value'], 2, '.', ',');
        }
        $section->addText($certText, ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);

        // Create Table Style
        $tableStyle = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
            'alignment' => Jc::CENTER
        ];
        $phpWord->addTableStyle('BtbTable', $tableStyle);

        // Add Table
        $table = $section->addTable('BtbTable');

        // Table Header
        // $headers = ['LC NO', 'LC DATE', 'ITEMS', 'VALUE', 'SUPPLIER NAME'];
        $table->addRow();
        // foreach ($headers as $header) {
            // $table->addCell(2000)->addText($header, ['bold' => true, 'size' => $fontSize], ['alignment' => Jc::CENTER]);
            $table->addCell(2000)->addText('BBK NO', ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1], ['alignment' => Jc::CENTER]);
            $table->addCell(1200)->addText('LC DATE', ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1], ['alignment' => Jc::CENTER]);
            $table->addCell(1700)->addText('ITEMS', ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1], ['alignment' => Jc::CENTER]);
            $table->addCell(1500)->addText('VALUE', ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1], ['alignment' => Jc::END]);
            $table->addCell(3000)->addText('SUPPLIER NAME', ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1], ['alignment' => Jc::CENTER]);
        // }

        // Table Body
        if (empty($data['btb'])) {
            $table->addRow();
            $table->addCell(10000, ['gridSpan' => 5])->addText("No L/C Found", ['size' => $fontSize, 'lineHeight' => 1, 'alignment' => Jc::CENTER]);
        } else {
            foreach ($data['btb'] as $btbItem) {
                $table->addRow();
                $table->addCell(2000)->addText(htmlspecialchars($btbItem['bbk_reference_no']), ['size' => $fontSize, 'lineHeight' => 1]);
                $table->addCell(1200)->addText(htmlspecialchars($btbItem['lc_date']), ['size' => $fontSize, 'lineHeight' => 1]);
                $table->addCell(1700)->addText(htmlspecialchars($btbItem['btb_item_name']), ['size' => $fontSize, 'lineHeight' => 1]);
                $table->addCell(1500)->addText(htmlspecialchars($btbItem['currency_symbol']) . " " . number_format($btbItem['total_amend_amount'], 2, '.', ','), ['size' => $fontSize, 'lineHeight' => 1], ['alignment' => Jc::END]);
                $table->addCell(3000)->addText(htmlspecialchars($btbItem['sup_name']), ['size' => $fontSize, 'lineHeight' => 1]);
            }
        }
        $section->addTextBreak();

        // Add Footer Text
        $section->addText("FOR {$data['sales_contract'][0]['bank_name']}", ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1]);
        $section->addTextBreak(4);

        // Add Authorized Signature
        $signatureTable = $section->addTable(['alignment' => Jc::CENTER]);
        $signatureTable->addRow();
        $signatureTable->addCell(3000)->addText("(Authorized Signature)", ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1, 'underline' => 'single'], ['alignment' => Jc::CENTER]);
        $signatureTable->addCell(4000)->addText("");
        $signatureTable->addCell(3000)->addText("(Authorized Signature)", ['bold' => true, 'size' => $fontSize, 'lineHeight' => 1, 'underline' => 'single'], ['alignment' => Jc::CENTER]);

        // Save to a temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFile);

        // Return the file as a download response
        return response()->stream(
            function () use ($tempFile) {
                readfile($tempFile);
                unlink($tempFile);
            },
            200,
            [
                "Content-Type" => "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                "Content-Disposition" => "attachment; filename=\"$fileName\"",
            ]
        );
    }



    /**
     * Brac Bank BTB Certificate
     * 
     * @param \Illuminate\Http\Request $request
     * @return mixed|\Illuminate\Http\JsonResponse|\Symfony\Component\HttpFoundation\StreamedResponse
     */
    private function _dblBTBCertificate(Request $request)
    {
        // Validate input
        $request->validate([
            'filename' => 'required|string',
            'data' => 'required|string', // JSON data
        ]);

        // Decode JSON data
        $data = json_decode($request->input('data'), true);
        if (!$data) {
            return response()->json(['error' => 'Invalid JSON data'], 400);
        }

        // Extract file name
        $fileName = $request->input('filename');

        // Create a new PHPWord instance
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $fontSize = 10;
        $lineHeight = 1;


        $section->addTextBreak(2);
        // Add File Number and Sales Contract Information
        $section->addText(
            $data['file']['file_no'] . '/' . 
            $data['sales_contract'][0]['b_shortname'] . '/' . 
            $data['sales_contract'][0]['short_code'] . '/' . 
            date('Y'), // Equivalent of `new Date().getFullYear()`
            ['bold' => true, 'size' => $fontSize, 'lineHeight' => $lineHeight], // Font styles
            ['alignment' => Jc::LEFT] // Left align, margin top equivalent
        );

        // Add Current Date in "Month Day, Year" format
        $section->addText(
            date('F j, Y'), // Equivalent of `month[date.getMonth()] + ' ' + date.getDate() + ', ' + date.getFullYear()`
            ['bold' => true, 'size' => $fontSize, 'lineHeight' => $lineHeight],
            ['alignment' => Jc::LEFT]
        );

        $section->addTextBreak();
        

        // Add document title
        $section->addText('TO WHOM IT MAY CONCERN', ['bold' => true, 'underline' => true, 'size' => $fontSize, 'lineHeight' => $lineHeight], ['align' => 'center']);
        $section->addTextBreak(2);

        // Document Body
        $contractInfo = "This is to certify that the following Back-to-Back Letter of Credits has been opened under export LC/contract No. ";
        foreach ($data['sales_contract'] as $index => $contract) {
            $contractInfo .= "#{".htmlspecialchars($contract['lc_contract_no'])."} dated {$contract['contract_issue_date']} Value {$contract['currency_name']}{$contract['currency_symbol']}{$contract['contract_value']}";
            if ($index < count($data['sales_contract']) - 1) {
                $contractInfo .= ", ";
            }
        }
        $contractInfo .= " for at the request of {$data['unit']['hr_unit_name']} having address at {$data['unit']['hr_unit_address']}.";

        $section->addText($contractInfo, ['size' => $fontSize, 'lineHeight' => $lineHeight]);

        // Add table
        $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000', 'cellMargin' => 80]);
        $table->addRow();
        $table->addCell(1000)->addText("Sl No.", ['bold' => true]);
        $table->addCell(2000)->addText("BBK No.", ['bold' => true]);
        $table->addCell(1300)->addText("Date", ['bold' => true]);
        $table->addCell(1500)->addText("Present Value", ['bold' => true], ['alignment' => Jc::RIGHT]);
        $table->addCell(3500)->addText("Beneficiary", ['bold' => true]);

        if (empty($data['btb'])) {
            $table->addRow();
            $table->addCell(10000, ['gridSpan' => 5])->addText("No L/C Found", ['align' => 'center']);
        } else {
            foreach ($data['btb'] as $index => $btbItem) {
                $table->addRow();
                $table->addCell(1000)->addText($index + 1);
                $table->addCell(2000)->addText(htmlspecialchars($btbItem['bbk_reference_no']), ['size' => $fontSize, 'lineHeight' => $lineHeight]);
                $table->addCell(1300)->addText($btbItem['lc_date'], ['size' => $fontSize, 'lineHeight' => $lineHeight]);
                $table->addCell(1500)->addText($btbItem['currency_symbol'] . ' ' . number_format($btbItem['total_amend_amount'], 2, '.', ','), ['size' => $fontSize, 'lineHeight' => $lineHeight], ['alignment' => Jc::RIGHT]);
                $table->addCell(3500)->addText(str_replace('&', '&amp;', $btbItem['sup_name']), ['size' => $fontSize, 'lineHeight' => $lineHeight]);
            }
        }
        
        $section->addTextBreak(2);
        $section->addText("For, ", ['bold' => true]);
        $section->addText(strtoupper($data['sales_contract'][0]['bank_name']), ['bold' => true]);
        $section->addTextBreak(2);

        // Signature area
        $signatureTable = $section->addTable();
        $signatureTable->addRow();
        $signatureTable->addCell(3000)->addText("Authorized Signature", ['bold' => true, 'size' => $fontSize, 'lineHeight' => $lineHeight], ['align' => 'center']);
        $signatureTable->addCell(4000)->addText("");
        $signatureTable->addCell(3000)->addText("Authorized Signature", ['bold' => true, 'size' => $fontSize, 'lineHeight' => $lineHeight], ['align' => 'center']);

        // Save to a temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFile);

        // Return the file as a download response
        return response()->stream(
            function () use ($tempFile) {
                readfile($tempFile);
                unlink($tempFile);
            },
            200,
            [
                "Content-Type" => "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                "Content-Disposition" => "attachment; filename=\"$fileName\"",
            ]
        );
    }


    /**
     * Function to clean HTML and make it XHTML compliant
     */
    private function _cleanHtml($html)
    {
        libxml_clear_errors();
        libxml_use_internal_errors(true);
        
        if (empty(trim($html))) {
            return '<p>No content</p>';
        }

        // Clean HTML
        $html = preg_replace('/\sdata-v-[a-z0-9]+="[^"]*"/i', '', $html);
        $html = preg_replace('/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/i', '', $html);
        $html = preg_replace('/<!--[\s\S]*?-->/', '', $html);

        // Ensure proper encoding
        $html = mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8');

        // Ensure HTML structure
        if (!preg_match('/<html.*?>/i', $html)) {
            $html = "<!DOCTYPE html><html lang='en-US'><head><meta charset='UTF-8'><title>Document</title></head><body>$html</body></html>";
        }


        $dom = new \DOMDocument('1.0', 'UTF-8');
        if (!$dom->loadHTML($html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD)) {
            file_put_contents(storage_path('logs/parsing_errors.log'), print_r(libxml_get_errors(), true));
            return false;
        }

        return $dom->saveHTML();
    }
}

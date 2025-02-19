<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DocxExportController extends Controller
{
    public function generateDocx(Request $request)
    {
        $html = $request->input('html', '');
    
        $fileName = "assets/files/btb-certificates/".$request->input('filename', 'btb-certificate') . ".doc";
        $filePath = public_path($fileName);
        file_put_contents($filePath, $this->_cleanHtml($html));

        return $filePath = url($fileName);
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

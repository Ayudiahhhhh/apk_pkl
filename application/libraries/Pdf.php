<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Simple PDF Library using DomPDF
 * Requires: composer require dompdf/dompdf
 */
class Pdf
{
    protected $dompdf;
    protected $html;
    
    public function __construct()
    {
        // Check if DomPDF is available via Composer
        if (file_exists(FCPATH . 'vendor/autoload.php')) {
            require_once FCPATH . 'vendor/autoload.php';
            if (class_exists('\Dompdf\Dompdf')) {
                $this->dompdf = new \Dompdf\Dompdf();
            } else {
                $this->dompdf = null;
            }
        } else {
            // Fallback: use simple HTML to PDF conversion
            $this->dompdf = null;
        }
        $this->html = '';
    }
    
    public function loadHtml($html)
    {
        if ($this->dompdf) {
            $this->dompdf->loadHtml($html);
        } else {
            // Fallback: store HTML for simple conversion
            $this->html = $html;
        }
    }
    
    public function setPaper($size = 'A4', $orientation = 'portrait')
    {
        if ($this->dompdf) {
            $this->dompdf->setPaper($size, $orientation);
        }
    }
    
    public function render()
    {
        if ($this->dompdf) {
            $this->dompdf->render();
        }
    }
    
    public function stream($filename, $options = [])
    {
        if ($this->dompdf) {
            $this->dompdf->stream($filename, $options);
        } else {
            // Fallback: simple HTML output with PDF headers
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            
            // Simple HTML to text conversion for basic PDF-like output
            $content = strip_tags($this->html, '<table><tr><td><th><h1><h2><h3><p><br>');
            $content = str_replace(['<h2>', '</h2>'], ["\n\n", "\n"], $content);
            $content = str_replace(['<p>', '</p>'], ["\n", "\n"], $content);
            $content = str_replace('<br>', "\n", $content);
            
            echo $content;
        }
    }
}

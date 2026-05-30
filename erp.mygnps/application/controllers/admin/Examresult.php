<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}



use PhpOffice\PhpSpreadsheet\Spreadsheet as ExcelSpreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;







class Examresult extends Admin_Controller
{

    public $exam_type = array();

    public function __construct()
    {
        parent::__construct();
        $this->load->library('Spreadsheet');
        $this->exam_type = $this->config->item('exam_type');
        $this->attendence_exam = $this->config->item('attendence_exam');
    }

    private function numberToAlphabet($number)
    {
        $result = '';

        while ($number > 0) {
            $number--; // Adjust because A = 1, not 0
            $remainder = $number % 26;
            $result = chr(65 + $remainder) . $result;
            $number = intval($number / 26);
        }

        return $result;
    }

    private function cleanFloatString($str)
    {
        // Remove all characters except digits and dots
        $cleaned = preg_replace('/[^0-9.]/', '', $str);

        // Keep only the first dot (if any), remove all others
        $parts = explode('.', $cleaned);
        $number = array_shift($parts); // part before the first dot
        if (!empty($parts)) {
            $number .= '.' . implode('', $parts); // merge remaining parts as decimal
        }

        return $number;
    }

    public function exam_result_csv()
    {

        $json_arr = json_decode($this->input->post('excel_data'));
        // print_r($json_arr);die;
        $json_arr_inputs = json_decode($this->input->post('excel_inputs'));

        $spreadsheet = new ExcelSpreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        if ($json_arr && count($json_arr) > 1) {
            $header = $json_arr[0];
            $data_rows = array_slice($json_arr, 1);

            usort($data_rows, function ($a, $b) {
                // Assuming last column like "85/100", extract 85
                $aPerc = isset($a[count($a) - 1]) ? floatval(explode('/', $a[count($a) - 1])[0]) : 0;
                $bPerc = isset($b[count($b) - 1]) ? floatval(explode('/', $b[count($b) - 1])[0]) : 0;
                return $bPerc <=> $aPerc; // Descending order
            });

            $json_arr = array_merge([$header], $data_rows);
        }

        // Total columns in your sheet
        $totalColumns = $json_arr ? count($json_arr[0]) : 0;
        // print_r($totalColumns);die;
        // Add header image
        $drawing = new Drawing();
        $drawing->setName('Header Logo');
        $drawing->setDescription('Company Header');
        $drawing->setPath(FCPATH . 'uploads/excel_images/gnps-header.png'); // Use absolute path
        $drawing->setHeight(110); // Adjust size
        $drawing->setCoordinates('D1'); // Position at top-left
        $drawing->setWorksheet($sheet);

        $sheet->setCellValue('B7', $json_arr_inputs->exam);
        $sheet->getStyle('B7')->getFont()->setBold(true);

        $sheet->setCellValue('D7', $json_arr_inputs->class);
        $sheet->getStyle('D7')->getFont()->setBold(true);

        $sheet->setCellValue('F7', $json_arr_inputs->section);
        $sheet->getStyle('F7')->getFont()->setBold(true);

        $row_num = 9;
        $colSumArr = [];
        $row_count = count($json_arr) - 1;
        $grandTotal = 0;

        foreach ($json_arr as $row) {
            $col_num = 1;
            foreach ($row as $col) {

                if ($row_num == 9) {
                    // Use regex to target the content inside the first parentheses
                    $col = preg_replace_callback('/\(([^)]*?)\)/', function ($matches) {
                        // Replace only the first occurrence of '-' with '\n'
                        $replaced = preg_replace('/-/', "\n-", $matches[1], 1);
                        return "($replaced)";
                    }, $col, 1);
                }

                // Enable wrapping to show line breaks
                $sheet->getStyle($this->numberToAlphabet($col_num) . $row_num)->getAlignment()->setWrapText(true);
                // Clean numeric marks for display
                $sheet->setCellValueExplicit($this->numberToAlphabet($col_num) . $row_num, trim($col), 's');
                $sheet->getColumnDimension($this->numberToAlphabet($col_num))->setWidth(15);

                if ($row_num == 9) {
                    $sheet->getStyle($this->numberToAlphabet($col_num) . $row_num)->getFont()->setBold(true);
                }



                if ($row_num > 9 && $col_num > 3 && $col_num != ($totalColumns - 1)) {
                    if (
                        stripos($col, 'Absent') === false &&

                        preg_match('/[\d.]+/', $col, $matches)
                    ) {
                        $colSumArr[$col_num][] = floatval($this->cleanFloatString($col));
                        $grandTotal = floatval(trim(explode('/', $col)[1]));
                    }
                }

                if ($row_num > 9 && $col_num == ($totalColumns - 1)) {
                    $colSumArr[$col_num][] = floatval(trim(explode('/', $col)[0]));
                    $grandTotal = floatval(trim(explode('/', $col)[1]));
                }


                $col_num++;
            }

            $row_num++;
        }

        // Sum row
        for ($i = 0; $i <= $totalColumns; $i++) {
            if ($i > 2) {
                if ($i == 3) {
                    $sheet->setCellValueExplicit($this->numberToAlphabet($i) . $row_num, 'Total Sum', 's');
                } else {
                    $sum = isset($colSumArr[$i]) ? array_sum($colSumArr[$i]) : 0;
                    $sheet->setCellValueExplicit($this->numberToAlphabet($i) . $row_num, number_format($sum), 's');
                }
            }
        }

        $row_num++;

        // Let's assume the total marks are in the last column
        $totalMarksColumnIndex = $totalColumns - 2; // Adjust based on your actual index

        // Average row
        for ($i = 0; $i <= $totalColumns; $i++) {
            if ($i > 2) {
                if ($i == 3) {
                    $sheet->setCellValueExplicit($this->numberToAlphabet($i) . $row_num, 'Average', 's');
                } else {
                    $validMarks = [];

                    if (!empty($colSumArr[$i])) {
                        foreach ($colSumArr[$i] as $val) {
                            if ($val > 0) { // Exclude 0 or negative (fail)
                                $validMarks[] = $val;
                            }
                        }
                    }

                    $count = count($validMarks);
                    $sum = array_sum($validMarks);
                    $avg = $count > 0 ? $sum / $count : 0;

                    $sheet->setCellValueExplicit(
                        $this->numberToAlphabet($i) . $row_num,
                        number_format($avg, 2),
                        's'
                    );
                }
            }
        }




        $row_num = $row_num + 4;

        $sheet->setCellValueExplicit('B' . $row_num, 'Subject Teacher’s Sig', 's');
        $sheet->setCellValueExplicit('D' . $row_num, 'Academic Director’s Sig ', 's');
        $sheet->setCellValueExplicit('F' . $row_num, 'Principal’s Sig', 's');
        $sheet->setCellValueExplicit('H' . $row_num, 'Parent’s Sig', 's');
        $sheet->getColumnDimension('A')->setWidth(13);
        $sheet->getColumnDimension('B')->setWidth(13);

        $writer = new Xlsx($spreadsheet);

        ob_end_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $json_arr_inputs->exam . '_' . $json_arr_inputs->class . '_' . $json_arr_inputs->section . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;

    }

    public function exam_result_pdf()
    {
        $json_arr = json_decode($this->input->post('pdf_data'));
        $json_arr_inputs = json_decode($this->input->post('pdf_inputs'));


        // 🧹 Clean remarks like "GOOD", "BAD", "(F)Absent", etc.
        // $headerRow = $json_arr[0];
        // $grade_columns = [];
        
        // foreach ($headerRow as $index => $columnName) {
        //     if (preg_match('/\(\s*\d+(\.\d+)?\s*\/\s*\d+(\.\d+)?\s*(?:-[^)]+)?\)/', $columnName)) {
        //         $grade_columns[] = $index;
        //     }
        //     if (in_array(strtolower(trim($columnName)), ['grand total', 'percent'])) {
        //         $grade_columns[] = $index;
        //     }
        // }
        // $grade_columns = array_values(array_unique($grade_columns)); // dedupe & reindex
        
        // 2️⃣ Robust cleaning for detected mark columns
        // 🧹 Clean remarks like "GOOD", "BAD", "(F)Absent", etc.
        foreach ($json_arr as $i => &$row) {
            // Skip header row
            if ($i === 0) continue;
        
            foreach ($row as $colIndex => &$col) {
        
                // Only clean marks columns (2 to 9)
                if ($colIndex >= 2 && $colIndex <= 9) {
        
                    // Remove specific words/grades
                    $col = preg_replace('/\b(GOOD|BAD|VERY\s*GOOD|AVERAGE|FAIR|POOR|A\+|A|B|C|D|sent)\b/i', '', $col);
        
                    // Remove leftover grade letters
                    $col = preg_replace('/[A-Za-z]+/', '', $col);
        
                    // Remove "(F) Absent"
                    $col = preg_replace('/\s*\(F\)\s*Absent/i', '', $col);
        
                    // Remove parentheses and plus signs
                    $col = str_replace(['(', ')', '+'], '', $col);
        
                    // Clean up whitespace
                    $col = trim(preg_replace('/\s+/', ' ', $col));
                }
        
                // If NOT in marks columns → do NOT touch
            }
        }
        unset($row, $col);

        // Sort by descending percentage
        if ($json_arr && count($json_arr) > 1) {
            $header = $json_arr[0];
            $data_rows = array_slice($json_arr, 1);

            usort($data_rows, function ($a, $b) {
                $aPerc = isset($a[count($a) - 1]) ? floatval(explode('/', $a[count($a) - 1])[0]) : 0;
                $bPerc = isset($b[count($b) - 1]) ? floatval(explode('/', $b[count($b) - 1])[0]) : 0;
                return $bPerc <=> $aPerc;
            });

            $json_arr = array_merge([$header], $data_rows);
        }
   
        $totalColumns = $json_arr ? count($json_arr[0]) : 0;
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
       
        try {
            require_once APPPATH . '../vendor/autoload.php';

            $mpdf = new \Mpdf\Mpdf([
                'orientation' => 'P',
                'format' => 'A4',
                'tempDir' => FCPATH . 'tmp/mpdf'

            ]);
        
            $mpdf->SetAutoPageBreak(true, 15);
            // $mpdf->SetDisplayMode('fullwidth');
            $mpdf->SetTitle('Exam Results - ' . $json_arr_inputs->exam);
            $backgroundPath = str_replace('\\', '/', FCPATH . 'uploads/school_content/admin_small_logo/watermark-2.jpg');
            // print_r($backgroundPath);die;
            if (file_exists($backgroundPath)) {
    
                // 🧾 Full-page background (stretched A4 sheet)
                $mpdf->SetDefaultBodyCSS('background', "url('{$backgroundPath}')");
                $mpdf->SetDefaultBodyCSS('background-image-resize', 6); // stretch full width + height
    
                // 🌫️ Lighten background like a watermark
                // mPDF doesn’t have a direct opacity for background,
                // but you can simulate it using CSS transparency overlay
                $mpdf->WriteHTML("
            <style>
           
            
            body::before {
                content: '';
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: url('{$backgroundPath}') no-repeat center center;
               
                opacity: 0.08; /* 👈 Adjust: 0.05 = very faint, 0.15 = stronger */
                z-index: -1;
            }
            </style>
        ");
            } else {
                die('Background image not found: ' . $backgroundPath);
            }
    
    
            //  CSS Styles — responsive & print-optimized
            $html = '<style>
        body {
            font-family: sans-serif;
            font-size: 12pt;
            color: #000;
        }
    
        /* ===== HEADER STYLING ===== */
        h1.school-name {
            margin: 0;
            font-size: 22pt;
            font-weight: bold;
            text-align: center;
            line-height: 1.4;
            text-transform: uppercase;
        }
    
        p.affiliation {
            margin: 2px 0 8px 0;
            font-size: 12pt;
            text-align: center;
            line-height: 1.3;
        }
    
        h2.report-title {
            margin: 5px 0 10px 0;
            font-size: 15pt;
            font-weight: bold;
            text-align: center;
            
        }
    
        /* ===== EXAM INFO TABLE ===== */
        .exam-info {
            width: 100%;
            border: none;
            margin-bottom: 10px;
            margin-right: 0px;
        }
        .exam-info td {
            border: none;
            padding: 2px 6px;
            font-size: 11pt;
            line-height: 14pt;
        }
    
        /* ===== MAIN TABLE ===== */
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 10px;
            page-break-inside: auto;
            table-layout: fixed;
        }
    
        thead {
            display: table-header-group;
        }
    
        tfoot {
            display: table-row-group;
        }
    
        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
    
        th, td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 18pt;
            line-height: 30pt;
            text-align: center;
            vertical-align: middle;
            white-space: normal;
            word-wrap: break-word;
        }
    
        /*  Increased height for data rows only */
        tbody td {
            padding: 10px 8px;
            line-height: 35pt;
        }
    
        th {
            background-color: #e8e8e8;
            font-weight: bold;
            font-size: 20pt;
            white-space: normal;
            word-wrap: break-word;
        }
    
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    
        tfoot td {
            font-weight: bold;
            background-color: #f2f2f2;
        }
    
        .signature-table td {
            border: none;
            padding-top: 25px;
            text-align: center;
            font-size: 11pt;
            color: #333;
        }
    
        @page {
            sheet-size: A4;
        }
    
        #parent-sign {
            width: 150px;
            white-space: normal;
            word-wrap: break-word;
        }
    
        #student-name {
            width: 250px;
            white-space: normal;
            word-wrap: break-word;
        }
           /* ✅ Prevent subject headers like "English (34/100)" from breaking into two lines */
        table th {
            white-space: nowrap;        /* keep all header text on one line */
            overflow: hidden;
            text-overflow: ellipsis;    /* if too long, add "..." */
            font-size: 16pt;
            line-height: 40pt;
            padding: 6px 8px;
        }
     
        </style>';
    
            $html .= '
            <h1 class="school-name">Gomti Nandan Public School</h1>
            <p class="affiliation">Affiliated to CBSE, New Delhi (Affiliation No. 1030642)</p>
            <h2 class="report-title">Exam Result Report    (' . htmlspecialchars($json_arr_inputs->session_id) . ')</h2>
            ';
            // print_r($html);die;
            //  Exam Info
            $html .= '
            <table class="exam-info">
                <tr>
                    <td><strong>Exam:</strong> ' . htmlspecialchars($json_arr_inputs->exam) .
                '</td>
                    <td><strong>Class:</strong> ' . htmlspecialchars($json_arr_inputs->class) . '</td>
                    <td><strong>Section:</strong> ' . htmlspecialchars($json_arr_inputs->section) . '</td>
                </tr>
            </table>';
            //  Main Table
            $html .= '<table>';
            $header = $json_arr[0];
            $html .= '<thead><tr>';
            foreach ($header as $index => $col) {

                // 🔹 Step 1: Remove " - Thy-XXX" and " - Prac-XXX"
                // Supports: Thy-Eng, Thy-Hnd, Prac-ArtCrft, Prac-XYZ
                $col = preg_replace('/-?\s*(Thy|Prac)-[A-Za-z]+/', '', $col);
            
                // 🔹 Step 2: Remove decimals (e.g. 34.00 → 34)
                $col = preg_replace_callback('/\d+\.\d+/', function ($m) {
                    return intval(round($m[0]));
                }, $col);
            
                // 🔹 Step 3: Clean up spaces
                $col = preg_replace('/\s+/', ' ', trim($col));
            
                // 🔹 Step 4: Output header
                if ($index == 1) {
                    $html .= '<th id="student-name">' . htmlspecialchars($col) . '</th>';
                } else {
                    $html .= '<th>' . htmlspecialchars($col) . '</th>';
                }
            }
            
            $html .= '<th id="parent-sign">Parent Sign</th></tr></thead>';
    
    
            $colSumArr = [];
            $grandTotal = 0;
    
            $html .= '<tbody>';
            $data_rows = array_slice($json_arr, 1);
    
            foreach ($data_rows as $row) {
                $html .= '<tr>';
                foreach ($row as $col_num => $col) {
    
                    // 🔹 1. Clean decimals for mixed text like "29.00 (F)" or "248.50/500.00"
                    $col = preg_replace_callback(
                        '/\d+\.\d+/',
                        function ($matches) {
                            $num = floatval($matches[0]);
                            return intval(round($num)); // remove decimals
                        },
                        $col
                    );
    
                    // 🔹 2. Clean standalone numbers (e.g. 25.00 → 25)
                    if (is_numeric($col)) {
                        $col = intval(round($col));
                    }
    
                    $html .= '<td>' . htmlspecialchars($col) . '</td>';
    
                    // 🔹 Keep existing logic for column sums
                    if ($col_num > 1) {
                        if (stripos($col, 'Absent') === false) {
                            if ($col_num == (count($row) - 2)) {
                                if (preg_match('/^(\d+(?:\.\d+)?)\/(\d+(?:\.\d+)?)$/', trim($col), $matches)) {
                                    // Handles "249/500" safely
                                    $value = floatval($matches[1]);
                                    $grandTotal = floatval($matches[2]);
                                } else {
                                    // Handle numeric or mixed strings (e.g., "30 (F)")
                                    if (preg_match('/\d+/', $col, $numMatch)) {
                                        $value = floatval($numMatch[0]); // pick first number only
                                    } else {
                                        $value = 0;
                                    }
                                }
    
                            } else {
                                $value = floatval($this->cleanFloatString($col));
                            }
                            if ($value !== 0) {
                                $colSumArr[$col_num][] = $value;
                            }
                        }
                    }
                }
    
                $html .= '<td></td></tr>';
            }
            $html .= '</tbody>';
            //  Totals
            // ======================
            // AVERAGES
            $html .= '<tfoot>'; // $html .= '<tr>'; // for ($i = 0; $i < $totalColumns; $i++) { // if ($i == 1) { // $html .= '<td><b>Total Sum</b></td>'; // } elseif ($i > 1) { // $sum = !empty($colSumArr[$i]) ? array_sum($colSumArr[$i]) : 0; // // remove decimals from sums and format grand total safely // if ($i == ($totalColumns - 1)) { // $html .= '<td><b>' . intval(round($sum)) . '/' . intval(round($grandTotal)) . '</b></td>'; // } else { // $html .= '<td><b>' . intval(round($sum)) . '</b></td>'; // } // } else { // $html .= '<td></td>'; // } // } // $html .= '</tr>';
            $html .= '<tr>';
            for ($i = 0; $i <= $totalColumns; $i++) {
                if ($i == 1) { // Student Name column
                    $html .= '<td><b>Average Marks</b></td>';
                } elseif ($i > 1 && $i < ($totalColumns - 1)) {
                    $validMarks = !empty($colSumArr[$i]) ? array_filter($colSumArr[$i], function($m) {
                        return $m > 0; // ignore absent students (0 marks)
                    }) : [];
                    
                    $avg = count($validMarks) > 0 ? array_sum($validMarks) / count($validMarks) : 0;
                    if ($i == ($totalColumns - 2)) {
                        $html .= '<td><b>' . intval(round($avg)) . '</b></td>';
                    } else {
                        $html .= '<td><b>' . intval(round($avg)) . '</b></td>';
                    }
                } elseif ($i == $totalColumns - 1) { // Percent column (last in $header array) 
                    $percentMarks = !empty($colSumArr[$i]) ? $colSumArr[$i] : [];
                    $avgPercent = count($percentMarks) > 0 ? array_sum($percentMarks) / count($percentMarks) : 0;
                    $html .= '<td><b>' . round($avgPercent) . '</b></td>';
                } else {
                    // Admission No column 
                    $html .= '<td></td>';
                }
    
            }
            $html .= '</tr>';
            // Temporarily for debugging 
            //   $html .= '<tr>'; //
            //    for ($i = 0; $i < $totalColumns; $i++) { 
            //      $html .= '<td>' . $i . '</td>'; 
            //      } 
            //      $html .= '</tr>';
            $colMaxArr = [];
            foreach ($header as $index => $col) {
                if (preg_match('/\/\s*(\d+)\s*\)?/', $col, $matches)) {
                    $colMaxArr[$index] = floatval($matches[1]);
                }
            }
    
    
            $html .= '<tr>';
            for ($i = 0; $i < $totalColumns; $i++) {
                if ($i == 1) {
                    $html .= '<td><b>Average Percentage</b></td>';
                } elseif ($i > 1 && $i < ($totalColumns - 2)) {
                    $validMarks = !empty($colSumArr[$i]) 
                    ? array_filter($colSumArr[$i], fn($m) => $m > 0) 
                    : [];
                    
                    $avg = count($validMarks) > 0 ? array_sum($validMarks) / count($validMarks) : 0;
                    $fullMarks = 100; // fallback 
                    if (isset($header[$i]) && preg_match('/\/\s*(\d+)\s*\)?/', $header[$i], $matches)) {
                        $fullMarks = (int) $matches[1];
                    }
                    $percentage = ($fullMarks > 0) ? round(($avg / $fullMarks) * 100) : 0;
                    $html .= '<td><b>' . $percentage . '%</b></td>';
                } elseif ($i == ($totalColumns - 2)) {
                    $validTotals = !empty($colSumArr[$i]) ? $colSumArr[$i] : [];
                    $avgTotal = count($validTotals) > 0 ? array_sum($validTotals) / count($validTotals) : 0;
                    $percentage = ($grandTotal > 0) ? round(($avgTotal / $grandTotal) * 100) : 0;
                    $html .= '<td><b>' . $percentage . '%</b></td>';
                } elseif ($i == ($totalColumns - 1)) {
                    $percentMarks = !empty($colSumArr[$i]) ? $colSumArr[$i] : [];
                    $avgPercent = count($percentMarks) > 0 ? array_sum($percentMarks) / count($percentMarks) : 0;
                    $html .= '<td><b>' . round($avgPercent) . '%</b></td>';
                    $html .= '<td></td>';
                } else {
                    $html .= '<td></td>';
                }
            }
            
            $html .= '</tr>';
            $html .= '</tfoot>';
    
            $html .= '</table>';
    
            //  Signature
            $html .= '<table width="100%" class="signature-table" style="margin-top:25px;">
            <tr>
                <td>Subject Teacher’s Signature</td>
                <td>Academic Director’s Signature</td>
                <td>Principal’s Signature</td>
            </tr>
        </table>';
         // print_r($html);die;
            //  Generate PDF
            $mpdf->WriteHTML($html);
    
            $filename = $json_arr_inputs->exam . '_' . $json_arr_inputs->class . '_' . $json_arr_inputs->section . '.pdf';
            $mpdf->Output($filename, 'D');
        
            
           
        } catch (Exception $e) {
            echo "Error: mPDF is not installed or cannot be loaded. " . $e->getMessage();
           
        }
        
        

      
    }






    public function printCard()
    {

        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('admitcard_template', $this->lang->line('template'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('exam_group_class_batch_exam_student_id[]', $this->lang->line('students'), 'required|trim|xss_clean');
        $data = array();

        if ($this->form_validation->run() == false) {
            $data = array(
                'admitcard_template' => form_error('admitcard_template'),
                'post_exam_id' => form_error('post_exam_id'),
                'post_exam_group_id' => form_error('post_exam_group_id'),
                'exam_group_class_batch_exam_student_id' => form_error('exam_group_class_batch_exam_student_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {
            $post_exam_id = $this->input->post('post_exam_id');
            $post_exam_group_id = $this->input->post('post_exam_group_id');
            $post_class_id = $this->input->post('post_class_id');
            $post_session_id = $this->input->post('post_session_id');
            // print_r($post_exam_group_id);die;
            $students_array = $this->input->post('exam_group_class_batch_exam_student_id');
            $exam = $this->examgroup_model->getExamByID($post_exam_id);
            $data['exam'] = $exam;
            $exam_grades = $this->grade_model->getByExamType($exam->exam_group_type);
            $data['exam_grades'] = $exam_grades;
            $data['admitcard'] = $this->admitcard_model->get($this->input->post('admitcard_template'));
            // $data['exam_subjects'] = $this->batchsubject_model->getExamSubjects($post_exam_id);
            $data['exam_subjects'] = $this->batchsubject_model->getExamSubjectsSchedule($post_exam_id, $post_exam_group_id, $post_class_id, $post_session_id);
            // print_r($data['exam_subjects']);die;
            $data['student_details'] = $this->examstudent_model->getStudentsAdmitCardByExamAndStudentID($students_array, $post_exam_id, $post_session_id);
            // print_r($data['student_details']);die;
            $student_admit_cards = $this->load->view('admin/admitcard/_printadmitcard', $data, true);
            $array = array('status' => '1', 'error' => '', 'page' => $student_admit_cards);
            echo json_encode($array);
        }
    }

    public function admitcard()
    {

        if (!$this->rbac->hasPrivilege('print_admit_card', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/admitcard');
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $admitcard_result = $this->admitcard_model->get();
        $data['admitcardlist'] = $admitcard_result;
        $class = $this->class_model->get();
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        $data['sessionlist'] = $session;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('student'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('admitcard', $this->lang->line('admit') . " " . $this->lang->line('card') . " " . $this->lang->line('template'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

        } else {

            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id = $this->input->post('exam_id');
            $session_id = $this->input->post('session_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $admitcard_template = $this->input->post('admitcard');
            // print_r($class_id);die;
            $data['admitcard_template'] = $admitcard_template;

            $data['studentList'] = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id, null, null);
            // print_r('hii');die;
            $data['examList'] = $this->examgroup_model->getExamByExamGroup($exam_group_id, true);
            $data['class_id'] = $class_id;
            $data['exam_id'] = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
            $data['session_id'] = $session_id;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/admitcard', $data);
        $this->load->view('layout/footer', $data);
    }

    public function marksheet()
    {
        if (!$this->rbac->hasPrivilege('print_marksheet', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/examresult/marksheet');
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        //$marksheet_result = $this->marksheet_model->get();
        //print_r($marksheet_result);exit;
        //$data['marksheetlist'] = $marksheet_result;

        $class = $this->class_model->get();
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        //print_r($session);exit;
        $data['sessionlist'] = $session;
        //$this->form_validation->set_rules('marksheet', $this->lang->line('marksheet'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('student'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        //$this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

        } else {
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id = $this->input->post('exam_id');
            $session_id = $this->input->post('session_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');

            $marksheet_template = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;

            $data['studentList'] = $this->examgroupstudent_model->searchExamStudentsMarkSheet($exam_group_id, $class_id, $section_id, $session_id);
            //print_r($data['studentList']);exit;
            $data['examList'] = $this->examgroup_model->getExamByExamGroup($exam_group_id, true);

            //$data['exam_group_id'] = '63';
            $data['exam_group_id'] = $exam_group_id;
            $data['session_id'] = $session_id;
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
            $data['exam_id'] = $exam_id;
        }
        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/marksheet', $data);
        $this->load->view('layout/footer', $data);
    }
    

    public function printmarksheet()
    {
        $this->form_validation->set_error_delimiters('', '');
        //$this->form_validation->set_rules('post_exam_id', $this->lang->line('exam'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('post_exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'required|trim|xss_clean');
        $this->form_validation->set_rules('exam_group_class_batch_exam_student_id[]', $this->lang->line('students'), 'required|trim|xss_clean');
        $data = array();

        if ($this->form_validation->run() == false) {

            $data = array(
                'post_exam_id' => form_error('post_exam_id'),
                'post_exam_group_id' => form_error('post_exam_group_id'),
                'exam_group_class_batch_exam_student_id' => form_error('exam_group_class_batch_exam_student_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {

            $data['template'] = $this->marksheet_model->get($this->input->post('marksheet_template'));
            $post_exam_group_id = $this->input->post('post_exam_group_id');
            $students_array = $this->input->post('exam_group_class_batch_exam_student_id');
            $session_id = $this->input->post('session_id');
            $sessions = $this->examgroup_model->getSessionById($session_id);
            $class_id = $this->input->post('class_id');
            $classes = $this->examgroup_model->getClassById($class_id);
            $section_id = $this->input->post('section_id');
            $sections = $this->examgroup_model->getSectionsById($section_id);
            $post_exam_group = $this->examgroup_model->getExamByExamGroup($post_exam_group_id, true);
            //echo $post_exam_group_id;exit;
            // print_r($post_exam_group);exit;
            if ($post_exam_group_id == '14' || $post_exam_group_id == '13' || $post_exam_group_id == '15' || $post_exam_group_id == '16') {

                $data['student_marksheet'] = array();

                foreach ($students_array as $key => $val) {
                    $data['marksheet'] = array();
                    $student_list_arr = array($val);
                    foreach ($post_exam_group as $post_exam) {
                        // print_r($post_exam_group);die;
                        $post_exam_id = $post_exam->id;
                        $exam = $this->examgroup_model->getExamByID($post_exam_id);
                        $data['exam'] = $exam;
                        $exam_name = $exam->exam;
                        $data['session'] = $sessions;
                            $data['classes'] =  $classes;
                            $data['sections'] =  $sections;

                        $exam_group_class_batch_exams_id = $exam->id;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $student_list_arr);      
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        if ($marksheet['students'][0]['admission_no'] != '') {
                            $data['student_detail']['admission_no'] = $marksheet['students'][0]['admission_no'];
                        }
                        if ($marksheet['students'][0]['firstname'] != '') {
                            $data['student_detail']['firstname'] = $marksheet['students'][0]['firstname'];
                        }
                        if ($marksheet['students'][0]['lastname'] != '') {
                            $data['student_detail']['lastname'] = $marksheet['students'][0]['lastname'];
                        }
                        if ($marksheet['students'][0]['permanent_address'] != '') {
                            $data['student_detail']['permanent_address'] = $marksheet['students'][0]['permanent_address'];
                        }
                        if ($marksheet['students'][0]['father_name'] != '') {
                            $data['student_detail']['father_name'] = $marksheet['students'][0]['father_name'];
                        }
                        if ($marksheet['students'][0]['mother_name'] != '') {
                            $data['student_detail']['mother_name'] = $marksheet['students'][0]['mother_name'];
                        }
                        if ($marksheet['students'][0]['guardian_phone'] != '') {
                            $data['student_detail']['guardian_phone'] = $marksheet['students'][0]['guardian_phone'];
                        }
                        if ($marksheet['students'][0]['class'] != '') {
                            $data['student_detail']['class'] = $marksheet['classes'][0]['class'];
                        }
                        if ($marksheet['students'][0]['section'] != '') {
                            $data['student_detail']['section'] = $marksheet['classes'][0]['section'];
                        }
                        if ($marksheet['students'][0]['dob'] != '') {
                            $data['student_detail']['dob'] = $marksheet['students'][0]['dob'];
                        }
                        //if ($exam_name == 'Theory - Periodic Assessment 1' || $exam_name == 'Theory - Periodic Assessment 2' || $exam_name == 'Theory - Term 1') {
                        if ($exam_name == 'Theory - Periodic Assessment 1' || $exam_name == 'Theory - Term 1') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                            
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['half_yearly']['theory']["$list->name"][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                            //exit;
                        }
                        //if ($exam_name == 'Theory - Periodic Assessment 3' || $exam_name == 'Theory - Term 2') {
                        if ($exam_name == 'Theory - Periodic Assessment 2' || $exam_name == 'Annual Examination') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                            
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['yearly']['theory'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'Practical - Periodic Assessment 1' || $exam_name == 'Practical - Periodic Assessment 2' || $exam_name == 'Practical - Term 1') {
                            //	                        echo $post_exam_id;
                        //	                        print_r($exam_name);
                        //							print_r($exam_result);
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                            
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['half_yearly']['practical'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        //if ($exam_name == 'Practical - Periodic Assessment 3' || $exam_name == 'Practical - Term 2') {
                        if ($exam_name == 'Practical - Periodic Assessment 2' || $exam_name == 'Practical - Term 2') {
                            if ($post_exam_group_id == '14') {
                                //echo $post_exam_id;
                                //print_r($exam_name);
                                //print_r($exam_result);
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['yearly']['practical'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            } else {
                                foreach ($student_list_arr as $sid) {
                                    $exam_result2 = $this->examresult_model->getStudentResultByExam2($post_exam_id, $sid);
                                }
                                //print_r($exam_result2);
                                foreach ($exam_result2 as $list) {
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['yearly']['practical'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            }

                            //                            foreach ($exam_result as $list) {
                            //                                print_r($list);
                            //                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            //                                $data['marksheet']['yearly']['practical'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            //                            }
                                }

                        if ($exam_name == 'Co Scholastic - Work Education') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                            
                                $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }

                        if ($exam_name == 'Co Scholastic - Health & Physical Education') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                            
                                $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }

                        if ($exam_name == 'Co Scholastic - General Studies') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                            
                                $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                    }
                    $data['student_marksheet'][] = array('student_detail' => $data['student_detail'], 'marksheet' => $data['marksheet']);
                }

                //print_r($data['marksheet']);
                //exit;
                if ($post_exam_group_id == '14') {
                    //Biology
                    $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_14', $data, true);
                } elseif ($post_exam_group_id == '13') {
                    //Math
                    $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_13', $data, true);
                } elseif ($post_exam_group_id == '15') {
                    //Math
                    $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_15', $data, true);
                } elseif ($post_exam_group_id == '16') {
                    //Math
                    $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_15', $data, true);
                }
            } elseif ($post_exam_group_id == '4' || $post_exam_group_id == '19') {

                if ($post_exam_group_id == '4') {
                    // class 9
                    $data['student_marksheet'] = array();

                    foreach ($students_array as $key => $val) {
                        $data['marksheet'] = array();
                        $student_list_arr = array($val);
                        foreach ($post_exam_group as $post_exam) {
                            $post_exam_id = $post_exam->id;
                            $exam = $this->examgroup_model->getExamByID($post_exam_id);
                            $data['exam'] = $exam;
                            $exam_name = $exam->exam;
                            $data['session'] = $sessions;
                            $data['classes'] =  $classes;
                            $data['sections'] =  $sections;
                            // $data['session'] = $exam->session;
                            $exam_group_class_batch_exams_id = $exam->id;
                            $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $student_list_arr);
                            $exam_result = $marksheet['students'][0]['exam_result'];
                            if ($marksheet['students'][0]['admission_no'] != '') {
                                $data['student_detail']['admission_no'] = $marksheet['students'][0]['admission_no'];
                            }
                            if ($marksheet['students'][0]['firstname'] != '') {
                                $data['student_detail']['firstname'] = $marksheet['students'][0]['firstname'];
                            }
                            if ($marksheet['students'][0]['lastname'] != '') {
                                $data['student_detail']['lastname'] = $marksheet['students'][0]['lastname'];
                            }
                            if ($marksheet['students'][0]['permanent_address'] != '') {
                                $data['student_detail']['permanent_address'] = $marksheet['students'][0]['permanent_address'];
                            }
                            if ($marksheet['students'][0]['father_name'] != '') {
                                $data['student_detail']['father_name'] = $marksheet['students'][0]['father_name'];
                            }
                            if ($marksheet['students'][0]['mother_name'] != '') {
                                $data['student_detail']['mother_name'] = $marksheet['students'][0]['mother_name'];
                            }
                            if ($marksheet['students'][0]['guardian_phone'] != '') {
                                $data['student_detail']['guardian_phone'] = $marksheet['students'][0]['guardian_phone'];
                            }
                            if ($marksheet['students'][0]['class'] != '') {
                                $data['student_detail']['class'] = $marksheet['classes'][0]['class'];
                            }
                            if ($marksheet['students'][0]['section'] != '') {
                                $data['student_detail']['section'] = $marksheet['classes'][0]['section'];
                            }
                            if ($marksheet['students'][0]['dob'] != '') {
                                $data['student_detail']['dob'] = $marksheet['students'][0]['dob'];
                            }
                            //if ($exam_name == 'Periodic Assessment 1' || $exam_name == 'Periodic Assessment 2' || $exam_name == 'Term Exam 1') {
                            if ($exam_name == 'Periodic Assessment 1' || $exam_name == 'Term Exam 1') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['half_yearly']['theory']["$list->name"][] = array('id' => $list->id, 'exam_group_class_batch_exams_id' => $list->exam_group_class_batch_exams_id, 'subject_id' => $list->subject_id, 'max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            }
                            if ($exam_name == 'Portfolio 1' || $exam_name == 'Portfolio 2' || $exam_name == 'Portfolio T1') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['half_yearly']['portfolio'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            }
                            if ($exam_name == 'SEA 1' || $exam_name == 'SEA 2' || $exam_name == 'SEA T1') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['half_yearly']['seo'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            }
                            //if ($exam_name == 'Periodic Assessment 3' || $exam_name == 'Term Exam 2') {
                            if ($exam_name == 'Periodic Assessment 2' || $exam_name == 'Term Exam 2') {

                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['yearly']['theory'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            }
                            if ($exam_name == 'Portfolio 3' || $exam_name == 'Portfolio T2') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['yearly']['portfolio'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            }
                            if ($exam_name == 'SEA 3' || $exam_name == 'SEA T2') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['yearly']['seo'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            }
                            if ($exam_name == 'Co Scholastic - Work Education') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                
                                    $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '0');
                                }
                            }

                            if ($exam_name == 'Co Scholastic - Health & Physical Education') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                
                                    $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '0');
                                }
                            }

                            if ($exam_name == 'Co Scholastic - General Studies') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                
                                    $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '0');
                                }
                            }
                            if ($exam_name == 'Discipline - Discipline') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                
                                    $data['marksheet']['co_discipline'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '0');
                                }
                            }
                        }
                        $data['student_marksheet'][] = array('student_detail' => $data['student_detail'], 'marksheet' => $data['marksheet']);
                    }

                    $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_9', $data, true);
                } elseif ($post_exam_group_id == '19') {
                    //class 10
                    $data['student_marksheet'] = array();

                    foreach ($students_array as $key => $val) {
                        $data['marksheet'] = array();
                        $student_list_arr = array($val);
                        //  print_r($post_exam_group);
                        //     exit;
                        foreach ($post_exam_group as $post_exam) {
                            $post_exam_id = $post_exam->id;
                            $exam = $this->examgroup_model->getExamByID($post_exam_id);
                            // print_r($exam);
                            // exit;
                            $data['exam'] = $exam;
                            $exam_name = $exam->exam;
                            $data['session'] = $sessions;
                            $data['classes'] =  $classes;
                            $data['sections'] =  $sections;
                            $exam_group_class_batch_exams_id = $exam->id;
                            //$marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $students_array);
                            $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $student_list_arr);
                            // print_r($marksheet);die;
                            $exam_result = $marksheet['students'][0]['exam_result'];
                            if ($marksheet['students'][0]['admission_no'] != '') {
                                $data['student_detail']['admission_no'] = $marksheet['students'][0]['admission_no'];
                            }
                            if ($marksheet['students'][0]['firstname'] != '') {
                                $data['student_detail']['firstname'] = $marksheet['students'][0]['firstname'];
                            }
                            if ($marksheet['students'][0]['lastname'] != '') {
                                $data['student_detail']['lastname'] = $marksheet['students'][0]['lastname'];
                            }
                            if ($marksheet['students'][0]['permanent_address'] != '') {
                                $data['student_detail']['permanent_address'] = $marksheet['students'][0]['permanent_address'];
                            }
                            if ($marksheet['students'][0]['father_name'] != '') {
                                $data['student_detail']['father_name'] = $marksheet['students'][0]['father_name'];
                            }
                            if ($marksheet['students'][0]['mother_name'] != '') {
                                $data['student_detail']['mother_name'] = $marksheet['students'][0]['mother_name'];
                            }
                            if ($marksheet['students'][0]['guardian_phone'] != '') {
                                $data['student_detail']['guardian_phone'] = $marksheet['students'][0]['guardian_phone'];
                            }
                            if ($marksheet['students'][0]['class'] != '') {
                                $data['student_detail']['class'] = $marksheet['students'][0]['class'];
                            }
                            if ($marksheet['students'][0]['section'] != '') {
                                $data['student_detail']['section'] = $marksheet['students'][0]['section'];
                            }
                            if ($marksheet['students'][0]['dob'] != '') {
                                $data['student_detail']['dob'] = $marksheet['students'][0]['dob'];
                            }
                            //if ($exam_name == 'Periodic Assessment 1' || $exam_name == 'Periodic Assessment 2' || $exam_name == 'Term Exam 1') {
                            if ($exam_name == 'Periodic Assessment 1' || $exam_name == 'Term Exam 1') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                    // print_r($exam_result);
                                    // exit;
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['half_yearly']['theory']["$list->name"][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            }
                            if ($exam_name == 'Portfolio 1' || $exam_name == 'Portfolio 2' || $exam_name == 'Portfolio T1') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['half_yearly']['portfolio'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            }
                            if ($exam_name == 'SEA 1' || $exam_name == 'SEA 2' || $exam_name == 'SEA T1') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['half_yearly']['seo'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            }

                            // print_r($exam_name);
                            //echo '<pre>';
                            //if ($exam_name == 'Periodic Assessment 3' || $exam_name == 'Term Exam 2') {
                            // if ($exam_name == 'Periodic Assessment 2' || $exam_name == 'Term 2' ) {
                            if ($exam_name == 'Periodic Assessment 2' || $exam_name == 'Annual Examination' ) {


                                // exit;
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    // print_r($exam_weightage_obj);
                                    // exit;
                                    $data['marksheet']['yearly']['theory'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            }
                            if ($exam_name == 'Portfolio 3' || $exam_name == 'Portfolio T2') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['yearly']['portfolio'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            }
                            if ($exam_name == 'SEA 3' || $exam_name == 'SEA T2') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['yearly']['seo'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            }
                            if ($exam_name == 'Co Scholastic - Work Education') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                    $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '0');
                                }
                            }

                            if ($exam_name == 'Co Scholastic - Health & Physical Education') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                    $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '0');
                                }
                            }

                            if ($exam_name == 'Co Scholastic - General Studies') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                    $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '0');
                                }
                            }
                            if ($exam_name == 'Discipline - Discipline') {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                    $data['marksheet']['co_discipline'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '0');
                                }
                            }
                        }
                        // exit;
                        $data['student_marksheet'][] = array('student_detail' => $data['student_detail'], 'marksheet' => $data['marksheet']);
                    }
                    // print_r($data['marksheet']);
                    // exit;

                    $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_10', $data, true);
                }


            } elseif ($post_exam_group_id == '9') {


                $data['student_marksheet'] = array();

                foreach ($students_array as $key => $val) {
                    $data['marksheet'] = array();
                    $student_list_arr = array($val);
                    // print_r($post_exam_group);die;
                    foreach ($post_exam_group as $post_exam) {
                        $post_exam_id = $post_exam->id;
                        $exam = $this->examgroup_model->getExamByID($post_exam_id);
                        // print_r($exam);die;
                        $data['exam'] = $exam;
                        $exam_name = $exam->exam;

                        // $data['session'] = $exam->session; 
                         $data['session'] = $sessions;
                            $data['classes'] =  $classes;
                            $data['sections'] =  $sections;
                        $exam_group_class_batch_exams_id = $exam->id;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $student_list_arr);
                        //print_r($student_list_arr);
                        $exam_result = $marksheet['students'][0]['exam_result'];

                        //                        echo $exam_name . ' ____ ';
                            //                        echo $post_exam_id . ' ____ ';
                            //                        echo $post_exam_group_id . ' ____ ';
                            //                        print_r($student_list_arr) . ' ____ ';
                            //
                            //                        foreach ($student_list_arr as $sid) {
                            //                            print_r($this->examresult_model->getStudentResultByExam2($post_exam_id, $sid));
                            //                        }
                            //
                            //                        print_r($exam_result);

                        //    print_r($marksheet);die;

                        if ($marksheet['students'][0]['admission_no'] != '') {
                            $data['student_detail']['admission_no'] = $marksheet['students'][0]['admission_no'];
                        }
                        if ($marksheet['students'][0]['firstname'] != '') {
                            $data['student_detail']['firstname'] = $marksheet['students'][0]['firstname'];
                        }
                        if ($marksheet['students'][0]['lastname'] != '') {
                            $data['student_detail']['lastname'] = $marksheet['students'][0]['lastname'];
                        }
                        if ($marksheet['students'][0]['permanent_address'] != '') {
                            $data['student_detail']['permanent_address'] = $marksheet['students'][0]['permanent_address'];
                        }
                        if ($marksheet['students'][0]['father_name'] != '') {
                            $data['student_detail']['father_name'] = $marksheet['students'][0]['father_name'];
                        }
                        if ($marksheet['students'][0]['mother_name'] != '') {
                            $data['student_detail']['mother_name'] = $marksheet['students'][0]['mother_name'];
                        }
                        if ($marksheet['students'][0]['guardian_phone'] != '') {
                            $data['student_detail']['guardian_phone'] = $marksheet['students'][0]['guardian_phone'];
                        }
                        if ($marksheet['students'][0]['class'] != '') {
                            $data['student_detail']['class'] = $marksheet['classes'][0]['class'];
                        }
                        if ($marksheet['students'][0]['section'] != '') {
                            $data['student_detail']['section'] = $marksheet['classes'][0]['section'];
                        }
                        if ($marksheet['students'][0]['dob'] != '') {
                            $data['student_detail']['dob'] = $marksheet['students'][0]['dob'];
                        }
                        if ($exam_name == 'Theory - Term Exam T1') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['half_yearly']['theory']["$list->name"][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'Final Examination') {
                            foreach ($exam_result as $list) {
                                // print_r($exam_result);die;
                                if (!is_object($list)) {
                                    continue;
                                }
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['yearly']['theory']["$list->name"][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                          
                            }
                        }
                        // print_r( $data['marksheet']['yearly']['theory']);die;
                        if ($exam_name == 'Theory - Periodic Test 1') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['half_yearly']['periodic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }

                        if ($exam_name == 'SEA 1' || $exam_name == 'SEA T1') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['half_yearly']['sea'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'Portfolio 1' || $exam_name == 'Portfolio T1') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['half_yearly']['portfolio'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        // if ($exam_name == 'Term 2') {
                        //     foreach ($exam_result as $list) {
                        //         if (!is_object($list)) {
                        //             continue;
                        //         }
                        //         $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                        //         $data['marksheet']['yearly']['theory']["$list->name"][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                        //     }
                        // }

                        if ($exam_name == 'Theory - Periodic Test 2') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['yearly']['periodic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }

                        if ($exam_name == 'SEA 2' || $exam_name == 'SEA T2') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['yearly']['sea'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'Portfolio 2' || $exam_name == 'Portfolio T2') {
                            foreach ($student_list_arr as $sid) {
                                $exam_result2 = $this->examresult_model->getStudentResultByExam2($post_exam_id, $sid);
                            }
                            foreach ($exam_result2 as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['yearly']['portfolio'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'Co Scholastic - Work Education') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '0');
                            }
                        }

                        if ($exam_name == 'Co Scholastic - Health & Physical Education') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '0');
                            }
                        }

                        if ($exam_name == 'Co Scholastic - Art Education') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '0');
                            }
                        }
                        if ($exam_name == 'Discipline - Discipline') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $data['marksheet']['co_discipline'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '0');
                            }
                        }
                    }
                    $data['student_marksheet'][] = array('student_detail' => $data['student_detail'], 'marksheet' => $data['marksheet']);
                }
                // print_r( $data['marksheet']['yearly']['theory']);die;

                // print_r($data['student_marksheet']);exit;
                $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_6_9', $data, true);
            } elseif ($post_exam_group_id == '2') {
                $data['student_marksheet'] = array();

                $examName = [];
                $exam_groupids = [];
                foreach ($students_array as $key => $val) {
                    $data['marksheet'] = array();
                    $student_list_arr = array($val);
                    // print_r($post_exam_group);die;

                    foreach ($post_exam_group as $post_exam) {
                        $post_exam_id = $post_exam->id;
                        $exam = $this->examgroup_model->getExamByID($post_exam_id);
                        // print_r($exam);die;
                        $examName[] = $exam;
                        $exam_groupids[] = $post_exam_id;
                        $data['exam'] = $exam;
                        $data['session'] = $sessions;
                        $data['classes'] =  $classes;
                        $data['sections'] =  $sections;
                        $exam_name = $exam->exam;
                        //echo'/';
                        $exam_group_class_batch_exams_id = $exam->id;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $student_list_arr);
                        //                        echo 'ExamID ' . $post_exam_id;
                        //                        die();


                        // print_r($marksheet);die;
                        //$exam_result=$data['marksheet']=array();
                        $exam_result = $marksheet['students'][0]['exam_result'];

                        //if(isset($marksheet['students'][0]['exam_result']))
                        error_reporting(E_ALL);
                        ini_set('display_errors', 1);
                        ini_set('display_startup_errors', 1);

                        if (!empty($marksheet['students'][0]['admission_no'])) {
                            $data['student_detail']['admission_no'] = $marksheet['students'][0]['admission_no'];
                        }
                        if (!empty($marksheet['students'][0]['firstname'])) {
                            $data['student_detail']['firstname'] = $marksheet['students'][0]['firstname'];
                        }
                        if (!empty($marksheet['students'][0]['lastname'])) {
                            $data['student_detail']['lastname'] = $marksheet['students'][0]['lastname'];
                        } 
                        // print_r($data['student_detail']['lastname']);die;
                        if (!empty($marksheet['students'][0]['permanent_address'] )) {
                            $data['student_detail']['permanent_address'] = $marksheet['students'][0]['permanent_address'];
                        }
                        if (!empty($marksheet['students'][0]['father_name'])) {
                            $data['student_detail']['father_name'] = $marksheet['students'][0]['father_name'];
                        }
                        if (!empty($marksheet['students'][0]['mother_name'])) {
                            $data['student_detail']['mother_name'] = $marksheet['students'][0]['mother_name'];
                        }
                        if (!empty($marksheet['students'][0]['guardian_phone'])) {
                            $data['student_detail']['guardian_phone'] = $marksheet['students'][0]['guardian_phone'];
                        }
                        if (!empty($marksheet['students'][0]['class'])) {
                            $data['student_detail']['class'] = $marksheet['classes'][0]['class'];
                        }
                        if (!empty($marksheet['students'][0]['section'])) {
                            $data['student_detail']['section'] = $marksheet['classes'][0]['section'];
                        }
                        if (!empty($marksheet['students'][0]['dob'])) {
                            $data['student_detail']['dob'] = $marksheet['students'][0]['dob'];
                        }

                        if ($exam_name == 'Term 1' || $exam_name == 'Term 2' || $exam_name == 'Term 3') {

                            // print_r($exam_result);die;

                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                // print_r($list->exam_group_class_batch_exams_id);die;

                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                if ($exam_weightage_obj->exam_weightage == '') {
                                    $exam_weightage = 0;
                                } else {
                                    $exam_weightage = $exam_weightage_obj->exam_weightage;
                                }
                                $data['marksheet']['yearly']['theory'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage);
                            }

                        }

                        if ($exam_name == 'Co Scholastic - Work Education') {

                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }

                                if ($list->name != '')
                                    $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '');
                            }
                        }

                        if ($exam_name == 'Co Scholastic - Health & Physical Education') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                if ($list->name != '')
                                    $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '');
                            }
                        }

                        if ($exam_name == 'Co Scholastic - Art Education') {
                            foreach ($exam_result as $list) {
                                // print_r($list);die;
                                if (!is_object($list)) {
                                    continue;
                                }
                                if ($list->name != '')
                                    $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '');
                            }
                        }
                        if ($exam_name == 'Discipline - Discipline') {

                            if (isset($exam_result) && is_array($exam_result)) {
                        
                                foreach ($exam_result as $key => $value) {
                        
                                    // Only process exam_result_* arrays
                                    if (strpos($key, 'exam_result_') !== false && is_array($value)) {
                        
                                        foreach ($value as $list) {
                        
                                            if (!is_object($list)) {
                                                continue;
                                            }
                        
                                            if (!empty($list->name)) {
                                                $data['marksheet']['co_scholastic'][$list->name][] = array(
                                                    'max_marks' => $list->max_marks ?? '',
                                                    'get_marks' => $list->get_marks ?? '',
                                                    'exam_weightage' => ''
                                                );
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }

                    
                    $data['student_marksheet'][] = array('student_detail' => $data['student_detail'], 'marksheet' => $data['marksheet']);
                }
                // echo '<pre>';
                // print_r($data['marksheet']['co_scholastic']);die;
                // echo "<pre>";

                // exit;
                $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_1_5', $data, true);
            } elseif ($post_exam_group_id == '1') {
                $data['student_marksheet'] = array();
                foreach ($students_array as $key => $val) {
                    $data['marksheet'] = array();
                    $student_list_arr = array($val);
                    foreach ($post_exam_group as $post_exam) {
                        $post_exam_id = $post_exam->id;
                        $exam = $this->examgroup_model->getExamByID($post_exam_id);
                        //print_r($exam);
                        $data['exam'] = $exam;
                        // $data['session'] = $exam->session;
                        $data['session'] = $sessions;
                        $data['classes'] =  $classes;
                        $data['sections'] =  $sections;
                        $exam_name = $exam->exam;
                        $exam_group_class_batch_exams_id = $exam->id;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $student_list_arr);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        // print_r($exam_result = $marksheet['students'][0]);exit;
                        if (!empty($marksheet['students']) && !empty($marksheet['students'][0]['admission_no'])) {
                            $data['student_detail']['admission_no'] = $marksheet['students'][0]['admission_no'];
                        }
                        if (!empty($marksheet['students'][0]['firstname']) ){
                            $data['student_detail']['firstname'] = $marksheet['students'][0]['firstname'];
                        }
                        if (!empty($marksheet['students'][0]['lastname'])) {
                            $data['student_detail']['lastname'] = $marksheet['students'][0]['lastname'];
                        }
                        if (!empty($marksheet['students'][0]['permanent_address'])) {
                            $data['student_detail']['permanent_address'] = $marksheet['students'][0]['permanent_address'];
                        }
                        if (!empty($marksheet['students'][0]['father_name'])) {
                            $data['student_detail']['father_name'] = $marksheet['students'][0]['father_name'];
                        }
                        if (!empty($marksheet['students'][0]['mother_name'])) {
                            $data['student_detail']['mother_name'] = $marksheet['students'][0]['mother_name'];
                        }
                        if (!empty($marksheet['students'][0]['guardian_phone'])) {
                            $data['student_detail']['guardian_phone'] = $marksheet['students'][0]['guardian_phone'];
                        }
                        if (!empty($marksheet['students'][0]['class'])) {
                            $data['student_detail']['class'] = $marksheet['classes'][0]['class'];
                        }
                        if (!empty($marksheet['students'][0]['section'])) {
                            $data['student_detail']['section'] = $marksheet['classes'][0]['section'];
                        }
                        if (!empty($marksheet['students'][0]['dob'])) {
                            $data['student_detail']['dob'] = $marksheet['students'][0]['dob'];
                        }
                        if ($exam_name == 'TERM 1' || $exam_name == 'TERM 2' || $exam_name == 'TERM 3') {
                            if ($exam_name == 'TERM 3') {

                                foreach ($student_list_arr as $sid) {
                                    $exam_result2 = $this->examresult_model->getStudentResultByExam2($post_exam_id, $sid);
                                }
                                foreach ($exam_result2 as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['yearly']['theory'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }

                                //								foreach ($exam_result as $list2) {
                                    //									foreach ($list2 as $list) {
                                    //										$exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    //										$data['marksheet']['yearly']['theory'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                    //									}
                                    //								}
                            } else {
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['yearly']['theory'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            }
                        }
                        if ($exam_name == 'Co Scholastic - Work Education') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                if ($list->name != '')
                                    $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '');
                            }
                        }

                        if ($exam_name == 'Co Scholastic - Health & Physical Education') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                if ($list->name != '')
                                    $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '');
                            }
                        }

                        if ($exam_name == 'Co Scholastic - Art Education') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                if ($list->name != '')
                                    $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '');
                            }
                        }
                        if ($exam_name == 'Discipline - Discipline') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                if ($list->name != '')
                                    $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => '');
                            }
                        }
                    }
                    $data['student_marksheet'][] = array('student_detail' => $data['student_detail'], 'marksheet' => $data['marksheet']);
                }

                //print_r($data['student_marksheet']);
                //exit;
                $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_Pre_Primary', $data, true);
            } elseif ($post_exam_group_id == '20') {
                $data['student_marksheet'] = array();
                foreach ($students_array as $key => $val) {
                    $data['marksheet'] = array();
                    $student_list_arr = array($val);
                    foreach ($post_exam_group as $post_exam) {
                        $post_exam_id = $post_exam->id;
                        $exam = $this->examgroup_model->getExamByID($post_exam_id);
                        //print_r($exam);
                        $data['exam'] = $exam;
                        $data['session'] = $sessions;
                        $data['classes'] =  $classes;
                        $data['sections'] =  $sections;
                        $exam_name = $exam->exam;
                        $exam_group_class_batch_exams_id = $exam->id;
                        $marksheet = $this->examresult_model->getExamResults($post_exam_id, $post_exam_group_id, $student_list_arr);
                        $exam_result = $marksheet['students'][0]['exam_result'];
                        //print_r($exam_result = $marksheet['students'][0]);exit;
                        if ($marksheet['students'][0]['admission_no'] != '') {
                            $data['student_detail']['admission_no'] = $marksheet['students'][0]['admission_no'];
                        }
                        if ($marksheet['students'][0]['firstname'] != '') {
                            $data['student_detail']['firstname'] = $marksheet['students'][0]['firstname'];
                        }
                        if ($marksheet['students'][0]['lastname'] != '') {
                            $data['student_detail']['lastname'] = $marksheet['students'][0]['lastname'];
                        }
                        if ($marksheet['students'][0]['permanent_address'] != '') {
                            $data['student_detail']['permanent_address'] = $marksheet['students'][0]['permanent_address'];
                        }
                        if ($marksheet['students'][0]['father_name'] != '') {
                            $data['student_detail']['father_name'] = $marksheet['students'][0]['father_name'];
                        }
                        if ($marksheet['students'][0]['mother_name'] != '') {
                            $data['student_detail']['mother_name'] = $marksheet['students'][0]['mother_name'];
                        }
                        if ($marksheet['students'][0]['guardian_phone'] != '') {
                            $data['student_detail']['guardian_phone'] = $marksheet['students'][0]['guardian_phone'];
                        }
                        if ($marksheet['students'][0]['class'] != '') {
                            $data['student_detail']['class'] = $marksheet['classes'][0]['class'];
                        }
                        if ($marksheet['students'][0]['section'] != '') {
                            $data['student_detail']['section'] = $marksheet['classes'][0]['section'];
                        }
                        if ($marksheet['students'][0]['dob'] != '') {
                            $data['student_detail']['dob'] = $marksheet['students'][0]['dob'];
                        }

                        //if ($exam_name == 'Theory - Periodic Assessment 1' || $exam_name == 'Theory - Periodic Assessment 2' || $exam_name == 'Theory - Term 1') {
                        if ($exam_name == 'Theory - Periodic Assessment 1' || $exam_name == 'Theory - Term 1') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['half_yearly']['theory']["$list->name"][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                            //exit;
                        }
                        //if ($exam_name == 'Theory - Periodic Assessment 3' || $exam_name == 'Theory - Term 2') {
                        if ($exam_name == 'Theory - Periodic Assessment 2' || $exam_name == 'Annual Examination') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['yearly']['theory'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        if ($exam_name == 'Practical - Periodic Assessment 1' || $exam_name == 'Practical - Periodic Assessment 2' || $exam_name == 'Practical - Term 1') {
                            //	                        echo $post_exam_id;
                    //	                        print_r($exam_name);
                    //							print_r($exam_result);
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                $data['marksheet']['half_yearly']['practical'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                        //if ($exam_name == 'Practical - Periodic Assessment 3' || $exam_name == 'Practical - Term 2') {
                        if ($exam_name == 'Practical - Periodic Assessment 2' || $exam_name == 'Practical - Term 2') {
                            if ($post_exam_group_id == '14') {
                                //echo $post_exam_id;
                                //print_r($exam_name);
                                //print_r($exam_result);
                                foreach ($exam_result as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['yearly']['practical'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            } else {
                                foreach ($student_list_arr as $sid) {
                                    $exam_result2 = $this->examresult_model->getStudentResultByExam2($post_exam_id, $sid);
                                }
                                //print_r($exam_result2);
                                foreach ($exam_result2 as $list) {
                                    if (!is_object($list)) {
                                        continue;
                                    }
                                    $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                                    $data['marksheet']['yearly']['practical'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                                }
                            }

                            //                            foreach ($exam_result as $list) {
                            //                                print_r($list);
                            //                                $exam_weightage_obj = $this->examgroup_model->getExamGroupConnectionBy_exam_group_class_batch_exams_id($list->exam_group_class_batch_exams_id);
                            //                                $data['marksheet']['yearly']['practical'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            //                            }
                        }

                        if ($exam_name == 'Co Scholastic - Work Education') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }

                        if ($exam_name == 'Co Scholastic - Health & Physical Education') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }

                        if ($exam_name == 'Co Scholastic - General Studies') {
                            foreach ($exam_result as $list) {
                                if (!is_object($list)) {
                                    continue;
                                }
                                $data['marksheet']['co_scholastic'][$list->name][] = array('max_marks' => $list->max_marks, 'get_marks' => $list->get_marks, 'exam_weightage' => $exam_weightage_obj->exam_weightage);
                            }
                        }
                    }
                    $data['student_marksheet'][] = array('student_detail' => $data['student_detail'], 'marksheet' => $data['marksheet']);
                }

                //print_r($data['student_marksheet']);
                //exit;
                $student_exam_page = $this->load->view('admin/examresult/_printmarksheet_20', $data, true);
            }
            // exit('2');

            $array = array('status' => '1', 'error' => '', 'page' => $student_exam_page);
            echo json_encode($array);
        }
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('exam_result', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Examinations');
        $this->session->set_userdata('sub_menu', 'Examinations/Examresult');
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $marksheet_result = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;

        $class = $this->class_model->get();
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        $data['is_super_admin'] = isset($this->session->userdata('admin')['roles']['Super Admin']) ? 1 : 0;
        $data['sessionlist'] = $session;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

        } else {

            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id = $this->input->post('exam_id');
            $session_id = $this->input->post('session_id');
            $sessions = $this->session_model->get($session_id);

            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $student_status = $this->input->post('student_status');

            $marksheet_template = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;
            $exam_details = $this->examgroup_model->getExamByID($exam_id);

            $studentList = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id, $student_status, null);


            $exam_subjects = $this->batchsubject_model->getExamSubjects($exam_id);
            $data['subjectList'] = $exam_subjects;

            if (!empty($studentList)) {

                foreach ($studentList as $student_key => $student_value) {
                    $studentList[$student_key]->subject_results = $this->examresult_model->getStudentResultByExam($exam_id, $student_value->exam_group_class_batch_exam_student_id);
                    $std_session = $this->examresult_model->getStudentSession($session_id, $student_value->student_id);
                    $due_date = $this->checkDueFee($std_session->id);
                    $studentList[$student_key]->allow_date_view_result = date('Y-m-d', strtotime($due_date));
                }
            }

            $data['studentList'] = $studentList;

            $exam_grades = $this->grade_model->getByExamType($exam_details->exam_group_type);
            $data['exam_grades'] = $exam_grades;
            $data['exam_details'] = $exam_details;
            $data['exam_id'] = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
            $data['session_name'] = $sessions['session'];

        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/index', $data);
        $this->load->view('layout/footer', $data);
    }

    private function checkDueFee($student_session_id)
    {
        $student_due_fee = $this->studentfeemaster_model->getStudentFees($student_session_id, null);
        $total_amount = 0;
        $total_due_fee = 0;
        $total_deposite_amount = 0;
        $total_fine_amount = 0;
        $total_discount_amount = 0;
        $total_balance_amount = 0;
        $alot_fee_discount = 0;
        $old_due_date = date('Y-m-d', strtotime('+1 day'));
        if (sizeof($student_due_fee) > 0) {
            foreach ($student_due_fee as $key => $fee) {
                foreach ($fee->fees as $fee_key => $fee_value) {
                    $fee_paid = 0;
                    $fee_discount = 0;
                    $fee_fine = 0;

                    if (!empty($fee_value->amount_detail)) {
                        $fee_deposits = json_decode(($fee_value->amount_detail));

                        foreach ($fee_deposits as $fee_deposits_key => $fee_deposits_value) {
                            $fee_paid = $fee_paid + $fee_deposits_value->amount;
                            $fee_discount = $fee_discount + $fee_deposits_value->amount_discount;
                            $fee_fine = $fee_fine + $fee_deposits_value->amount_fine;
                        }
                    }
                    $total_amount = $total_amount + $fee_value->amount;
                    $total_discount_amount = $total_discount_amount + $fee_discount;
                    $total_deposite_amount = $total_deposite_amount + $fee_paid;
                    $total_fine_amount = $total_fine_amount + $fee_fine;
                    $feetype_balance = $fee_value->amount - ($fee_paid + $fee_discount);
                    $total_balance_amount = $total_balance_amount + $feetype_balance;
                    if ($feetype_balance > 0 && $fee_value->due_date !== '0000-00-00' && strtotime($fee_value->due_date) < strtotime(date('Y-m-d'))) {
                        $total_due_fee += $feetype_balance;
                        if (!empty($old_due_date) && strtotime($old_due_date) > strtotime($fee_value->due_date)) {
                            $old_due_date = $fee_value->due_date;
                        } elseif (empty($old_due_date)) {
                            $old_due_date = $fee_value->due_date;
                        }
                        // return $fee_value->due_date;
                    }
                }
            }
        }
        return $old_due_date;
    }

    public function getStudentByClassBatch()
    {
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $session_id = $this->input->post('session_id');
        $data['studentList'] = $this->examgroupstudent_model->searchStudentByClassSectionSession($class_id, $section_id, $session_id);
        echo json_encode($data);
    }

    public function getExamGroupByStudent()
    {
        $student_id = $this->input->post('student_id');

        $data['examgrouplist'] = $this->examgroup_model->getExamGroupByStudent($student_id);
        echo $this->db->last_query();
        die;
        echo json_encode($data);
    }

    public function studentresult()
    {
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('exam_group_id', 'exam_group_id', 'required|trim|xss_clean');
        $this->form_validation->set_rules('student_id', 'student_id', 'required|trim|xss_clean');

        if ($this->form_validation->run() == false) {
            $data = array(
                'exam_group_id' => form_error('exam_group_id'),
                'student_id' => form_error('student_id'),
            );
            $array = array('status' => 0, 'error' => $data);
            echo json_encode($array);
        } else {

            $student_id = $this->input->post('student_id');
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_group_exam_id = $this->input->post('exam_id');

            $examresult = array();
            $exam_grades = array();
            if ($exam_group_exam_id != "") {
                $examresult = $this->examgroup_model->getExamResultDetailStudent($exam_group_exam_id, $exam_group_id, $student_id);

                $data['examresult'] = $examresult;
                $exam_grades = $this->grade_model->getByExamType($examresult->exam_type);
                $data['exam_grades'] = $exam_grades;
                $examresult = $this->load->view('admin/examresult/_getExam', $data, true);
            } else {
                $exam_group = $this->examgroup_model->get($exam_group_id);
                $data['exam_group'] = $exam_group;

                $exam_grades = $this->grade_model->getByExamType($exam_group->exam_type);
                $data['exam_grades'] = $exam_grades;

                $exam_result = $this->examgroup_model->getExamGroupExamsResultByStudentID($exam_group_id, $student_id);
                $data['examresult'] = $exam_result;
                $exam_connections = $this->examgroup_model->getExamGroupConnection($exam_group_id);
                $data['exam_connections'] = $exam_connections;
                $examresult = $this->load->view('admin/examresult/_getExamGroupResult', $data, true);
            }

            $data['exam_grades'] = $exam_grades;

            $array = array('status' => '1', 'result' => $examresult, 'message' => $this->lang->line('success_message'));
            echo json_encode($array);
        }
    }

    public function getStudentCurrentResult()
    {
        $this->form_validation->set_rules('student_session_id', $this->lang->line('student') . " " . $this->lang->line('id'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'student_session_id' => form_error('student_session_id'),
            );

            $array = array('status' => 0, 'error' => $msg);
        } else {
            $student_session_id = $this->input->post('student_session_id');
            $data['exam_grades'] = $this->grade_model->get();
            $exam_groups_attempt = $this->examgroup_model->getExamGroupByStudentSession($student_session_id);

            $data['exam_groups_attempt'] = $exam_groups_attempt;
            $examresult = $this->load->view('admin/examresult/_getExamGroupResult', $data, true);
            $array = array('status' => 1, 'error' => '', 'result' => $examresult);
        }
        echo json_encode($array);
    }

    public function generatemarksheet()
    {
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam') . " " . $this->lang->line('id'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('check[]', $this->lang->line('students'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

            $msg = array(
                'exam_id' => form_error('exam_id'),
                'check' => form_error('check'),
            );

            $array = array('status' => 0, 'error' => $msg);
        } else {
            echo "<pre/>";
            $exam_id = $this->input->post('exam_id');
            $students = $this->input->post('check');
            $exam = $this->examgroup_model->getExamByID($exam_id);
            $exam_id = $exam->id;
            $students_result = array();
            if (!empty($students)) {
                foreach ($students as $student_key => $student_value) {
                    print_r($student_value);
                    exit();

                    $students_result[] = $this->examresult_model->getStudentExamResult($exam_id, $student_value);
                }
            }
            print_r($students_result);
            exit();

            exit();
        }
        echo json_encode($array);
    }

    public function rankreport()
    {
        if (!$this->rbac->hasPrivilege('rank_report', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'Reports');
        $this->session->set_userdata('sub_menu', 'Reports/examinations');
        $this->session->set_userdata('subsub_menu', 'Reports/examinations/rankreport');
        $examgroup_result = $this->examgroup_model->get();
        $data['examgrouplist'] = $examgroup_result;

        $marksheet_result = $this->marksheet_model->get();
        $data['marksheetlist'] = $marksheet_result;

        $class = $this->class_model->get();
        $data['title'] = 'Add Batch';
        $data['title_list'] = 'Recent Batch';
        $data['examType'] = $this->exam_type;
        $data['classlist'] = $class;
        $session = $this->session_model->get();
        $data['is_super_admin'] = isset($this->session->userdata('admin')['roles']['Super Admin']) ? 1 : 0;
        $data['sessionlist'] = $session;
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('session_id', $this->lang->line('session'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_group_id', $this->lang->line('exam') . " " . $this->lang->line('group'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

        } else {
            $exam_group_id = $this->input->post('exam_group_id');
            $exam_id = $this->input->post('exam_id');
            $session_id = $this->input->post('session_id');
            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $student_status = $this->input->post('student_status');

            $marksheet_template = $this->input->post('marksheet');
            $data['marksheet_template'] = $marksheet_template;
            $exam_details = $this->examgroup_model->getExamByID($exam_id);

            $studentList = $this->examgroupstudent_model->searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id, $student_status, null);
            $exam_subjects = $this->batchsubject_model->getExamSubjects($exam_id);
            $data['subjectList'] = $exam_subjects;

            if (!empty($studentList)) {
                foreach ($studentList as $student_key => $student_value) {
                    $studentList[$student_key]->subject_results = $this->examresult_model->getStudentResultByExam($exam_id, $student_value->exam_group_class_batch_exam_student_id);
                    $std_session = $this->examresult_model->getStudentSession($session_id, $student_value->student_id);
                    $due_date = $this->checkDueFee($std_session->id);
                    $studentList[$student_key]->allow_date_view_result = date('Y-m-d', strtotime($due_date));
                }
            }

            $data['studentList'] = $studentList;

            $exam_grades = $this->grade_model->getByExamType($exam_details->exam_group_type);
            $data['exam_grades'] = $exam_grades;
            $data['exam_details'] = $exam_details;
            $data['exam_id'] = $exam_id;
            $data['exam_group_id'] = $exam_group_id;
        }

        $this->load->view('layout/header', $data);
        $this->load->view('admin/examresult/rankreport', $data);
        $this->load->view('layout/footer', $data);
    }

}

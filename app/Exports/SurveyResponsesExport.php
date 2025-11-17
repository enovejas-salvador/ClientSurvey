<?php

namespace App\Exports;

use App\Models\Client;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SurveyResponsesExport implements FromCollection, WithHeadings, WithStyles
{
    protected $query;

    public function __construct($query)
    {
        $this->query = $query;
    }
    protected $questionOrder = [
        'CC1: Which of the following best describes your awareness of the CC?',
        'CC2: If aware of CC (answered 1-3 in CC1), would you say that the C of this office was…',
        'CC3: If aware of CC (answered options 1-3 in CC1), how much did the CC help you in your transaction?',
        'I am satisfied with the service that I availed.',
        'I spent a reasonable amount of time for my transaction.',
        'The office followed the transaction’s requirements and steps based on the information provided.',
        'The steps (including payment) I needed to do for my transaction were easy and simple.',
        'I easily found information about my transaction from the office or its website.',
        'I paid a reasonable amount of fees for my transaction.',
        'I feel the office was fair to everyone, or walang palakasan, during my transaction.',
        'I was treated courteously by the staff, and (if asked for help) the staff was helpful.',
        'I got what I needed from the government office, or (if denied) denial of request was sufficiently explained to me.',
    ];

    public function collection()
    {
        // Load survey responses and inquiries
        $clients = $this->query->with(['surveyResponses', 'inquiries'])->get();

        // Rating numeric -> text mapping
        $ratingMap = [
            5 => 'Strongly Agree',
            4 => 'Agree',
            3 => 'Neither Agree or Disagree',
            2 => 'Disagree',
            1 => 'Strongly Disagree',
            0 => 'Not Applicable',
        ];

        $data = [];

        foreach ($clients as $client) {
            $row = [
                'Client ID' => $client->id,
                'Email' => $client->email,
                'Contact Number' => $client->contact_number,
                'Sex' => $client->sex,
                'Region' => $client->region,
                'Client Type' => $client->client_type,
                'Survey Type' => $client->choice,
                'Specific Service' => $client->specific_service,
                'Date Submitted' => $client->created_at->format('Y-m-d H:i:s'),
            ];

            // Initialize all question columns as empty
            foreach ($this->questionOrder as $question) {
                $row[$question] = '';
            }

            // Fill in survey responses
            foreach ($client->surveyResponses as $response) {
                if (in_array($response->question, $this->questionOrder)) {
                    $row[$response->question] = $response->rating !== null
                        ? ($ratingMap[$response->rating] ?? $response->answer)
                        : $response->answer;
                }
            }

            // Combine all inquiries into a single cell separated by " | "
            $row['Inquiries'] = $client->inquiries->pluck('details')->implode(' | ');

            $data[] = $row;
        }

        return collect($data);
    }

    public function headings(): array
    {
        $headings = [
            'Client ID',
            'Email',
            'Contact Number',
            'Sex',
            'Region',
            'Client Type',
            'Service Type',
            'Specific Service',
            'Date Submitted',
        ];

        // Add survey questions + inquiries column
        return array_merge($headings, $this->questionOrder, ['Inquiries']);
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();

        // Header row bold & centered
        $sheet->getStyle("A1:{$highestColumn}1")->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Wrap text for all cells
        $sheet->getStyle("A1:{$highestColumn}{$highestRow}")
            ->getAlignment()
            ->setWrapText(true);

        // Left-align text, right-align Client ID
        foreach (range('A', $highestColumn) as $column) {
            if ($column === 'A') {
                $sheet->getStyle("{$column}2:{$column}{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT)
                    ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);
            } else {
                $sheet->getStyle("{$column}2:{$column}{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT)
                    ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);
            }
        }

        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(10);
        $sheet->getColumnDimension('B')->setWidth(35);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(10);
        $sheet->getColumnDimension('E')->setWidth(25);
        $sheet->getColumnDimension('F')->setWidth(15);
        $sheet->getColumnDimension('G')->setWidth(15);
        $sheet->getColumnDimension('H')->setWidth(35);
        $sheet->getColumnDimension('I')->setWidth(20);

        // Survey question columns
        $colIndex = 10; // Column J onward
        foreach ($this->questionOrder as $question) {
            $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
            $sheet->getColumnDimension($columnLetter)->setWidth(30);
            $colIndex++;
        }

        // Inquiries column width
        $inquiryColLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
        $sheet->getColumnDimension($inquiryColLetter)->setWidth(50);

        return [];
    }
}

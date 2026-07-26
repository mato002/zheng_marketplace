<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminTable;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataExportController extends Controller
{
    public function __invoke(Request $request, string $resource, string $format)
    {
        abort_unless(in_array($resource, AdminTable::resources(), true), 404);
        abort_unless(in_array($format, ['csv', 'pdf'], true), 404);

        $columns = AdminTable::columns($resource);
        $rows = AdminTable::query($resource, $request)
            ->latest()
            ->limit(10000)
            ->get();
        $filename = $resource.'-'.now()->format('Y-m-d-His').'.'.$format;

        if ($format === 'csv') {
            return $this->csv($filename, $columns, $rows);
        }

        return Pdf::loadView('admin.exports.table', [
            'title' => AdminTable::label($resource),
            'columns' => $columns,
            'rows' => $rows,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape')->download($filename);
    }

    private function csv(string $filename, array $columns, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($columns, $rows) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, array_keys($columns));

            foreach ($rows as $row) {
                fputcsv($output, array_map(
                    fn ($resolver) => $this->safeCsvValue(AdminTable::value($row, $resolver)),
                    array_values($columns)
                ));
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function safeCsvValue(mixed $value): string
    {
        $value = strip_tags((string) $value);

        return preg_match('/^[=+\-@]/', $value) ? "'".$value : $value;
    }
}

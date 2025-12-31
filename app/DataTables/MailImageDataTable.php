<?php

namespace App\DataTables;

use App\Models\MailImage;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class MailImageDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<MailImage> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function (MailImage $mailImage) {
                $action = [
                    "<a href='".route('mail-images.show', $mailImage)."' class='btn btn-sm btn-primary' title='View'><i class='bi bi-eye-fill'></i></a>",
                    "<a href='".route('mail-images.edit', $mailImage)."' class='btn btn-sm btn-warning' title='Edit'><i class='bi bi-pencil-fill'></i></a>",
                    "<form method='POST' action='".route('mail-images.destroy', $mailImage)."' style='display: inline;' onsubmit='return confirm(\"Are you sure you want to delete this template?\");'>".
                        csrf_field().
                        method_field('DELETE').
                        "<button type='submit' class='btn btn-sm btn-danger' title='Delete'><i class='bi bi-trash-fill'></i></button>".
                    "</form>"
                ];

                return implode(' ', $action);
            })
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<MailImage>
     */
    public function query(MailImage $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('mailimage-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->orderBy(1)
                    ->selectStyleSingle()
                    ->buttons([
                        Button::make('print'),
                        Button::make('reset'),
                        Button::make('reload')
                    ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('action')
                  ->exportable(false)
                  ->printable(false)
                  ->width(120)
                  ->addClass('text-center'),
            Column::make('title'),
//            Column::make('publish_at'),
            Column::make('created_at'),
            Column::make('updated_at'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'MailImage_' . date('YmdHis');
    }
}

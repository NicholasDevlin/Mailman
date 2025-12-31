@extends('layouts.app')

@push('styles')
    <style>
        .draggable-overlay {
            z-index: 10;
        }

        #preview-image {
            display: block;
            max-width: 100%;
            height: auto;
        }
    </style>
@endpush

@section('title', 'Edit Gambar Email')

@section('content')
    <div id="content" class="container">
        {{ html()->modelForm($mailImage, 'PUT', route('mail-images.update', $mailImage))->acceptsFiles()->autocomplete(false)->open() }}

        <div class="row">
            <div class="col-6 mb-3">
                @php
                    $label = 'Nama';
                    $name = 'title';
                @endphp

                {{ html()->label($label, $name) }}
                {{ html()->text($name)->class('form-control' . ($errors->has($name) ? ' is-invalid' : '')) }}

                @error($name)
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-6 mb-3">
                @php
                    $label = 'Tanggal Publikasi';
                    $name = 'published_at';
                @endphp

                {{ html()->label($label, $name) }}
                {{ html()->datetime($name)->class('form-control' . ($errors->has($name) ? ' is-invalid' : '')) }}

                @error($name)
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="col mb-3">
                <div class="row mb-3">
                    <div class="col">
                        @php
                            $label = 'Gambar Pilihan';
                            $name = 'image_path';
                        @endphp

                        {{ html()->label($label, $name) }}
                        <small class="text-muted">(Kosongkan jika tidak ingin mengubah gambar)</small>
                        {{ html()->file($name)->class('form-control' . ($errors->has($name) ? ' is-invalid' : '')) }}

                        @error($name)
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div id="image-container" class="p-0" style="position: relative; display: inline-block;">
                            @if($mailImage->image_path)
                                <img id="preview-image" 
                                     src="{{ asset('storage/' . \App\Models\MailImage::UPLOADED_IMAGE_PATH . '/' . $mailImage->image_path) }}" 
                                     alt="Preview Gambar" 
                                     class="img-fluid rounded" 
                                     style="max-height: 500px; object-fit: contain; pointer-events: none;">
                            @else
                                <img id="preview-image" src="#" alt="Preview Gambar" class="img-fluid d-none rounded" style="max-height: 500px; object-fit: contain; pointer-events: none;">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col form-group mb-4">
                @php
                    $label = 'Konten';
                    $name = 'contents';
                @endphp
                {{ html()->label($label, $name) }}
                <span class="text-danger">*</span>

                <table class="table table-sm table-bordered table-striped table-hover w-100" id="table_{{ $name }}">
                    <thead>
                        <tr>
                            <th class="text-center" scope="col" style="width: 30%;">Placeholder</th>
                            <th class="text-center" scope="col" style="width: 15%;">Posisi Horizontal</th>
                            <th class="text-center" scope="col" style="width: 15%;">Posisi Vertikal</th>
                            <th class="text-center" scope="col" style="width: 15%;">Tinggi</th>
                            <th class="text-center" scope="col" style="width: 15%;">Lebar</th>
                            <th style="width: 10%;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $contentRowsCount = max(
                                count(old('content_placeholder') ?? []), 
                                count(old('content_x') ?? []), 
                                count($mailImage->contents ?? [])
                            );
                            $contentRowsCount = max($contentRowsCount, 1); // Ensure at least one row
                        @endphp
                        @for ($i = 0; $i < $contentRowsCount; $i++)
                            <tr>
                                <td>
                                    @php $name = 'content_placeholder[]'; @endphp
                                    {{ html()->select($name, $placeholderList, old('content_placeholder')[$i] ?? ($mailImage->contents[$i]['placeholder'] ?? null))->class('form-control form-control-sm' . ($errors->has($name) ? ' is-invalid' : '')) }}
                                </td>
                                <td>
                                    @php $name = 'content_x[]'; @endphp
                                    {{ html()->text($name, old('content_x')[$i] ?? ($mailImage->contents[$i]['x'] ?? null))->class('form-control form-control-sm' . ($errors->has($name) ? ' is-invalid' : '')) }}
                                </td>
                                <td>
                                    @php $name = 'content_y[]'; @endphp
                                    {{ html()->text($name, old('content_y')[$i] ?? ($mailImage->contents[$i]['y'] ?? null))->class('form-control form-control-sm' . ($errors->has($name) ? ' is-invalid' : '')) }}
                                </td>
                                <td>
                                    @php $name = 'content_height[]'; @endphp
                                    {{ html()->text($name, old('content_height')[$i] ?? ($mailImage->contents[$i]['height'] ?? null))->class('form-control form-control-sm' . ($errors->has($name) ? ' is-invalid' : '')) }}
                                </td>
                                <td>
                                    @php $name = 'content_width[]'; @endphp
                                    {{ html()->text($name, old('content_width')[$i] ?? ($mailImage->contents[$i]['width'] ?? null))->class('form-control form-control-sm' . ($errors->has($name) ? ' is-invalid' : '')) }}
                                </td>
                                <td>
                                    <button class="btn btn-xs btn-danger delete-btn" type="button"><i class="bi bi-trash3-fill text-white"></i></button>
                                </td>
                            </tr>
                        @endfor
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6">
                                <button class="btn btn-dark btn-block add-row" type="button">Tambah Baris</button>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <template id="contentRowTemplate">
            <tr class="d-none">
                <td>
                    @php $name = 'content_placeholder[]'; @endphp
                    {{ html()->select($name, $placeholderList)->placeholder('')->class('form-control form-control-sm' . ($errors->has($name) ? ' is-invalid' : '')) }}
                </td>
                <td>
                    @php $name = 'content_x[]'; @endphp
                    {{ html()->text($name)->class('form-control form-control-sm' . ($errors->has($name) ? ' is-invalid' : '')) }}
                </td>
                <td>
                    @php $name = 'content_y[]'; @endphp
                    {{ html()->text($name)->class('form-control form-control-sm' . ($errors->has($name) ? ' is-invalid' : '')) }}
                </td>
                <td>
                    @php $name = 'content_height[]'; @endphp
                    {{ html()->text($name)->class('form-control form-control-sm' . ($errors->has($name) ? ' is-invalid' : '')) }}
                </td>
                <td>
                    @php $name = 'content_width[]'; @endphp
                    {{ html()->text($name)->class('form-control form-control-sm' . ($errors->has($name) ? ' is-invalid' : '')) }}
                </td>
                <td>
                    <button class="btn btn-sm btn-danger delete-btn" type="button"><i class='bi bi-trash3-fill'></i></button>
                </td>
            </tr>
        </template>

        <div class="row">
            <div class="col">
                {{ html()->submit('Update')->class('btn btn-primary') }}
                <a href="{{ route('mail-images.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>

        {{ html()->form()->close() }}
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                const $imageContainer = $('#image-container');
                const $previewImage = $('#preview-image');

                // Initialize overlays for existing content
                @if($mailImage->image_path && $mailImage->contents)
                    @foreach($mailImage->contents as $index => $content)
                        createDraggableOverlay({{ $index }}, '{{ $content['placeholder'] }}');
                        @if(isset($content['x']) && isset($content['y']))
                            const $overlay = $imageContainer.find('.draggable-overlay[data-index="{{ $index }}"]');
                            $overlay.css({
                                left: '{{ $content['x'] }}px',
                                top: '{{ $content['y'] - 20 }}px', // Adjust for text height
                                @if(isset($content['width'])) width: '{{ $content['width'] }}px', @endif
                                @if(isset($content['height'])) height: '{{ $content['height'] }}px', @endif
                            });
                        @endif
                    @endforeach
                @endif

                function createDraggableOverlay(rowIndex, placeholderName) {
                    const $overlay = $('<div>', {
                        class: 'draggable-overlay',
                        'data-index': rowIndex,
                        text: placeholderName,
                        css: {
                            position: 'absolute',
                            top: '0px',
                            left: '0px',
                            backgroundColor: 'rgba(0,0,0,0.7)',
                            color: '#FFF',
                            padding: '2px 5px',
                            border: '1px dashed #8A8ACF',
                            borderRadius: '3px',
                            cursor: 'move',
                            fontSize: '12px',
                            fontWeight: 'bold',
                            display: 'flex',
                            alignItems: 'center',
                            justifyContent: 'center',
                            zIndex: 10,
                        },
                    });

                    makeElementDraggable($overlay, rowIndex);
                    makeElementResizable($overlay, rowIndex);
                    $imageContainer.append($overlay);
                }

                function makeElementDraggable($el, rowIndex) {
                    let offsetX = 0;
                    let offsetY = 0;
                    let isDragging = false;

                    $el.on('pointerdown', function (e) {
                        isDragging = true;
                        const rect = $el[0].getBoundingClientRect();
                        offsetX = e.clientX - rect.left;
                        offsetY = e.clientY - rect.top;
                        $el[0].setPointerCapture(e.pointerId);
                    });

                    $el.on('pointermove', function (e) {
                        if (!isDragging) return;

                        const containerRect = $imageContainer[0].getBoundingClientRect();
                        let left = e.clientX - containerRect.left - offsetX;
                        let top = e.clientY - containerRect.top - offsetY;

                        left = Math.max(0, Math.min(left, containerRect.width - $el.outerWidth()));
                        top = Math.max(0, Math.min(top, containerRect.height - $el.outerHeight()));

                        $el.css({ left: left + 'px', top: top + 'px' });

                        $('input[name="content_x[]"]').eq(rowIndex).val(Math.round(left));
                        $('input[name="content_y[]"]').eq(rowIndex).val(Math.round(top + $el.outerHeight()));
                    });

                    $el.on('pointerup', function () {
                        isDragging = false;
                    });
                }

                function makeElementResizable($el, rowIndex) {
                    const corners = ['nw', 'ne', 'sw', 'se'];

                    corners.forEach(corner => {
                        const $handle = $('<div>', {
                            class: 'resize-handle resize-' + corner,
                            css: {
                                width: '10px',
                                height: '10px',
                                background: '#FFF',
                                border: '1px solid #000',
                                borderRadius: '10px',
                                position: 'absolute',
                                cursor: corner + '-resize',
                                zIndex: 11,
                            }
                        });

                        if (corner.includes('n')) $handle.css({ top: '-5px' });
                        if (corner.includes('s')) $handle.css({ bottom: '-5px' });
                        if (corner.includes('w')) $handle.css({ left: '-5px' });
                        if (corner.includes('e')) $handle.css({ right: '-5px' });

                        $el.append($handle);

                        let isResizing = false;
                        let startX, startY, startWidth, startHeight, startLeft, startTop;

                        $handle.on('pointerdown', function (e) {
                            e.preventDefault();
                            e.stopPropagation();
                            isResizing = true;
                            startX = e.clientX;
                            startY = e.clientY;
                            startWidth = $el.outerWidth();
                            startHeight = $el.outerHeight();
                            startLeft = parseFloat($el.css('left'));
                            startTop = parseFloat($el.css('top'));
                            $handle[0].setPointerCapture(e.pointerId);
                        });

                        $handle.on('pointermove', function (e) {
                            if (!isResizing) return;

                            let newWidth = startWidth;
                            let newHeight = startHeight;
                            let newLeft = startLeft;
                            let newTop = startTop;

                            const dx = e.clientX - startX;
                            const dy = e.clientY - startY;

                            if (corner.includes('e')) {
                                newWidth = startWidth + dx;
                            }
                            if (corner.includes('s')) {
                                newHeight = startHeight + dy;
                            }
                            if (corner.includes('w')) {
                                newWidth = startWidth - dx;
                                newLeft = startLeft + dx;
                            }
                            if (corner.includes('n')) {
                                newHeight = startHeight - dy;
                                newTop = startTop + dy;
                            }

                            $el.css({
                                width: Math.max(20, newWidth) + 'px',
                                height: Math.max(20, newHeight) + 'px',
                                left: newLeft + 'px',
                                top: newTop + 'px',
                            });

                            $('input[name="content_x[]"]').eq(rowIndex).val(Math.round(newLeft));
                            $('input[name="content_y[]"]').eq(rowIndex).val(Math.round(newTop + $el.outerHeight()));
                            $('input[name="content_width[]"]').eq(rowIndex).val(Math.round(newWidth));
                            $('input[name="content_height[]"]').eq(rowIndex).val(Math.round(newHeight));
                        });

                        $handle.on('pointerup', function () {
                            isResizing = false;
                        });
                    });
                }

                function reindexOverlays() {
                    $('.draggable-overlay').each(function (index) {
                        $(this).attr('data-index', index);
                    });
                }

                $('#table_contents').on('click', function (e) {
                    const $target = $(e.target);

                    if ($target.closest('.add-row').length) {
                        const rowTemplate = $('#contentRowTemplate').html().trim();
                        const $newRow = $(rowTemplate).removeClass('d-none');
                        $('#table_contents tbody').append($newRow);
                    }

                    if ($target.closest('.delete-btn').length) {
                        const $row = $target.closest('tr');
                        const rowIndex = $row.index();
                        $row.remove();

                        $imageContainer.find(`.draggable-overlay[data-index="${rowIndex}"]`).remove();
                        reindexOverlays();
                    }
                });

                $('#table_contents').on('change', 'select[name="content_placeholder[]"]', function () {
                    const $row = $(this).closest('tr');
                    const rowIndex = $row.index();
                    const placeholderName = $(this).val();

                    $imageContainer.find(`.draggable-overlay[data-index="${rowIndex}"]`).remove();

                    if (!placeholderName) {
                        reindexOverlays();
                        return;
                    }

                    createDraggableOverlay(rowIndex, placeholderName);
                });

                $('#image_path').on('change', function (e) {
                    const file = e.target.files[0];

                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            $previewImage.attr('src', e.target.result).removeClass('d-none');

                            $previewImage.on('load', function () {
                                $imageContainer.css({
                                    width: $previewImage.width(),
                                    height: $previewImage.height()
                                });
                                $imageContainer.find('.draggable-overlay').remove();
                            });
                        };
                        reader.readAsDataURL(file);
                    } else {
                        // Reset to original image if file input is cleared
                        @if($mailImage->image_path)
                            $previewImage.attr('src', '{{ asset('storage/' . \App\Models\MailImage::UPLOADED_IMAGE_PATH . '/' . $mailImage->image_path) }}').removeClass('d-none');
                        @else
                            $previewImage.attr('src', '#').addClass('d-none');
                        @endif
                        $imageContainer.find('.draggable-overlay').remove();
                    }
                });
            });
        </script>
    @endpush
@endsection
<?php

namespace App\Http\Controllers;

use App\DataTables\MailImageDataTable;
use App\Http\Requests\MailImageRequest;
use App\Models\MailImage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MailImageController extends Controller
{
    public function index(MailImageDataTable $dataTable)
    {
        return $dataTable->render('pages.mail_image.index');
    }

    public function create(): View
    {
        return view('pages.mail_image.create', [
            'placeholderList' => MailImage::placeholderList(),
        ]);
    }

    public function store(MailImageRequest $request)
    {
        $file = $request->file('image_path');
        $fileName = str_replace('.', '', microtime(true)).'-'.$file->getClientOriginalName();

        $file->storeAs(MailImage::UPLOADED_IMAGE_PATH, $fileName, 'public');

        MailImage::create([
            ...$request->validated(),
            'image_path' => $fileName,
        ]);

        return redirect()->route('mail-images.index')
            ->with('success', 'Mail image template created successfully!');
    }

    public function show(MailImage $mailImage)
    {
        return view('pages.mail_image.show', compact('mailImage'));
    }

    public function edit(MailImage $mailImage): View
    {
        return view('pages.mail_image.edit', [
            'mailImage' => $mailImage,
            'placeholderList' => MailImage::placeholderList(),
        ]);
    }

    public function update(MailImageRequest $request, MailImage $mailImage)
    {
        $data = $request->validated();
        
        // Handle image upload if a new one is provided
        if ($request->hasFile('image_path')) {
            // Delete old image if it exists
            if ($mailImage->image_path) {
                $oldImagePath = storage_path('app/public/' . MailImage::UPLOADED_IMAGE_PATH . '/' . $mailImage->image_path);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            
            // Store new image
            $file = $request->file('image_path');
            $fileName = str_replace('.', '', microtime(true)).'-'.$file->getClientOriginalName();
            $file->storeAs(MailImage::UPLOADED_IMAGE_PATH, $fileName, 'public');
            $data['image_path'] = $fileName;
        } else {
            // Keep existing image
            unset($data['image_path']);
        }

        $mailImage->update($data);

        return redirect()->route('mail-images.index')
            ->with('success', 'Mail image template updated successfully!');
    }

    public function destroy(MailImage $mailImage)
    {
        // Delete associated image file
        if ($mailImage->image_path) {
            $imagePath = storage_path('app/public/' . MailImage::UPLOADED_IMAGE_PATH . '/' . $mailImage->image_path);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        // Delete generated images for this template (if any)
        $generatedPath = storage_path('app/public/generated_images/');
        if (is_dir($generatedPath)) {
            $files = glob($generatedPath . '*_custom.jpg');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
        }

        $mailImage->delete();

        return redirect()->route('mail-images.index')
            ->with('success', 'Mail image template deleted successfully!');
    }
}

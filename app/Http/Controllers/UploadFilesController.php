<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class UploadFilesController extends Controller
{
    // C Add Attachment
    public function UploadAttachment(Request $request) {
        $fileNames = [];

        if($request->hasFile('file')) {
            $file = $request->file('file');

            foreach ($file as $key => $data) {
                // Upload path
                $destinationPath = public_path() . $request->path;
                $extension = $data->getClientOriginalExtension();
                $validextensions = array("jpeg","jpg","png","pdf");

                // Check extension
                if(in_array(strtolower($extension), $validextensions)){
                    $fileName = 'attachment_' . md5(uniqid(rand(), true)) . '.' . $extension;
                    $data->move($destinationPath, $fileName);

                    array_push($fileNames, $fileName);
                }
            }
        }

        return $fileNames;
    }

    // C Remove Attachment
    public function DeleteAttachment(Request $request) {
        if($request->has('filename')) {
            $filename = $request->filename;
            $destinationPath = public_path() . $request->path;
            $filepath = $destinationPath . $filename;

            if (File::exists($filepath)) {
                // File::delete($filepath);
                $stat = unlink($filepath);
                return $stat;
            } else {
                return 'File not found or has been deleted after upload process!';
            }
        }
    }

    // Add Test Case (Vacancy Detail)
    public function AddTestCase(Request $request) {
        if($request->hasFile('file')) {
            $file = $request->file('file');
            // Upload path
            $destinationPath = public_path() . '/assets/test-case/';
            $extension = $file->getClientOriginalExtension();
            $validextensions = array("jpeg","jpg","png","pdf");

            // Check extension
            if(in_array(strtolower($extension), $validextensions)){
                $fileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . time() .'.' . $extension;
                $file->move($destinationPath, $fileName);
            }
        }

        return $fileName;
    }

    // Remove Test Case (Vacancy Detail)
    public function RemoveTestCase(Request $request) {
        if($request->has('filename')) {
            $filename = $request->filename;
            $destinationPath = public_path() . '\\assets\\test-case\\';
            $filepath = $destinationPath . $filename;

            if (File::exists($filepath)) {
                // File::delete($filepath);
                $stat = unlink($filepath);
                return $stat;
            } else {
                return 'File not found or has been deleted after upload process!';
            }

        }
    }

    // Add Offering Letter Upload Documents
    public function AddOLDocument(Request $request) {
        if($request->hasFile('file')) {
            $file = $request->file('file');
            // Upload path
            $destinationPath = public_path() . '/assets/candidate-document/';
            $extension = $file->getClientOriginalExtension();
            $validextensions = array("jpeg","jpg","png","pdf");

            // Check extension
            if(in_array(strtolower($extension), $validextensions)){
                $fileName = 'document_' . md5(uniqid(rand(), true)) . '.' . $extension;
                $file->move($destinationPath, $fileName);
            }
        }

        return $fileName;
    }

    // Remove Offering Letter Upload Documents
    public function RemoveOLDocument(Request $request) {
        if($request->has('filename')) {
            $filename = $request->filename;
            $destinationPath = public_path() . '\\assets\\candidate-document\\';
            $filepath = $destinationPath . $filename;

            if (File::exists($filepath)) {
                // File::delete($filepath);
                $stat = unlink($filepath);
                return $stat;
            } else {
                return 'File not found or has been deleted after upload process!';
            }
        }
    }

    // Add Photo BOD
    public function AddPhotoBod(Request $request) {
        if($request->hasFile('file')) {
            $file            = $request->file('file');
            $destinationPath = public_path() . '/assets/company/directors/';
            $extension       = $file->getClientOriginalExtension();
            $validextensions = array("jpeg","jpg","png");

            if(in_array(strtolower($extension), $validextensions)){
                $fileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . time() .'.' . $extension;
                $file->move($destinationPath, $fileName);
            }
        }

        return $fileName;
    }

    // Remove Photo BOD
    public function RemovePhotoBod(Request $request) {
        if($request->has('filename')) {
            $filename = $request->filename;
            $destinationPath = public_path() . '\\assets\\company\\directors\\';
            $filepath = $destinationPath . $filename;

            if (File::exists($filepath)) {
                $stat = unlink($filepath);
                return $stat;
            } else {
                return 'File not found or has been deleted after upload process!';
            }
        }
    }

    // Add Photo Comment
    public function AddPhotoComment(Request $request) {
        if($request->hasFile('file')) {
            $file            = $request->file('file');
            $destinationPath = public_path() . '/assets/company/comments/';
            $extension       = $file->getClientOriginalExtension();
            $validextensions = array("jpeg","jpg","png");

            if(in_array(strtolower($extension), $validextensions)){
                $fileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . time() .'.' . $extension;
                $file->move($destinationPath, $fileName);
            }
        }

        return $fileName;
    }

    // Remove Photo Comment
    public function RemovePhotoComment(Request $request) {
        if($request->has('filename')) {
            $filename = $request->filename;
            $destinationPath = public_path() . '\\assets\\company\\comments\\';
            $filepath = $destinationPath . $filename;

            if (File::exists($filepath)) {
                $stat = unlink($filepath);
                return $stat;
            } else {
                return 'File not found or has been deleted after upload process!';
            }
        }
    }

    // C Upload Resume File
    public function AddFileResume(Request $request) {
        if($request->hasFile('file')) {
            $file            = $request->file('file');
            $destinationPath = public_path() . '/assets/resume/';
            $extension       = $file->getClientOriginalExtension();
            $validextensions = array("jpeg","jpg","png","pdf");

            if(in_array(strtolower($extension), $validextensions)){
                $fileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . time() .'.' . $extension;
                $file->move($destinationPath, $fileName);
            }
        }

        return $fileName;
    }

    // C Remove Resume File
    public function RemoveFileResume(Request $request) {
        if($request->has('filename')) {
            $filename = $request->filename;
            $destinationPath = public_path() . '\\assets\\resume\\';
            $filepath = $destinationPath . $filename;

            if (File::exists($filepath)) {
                $stat = unlink($filepath);
                return $stat;
            } else {
                return 'File not found or has been deleted after upload process!';
            }
        }
    }

    // C Add Attachment
    public function AddFileCAF(Request $request) {
        $fileNames = [];

        if($request->hasFile('file')) {
            $file = $request->file('file');

            foreach ($file as $key => $data) {
                // Upload path
                $destinationPath = public_path() . '/assets/candidate-document/file/';
                $extension = $data->getClientOriginalExtension();
                $validextensions = array("jpeg","jpg","png","pdf");

                // Check extension
                if(in_array(strtolower($extension), $validextensions)){
                    $fileName = 'attachment_' . md5(uniqid(rand(), true)) . '.' . $extension;
                    $data->move($destinationPath, $fileName);

                    array_push($fileNames, $fileName);
                }
            }
        }

        return $fileNames;
    }

    // C Remove Attachment
    public function RemoveFileCAF(Request $request) {
        if($request->has('filename')) {
            $filename = $request->filename;
            $destinationPath = public_path() . '\\assets\\candidate-document\\file\\';
            $filepath = $destinationPath . $filename;

            if (File::exists($filepath)) {
                // File::delete($filepath);
                $stat = unlink($filepath);
                return $stat;
            } else {
                return 'File not found or has been deleted after upload process!';
            }
        }
    }

    // C Add Attachment
    public function AddAttachment(Request $request) {
        $fileNames = [];

        if($request->hasFile('file')) {
            $file = $request->file('file');

            foreach ($file as $key => $data) {
                // Upload path
                $destinationPath = public_path() . '/assets/candidate-document/file/';
                $extension = $data->getClientOriginalExtension();
                $validextensions = array("jpeg","jpg","png","pdf");

                // Check extension
                if(in_array(strtolower($extension), $validextensions)){
                    $fileName = 'attachment_' . md5(uniqid(rand(), true)) . '.' . $extension;
                    $data->move($destinationPath, $fileName);

                    array_push($fileNames, $fileName);
                }
            }
        }

        return $fileNames;
    }

    // C Remove Attachment
    public function RemoveAttachment(Request $request) {
        if($request->has('filename')) {
            $filename = $request->filename;
            $destinationPath = public_path() . '\\assets\\candidate-document\\file\\';
            $filepath = $destinationPath . $filename;

            if (File::exists($filepath)) {
                // File::delete($filepath);
                $stat = unlink($filepath);
                return $stat;
            } else {
                return 'File not found or has been deleted after upload process!';
            }
        }
    }

    public function AddImageCarousel(Request $request) {
        if($request->hasFile('file')) {
            $file = $request->file('file');

            $destinationPath = public_path() . '/assets/company/carousel/';
            $extension       = $file->getClientOriginalExtension();
            $validextensions = array("jpeg","jpg","png");

            if(in_array(strtolower($extension), $validextensions)){
                $fileName = 'carousel_' . md5(uniqid(rand(), true)) . '.' . $extension;
                $file->move($destinationPath, $fileName);
            }
        }

        return $fileName;
    }

    public function RemoveImageCarousel(Request $request) {
        if($request->has('filename')) {
            $filename = $request->filename;
            $destinationPath = public_path() . '/assets/company/carousel/';
            $filepath = $destinationPath . $filename;

            if (File::exists($filepath)) {
                $stat = unlink($filepath);
                return $stat;
            } else {
                return 'File not found or has been deleted after upload process!';
            }
        }
    }

    public function AddFileGlobal(Request $request) {
        $fileNames = [];

        if($request->hasFile('file')) {
            $file = $request->file('file');

            foreach ($file as $key => $data) {
                // Upload path
                $destinationPath = public_path() . '/assets/' . $request->path . '/';
                $extension = $data->getClientOriginalExtension();
                $validextensions = array("jpeg","jpg","png","pdf");

                // Check extension
                if(in_array(strtolower($extension), $validextensions)){
                    $fileName = date('m-Y') . '_' . md5(uniqid(rand(), true)) . '.' . $extension;
                    $data->move($destinationPath, $fileName);

                    array_push($fileNames, $fileName);
                }
            }
        }

        return $fileNames;
    }

    public function RemoveFileGlobal(Request $request) {
        if($request->has('filename')) {
            $filename = $request->filename;
            $destinationPath = public_path() . '\\assets\\' . $request->path . '\\';
            $filepath = $destinationPath . $filename;

            if (File::exists($filepath)) {
                // File::delete($filepath);
                $stat = unlink($filepath);
                return $stat;
            } else {
                return 'File not found or has been deleted after upload process!';
            }

        }
    }
}

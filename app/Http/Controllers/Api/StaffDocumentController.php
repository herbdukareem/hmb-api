<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\StaffDocument;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class StaffDocumentController extends Controller
{
    /**
     * Display a listing of documents for a staff member.
     */
    public function index(Staff $staff): JsonResponse
    {
        $documents = $staff->documents()->orderBy('created_at', 'desc')->get();
        return response()->json($documents);
    }

    /**
     * Store a newly uploaded document.
     */
    public function store(Request $request, Staff $staff): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'document_type' => 'required|in:birth_certificate,primary_school_cert,secondary_school_cert,first_degree,highest_qualification,professional_qualification_cert,license,promotion_letter,leave_approval_letter',
            'document_name' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240', // 10MB max
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('staff_documents', $fileName, 'public');

            $document = StaffDocument::create([
                'staff_id' => $staff->id,
                'document_type' => $request->document_type,
                'document_name' => $request->document_name,
                'file_url' => Storage::url($filePath),
                'file_size' => $file->getSize(),
                'file_type' => $file->getMimeType(),
                'uploaded_by' => auth()->id() ?? 1, // Default to admin if no auth
                'verified' => false,
                'notes' => $request->notes,
            ]);

            return response()->json($document, 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to upload document',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified document.
     */
    public function show(Staff $staff, StaffDocument $document): JsonResponse
    {
        if ($document->staff_id !== $staff->id) {
            return response()->json(['message' => 'Document not found'], 404);
        }

        return response()->json($document);
    }

    /**
     * Update the specified document.
     */
    public function update(Request $request, Staff $staff, StaffDocument $document): JsonResponse
    {
        if ($document->staff_id !== $staff->id) {
            return response()->json(['message' => 'Document not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'document_name' => 'sometimes|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $document->update($request->only(['document_name', 'notes']));
        return response()->json($document);
    }

    /**
     * Remove the specified document.
     */
    public function destroy(Staff $staff, StaffDocument $document): JsonResponse
    {
        if ($document->staff_id !== $staff->id) {
            return response()->json(['message' => 'Document not found'], 404);
        }

        try {
            // Delete file from storage
            $filePath = str_replace('/storage/', '', $document->file_url);
            Storage::disk('public')->delete($filePath);

            // Delete database record
            $document->delete();

            return response()->json(['message' => 'Document deleted successfully']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete document',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify a document.
     */
    public function verify(Request $request, Staff $staff, StaffDocument $document): JsonResponse
    {
        if ($document->staff_id !== $staff->id) {
            return response()->json(['message' => 'Document not found'], 404);
        }

        $document->update([
            'verified' => true,
            'verified_by' => auth()->id() ?? 1,
            'verified_at' => now(),
        ]);

        return response()->json($document);
    }

    /**
     * Download a document.
     */
    public function download(Staff $staff, StaffDocument $document)
    {
        if ($document->staff_id !== $staff->id) {
            return response()->json(['message' => 'Document not found'], 404);
        }

        $filePath = str_replace('/storage/', '', $document->file_url);
        
        if (!Storage::disk('public')->exists($filePath)) {
            return response()->json(['message' => 'File not found'], 404);
        }

        return Storage::disk('public')->download($filePath, $document->document_name);
    }

    /**
     * Upload file endpoint for general file uploads.
     */
    public function uploadFile(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('uploads', $fileName, 'public');

            return response()->json([
                'file_url' => Storage::url($filePath),
                'file_name' => $fileName,
                'file_size' => $file->getSize(),
                'file_type' => $file->getMimeType(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to upload file',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

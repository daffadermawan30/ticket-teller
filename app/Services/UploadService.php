<?php

namespace App\Services;

use App\Models\UploadModel;
use CodeIgniter\HTTP\Files\UploadedFile;

class UploadService
{
    protected UploadModel $uploadModel;
    protected array $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    protected int $maxSize = 5242880; // 5MB

    public function __construct()
    {
        $this->uploadModel = new UploadModel();
    }

    public function uploadFile(UploadedFile $file, string $relatedType, ?int $relatedId = null, ?int $uploadedBy = null): array
    {
        if (!$file->isValid()) {
            return ['success' => false, 'message' => 'Invalid file'];
        }

        // 1. Ambil info file SEBELUM dipindahkan (Penting untuk mencegah error finfo)
        $mimeType = $file->getMimeType();
        $fileSize = $file->getSize();
        $clientName = $file->getClientName();

        if (!in_array($mimeType, $this->allowedTypes)) {
            return ['success' => false, 'message' => 'File type not allowed. Allowed: JPG, PNG, GIF, WEBP'];
        }

        if ($fileSize > $this->maxSize) {
            return ['success' => false, 'message' => 'File too large. Maximum size: 5MB'];
        }

        // 2. Tentukan Path
        // FOLDER FISIK (Untuk move file) -> Pakai FCPATH (Public)
        $folderName = $this->getFolderName($relatedType);
        $uploadPath = FCPATH . 'uploads/' . $folderName;
        
        // PATH DATABASE (Untuk src gambar) -> Relative Path
        // Contoh: uploads/payments/gambar.jpg
        $newName = $file->getRandomName();
        $dbPath = 'uploads/' . $folderName . '/' . $newName;

        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        // 3. Pindahkan File
        if (!$file->move($uploadPath, $newName)) {
            return ['success' => false, 'message' => 'Failed to move uploaded file'];
        }

        // 4. Simpan ke Database
        $uploadData = [
            'file_name' => $newName,
            'original_name' => $clientName,
            'file_path' => $dbPath,      // Simpan path relatif agar bisa diakses base_url()
            'file_type' => $mimeType,
            'file_size' => $fileSize,
            'related_type' => $relatedType,
            'related_id' => $relatedId,
            'uploaded_by' => $uploadedBy,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        // Jika insert gagal, abaikan saja (opsional, tergantung kebutuhan)
        try {
            $uploadId = $this->uploadModel->insert($uploadData);
        } catch (\Exception $e) {
            $uploadId = null;
        }

        return [
            'success' => true,
            'message' => 'File uploaded successfully',
            'upload_id' => $uploadId,
            'file_path' => $dbPath, // Return path relatif untuk ditampilkan di view
            'file_name' => $newName,
        ];
    }

    // Helper folder name
    protected function getFolderName(string $type): string
    {
        switch ($type) {
            case 'product': return 'products';
            case 'payment_proof': return 'payments';
            case 'ticket': return 'tickets';
            default: return 'general';
        }
    }

    public function deleteFile(int $uploadId): bool
    {
        $upload = $this->uploadModel->find($uploadId);
        // Hapus menggunakan FCPATH
        if ($upload && file_exists(FCPATH . $upload['file_path'])) {
            unlink(FCPATH . $upload['file_path']);
        }
        return $this->uploadModel->delete($uploadId);
    }

    public function getUploadsByRelated(string $type, int $id): array
    {
        return $this->uploadModel->getByRelated($type, $id);
    }
}
# Design Document - Arsip File Upload Feature

## Overview

This design document outlines the implementation of file upload functionality for the Arsip module in Q-SOFT Pengarsipan system. The feature will allow users to upload document files (PDF, Office documents, images) when creating or editing arsip records, store them securely on the server, and provide download/preview capabilities.

The implementation will leverage Laravel's built-in file storage system, use the existing `lokasi_file` column in the database, and integrate seamlessly with the current ArsipController and views.

## Architecture

### High-Level Architecture

```
User Browser
    ↓ (multipart/form-data)
ArsipController
    ↓
FileUploadService (new)
    ↓
Laravel Storage Facade
    ↓
storage/app/public/arsip/{year}/{month}/
```

### Components

1. **ArsipController** (existing, to be modified)
   - Handle file upload in store() and update() methods
   - Handle file download/preview in new methods
   - Validate file uploads

2. **FileUploadService** (new)
   - Encapsulate file upload logic
   - Generate unique filenames
   - Handle file deletion
   - Organize files by date

3. **Blade Views** (existing, to be modified)
   - Add file input to create.blade.php
   - Add file input and current file display to edit.blade.php
   - Add download/preview buttons to show.blade.php

4. **Routes** (to be added)
   - GET /arsip/{id}/download - Download file
   - GET /arsip/{id}/preview - Preview file (PDF/images)

## Components and Interfaces

### FileUploadService

```php
class FileUploadService
{
    /**
     * Upload file and return storage path
     * 
     * @param UploadedFile $file
     * @param string $directory Base directory (default: 'arsip')
     * @return string Storage path
     */
    public function upload(UploadedFile $file, string $directory = 'arsip'): string

    /**
     * Delete file from storage
     * 
     * @param string $path Storage path
     * @return bool Success status
     */
    public function delete(string $path): bool

    /**
     * Generate unique filename
     * 
     * @param UploadedFile $file
     * @return string Unique filename with extension
     */
    protected function generateUniqueFilename(UploadedFile $file): string

    /**
     * Get organized path by date (year/month)
     * 
     * @param string $baseDirectory
     * @return string Path with year/month subdirectories
     */
    protected function getOrganizedPath(string $baseDirectory): string

    /**
     * Get file size in human readable format
     * 
     * @param string $path Storage path
     * @return string File size (e.g., "2.5 MB")
     */
    public function getFileSize(string $path): string
}
```

### ArsipController Modifications

```php
// New methods to add
public function download(Arsip $arsip): Response
public function preview(Arsip $arsip): Response

// Modified methods
public function store(Request $request): RedirectResponse
public function update(Request $request, Arsip $arsip): RedirectResponse
public function destroy(Arsip $arsip): RedirectResponse
```

### Form Request Validation

```php
// Validation rules to add in store() and update()
'file_upload' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,gif|max:10240'
```

## Data Models

### Existing Database Schema

The `arsip` table already has the necessary column:
- `lokasi_file` (VARCHAR 500, nullable) - Will store the relative path to uploaded file

No database migration needed. The column will be used to store paths like:
- `arsip/2024/11/1732512345_abc123.pdf`

### File Storage Structure

```
storage/app/public/
└── arsip/
    ├── 2024/
    │   ├── 01/
    │   │   ├── 1704067200_a1b2c3.pdf
    │   │   └── 1704153600_d4e5f6.docx
    │   ├── 11/
    │   │   ├── 1732512345_g7h8i9.pdf
    │   │   └── 1732598745_j0k1l2.xlsx
    │   └── 12/
    └── 2025/
```

### File Naming Convention

Format: `{timestamp}_{random_string}.{extension}`
- timestamp: Unix timestamp (10 digits)
- random_string: 6 character alphanumeric
- extension: Original file extension

Example: `1732512345_a1b2c3.pdf`

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: File type validation
*For any* file upload attempt, if the file type is not in the allowed list (PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG, GIF), then the upload SHALL be rejected with an appropriate error message
**Validates: Requirements 1.3**

### Property 2: File size validation
*For any* file upload attempt, if the file size exceeds 10MB (10240 KB), then the upload SHALL be rejected with an appropriate error message
**Validates: Requirements 1.4**

### Property 3: Unique filename generation
*For any* two file uploads, even if they have the same original filename, the stored filenames SHALL be different
**Validates: Requirements 5.1**

### Property 4: File storage path consistency
*For any* uploaded file, the storage path SHALL follow the pattern `arsip/{year}/{month}/{unique_filename}` where year and month correspond to the upload date
**Validates: Requirements 5.3**

### Property 5: Old file deletion on replacement
*For any* arsip record update that includes a new file upload, if the record previously had a file, then the old file SHALL be deleted from storage
**Validates: Requirements 4.1**

### Property 6: File deletion on record deletion
*For any* arsip record deletion, if the record has an associated file, then the file SHALL be deleted from storage
**Validates: Requirements 4.2**

### Property 7: Download authorization
*For any* file download request, the user SHALL be authenticated before the file is served
**Validates: Requirements 5.4**

### Property 8: Form data preservation on validation error
*For any* form submission that fails validation, all non-file input values SHALL be preserved and redisplayed to the user
**Validates: Requirements 2.4**

### Property 9: File extension preservation
*For any* uploaded file, the stored file SHALL have the same extension as the original file
**Validates: Requirements 5.2**

### Property 10: Content-type header correctness
*For any* file download, the HTTP response SHALL include a Content-Type header that matches the file's MIME type
**Validates: Requirements 5.5**

## Error Handling

### File Upload Errors

1. **Invalid File Type**
   - Error Message: "Tipe file tidak valid. File yang diizinkan: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, GIF"
   - HTTP Status: 422 (Unprocessable Entity)
   - Action: Return to form with error message

2. **File Too Large**
   - Error Message: "Ukuran file terlalu besar. Maksimal 10MB"
   - HTTP Status: 422 (Unprocessable Entity)
   - Action: Return to form with error message

3. **Storage Write Failure**
   - Error Message: "Gagal menyimpan file. Silakan coba lagi"
   - HTTP Status: 500 (Internal Server Error)
   - Action: Log error, return to form with error message

4. **File Not Found (Download)**
   - Error Message: "File tidak ditemukan"
   - HTTP Status: 404 (Not Found)
   - Action: Redirect to arsip index with error message

5. **Unauthorized Access**
   - Error Message: "Anda tidak memiliki akses untuk mengunduh file ini"
   - HTTP Status: 403 (Forbidden)
   - Action: Redirect to login or dashboard

### Error Logging

All file operation errors will be logged using Laravel's logging system:
```php
Log::error('File upload failed', [
    'user_id' => auth()->id(),
    'arsip_id' => $arsip->id,
    'error' => $exception->getMessage()
]);
```

## Testing Strategy

### Unit Tests

1. **FileUploadService Tests**
   - Test unique filename generation produces different names
   - Test organized path returns correct year/month structure
   - Test file size formatting (bytes to MB/KB)
   - Test file deletion returns correct boolean

2. **Validation Tests**
   - Test file type validation rejects invalid types
   - Test file size validation rejects oversized files
   - Test validation accepts valid files

### Property-Based Tests

Property-based testing will be implemented using **Pest PHP** with the **pest-plugin-faker** for generating random test data. Each property test will run a minimum of 100 iterations.

1. **Property 1: File type validation**
   - Generate random file uploads with various extensions
   - Verify only allowed types pass validation
   - **Feature: arsip-file-upload, Property 1: File type validation**

2. **Property 2: File size validation**
   - Generate random file sizes (both valid and invalid)
   - Verify files over 10MB are rejected
   - **Feature: arsip-file-upload, Property 2: File size validation**

3. **Property 3: Unique filename generation**
   - Generate multiple uploads with same original filename
   - Verify all stored filenames are unique
   - **Feature: arsip-file-upload, Property 3: Unique filename generation**

4. **Property 4: File storage path consistency**
   - Generate random upload dates
   - Verify paths follow year/month pattern
   - **Feature: arsip-file-upload, Property 4: File storage path consistency**

5. **Property 5: Old file deletion on replacement**
   - Create arsip with file, then update with new file
   - Verify old file no longer exists in storage
   - **Feature: arsip-file-upload, Property 5: Old file deletion on replacement**

6. **Property 6: File deletion on record deletion**
   - Create arsip with file, then delete record
   - Verify file no longer exists in storage
   - **Feature: arsip-file-upload, Property 6: File deletion on record deletion**

7. **Property 9: File extension preservation**
   - Generate uploads with various extensions
   - Verify stored files maintain original extension
   - **Feature: arsip-file-upload, Property 9: File extension preservation**

### Integration Tests

1. **Upload Flow Test**
   - Test complete create arsip with file upload
   - Verify file stored and database updated
   - Verify success message displayed

2. **Update Flow Test**
   - Test update arsip with new file
   - Verify old file deleted, new file stored
   - Verify database updated correctly

3. **Download Flow Test**
   - Test file download returns correct file
   - Test unauthorized access is blocked
   - Test missing file returns 404

4. **Delete Flow Test**
   - Test arsip deletion removes file
   - Test soft delete preserves file (if applicable)

### Manual Testing Checklist

- [ ] Upload PDF file on create form
- [ ] Upload image file on create form
- [ ] Upload Office document on create form
- [ ] Try uploading invalid file type (e.g., .exe)
- [ ] Try uploading file over 10MB
- [ ] Edit arsip and replace file
- [ ] Edit arsip without changing file
- [ ] Download uploaded file
- [ ] Preview PDF file
- [ ] Preview image file
- [ ] Delete arsip and verify file deleted
- [ ] Check file organization in storage (year/month folders)
- [ ] Verify error messages display correctly
- [ ] Verify form data preserved on validation error

## Security Considerations

1. **File Type Validation**
   - Validate both extension and MIME type
   - Reject executable files and scripts

2. **File Size Limits**
   - Enforce 10MB limit at application level
   - Configure php.ini limits appropriately

3. **Authentication**
   - All file operations require authentication
   - Use Laravel's auth middleware

4. **Path Traversal Prevention**
   - Never use user-supplied filenames directly
   - Always generate unique filenames server-side

5. **Storage Permissions**
   - Files stored in storage/app/public with proper permissions
   - Symbolic link created via `php artisan storage:link`

## Performance Considerations

1. **File Upload**
   - Use chunked uploads for large files (future enhancement)
   - Show progress indicator during upload

2. **File Storage**
   - Organize files by date to prevent too many files in single directory
   - Consider cloud storage (S3) for production (future enhancement)

3. **File Download**
   - Use Laravel's `Storage::download()` for efficient streaming
   - Set appropriate cache headers

## Dependencies

- Laravel 10 (existing)
- Laravel Storage Facade (existing)
- Pest PHP (for property-based testing)
- pest-plugin-faker (for test data generation)

## Configuration

### Environment Variables

```env
FILESYSTEM_DISK=public
```

### PHP Configuration

Ensure php.ini has appropriate limits:
```ini
upload_max_filesize = 10M
post_max_size = 12M
max_execution_time = 300
```

### Storage Link

Run once during deployment:
```bash
php artisan storage:link
```

This creates a symbolic link from `public/storage` to `storage/app/public`.

## Future Enhancements

1. **Virus Scanning**
   - Integrate ClamAV or similar for uploaded files

2. **Image Thumbnails**
   - Generate thumbnails for image files
   - Use Intervention Image library

3. **Cloud Storage**
   - Support AWS S3 or similar for production
   - Configure via FILESYSTEM_DISK env variable

4. **Bulk Upload**
   - Allow uploading multiple files at once
   - Zip file extraction

5. **File Versioning**
   - Keep history of replaced files
   - Allow reverting to previous versions

6. **Advanced Preview**
   - Office document preview (using Google Docs Viewer or similar)
   - Video/audio player for media files

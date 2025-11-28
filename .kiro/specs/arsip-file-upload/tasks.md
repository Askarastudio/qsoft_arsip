# Implementation Plan - Arsip File Upload

- [x] 1. Setup storage configuration and create FileUploadService


  - Create `app/Services/FileUploadService.php` with upload, delete, and helper methods
  - Verify storage symlink exists (`php artisan storage:link`)
  - Create directory structure for file organization (arsip/{year}/{month})
  - _Requirements: 5.1, 5.2, 5.3_

- [ ]* 1.1 Write property test for unique filename generation
  - **Property 3: Unique filename generation**
  - **Validates: Requirements 5.1**

- [ ]* 1.2 Write property test for file storage path consistency
  - **Property 4: File storage path consistency**
  - **Validates: Requirements 5.3**

- [ ]* 1.3 Write property test for file extension preservation
  - **Property 9: File extension preservation**
  - **Validates: Requirements 5.2**

- [x] 2. Add file upload to create arsip form


  - Modify `resources/views/arsip/create.blade.php` to add file input field with proper enctype
  - Add JavaScript for file selection preview and validation feedback
  - Update form to use `enctype="multipart/form-data"`
  - _Requirements: 1.1, 6.1_

- [x] 3. Add file upload to edit arsip form


  - Modify `resources/views/arsip/edit.blade.php` to add file input field
  - Display current file information if exists (filename, size)
  - Add option to keep existing file or replace with new one
  - _Requirements: 1.2, 6.4_

- [x] 4. Update ArsipController store method for file upload


  - Add file validation rules (type, size) to store() method
  - Integrate FileUploadService to handle file upload
  - Update `lokasi_file` column with storage path
  - Handle validation errors and preserve form data
  - _Requirements: 1.3, 1.4, 1.5, 2.1, 2.2, 2.4_

- [ ]* 4.1 Write property test for file type validation
  - **Property 1: File type validation**
  - **Validates: Requirements 1.3**

- [ ]* 4.2 Write property test for file size validation
  - **Property 2: File size validation**
  - **Validates: Requirements 1.4**

- [ ]* 4.3 Write property test for form data preservation on error
  - **Property 8: Form data preservation on validation error**
  - **Validates: Requirements 2.4**

- [x] 5. Update ArsipController update method for file replacement


  - Add file validation rules to update() method
  - Check if new file uploaded
  - Delete old file if exists and new file uploaded
  - Update `lokasi_file` column with new path
  - _Requirements: 1.3, 1.4, 4.1_

- [ ]* 5.1 Write property test for old file deletion on replacement
  - **Property 5: Old file deletion on replacement**
  - **Validates: Requirements 4.1**

- [x] 6. Update ArsipController destroy method for file cleanup


  - Modify destroy() method to delete associated file before deleting record
  - Handle file deletion errors gracefully (log but continue)
  - _Requirements: 4.2, 4.3_

- [ ]* 6.1 Write property test for file deletion on record deletion
  - **Property 6: File deletion on record deletion**
  - **Validates: Requirements 4.2**

- [x] 7. Add file download functionality


  - Create `download(Arsip $arsip)` method in ArsipController
  - Verify user authentication
  - Check file exists in storage
  - Serve file with proper headers using Storage::download()
  - Add route: `GET /arsip/{id}/download`
  - _Requirements: 3.2, 5.4, 5.5_

- [ ]* 7.1 Write property test for download authorization
  - **Property 7: Download authorization**
  - **Validates: Requirements 5.4**

- [ ]* 7.2 Write property test for content-type header correctness
  - **Property 10: Content-type header correctness**
  - **Validates: Requirements 5.5**

- [x] 8. Add file preview functionality

  - Create `preview(Arsip $arsip)` method in ArsipController
  - Handle PDF preview (inline display)
  - Handle image preview (inline display)
  - Add route: `GET /arsip/{id}/preview`
  - _Requirements: 3.3, 3.4_

- [x] 9. Update arsip show view with download and preview buttons


  - Modify `resources/views/arsip/show.blade.php` to display file information
  - Add download button for all file types
  - Add preview button for PDF files
  - Display image thumbnail for image files
  - Show file size in human-readable format
  - _Requirements: 3.1, 3.3, 3.5_

- [x] 10. Add error handling and user feedback


  - Implement try-catch blocks for file operations
  - Add error logging for file operation failures
  - Display user-friendly error messages
  - Add success messages for successful uploads
  - _Requirements: 2.3, 6.3_

- [x] 11. Update routes file


  - Add download route: `Route::get('arsip/{arsip}/download', [ArsipController::class, 'download'])->name('arsip.download')`
  - Add preview route: `Route::get('arsip/{arsip}/preview', [ArsipController::class, 'preview'])->name('arsip.preview')`
  - Apply auth middleware to both routes
  - _Requirements: 5.4_

- [x] 12. Checkpoint - Ensure all tests pass


  - Ensure all tests pass, ask the user if questions arise.

- [ ]* 13. Write integration tests for complete upload flow
  - Test create arsip with file upload
  - Test update arsip with file replacement
  - Test download file
  - Test delete arsip removes file
  - _Requirements: All_

- [x] 14. Manual testing and UI polish



  - Test all file types (PDF, DOC, images)
  - Test file size limits
  - Test error scenarios
  - Verify file organization in storage
  - Polish UI/UX (loading indicators, file icons, etc.)
  - _Requirements: All_

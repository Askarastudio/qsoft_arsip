# Requirements Document

## Introduction

Sistem Pengarsipan Q-SOFT saat ini memiliki modul Arsip yang dapat menyimpan metadata arsip, namun belum memiliki kemampuan untuk mengupload file fisik dokumen. Fitur upload file ini sangat penting agar user dapat menyimpan dan mengakses dokumen digital secara langsung dari sistem, bukan hanya menyimpan link eksternal atau path manual.

## Glossary

- **Arsip System**: Sistem Pengarsipan Q-SOFT untuk Sekretariat DPRD Provinsi DKI Jakarta
- **User**: Pengguna sistem dengan role admin atau petugas yang memiliki hak untuk mengelola arsip
- **File Upload**: Proses mengunggah file dokumen dari komputer user ke server
- **Storage Path**: Lokasi penyimpanan file di server (storage/app/public/arsip/)
- **Allowed File Types**: Jenis file yang diizinkan untuk diupload (PDF, DOC, DOCX, XLS, XLSX, JPG, PNG)
- **File Size Limit**: Batas maksimal ukuran file yang dapat diupload (10MB)
- **File Preview**: Tampilan preview file yang telah diupload
- **File Download**: Proses mengunduh file yang telah diupload

## Requirements

### Requirement 1

**User Story:** As a petugas arsip, I want to upload document files when creating or editing arsip records, so that I can store the actual documents in the system

#### Acceptance Criteria

1. WHEN a user accesses the create arsip form THEN the Arsip System SHALL display a file upload input field with clear label and instructions
2. WHEN a user accesses the edit arsip form THEN the Arsip System SHALL display the current uploaded file name if exists and provide option to replace it
3. WHEN a user selects a file to upload THEN the Arsip System SHALL validate the file type against allowed types (PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, GIF)
4. WHEN a user selects a file to upload THEN the Arsip System SHALL validate the file size does not exceed 10MB
5. WHEN a user submits the form with a valid file THEN the Arsip System SHALL store the file in the storage directory with a unique filename

### Requirement 2

**User Story:** As a petugas arsip, I want to see validation errors when uploading invalid files, so that I know what went wrong and can correct it

#### Acceptance Criteria

1. WHEN a user uploads a file with invalid type THEN the Arsip System SHALL reject the upload and display an error message listing allowed file types
2. WHEN a user uploads a file exceeding size limit THEN the Arsip System SHALL reject the upload and display an error message with the maximum allowed size
3. WHEN a file upload fails due to server error THEN the Arsip System SHALL display a user-friendly error message
4. WHEN validation errors occur THEN the Arsip System SHALL preserve all other form input values

### Requirement 3

**User Story:** As a petugas arsip, I want to view and download uploaded files, so that I can access the documents when needed

#### Acceptance Criteria

1. WHEN a user views arsip detail page with uploaded file THEN the Arsip System SHALL display the filename with a download button
2. WHEN a user clicks the download button THEN the Arsip System SHALL serve the file for download with proper headers
3. WHEN a user views arsip detail page with PDF file THEN the Arsip System SHALL provide a preview button
4. WHEN a user clicks preview button for PDF THEN the Arsip System SHALL display the PDF in a modal or new tab
5. WHEN a user views arsip detail page with image file THEN the Arsip System SHALL display a thumbnail preview

### Requirement 4

**User Story:** As a petugas arsip, I want old files to be deleted when I upload a replacement file, so that storage space is managed efficiently

#### Acceptance Criteria

1. WHEN a user uploads a new file while editing an arsip that already has a file THEN the Arsip System SHALL delete the old file from storage
2. WHEN a user deletes an arsip record THEN the Arsip System SHALL delete the associated file from storage
3. WHEN file deletion fails THEN the Arsip System SHALL log the error but continue with the database operation

### Requirement 5

**User Story:** As a system administrator, I want uploaded files to be stored securely with unique names, so that files cannot be overwritten or accessed without authorization

#### Acceptance Criteria

1. WHEN the Arsip System stores an uploaded file THEN the system SHALL generate a unique filename using timestamp and random string
2. WHEN the Arsip System stores an uploaded file THEN the system SHALL preserve the original file extension
3. WHEN the Arsip System stores an uploaded file THEN the system SHALL organize files in subdirectories by year and month
4. WHEN a user attempts to download a file THEN the Arsip System SHALL verify the user is authenticated
5. WHEN the Arsip System serves a file for download THEN the system SHALL set appropriate content-type headers

### Requirement 6

**User Story:** As a petugas arsip, I want to see upload progress and confirmation, so that I know the upload is working and when it completes

#### Acceptance Criteria

1. WHEN a user selects a file THEN the Arsip System SHALL display the selected filename below the input field
2. WHEN a user submits a form with file upload THEN the Arsip System SHALL show a loading indicator
3. WHEN file upload completes successfully THEN the Arsip System SHALL display a success message with the saved filename
4. WHEN viewing edit form with existing file THEN the Arsip System SHALL display current file information with file size

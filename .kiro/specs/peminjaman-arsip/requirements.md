# Requirements Document - Peminjaman Arsip

## Introduction

Sistem Q-SOFT Pengarsipan memerlukan modul Peminjaman Arsip untuk mengelola proses peminjaman dan pengembalian arsip. Fitur ini memungkinkan petugas untuk mencatat peminjaman arsip oleh pegawai, melacak status peminjaman, dan mengelola pengembalian arsip dengan riwayat lengkap.

## Glossary

- **Peminjaman Arsip**: Transaksi peminjaman dokumen arsip oleh pegawai untuk keperluan tertentu
- **Peminjam**: Pegawai yang meminjam arsip
- **Status Peminjaman**: Status arsip (Tersedia, Dipinjam, Dikembalikan, Hilang)
- **Petugas**: User yang mengelola transaksi peminjaman
- **System**: Sistem Q-SOFT Pengarsipan

## Requirements

### Requirement 1

**User Story:** As a petugas, I want to record a new archive borrowing transaction, so that I can track who borrowed which archive

#### Acceptance Criteria

1. WHEN a petugas accesses the peminjaman page THEN the System SHALL display a button to create new borrowing transaction
2. WHEN a petugas clicks create borrowing button THEN the System SHALL display a form with fields for arsip selection, peminjam_nama, peminjam_unit, tanggal_pinjam, and keterangan
3. WHEN a petugas submits the borrowing form THEN the System SHALL validate that the selected arsip has status_peminjaman 'Tersedia'
4. WHEN a borrowing transaction is created THEN the System SHALL update the arsip status_peminjaman to 'Dipinjam'
5. WHEN a borrowing transaction is created THEN the System SHALL store the transaction record with created_by as the current user

### Requirement 2

**User Story:** As a petugas, I want to view a list of all borrowing transactions, so that I can monitor archive circulation

#### Acceptance Criteria

1. WHEN a petugas accesses the peminjaman page THEN the System SHALL display a list of all borrowing transactions with nomor_arsip, nama_arsip, peminjam, unit, tanggal_pinjam, tanggal_kembali, and status
2. WHEN displaying the borrowing list THEN the System SHALL use DataTables for pagination, search, and sorting
3. WHEN displaying borrowing status THEN the System SHALL show status badges with different colors (Dipinjam: warning/yellow, Dikembalikan: success/green, Hilang: danger/red)
4. WHEN a petugas searches in the borrowing list THEN the System SHALL filter results by nomor_arsip, nama_arsip, peminjam_nama, or peminjam_unit

### Requirement 3

**User Story:** As a petugas, I want to filter borrowing transactions by status and date, so that I can find specific records quickly

#### Acceptance Criteria

1. WHEN the peminjaman page loads THEN the System SHALL provide filter options for status and date range
2. WHEN a petugas selects a status filter THEN the System SHALL display only transactions matching that status
3. WHEN a petugas selects a date range THEN the System SHALL display only transactions within that period
4. WHEN multiple filters are applied THEN the System SHALL combine all filter criteria using AND logic

### Requirement 4

**User Story:** As a petugas, I want to record archive returns, so that I can update the borrowing status and make archives available again

#### Acceptance Criteria

1. WHEN a petugas views a borrowing transaction with status 'Dipinjam' THEN the System SHALL display a return button
2. WHEN a petugas clicks the return button THEN the System SHALL display a form with tanggal_kembali and keterangan_kembali fields
3. WHEN a petugas submits the return form THEN the System SHALL validate that tanggal_kembali is greater than or equal to tanggal_pinjam
4. WHEN a return transaction is recorded THEN the System SHALL update the peminjaman record with tanggal_kembali and keterangan_kembali
5. WHEN a return transaction is recorded THEN the System SHALL update the arsip status_peminjaman to 'Tersedia'

### Requirement 5

**User Story:** As a petugas, I want to mark an archive as lost, so that I can track archives that were not returned

#### Acceptance Criteria

1. WHEN a petugas views a borrowing transaction with status 'Dipinjam' THEN the System SHALL display a mark as lost button
2. WHEN a petugas clicks mark as lost button THEN the System SHALL display a confirmation dialog
3. WHEN a petugas confirms marking as lost THEN the System SHALL update the peminjaman status to 'Hilang'
4. WHEN an archive is marked as lost THEN the System SHALL update the arsip status_peminjaman to 'Hilang'
5. WHEN an archive is marked as lost THEN the System SHALL record the timestamp and user who marked it

### Requirement 6

**User Story:** As a petugas, I want to view detailed information about a borrowing transaction, so that I can see the complete history

#### Acceptance Criteria

1. WHEN a petugas clicks view on a borrowing transaction THEN the System SHALL display detailed information including all borrowing fields
2. WHEN viewing borrowing details THEN the System SHALL display arsip information with a link to the arsip detail page
3. WHEN viewing borrowing details THEN the System SHALL display the duration of borrowing in days
4. WHEN viewing borrowing details THEN the System SHALL display created_by and created_at information
5. WHEN viewing a returned borrowing THEN the System SHALL display return information including tanggal_kembali and keterangan_kembali

### Requirement 7

**User Story:** As a petugas, I want to see borrowing statistics on the dashboard, so that I can monitor archive circulation at a glance

#### Acceptance Criteria

1. WHEN the dashboard loads THEN the System SHALL display a count of currently borrowed archives
2. WHEN the dashboard loads THEN the System SHALL display a count of overdue borrowings if applicable
3. WHEN the dashboard loads THEN the System SHALL display a count of lost archives
4. WHEN the dashboard loads THEN the System SHALL display recent borrowing activities

### Requirement 8

**User Story:** As a petugas, I want to prevent borrowing of unavailable archives, so that I can maintain data integrity

#### Acceptance Criteria

1. WHEN creating a borrowing transaction THEN the System SHALL only allow selection of arsip with status_peminjaman 'Tersedia'
2. WHEN an arsip is already borrowed THEN the System SHALL not display it in the available arsip dropdown
3. WHEN attempting to borrow an unavailable arsip THEN the System SHALL display an error message
4. WHEN viewing arsip details THEN the System SHALL display current borrowing status

### Requirement 9

**User Story:** As a petugas, I want to see borrowing history for each archive, so that I can track how often an archive is borrowed

#### Acceptance Criteria

1. WHEN viewing arsip details THEN the System SHALL display a borrowing history section
2. WHEN displaying borrowing history THEN the System SHALL show all past borrowing transactions for that arsip
3. WHEN displaying borrowing history THEN the System SHALL order transactions by tanggal_pinjam descending
4. WHEN displaying borrowing history THEN the System SHALL show peminjam, dates, and status for each transaction

### Requirement 10

**User Story:** As an admin, I want to prevent deletion of arsip that have borrowing history, so that I can maintain historical records

#### Acceptance Criteria

1. WHEN attempting to delete an arsip THEN the System SHALL check if the arsip has any borrowing records
2. WHEN an arsip has borrowing history THEN the System SHALL prevent deletion and display an error message
3. WHEN an arsip has no borrowing history THEN the System SHALL allow deletion
4. WHEN soft deleting an arsip THEN the System SHALL maintain the relationship with borrowing records

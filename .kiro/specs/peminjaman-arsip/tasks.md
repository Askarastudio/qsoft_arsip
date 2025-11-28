# Implementation Plan - Peminjaman Arsip

- [x] 1. Create database migration and model


  - Create migration `create_peminjaman_arsip_table` with all fields and indexes
  - Create `PeminjamanArsip` model with fillable, casts, and relationships
  - Add `hasManyPeminjaman` relationship to Arsip model
  - Run migration to create table
  - _Requirements: 1.1, 1.4, 1.5, 4.4, 4.5, 5.3, 5.4, 9.2, 10.1_

- [x] 2. Create PeminjamanService for business logic


  - Create `app/Services/PeminjamanService.php`
  - Implement `createBorrowing()` method with transaction handling
  - Implement `processReturn()` method with arsip status update
  - Implement `markAsLost()` method with status updates
  - Implement `calculateDuration()` helper method
  - Implement `getStatistics()` for dashboard
  - Implement `getBorrowingHistory()` for arsip detail
  - _Requirements: 1.3, 1.4, 1.5, 4.3, 4.4, 4.5, 5.3, 5.4, 5.5, 6.3, 7.1, 7.3, 9.2_

- [ ]* 2.1 Write property test for borrowing availability validation
  - **Property 1: Only available archives can be borrowed**
  - **Validates: Requirements 1.3, 8.1**

- [ ]* 2.2 Write property test for borrowing status update
  - **Property 2: Borrowing updates arsip status to Dipinjam**
  - **Validates: Requirements 1.4**

- [ ]* 2.3 Write property test for creator recording
  - **Property 3: Borrowing records creator**
  - **Validates: Requirements 1.5**

- [ ]* 2.4 Write property test for return date validation
  - **Property 8: Return date validation**
  - **Validates: Requirements 4.3**

- [ ]* 2.5 Write property test for return status update
  - **Property 10: Return updates arsip status to Tersedia**
  - **Validates: Requirements 4.5**

- [ ]* 2.6 Write property test for mark as lost status updates
  - **Property 11: Mark as lost updates peminjaman status**
  - **Property 12: Mark as lost updates arsip status**
  - **Validates: Requirements 5.3, 5.4**

- [ ]* 2.7 Write property test for duration calculation
  - **Property 14: Duration calculation accuracy**
  - **Validates: Requirements 6.3**

- [x] 3. Create Form Request classes for validation


  - Create `StorePeminjamanRequest` with validation rules
  - Add custom validation for arsip availability in `StorePeminjamanRequest`
  - Create `ReturnPeminjamanRequest` with date validation
  - Add custom error messages for better UX
  - _Requirements: 1.3, 2.1, 4.3_

- [x] 4. Create PeminjamanArsipController with core methods


  - Create `PeminjamanArsipController`
  - Implement `index()` method to display list view
  - Implement `data()` method for DataTables JSON response
  - Implement `create()` method to show borrowing form
  - Implement `store()` method to create borrowing transaction
  - Implement `show()` method to display detail view
  - Add middleware for authentication and authorization
  - _Requirements: 1.1, 1.2, 2.1, 6.1, 6.2_

- [x] 5. Add return and mark as lost methods to controller


  - Implement `return()` method to show return form
  - Implement `processReturn()` method to handle return submission
  - Implement `markAsLost()` method to mark archive as lost
  - Add validation and error handling for each method
  - _Requirements: 4.1, 4.2, 5.1, 5.2_

- [x] 6. Create routes for peminjaman module


  - Add resource routes for PeminjamanArsipController
  - Add custom route for `data()` method (DataTables)
  - Add custom routes for `return()` and `processReturn()`
  - Add custom route for `markAsLost()`
  - Apply auth middleware to all routes
  - Apply role middleware (admin, petugas can manage; viewer can only view)
  - _Requirements: All_

- [x] 7. Create index view with DataTables and filters


  - Create `resources/views/peminjaman/index.blade.php`
  - Add page header with "Pinjam Arsip Baru" button
  - Add filter section (status dropdown, date range picker)
  - Implement server-side DataTables with AJAX
  - Add columns: nomor_arsip, nama_arsip, peminjam, unit, tanggal_pinjam, tanggal_kembali, status, actions
  - Add status badges with colors (Dipinjam: warning, Dikembalikan: success, Hilang: danger)
  - Add action buttons (View, Return, Mark as Lost) based on status
  - _Requirements: 2.1, 2.3, 3.1_

- [ ]* 7.1 Write property test for search functionality
  - **Property 4: Search filters by multiple fields**
  - **Validates: Requirements 2.4**

- [ ]* 7.2 Write property test for status filter
  - **Property 5: Status filter returns matching records**
  - **Validates: Requirements 3.2**

- [ ]* 7.3 Write property test for date range filter
  - **Property 6: Date range filter returns records within period**
  - **Validates: Requirements 3.3**

- [ ]* 7.4 Write property test for combined filters
  - **Property 7: Multiple filters combine with AND logic**
  - **Validates: Requirements 3.4**

- [x] 8. Create borrowing form view


  - Create `resources/views/peminjaman/create.blade.php`
  - Add form with arsip selection dropdown (only available arsip)
  - Add peminjam_nama and peminjam_unit input fields
  - Add tanggal_pinjam date picker (default: today)
  - Add keterangan textarea (optional)
  - Implement client-side validation
  - Add Select2 for arsip dropdown with search
  - _Requirements: 1.2, 8.2_

- [ ]* 8.1 Write property test for available arsip dropdown
  - **Property 18: Dropdown excludes borrowed archives**
  - **Validates: Requirements 8.2**



- [ ] 9. Create detail view with return and mark as lost modals
  - Create `resources/views/peminjaman/show.blade.php`
  - Display arsip information with link to arsip detail
  - Display peminjaman information (peminjam, unit, dates, duration)
  - Display status badge and keterangan
  - Display audit information (created_by, created_at)
  - Add Return button (if status = Dipinjam)
  - Add Mark as Lost button (if status = Dipinjam)
  - Create return modal with tanggal_kembali and keterangan_kembali fields


  - Create mark as lost confirmation modal
  - _Requirements: 4.1, 4.2, 5.1, 5.2, 6.1, 6.2, 6.4, 6.5_

- [ ] 10. Update dashboard with peminjaman statistics
  - Update `DashboardController` to include peminjaman statistics
  - Add statistics cards: Total Dipinjam, Total Dikembalikan, Total Hilang
  - Add recent borrowing activities section (last 5 transactions)
  - Update dashboard view to display new statistics
  - _Requirements: 7.1, 7.2, 7.3, 7.4_

- [ ]* 10.1 Write property test for dashboard borrowed count
  - **Property 15: Dashboard counts currently borrowed archives**
  - **Validates: Requirements 7.1**

- [ ]* 10.2 Write property test for dashboard lost count
  - **Property 16: Dashboard counts lost archives**
  - **Validates: Requirements 7.3**



- [ ]* 10.3 Write property test for recent activities ordering
  - **Property 17: Recent activities ordered by date**
  - **Validates: Requirements 7.4**

- [ ] 11. Update arsip detail view with borrowing history
  - Update `resources/views/arsip/show.blade.php`
  - Add "Riwayat Peminjaman" section
  - Display borrowing history table with columns: peminjam, unit, tanggal_pinjam, tanggal_kembali, status, actions
  - Order history by tanggal_pinjam descending
  - Add link to view peminjaman detail
  - Display current borrowing status prominently
  - _Requirements: 8.4, 9.1, 9.2, 9.3, 9.4_

- [x]* 11.1 Write property test for borrowing history completeness


  - **Property 19: Borrowing history shows all transactions**
  - **Validates: Requirements 9.2**

- [ ]* 11.2 Write property test for borrowing history ordering
  - **Property 20: Borrowing history ordered by date descending**
  - **Validates: Requirements 9.3**

- [ ] 12. Update ArsipController to prevent deletion with borrowing history
  - Modify `destroy()` method in ArsipController
  - Check if arsip has any peminjaman records before deletion
  - Prevent deletion if borrowing history exists
  - Display error message: "Arsip tidak dapat dihapus karena memiliki riwayat peminjaman"
  - Allow deletion if no borrowing history
  - _Requirements: 10.1, 10.2, 10.3, 10.4_

- [ ]* 12.1 Write property test for deletion prevention
  - **Property 21: Deletion prevented with borrowing history**
  - **Validates: Requirements 10.2**



- [ ]* 12.2 Write property test for deletion allowance
  - **Property 22: Deletion allowed without borrowing history**
  - **Validates: Requirements 10.3**



- [ ]* 12.3 Write property test for soft delete relationships
  - **Property 23: Soft delete maintains relationships**
  - **Validates: Requirements 10.4**

- [ ] 13. Update sidebar navigation
  - Add "Peminjaman Arsip" menu item under "Transaksi" section
  - Add icon for peminjaman menu


  - Ensure menu is visible for admin and petugas roles
  - Hide menu for viewer role (they can still access via direct link)
  - _Requirements: All_

- [ ] 14. Create seeder for sample peminjaman data
  - Create `PeminjamanArsipSeeder`
  - Generate 20-30 sample peminjaman records
  - Include mix of statuses: Dipinjam, Dikembalikan, Hilang
  - Use realistic peminjam names and units


  - Ensure dates are logical (tanggal_kembali >= tanggal_pinjam)
  - Update DatabaseSeeder to call PeminjamanArsipSeeder
  - _Requirements: All_

- [ ] 15. Checkpoint - Ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.




- [ ]* 16. Write integration tests for complete flows
  - Test complete borrowing flow (create → verify status update)
  - Test complete return flow (borrow → return → verify updates)
  - Test mark as lost flow (borrow → mark lost → verify updates)
  - Test dashboard statistics integration
  - Test arsip detail borrowing history integration
  - _Requirements: All_

- [ ] 17. Add error handling and user feedback
  - Implement try-catch blocks for all service methods
  - Add error logging for failures
  - Display user-friendly error messages with SweetAlert
  - Add success messages for all operations
  - Add loading indicators for AJAX operations
  - _Requirements: All_

- [ ] 18. Manual testing and UI polish
  - Test all CRUD operations
  - Test filters and search
  - Test return and mark as lost operations
  - Test dashboard statistics
  - Test arsip detail integration
  - Test deletion prevention
  - Verify responsive design
  - Polish UI/UX (spacing, colors, icons)
  - _Requirements: All_

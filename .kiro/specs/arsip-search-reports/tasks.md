# Implementation Plan

- [x] 1. Set up routes and basic controller structure


  - Create routes for search and all report pages in web.php
  - Create ArsipSearchController with index and search methods
  - Create ReportController with methods for each report type
  - Add route names following Laravel conventions
  - _Requirements: 1.1, 2.1, 3.1, 4.1_





- [ ] 2. Implement archive search functionality
  - [ ] 2.1 Create search view with filter form
    - Build search interface with fields for code, title, date range, berkas, and location
    - Add responsive form layout using Bootstrap


    - Include clear labels and placeholders
    - _Requirements: 1.1, 6.1_
  
  - [ ] 2.2 Add query scopes to Arsip model
    - Implement scopeSearchByCode for partial code matching
    - Implement scopeSearchByTitle for partial title matching
    - Implement scopeFilterByDateRange for date filtering
    - Implement scopeFilterByBerkas for berkas filtering
    - Implement scopeFilterByLocation for hierarchical location filtering
    - Implement scopeWithFullRelations for eager loading
    - _Requirements: 1.3, 1.4, 1.5, 1.6, 1.7_
  
  - [ ]* 2.3 Write property test for search filter consistency
    - **Property 1: Search result consistency**
    - **Validates: Requirements 1.2**

  
  - [ ]* 2.4 Write property test for text search case insensitivity
    - **Property 10: Text search case insensitivity**
    - **Validates: Requirements 1.3, 1.4**
  
  - [ ] 2.5 Implement search method in ArsipSearchController
    - Validate search input
    - Apply filters using query scopes
    - Return JSON response with results
    - Handle empty results gracefully
    - _Requirements: 1.2, 1.8, 6.3_
  
  - [x]* 2.6 Write property test for date range filtering




    - **Property 2: Date range filter correctness**
    - **Validates: Requirements 1.5**
  
  - [ ]* 2.7 Write property test for location hierarchy
    - **Property 3: Location filter hierarchy**
    - **Validates: Requirements 1.7**


- [ ] 3. Create report service and PDF export service
  - [ ] 3.1 Create ReportService class
    - Implement getArsipReportData method with filters
    - Implement getRetensiReportData method with filters
    - Implement getPeminjamanReportData method with filters
    - Implement filter application methods for each report type
    - Implement calculateRetensiStatus method
    - _Requirements: 2.2, 2.6, 3.2, 4.2_
  
  - [ ] 3.2 Implement retention calculation logic
    - Calculate retention due date by adding retention period to creation date
    - Determine retention status by comparing current date with due date


    - Return structured retention data array
    - _Requirements: 3.4, 3.5_
  
  - [ ]* 3.3 Write property test for retention due date calculation
    - **Property 4: Retention due date calculation**
    - **Validates: Requirements 3.4**
  
  - [ ]* 3.4 Write property test for retention status determination
    - **Property 5: Retention status determination**



    - **Validates: Requirements 3.6, 3.7**
  
  - [ ] 3.5 Create PdfExportService class
    - Install and configure DomPDF or Laravel Snappy
    - Implement generateArsipReport method

    - Implement generateRetensiReport method
    - Implement generatePeminjamanReport method
    - Implement formatPdfHeader and formatPdfFooter helpers
    - _Requirements: 2.4, 3.8, 4.8, 5.1, 5.2_
  
  - [ ]* 3.6 Write property test for report filter application
    - **Property 7: Report filter application**

    - **Validates: Requirements 2.6**

- [ ] 4. Implement archive report functionality
  - [ ] 4.1 Create archive report view
    - Build filter form with berkas, document type, creator, date range, location filters
    - Add report display table with proper columns
    - Include export to PDF button

    - Add loading indicators
    - _Requirements: 2.1, 2.3, 6.2_
  
  - [ ] 4.2 Implement report generation methods in ReportController
    - Implement arsipReport method to show form
    - Implement generateArsipReport method to display results
    - Validate filter inputs
    - Call ReportService to get filtered data
    - Return view with data
    - _Requirements: 2.2, 2.6, 2.7_
  
  - [ ] 4.3 Implement PDF export for archive report
    - Implement exportArsipReportPdf method
    - Call PdfExportService to generate PDF
    - Include report metadata (title, date, filters)
    - Format table with proper styling
    - Return PDF download response
    - _Requirements: 2.4, 5.2, 5.5_
  
  - [x] 4.4 Create PDF template for archive report

    - Design PDF layout with header and footer
    - Include page numbers and report metadata
    - Format table with borders and readable fonts
    - Implement repeating headers for multi-page reports
    - _Requirements: 5.1, 5.2, 5.3, 5.6_

- [x] 5. Implement retention report functionality


  - [x] 5.1 Create retention report view


    - Build filter form with status, date range, and berkas filters
    - Add report display table with retention columns
    - Include export to PDF button
    - Add status badges for visual clarity
    - _Requirements: 3.1, 3.3_
  
  - [x] 5.2 Implement report generation methods in ReportController

    - Implement retensiReport method to show form
    - Implement generateRetensiReport method to display results
    - Validate filter inputs
    - Call ReportService to get data with retention calculations
    - Apply retention status filters
    - Return view with data
    - _Requirements: 3.2, 3.6, 3.7_
  
  - [x] 5.3 Implement PDF export for retention report

    - Implement exportRetensiReportPdf method
    - Call PdfExportService to generate PDF
    - Include retention-specific columns
    - Format dates and status clearly
    - Return PDF download response
    - _Requirements: 3.8, 5.2, 5.5_
  
  - [x] 5.4 Create PDF template for retention report


    - Design PDF layout with retention-specific columns
    - Include color coding for status if possible
    - Format dates consistently
    - _Requirements: 5.1, 5.2, 5.6_

- [x] 6. Implement borrowing report functionality


  - [x] 6.1 Create borrowing report view


    - Build filter form with date range, borrower, status, and archive filters
    - Add report display table with borrowing columns
    - Include export to PDF button
    - Add status badges for borrowed/returned/overdue
    - _Requirements: 4.1, 4.3_
  
  - [x] 6.2 Implement report generation methods in ReportController

    - Implement peminjamanReport method to show form
    - Implement generatePeminjamanReport method to display results
    - Validate filter inputs
    - Call ReportService to get filtered borrowing data
    - Apply status and date filters
    - Calculate overdue status for unreturned items
    - Return view with data
    - _Requirements: 4.2, 4.4, 4.5, 4.6, 4.7_
  
  - [ ]* 6.3 Write property test for borrowing status filter
    - **Property 6: Borrowing status filter accuracy**
    - **Validates: Requirements 4.6**
  
  - [x] 6.4 Implement PDF export for borrowing report

    - Implement exportPeminjamanReportPdf method
    - Call PdfExportService to generate PDF
    - Include all borrowing columns
    - Format status clearly
    - Return PDF download response
    - _Requirements: 4.8, 5.2, 5.5_
  
  - [x] 6.5 Create PDF template for borrowing report


    - Design PDF layout with borrowing-specific columns
    - Include status indicators
    - Format dates and durations
    - _Requirements: 5.1, 5.2, 5.6_

- [ ]* 7. Write property test for PDF export consistency
  - **Property 8: PDF export data consistency**
  - **Validates: Requirements 2.4, 3.8, 4.8**

- [ ]* 8. Write property test for empty result handling
  - **Property 9: Empty result handling**
  - **Validates: Requirements 6.3**

- [x] 9. Add navigation menu items


  - Add "Pencarian Arsip" menu item in sidebar
  - Add "Laporan Arsip" menu item under LAPORAN section
  - Add "Laporan Retensi" menu item under LAPORAN section
  - Add "Laporan Peminjaman" menu item under LAPORAN section
  - Ensure menu items link to correct routes
  - _Requirements: 6.7_

- [x] 10. Implement error handling and user feedback


  - Add validation error display in all forms
  - Add success messages for report generation
  - Add error messages for PDF generation failures
  - Implement try-catch blocks in all controller methods
  - Log errors appropriately
  - _Requirements: 6.4_

- [x] 11. Add database indexes for performance


  - Create index on arsip.nomor_arsip
  - Create index on arsip.nama_arsip
  - Create index on arsip.tanggal_arsip
  - Create index on arsip.berkas_id
  - Create index on arsip.retensi
  - Create index on peminjaman_arsip.tanggal_pinjam
  - Create index on peminjaman_arsip.status
  - Create index on peminjaman_arsip.peminjam_nama
  - _Requirements: 6.6_

- [x] 12. Implement pagination for large result sets

  - Add pagination to search results
  - Add pagination to report displays
  - Configure reasonable page size (e.g., 50 records)
  - _Requirements: 6.6_

- [x] 13. Final checkpoint - Ensure all tests pass



  - Ensure all tests pass, ask the user if questions arise.

# Requirements Document - User Management

## Introduction

Sistem Q-SOFT Pengarsipan memerlukan modul User Management untuk administrator mengelola akun pengguna sistem. Fitur ini memungkinkan admin untuk membuat, melihat, mengedit, dan menghapus user, serta mengatur role dan permissions mereka.

## Glossary

- **Admin**: User dengan role administrator yang memiliki akses penuh ke sistem
- **Petugas**: User dengan role petugas yang dapat mengelola master data dan transaksi
- **Viewer**: User dengan role viewer yang hanya dapat melihat data (read-only)
- **User Management**: Modul untuk mengelola akun pengguna sistem

## Requirements

### Requirement 1

**User Story:** As an admin, I want to view a list of all users in the system, so that I can see who has access

#### Acceptance Criteria

1. WHEN an admin accesses the user management page THEN the system SHALL display a list of all users with their username, name, email, and role
2. WHEN displaying the user list THEN the system SHALL use DataTables for pagination, search, and sorting
3. WHEN an admin searches for a user THEN the system SHALL filter results by username, name, or email
4. WHEN displaying user roles THEN the system SHALL show role badges with different colors (admin: purple, petugas: blue, viewer: gray)

### Requirement 2

**User Story:** As an admin, I want to create new user accounts, so that I can give access to new staff members

#### Acceptance Criteria

1. WHEN an admin clicks create user button THEN the system SHALL display a form with fields for username, name, email, password, password confirmation, and role
2. WHEN an admin submits the create form THEN the system SHALL validate that username and email are unique
3. WHEN an admin submits the create form THEN the system SHALL validate that password is at least 8 characters
4. WHEN an admin submits the create form THEN the system SHALL validate that password and password confirmation match
5. WHEN user creation succeeds THEN the system SHALL hash the password and store the user record

### Requirement 3

**User Story:** As an admin, I want to edit existing user accounts, so that I can update user information or change their role

#### Acceptance Criteria

1. WHEN an admin clicks edit on a user THEN the system SHALL display a form pre-filled with current user data
2. WHEN editing a user THEN the system SHALL allow changing name, email, and role
3. WHEN editing a user THEN the system SHALL NOT allow changing username
4. WHEN password field is left empty THEN the system SHALL keep the existing password
5. WHEN password field is filled THEN the system SHALL validate and update the password

### Requirement 4

**User Story:** As an admin, I want to delete user accounts, so that I can remove access for staff who no longer need it

#### Acceptance Criteria

1. WHEN an admin clicks delete on a user THEN the system SHALL show a confirmation dialog
2. WHEN an admin confirms deletion THEN the system SHALL soft delete the user record
3. WHEN deleting a user THEN the system SHALL prevent deletion of the currently logged-in admin
4. WHEN deleting a user THEN the system SHALL prevent deletion if user has created berkas or arsip records

### Requirement 5

**User Story:** As an admin, I want to see user activity information, so that I can track when users were created and last updated

#### Acceptance Criteria

1. WHEN viewing user details THEN the system SHALL display created_at timestamp
2. WHEN viewing user details THEN the system SHALL display updated_at timestamp
3. WHEN viewing user list THEN the system SHALL show last login information if available

### Requirement 6

**User Story:** As a non-admin user, I want to be prevented from accessing user management, so that only admins can manage users

#### Acceptance Criteria

1. WHEN a non-admin user attempts to access user management THEN the system SHALL return 403 Forbidden
2. WHEN a non-admin user views the sidebar THEN the system SHALL NOT display the User Management menu item
3. WHEN checking permissions THEN the system SHALL verify user role is admin before allowing access

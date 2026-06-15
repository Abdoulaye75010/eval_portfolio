<?php

return [
    // Authentication
    'login_title'        => 'Admin Login',
    'login_email'        => 'Email address',
    'login_password'     => 'Password',
    'login_remember'     => 'Remember me',
    'login_submit'       => 'Sign in',
    'logout'             => 'Logout',
    'invalid_credentials'=> 'These credentials do not match our records.',
    'not_admin'          => 'You do not have admin access.',
    'forbidden'          => 'Access denied.',

    // Dashboard
    'dashboard'          => 'Dashboard',
    'welcome'            => 'Welcome to your admin panel.',

    // Projects
    'projects'            => 'Projects',
    'new_project'         => 'New project',
    'edit_project'        => 'Edit project',
    'delete_project'      => 'Delete',
    'confirm_delete'      => 'Are you sure you want to delete this project?',
    'project_created'     => 'Project created successfully.',
    'project_updated'     => 'Project updated successfully.',
    'project_deleted'     => 'Project deleted successfully.',
    'no_projects'         => 'No projects yet.',

    // Form fields
    'form_lang_fr'         => 'Contenu en français',
    'form_lang_en'         => 'Content in English',
    'form_title'           => 'Title',
    'form_short_desc'      => 'Short description (max 160 characters)',
    'form_description'     => 'Full description',
    'form_image'           => 'Project image',
    'form_current_image'   => 'Current image',
    'form_github'          => 'GitHub URL',
    'form_demo'            => 'Demo URL',
    'form_technologies'    => 'Technologies (comma-separated)',
    'form_technologies_ph' => 'E.g.: Laravel, Vue.js, MySQL',
    'form_featured'        => 'Feature on homepage',
    'form_published'       => 'Publish project',
    'form_order'           => 'Display order',
    'form_save'            => 'Save',
    'form_cancel'          => 'Cancel',

    // Statuses
    'status_featured'   => 'Featured',
    'status_published'  => 'Published',
    'status_draft'      => 'Draft',
    'status_yes'        => 'Yes',
    'status_no'         => 'No',

    // Table headers
    'th_title'      => 'Title',
    'th_status'     => 'Status',
    'th_featured'   => 'Featured',
    'th_order'      => 'Order',
    'th_actions'    => 'Actions',

    // Global alerts
    'validation_errors_title' => 'Please fix the following errors:',

    // Validation — profile
    'val_name_required'      => 'Name is required.',
    'val_name_max'           => 'Name may not be longer than 255 characters.',
    'val_email_required'     => 'Email address is required.',
    'val_email_invalid'      => 'Please enter a valid email address.',
    'val_email_unique'       => 'This email address is already in use by another account.',
    'val_current_password_required' => 'The current password is required to save any changes.',
    'val_current_password_wrong'    => 'The current password you entered is incorrect.',
    'val_password_confirmed' => 'The password confirmation does not match.',
    'val_password_min'       => 'The password must be at least 8 characters.',

    // Profile
    'profile_title'            => 'My profile',
    'profile_subtitle'         => 'Update your personal information and password.',
    'profile_section_info'     => 'General information',
    'profile_section_password' => 'Change password',
    'profile_password_hint'         => 'Leave blank to keep your current password.',
    'profile_password_requirements' => 'The new password must be at least 8 characters long.',
    'profile_name'             => 'Name',
    'profile_email'            => 'Email address',
    'profile_section_confirm'  => 'Identity confirmation',
    'profile_confirm_hint'     => 'Enter your current password to confirm and save your changes.',
    'profile_current_password' => 'Current password',
    'profile_password'         => 'New password',
    'profile_password_confirm' => 'Confirm password',
    'profile_updated'          => 'Profile updated successfully.',
];

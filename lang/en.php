<?php
/**
 * English language file.
 * Also defines the global __() translation helper function.
 * This file is required once per request via index.php.
 */

/**
 * Translate a language key, optionally replacing :placeholders.
 * Falls back to the key itself if the translation is missing.
 * Output is NOT escaped here — escape at the view layer with htmlspecialchars()
 * or use the e() helper in controllers/views.
 */
function __(string $key, array $replace = []): string
{
    global $LANG;
    $text = $LANG[$key] ?? $key;
    foreach ($replace as $k => $v) {
        $text = str_replace(':' . $k, $v, $text);
    }
    return $text;
}

$LANG = [
    // ---- Auth -----------------------------------------------
    'auth.login'               => 'Login',
    'auth.register'            => 'Register',
    'auth.logout'              => 'Logout',
    'auth.email'               => 'Email Address',
    'auth.password'            => 'Password',
    'auth.full_name'           => 'Full Name',
    'auth.whatsapp'            => 'WhatsApp Number',
    'auth.role'                => 'Role',
    'auth.role_admin'          => 'Administrator',
    'auth.role_team'           => 'Team Member',
    'auth.role_client'         => 'Client',
    'auth.invalid_credentials' => 'Invalid email or password. Please try again.',
    'auth.register_success'    => 'Account created successfully! Please login.',
    'auth.no_account'          => "Don't have an account?",
    'auth.have_account'        => 'Already have an account?',
    'auth.confirm_password'    => 'Confirm Password',
    'auth.login_title'         => 'Welcome back',
    'auth.register_title'      => 'Create your account',
    'auth.login_subtitle'      => 'Sign in to your account to continue.',
    'auth.register_subtitle'   => 'Fill in the details below to get started.',

    // ---- Navigation -----------------------------------------
    'nav.dashboard'            => 'Dashboard',
    'nav.profile'              => 'My Profile',
    'nav.tasks'                => 'Tasks',
    'nav.language'             => 'Language',
    'nav.toggle_menu'          => 'Toggle menu',

    // ---- Dashboard ------------------------------------------
    'dashboard.welcome'        => 'Welcome back, :name!',
    'dashboard.total_tasks'    => 'Total Tasks',
    'dashboard.completed'      => 'Completed',
    'dashboard.pending'        => 'Pending',
    'dashboard.recent'         => 'Recent Activity',
    'dashboard.no_tasks'       => 'No tasks yet. Tasks will appear here once assigned.',
    'dashboard.your_role'      => 'Your Role',
    'dashboard.title'          => 'Title',
    'dashboard.assigned_to'    => 'Assigned To',

    // ---- Profile --------------------------------------------
    'profile.title'                  => 'My Profile',
    'profile.update_profile'         => 'Update Profile',
    'profile.change_password'        => 'Change Password',
    'profile.current_password'       => 'Current Password',
    'profile.new_password'           => 'New Password',
    'profile.confirm_new_password'   => 'Confirm New Password',
    'profile.update_success'         => 'Profile updated successfully.',
    'profile.password_changed'       => 'Password changed successfully.',
    'profile.wrong_current_password' => 'Current password is incorrect.',
    'profile.dark_mode'              => 'Dark Mode',
    'profile.light_mode'             => 'Light Mode',
    'profile.language'               => 'Language',
    'profile.preferences'            => 'Preferences',
    'profile.account_info'           => 'Account Information',
    'profile.member_since'           => 'Member since',

    // ---- Validation -----------------------------------------
    'validation.invalid_email'     => 'Please enter a valid email address.',
    'validation.password_required' => 'Password is required.',
    'validation.password_min'      => 'Password must be at least 6 characters long.',
    'validation.password_mismatch' => 'Passwords do not match.',
    'validation.fullname_required' => 'Full name must be at least 2 characters.',
    'validation.email_taken'       => 'This email address is already registered.',

    // ---- General --------------------------------------------
    'general.save'             => 'Save Changes',
    'general.cancel'           => 'Cancel',
    'general.submit'           => 'Submit',
    'general.loading'          => 'Loading...',
    'general.yes'              => 'Yes',
    'general.no'               => 'No',
    'general.status'           => 'Status',
    'general.actions'          => 'Actions',
    'general.search'           => 'Search',
    'general.back'             => 'Back',

    // ---- Footer ---------------------------------------------
    'footer.contact'           => 'Contact Us',
    'footer.rights'            => 'All rights reserved.',

    // ---- Task statuses --------------------------------------
    'task.status.pending'      => 'Pending',
    'task.status.in_progress'  => 'In Progress',
    'task.status.completed'    => 'Completed',
    'task.status.cancelled'    => 'Cancelled',

    // ---- Task priorities ------------------------------------
    'task.priority.low'        => 'Low',
    'task.priority.medium'     => 'Medium',
    'task.priority.high'       => 'High',

    // ---- Task CRUD ------------------------------------------
    'nav.users'                => 'Users',
    'task.title'               => 'Task Title',
    'task.description'         => 'Description',
    'task.priority'            => 'Priority',
    'task.assigned_to'         => 'Assign To',
    'task.due_date'            => 'Due Date',
    'task.created_by'          => 'Created By',
    'task.new'                 => 'New Task',
    'task.edit'                => 'Edit Task',
    'task.delete'              => 'Delete',
    'task.delete_confirm'      => 'Are you sure you want to delete this task?',
    'task.create_success'      => 'Task created successfully.',
    'task.update_success'      => 'Task updated successfully.',
    'task.delete_success'      => 'Task deleted successfully.',
    'task.status_updated'      => 'Task status updated.',
    'task.filter_all'          => 'All',
    'task.no_tasks'            => 'No tasks found.',
    'task.due_soon'            => 'Tasks Due Soon!',
    'task.due_soon_msg'        => ':count task(s) due within :days days.',
    'task.view_tasks'          => 'View Tasks',
    'task.overdue'             => 'Overdue',
    'task.not_assigned'        => 'Unassigned',

    // ---- User Management ------------------------------------
    'user.title'               => 'User Management',
    'user.edit'                => 'Edit User',
    'user.delete'              => 'Delete',
    'user.delete_confirm'      => 'Are you sure you want to delete this user?',
    'user.delete_self'         => 'You cannot delete your own account.',
    'user.update_success'      => 'User updated successfully.',
    'user.delete_success'      => 'User deleted successfully.',
    'user.joined'              => 'Joined',
    'user.total'               => 'Total Users',
    'user.cannot_change_own_role' => 'You cannot change your own role.',
    'user.you'                 => 'You',
    'user.no_users'            => 'No users found.',
];

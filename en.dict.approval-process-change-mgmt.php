<?php
/**
 * Localized data
 *
 * @copyright   Copyright (C) 2013 XXXXX
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

Dict::Add('EN US', 'English', 'English', array(
	'Class:ChangeApprovalScheme'    => 'Change Approval',
    'Class:ChangeApprovalScheme+'   => 'Approval process for change tickets',

    'ChangeApproval:Title'    => 'Change Approval Request',
    'ChangeApproval:FormBody' => 'Please review the change request. If rejecting, you must enter a reason in the comment field below.',

    // ApprovalRule new field
    'Class:ApprovalRule/Attribute:apply_to_change'  => 'Apply to Change classes',
    'Class:ApprovalRule/Attribute:apply_to_change+' => 'Select which Change subtypes this rule applies to',
    'Class:ApprovalRule/Attribute:apply_to_change/Value:NormalChange'    => 'Normal Change',
    'Class:ApprovalRule/Attribute:apply_to_change/Value:EmergencyChange' => 'Emergency Change',
    'Class:ApprovalRule/Attribute:apply_to_change/Value:RoutineChange'   => 'Routine Change',

    // NormalChange new states
    'Class:Change/Attribute:status/Value:waiting_manager_approval'        => 'Waiting for Manager Approval',
    'Class:Change/Attribute:status/Value:manager_approved'                => 'Manager Approved',
    'Class:Change/Attribute:status/Value:manager_rejected'                => 'Rejected by Manager',
    'Class:Change/Attribute:status/Value:waiting_supervisor_approval'     => 'Waiting for Supervisor Approval',
    'Class:Change/Attribute:status/Value:supervisor_approved'             => 'Supervisor Approved',
    'Class:Change/Attribute:status/Value:supervisor_rejected'             => 'Rejected by Supervisor',
    'Class:Change/Attribute:status/Value:waiting_change_manager_approval' => 'Waiting for Change Manager Approval',
    'Class:Change/Attribute:status/Value:change_manager_approved'         => 'Change Manager Approved',
    'Class:Change/Attribute:status/Value:change_manager_rejected'         => 'Rejected by Change Manager',

    // NormalChange stimuli
    'Class:NormalChange/Stimulus:ev_waiting_manager_approval'        => 'Send for Manager Approval',
    'Class:NormalChange/Stimulus:ev_manager_approved'                => 'Approve',
    'Class:NormalChange/Stimulus:ev_manager_rejected'                => 'Reject',
    'Class:NormalChange/Stimulus:ev_waiting_supervisor_approval'     => 'Send for Supervisor Approval',
    'Class:NormalChange/Stimulus:ev_supervisor_approved'             => 'Approve',
    'Class:NormalChange/Stimulus:ev_supervisor_rejected'             => 'Reject',
    'Class:NormalChange/Stimulus:ev_waiting_change_manager_approval' => 'Send for Change Manager Approval',
    'Class:NormalChange/Stimulus:ev_change_manager_approved'         => 'Approve',
    'Class:NormalChange/Stimulus:ev_change_manager_rejected'         => 'Reject',

    // EmergencyChange stimuli
    'Class:EmergencyChange/Stimulus:ev_waiting_manager_approval'        => 'Send for Manager Approval',
    'Class:EmergencyChange/Stimulus:ev_manager_approved'                => 'Approve',
    'Class:EmergencyChange/Stimulus:ev_manager_rejected'                => 'Reject',
    'Class:EmergencyChange/Stimulus:ev_waiting_supervisor_approval'     => 'Send for Supervisor Approval',
    'Class:EmergencyChange/Stimulus:ev_supervisor_approved'             => 'Approve',
    'Class:EmergencyChange/Stimulus:ev_supervisor_rejected'             => 'Reject',
    'Class:EmergencyChange/Stimulus:ev_waiting_change_manager_approval' => 'Send for Change Manager Approval',
    'Class:EmergencyChange/Stimulus:ev_change_manager_approved'         => 'Approve',
    'Class:EmergencyChange/Stimulus:ev_change_manager_rejected'         => 'Reject',
));
?>

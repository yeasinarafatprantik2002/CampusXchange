<?php

require_once __DIR__ . '/../../lib/form_validation.php';
require_once __DIR__ . '/../model/AdminModel.php';

$user = require_role('admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    render_action_result(405, 'Submit an administration action to continue.', 'admin/view/user-management.php');
    exit;
}

$action = post_string('action');
$values = array(
    'action' => $action,
    'setting_key' => post_string('setting_key'),
    'setting_value' => post_string('setting_value'),
    'user_id' => post_string('user_id'),
    'status' => post_string('status'),
    'reason' => post_string('reason'),
);
$failGovernance = static function (array $fieldErrors = array(), string $formError = '') use ($values): void {
    redirect_with_form_state('admin-governance', $fieldErrors, $values, 'admin/view/user-management.php', $formError);
};

try {
    $model = new AdminModel();
    if ($action === 'user-status') {
        $userId = filter_var($values['user_id'], FILTER_VALIDATE_INT);
        $fieldErrors = array();
        if (!in_array($values['status'], array('active', 'suspended', 'banned'), true)) {
            $fieldErrors['status'] = 'Select a valid account status.';
        }
        if (strlen($values['reason']) < 3 || strlen($values['reason']) > 500) {
            $fieldErrors['reason'] = 'Reason must be between 3 and 500 characters.';
        }
        if (!$userId) {
            $failGovernance(array(), 'Select a valid user.');
        }
        if ($fieldErrors) {
            $failGovernance($fieldErrors);
        }
        if (!$model->updateUserStatus((int) $user['id'], (int) $userId, $values['status'], $values['reason'])) {
            $failGovernance(array(), 'User not found or unchanged.');
        }
    } elseif ($action === 'setting') {
        $model->updateSetting((int) $user['id'], $values['setting_key'], $values['setting_value']);
    } else {
        $failGovernance(array(), 'Unknown administration action.');
    }
} catch (DomainException | InvalidArgumentException $exception) {
    if ($action === 'setting') {
        $failGovernance(array('setting_value' => $exception->getMessage()));
    }
    if ($action === 'user-status') {
        $failGovernance(array('status' => $exception->getMessage()));
    }
    $failGovernance(array(), $exception->getMessage());
} catch (PDOException $exception) {
    error_log('Administration database error: ' . $exception->getCode());
    $failGovernance(array(), 'The administration action could not be saved right now.');
}

header('Location: ' . app_url('admin/view/user-management.php?notice=updated'));
exit;

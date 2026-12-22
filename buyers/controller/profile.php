<?php

require_once __DIR__ . '/../../lib/form_validation.php';
require_once __DIR__ . '/../model/BuyerModel.php';

$user = require_role('buyer');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    render_action_result(405, 'Submit your profile update to continue.', 'buyers/view/profile.php');
    exit;
}

$studentId = post_string('student_id');
try {
    (new BuyerModel())->updateStudentId((int) $user['id'], $studentId);
} catch (InvalidArgumentException $exception) {
    redirect_with_form_state(
        'buyer-profile',
        array('student_id' => $exception->getMessage()),
        array('student_id' => $studentId),
        'buyers/view/profile.php'
    );
} catch (DomainException $exception) {
    redirect_with_form_state('buyer-profile', array(), array(), 'buyers/view/profile.php', $exception->getMessage());
} catch (PDOException $exception) {
    error_log('Buyer profile update failed: ' . $exception->getCode());
    redirect_with_form_state(
        'buyer-profile',
        array(),
        array('student_id' => $studentId),
        'buyers/view/profile.php',
        'Your profile could not be updated right now.'
    );
}

header('Location: ' . app_url('buyers/view/profile.php?notice=updated'));
exit;

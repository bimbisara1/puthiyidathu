<?php
/**
 * Flash Message Alerts Partial
 *
 * Renders CI4 flash messages as Bootstrap 5 dismissible alerts.
 * Include this partial at the top of any page content area.
 */

$flashSuccess = session()->getFlashdata('success');
$flashError   = session()->getFlashdata('error');
$flashInfo    = session()->getFlashdata('info');
$flashWarning = session()->getFlashdata('warning');
$flashErrors  = session()->getFlashdata('errors'); // array of validation errors
?>

<?php if ($flashSuccess): ?>
    <div class="alert alert-success alert-dismissible fade show auto-dismiss" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?= esc($flashSuccess) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if ($flashError): ?>
    <div class="alert alert-danger alert-dismissible fade show auto-dismiss" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= esc($flashError) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if ($flashInfo): ?>
    <div class="alert alert-info alert-dismissible fade show auto-dismiss" role="alert">
        <i class="bi bi-info-circle-fill me-2"></i>
        <?= esc($flashInfo) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if ($flashWarning): ?>
    <div class="alert alert-warning alert-dismissible fade show auto-dismiss" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        <?= esc($flashWarning) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (! empty($flashErrors) && is_array($flashErrors)): ?>
    <div class="alert alert-danger alert-dismissible fade show auto-dismiss" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Please fix the following errors:</strong>
        <ul class="mb-0 mt-1 ps-3">
            <?php foreach ($flashErrors as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

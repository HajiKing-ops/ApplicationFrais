
<?php
define('ROLE_VISITEUR', 'visiteur'); //Identifies a visitor user
define('ROLE_COMPTABLE', 'comptable'); //Identifies an accountant user

define('STATE_CREATE', 1);
define('STATE_CLOSED', 2);
define('STATE_VALIDATED', 3);
define('STATE_PAYMENT_PENDING', 4);
define('STATE_REIMBURSED', 5);

define('ETAT_LABELS', [
    STATE_CREATE => 'Créée',
    STATE_CLOSED => 'Clôturée',
    STATE_VALIDATED => 'Validée',
    STATE_PAYMENT_PENDING => 'Mise en paiement',
    STATE_REIMBURSED => 'Remboursée'
]);
?>

<?php
include_once('./vendor/stripe/stripe-php/init.php');

$publishableKey="872346";

$secretKey="903026";

\Stripe\Stripe::setApiKey($secretKey);
?>

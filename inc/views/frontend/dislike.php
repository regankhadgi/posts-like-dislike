<?php
defined('ABSPATH') or exit;

$reaction = 'dislike';
$label = $dislike_title;
$count = $dislike_count;
$icons = array(
    'template-1' => 'fas fa-thumbs-down',
    'template-2' => 'fa fa-heartbeat',
    'template-3' => 'fas fa-times',
    'template-4' => 'far fa-frown',
);
include PLD_PATH . 'inc/views/frontend/vote-control.php';

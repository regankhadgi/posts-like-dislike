<?php
defined('ABSPATH') or exit;

$reaction = 'like';
$label = $like_title;
$count = $like_count;
$icons = array(
    'template-1' => 'fas fa-thumbs-up',
    'template-2' => 'fas fa-heart',
    'template-3' => 'fas fa-check',
    'template-4' => 'far fa-smile',
);
include PLD_PATH . 'inc/views/frontend/vote-control.php';

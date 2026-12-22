<?php
$hero = $home->section('hero');
$ecosystem = $home->section('ecosystem');
$mission = $home->section('mission');
$method = $home->section('method');
$projects = $home->section('projects');
$proof = $home->section('proof');
$faq = $home->section('faq');
$contactSection = $home->section('contact');
?>

<?= $this->partial('home/sections/hero', compact('hero', 'ecosystem')) ?>
<?= $this->partial('home/sections/ribbon') ?>
<?= $this->partial('home/sections/ecosystem', compact('ecosystem')) ?>
<?= $this->partial('home/sections/mission', compact('mission')) ?>
<?= $this->partial('home/sections/method', compact('method')) ?>
<?= $this->partial('home/sections/projects', compact('projects')) ?>
<?= $this->partial('home/sections/proof', compact('proof')) ?>
<?= $this->partial('home/sections/faq', compact('faq')) ?>
<?= $this->partial('home/sections/contact', ['contactSection' => $contactSection, 'site' => $site]) ?>

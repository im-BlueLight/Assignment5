<?php


function renderView(string $template, array $data = [])
{
    include TEMPLATES_DIR . '/' . $template . '.php';
}
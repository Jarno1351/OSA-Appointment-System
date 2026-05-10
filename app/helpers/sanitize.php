<?php
function sannitizeInput(string $input) :string
{
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

?>
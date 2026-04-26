<?php 
function showError(array $errors, string $field){
    if (isset($errors[$field]) && !empty($errors[$field])) {
        echo "<p class='error'>{$errors[$field]}</p>";
    }
}



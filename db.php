<?php
function loadUsers() {
    if (!file_exists("users.json")) {
        file_put_contents("users.json", json_encode([]));
    }
    return json_decode(file_get_contents("users.json"), true);
}

function saveUsers($users) {
    file_put_contents("users.json", json_encode($users, JSON_PRETTY_PRINT));
}
?>

<?php
function get_nom_site() {
    return "Mon Super Blog";
}

function get_version() {
    return "1.0.0";
}

echo get_nom_site() . " (version " . get_version() . ")";
